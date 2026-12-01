<?php
namespace App\Http\Controllers;

use App\Services\{CcsAdministration,CcsGmailDelivery,CcsNotificationAutomation,CcsR57Transport,CcsWebsiteNotifications,CcsWebsiteSettings};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Schema};
use Carbon\CarbonImmutable;

/** Read-only, authenticated aggregate monitor. Never contacts message providers. */
final class CcsR64SyncController extends Controller
{
    private function safe(callable $fn, $fallback=null) { try { return $fn(); } catch (\Throwable $e) { return $fallback; } }
    private function timestamp($v, ?string $zone=null): ?string {
        if (!is_string($v)||$v==='') return null;
        return $this->safe(fn()=>CarbonImmutable::parse($v,$zone??config('app.timezone'))->toIso8601String());
    }
    private function due(?string $last,int $seconds): string {
        if(!$last)return 'Not observed';
        return $this->safe(fn()=>CarbonImmutable::parse($last)->lt(now()->subSeconds($seconds))?'Overdue':'On schedule','Unknown');
    }
    private function stats(string $table): ?array {
        return $this->safe(function()use($table){
            if(!Schema::hasTable($table))return null;
            $q=DB::table($table);
            if(Schema::hasColumn($table,'deleted_at'))$q->whereNull('deleted_at');
            if(Schema::hasColumn($table,'is_system_walkin'))$q->where('is_system_walkin',false);
            $fields='COUNT(*) AS total';
            if(Schema::hasColumn($table,'id'))$fields.=', MAX(id) AS newest';
            if(Schema::hasColumn($table,'updated_at'))$fields.=', MAX(updated_at) AS changed';
            elseif(Schema::hasColumn($table,'created_at'))$fields.=', MAX(created_at) AS changed';
            $row=$q->selectRaw($fields)->first();
            return ['count'=>(int)$row->total,'last'=>$this->timestamp($row->changed??null),'signature'=>hash('sha256',json_encode($row))];
        });
    }
    private function queue(string $column): ?array {
        return $this->safe(function()use($column){
            if(!Schema::hasTable('ccs_r57_message_events'))return null;
            // Count by state without exposing recipients, provider IDs or message bodies.
            $rows=DB::table('ccs_r57_message_events')->selectRaw($column.' AS state, COUNT(*) AS total')->groupBy($column)->pluck('total','state');
            $out=[];foreach(['pending','waiting','sending','submitted','review','skipped','expired','disabled'] as $s)$out[$s]=(int)($rows[$s]??0);
            return $out;
        });
    }
    public function __invoke(Request $request) {
        $admin=app(CcsAdministration::class);$user=$request->user('web');
        abort_unless($admin->loginAllowed($user),403);
        try{DB::select('SELECT 1 AS ok');}catch(\Throwable $e){return response()->json(['version'=>'r64','status'=>'database_unavailable'],503)->header('Cache-Control','no-store, private');}
        $owner=$admin->owner($user);
        $monitor=$request->query('monitor')==='1';
        $now=now()->toIso8601String();
        // All staff may receive the aggregate data allowed by their existing screen permissions.
        $tables=[
          'customers'=>['customers','ccs.customers'],'vehicles'=>['vehicles','ccs.vehicles.index'],
          'jobs'=>['repair_jobs','ccs.jobs'],'stock'=>['inventory_items','ccs.stock'],
          'stock_units'=>['stock_units','ccs.stock'],'invoices'=>['invoices','ccs.payments.index'],
          'payments'=>['payments','ccs.payments.index'],'warranties'=>['warranties','ccs.warranties.index'],
          'claims'=>['warranty_claims','ccs.claims.index'],'website'=>['ccs_website_requests','ccs.website.index'],
          'website_content'=>['ccs_website_content','ccs.website.content'],
          'invoice_items'=>['invoice_items','ccs.purchases'],
        ];
        $data=[];foreach($tables as $name=>[$table,$permission])if($admin->can($user,$permission))$data[$name]=$this->stats($table);
        // Audit revision supplements counts/max timestamps, including same-second business writes.
        $audit=$this->safe(fn()=>(int)DB::table('audit_logs')->max('id'),0);
        $pending=$admin->can($user,'ccs.website.index')?$this->safe(fn()=>app(CcsWebsiteNotifications::class)->pendingCount($user)):null;
        $unread=null;$alertsSignature=null;
        if($admin->can($user,'ccs.notifications.index')){
            $items=$this->safe(fn()=>app(\App\Services\CcsStaffNotifications::class)->items($user));
            if(is_array($items)){$unread=count(array_filter($items,fn($item)=>empty($item['read'])));$alertsSignature=hash('sha256',json_encode($items));}
        }
        $out=['version'=>'r64','checked_at'=>$now,'data'=>$data,'revision'=>hash('sha256',json_encode([$data,$audit,$pending,$alertsSignature])),'website_pending'=>$pending,'unread'=>$unread,'alerts_revision'=>$alertsSignature,'owner'=>$owner];
        if($monitor&&$owner){
            $setting=fn($key,$default=null)=>$this->safe(fn()=>$admin->setting($key,$default),$default);
            $last=$setting('ccs_auto_v1:last_run',[])?:[];
            $r57=$setting('ccs_r57:last_run',[])?:[];
            $r57Config=$this->safe(fn()=>CcsR57Transport::config(),[]);
            $lastAt=$this->timestamp($last['at']??null);$r57At=$this->timestamp($r57['at']??null);
            $heartbeat=$setting('ccs_r64:heartbeat',[])?:[];$heartAt=$this->timestamp($heartbeat['at']??null);
            $wa=$this->safe(fn()=>is_readable(storage_path('app/private/ycloud/api.key')),false);
            $gmail=$this->safe(fn()=>app(CcsGmailDelivery::class)->ready(),false);
            $jobs=[];
            $jobs[]=['key'=>'scheduler','label'=>'Laravel scheduler heartbeat','state'=>$this->due($heartAt,180),'last'=>$heartAt,'interval'=>'Every 1 minute','next'=>$heartAt?CarbonImmutable::parse($heartAt)->addMinute()->toIso8601String():null,'detail'=>'Heartbeat observed only when schedule:run executes. Direct cron tasks may still run separately.'];
            foreach(['whatsapp','email'] as $ch){
                $cfg=$setting('ccs_auto_v1:'.$ch,[])?:[];$s=$last[$ch]??[];$configReady=$ch==='whatsapp'?$wa:$gmail;
                $enabled=!empty($cfg['enabled']);$state=!$configReady?'Configuration missing':(!$enabled?'Delivery disabled':(!empty($s['deferred'])||!empty($s['review'])?'Review required':$this->due($lastAt,240)));
                $jobs[]=['key'=>'legacy_'.$ch,'label'=>($ch==='whatsapp'?'WhatsApp':'Email').' – invoices, payments, jobs, warranty','state'=>$state,'last'=>$lastAt,'interval'=>'Every 1 minute','next'=>$lastAt?CarbonImmutable::parse($lastAt)->addMinute()->toIso8601String():null,'detail'=>'Last run: '.(int)($s['submitted']??0).' submitted; '.(int)($s['review']??0).' need review; '.count($s['deferred']??[]).' deferred checks.','submitted'=>(int)($s['submitted']??0),'review'=>(int)($s['review']??0)];
                $counts=$this->queue($ch==='whatsapp'?'wa_state':'email_state');$on=!empty($r57Config[$ch==='whatsapp'?'wa_updates':'email_updates']);
                $state=!$configReady?'Configuration missing':(!$on?'Delivery disabled':(!$counts?'Not installed':(($counts['review']??0)>0||($counts['waiting']??0)>0?'Review required':$this->due($r57At,240))));
                $jobs[]=['key'=>'r57_'.$ch,'label'=>($ch==='whatsapp'?'WhatsApp':'Email').' – website and account queue','state'=>$state,'last'=>$r57At,'interval'=>'Every 1 minute','next'=>$r57At?CarbonImmutable::parse($r57At)->addMinute()->toIso8601String():null,'queue'=>$counts,'detail'=>'Submitted means accepted by the provider, not confirmed delivered.'];
            }
            $rem=$setting('warranty_expiry_reminders_last_run',[])?:[];$remAt=$this->timestamp($rem['at']??null);$remEnabled=$setting('warranty_expiry_reminders_enabled',false)===true;
            $next=now('Asia/Colombo')->setTime(9,0);if($next->lte(now('Asia/Colombo')))$next=$next->addDay();
            $jobs[]=['key'=>'warranty','label'=>'Warranty expiry – daily email reminders','state'=>!$remEnabled?'Delivery disabled':(!empty($rem['review'])?'Review required':$this->due($remAt,90000)),'last'=>$remAt,'interval'=>'Daily 09:00 SL','next'=>$next->toIso8601String(),'detail'=>'Last run: '.(int)($rem['messages']??0).' submitted; '.(int)($rem['review']??0).' need review.'];
            $fb=$this->safe(fn()=>Schema::hasTable('ccs_facebook_sync')?DB::table('ccs_facebook_sync')->where('id',1)->first(['auto_sync','last_run_at','last_success_at','last_scheduler_at','next_run_at','last_status','interval_minutes']):null);
            $fbState=!$fb?'Not configured':(!$fb->auto_sync?'Source disabled':(in_array($fb->last_status,['success','partial','running','ready','failed','error'],true)?ucfirst($fb->last_status):'Not observed'));
            $jobs[]=['key'=>'facebook','label'=>'Facebook / website video sync','state'=>$fbState,'last'=>$this->timestamp($fb->last_run_at??null),'interval'=>$fb?(int)$fb->interval_minutes.' minutes (source setting)':'Every 5 minutes check','next'=>$this->timestamp($fb->next_run_at??null),'detail'=>'Last source success: '.($this->timestamp($fb->last_success_at??null)??'Not observed').'.'];
            $site=$this->safe(fn()=>app(CcsWebsiteSettings::class)->values(),[]);
            $jobs[]=['key'=>'website','label'=>'Website intake API','state'=>!empty($site['enabled'])?'Configured':'Source disabled','last'=>$data['website']['last']??null,'interval'=>'On request + 30s browser check','next'=>null,'detail'=>count($site['origins']??[]).' active website origins. Last timestamp is the latest request change, not a remote website availability test.'];
            $out['jobs']=$jobs;
        }
        return response()->json($out)->header('Cache-Control','no-store, private')->header('X-CCS-Smart-Sync','r64');
    }
}
