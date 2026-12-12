<?php
namespace App\Http\Controllers;

use App\Services\{CcsAdministration,CcsGmailDelivery,CcsNotificationAutomation,CcsNotificationGmail,CcsStaffNotifications};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,RateLimiter};
use Illuminate\Http\JsonResponse;
use RuntimeException;

final class CcsNotificationController extends Controller
{
    /** Staff alerts are separate from the owner-only customer messaging settings. */
    private function staffItems(Request $r): array
    {
        $user=$r->user('web');
        abort_unless($user&&app(CcsAdministration::class)->can($user,'ccs.notifications.index'),403);
        return app(CcsStaffNotifications::class)->items($user);
    }
    public function index(Request $r)
    {
        return view('ccs.notifications',['items'=>$this->staffItems($r)]);
    }
    public function count(Request $r): JsonResponse
    {
        if($r->query('desktop')==='1')return $this->desktopAlerts($r);
        $items=$this->staffItems($r);
        $unread=count(array_filter($items,static fn($item)=>!$item['read']));
        return new JsonResponse(['count'=>$unread,'unread'=>$unread,'total'=>count($items)]);
    }
    /** R23 desktop alerts: read-only, session-authorized, category-scoped and no customer PII. */
    private function desktopAlerts(Request $r): JsonResponse
    {
        $user=$r->user('web');$admin=app(CcsAdministration::class);
        abort_unless($user&&$admin->can($user,'ccs.notifications.index'),403);
        $raw=$r->query('kinds','');
        abort_unless(is_string($raw)&&strlen($raw)<=40,422);
        $kinds=array_values(array_unique(array_filter(explode(',',$raw))));
        abort_if(array_diff($kinds,['stock','completed','website']),422);
        // Background desktop polling does not extend the idle session.
        $scope=hash_hmac('sha256','desktop-r23:'.$user->id.':'.app(\App\Services\CcsSqliteBackup::class)->epoch(),(string)config('app.key'));
        $key=static fn(string $kind,$id)=>hash_hmac('sha256',$kind.':'.$id,$scope);
        $groups=[];
        if(in_array('stock',$kinds,true)&&$admin->can($user,'ccs.stock')){
            $q=DB::table('inventory_items')->where('active',true)->whereColumn('quantity_on_hand','<=','reorder_level');
            $groups['stock']=['total'=>(clone $q)->count(),'keys'=>$q->orderBy('id')->limit(500)->pluck('id')->map(fn($id)=>$key('stock',$id))->all()];
        }
        if(in_array('completed',$kinds,true)&&$admin->can($user,'ccs.jobs')){
            // Completion is recorded as a status transition; completed_at may already have
            // been populated at the Ready stage, so it is not a completion-event cursor.
            $rows=DB::table('audit_logs as a')->join('repair_jobs as j','j.id','=','a.entity_id')
                ->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
                ->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')
                ->where('a.entity_type','repair_job')->where('a.action','repair_job_status_updated')
                ->where('a.created_at','>=',now()->subDays(7))->orderByDesc('a.id')->limit(1000)->get(['a.id','a.metadata']);
            $ids=$rows->filter(function($row){$m=json_decode($row->metadata??'',true);return is_array($m)&&($m['to']??null)==='completed'&&($m['from']??null)!=='completed';})->take(500)->pluck('id');
            $groups['completed']=['total'=>$ids->count(),'keys'=>$ids->map(fn($id)=>$key('completed',$id))->values()->all()];
        }
        if(in_array('website',$kinds,true)&&$admin->can($user,'ccs.website.index')){
            $q=DB::table('ccs_website_requests')->where('status','new')->whereNull('customer_id')->whereNull('repair_job_id');
            $groups['website']=['total'=>(clone $q)->count(),'keys'=>$q->orderByDesc('id')->limit(500)->pluck('id')->map(fn($id)=>$key('website',$id))->all()];
        }
        return new JsonResponse(['version'=>'desktop-r23','scope'=>$scope,'groups'=>(object)$groups],200,['Cache-Control'=>'no-store, private','X-Content-Type-Options'=>'nosniff']);
    }
    public function read(Request $r)
    {
        $items=$this->staffItems($r);
        $data=$r->validate(['key'=>'sometimes|required|string|max:160']);
        $key=$data['key']??null;
        abort_if($key!==null&&!in_array($key,array_column($items,'key'),true),404);
        $rows=[];
        $at=now();
        foreach($items as $item){
            if($item['read']||($key!==null&&$item['key']!==$key))continue;
            $rows[]=['user_id'=>(int)$r->user('web')->id,'notification_key'=>$item['key'],'read_at'=>$at];
        }
        if($rows)DB::table('ccs_notification_reads')->insertOrIgnore($rows);
        return redirect()->route('ccs.notifications.index');
    }
    private function owner(Request $r): void {abort_unless($r->user('web')&&app(CcsAdministration::class)->owner($r->user('web')),403);}
    private function respond(callable $callback)
    {
        try{$result=$callback();return redirect()->route('ccs.settings.ycloud.index')->with('ycloud_success',$result);}
        catch(\Throwable $e){$error=get_class($e)===RuntimeException::class?$e->getMessage():'Notification operation failed. Review the provider or server logs privately; do not blindly retry.';return redirect()->route('ccs.settings.ycloud.index')->with('ycloud_error',$error);}
    }
    public function configure(Request $r)
    {
        $this->owner($r);
        // R97 uses the existing owner-protected POST route and a separate form.
        if($r->input('r97_action')==='save_timing'){
            $d=$r->validate([
                'r97_status_minutes'=>'required|integer|min:0|max:59',
                'r97_status_seconds'=>'required|integer|min:0|max:59',
                'r97_invoice_minutes'=>'required|integer|min:0|max:59',
                'r97_invoice_seconds'=>'required|integer|min:0|max:59',
            ]);
            return $this->respond(function()use($d){
                $status=(int)$d['r97_status_minutes']*60+(int)$d['r97_status_seconds'];
                $invoice=(int)$d['r97_invoice_minutes']*60+(int)$d['r97_invoice_seconds'];
                app(CcsNotificationAutomation::class)->r97SaveTiming($status,$invoice);
                return 'WhatsApp timing saved. Job status: '.$status.'s; invoice: '.$invoice.'s. Automation switches and event cursors unchanged.';
            });
        }
        $d=$r->validate(['channel'=>'required|in:whatsapp,email','enabled'=>'nullable|in:1','kinds'=>'nullable|array|max:5','kinds.*'=>'in:'.implode(',',CcsNotificationAutomation::KINDS),'confirm'=>'required|accepted']);
        return $this->respond(function()use($r,$d){
            app(CcsNotificationAutomation::class)->configure($d['channel'],$d['kinds']??[],$r->boolean('enabled'));
            return ucfirst($d['channel']).' automation settings saved. New events only; approved templates and verified/consented recipients are required. Check cron status below.';
        });
    }
    public function consent(Request $r)
    {
        $this->owner($r);
        $d=$r->validate(['customer_code'=>'required|string|max:100','action'=>'required|in:allow,revoke','confirmed_phone'=>'required_if:action,allow|nullable|string|max:30','consent_confirmed'=>$r->input('action')==='allow'?'required|accepted':'nullable']);
        return $this->respond(function()use($r,$d){
            app(CcsNotificationAutomation::class)->setConsent($d['customer_code'],$d['action']==='allow',(int)$r->user('web')->id,$d['confirmed_phone']??null);
            return $d['action']==='allow'?'Customer WhatsApp opt-in saved for the confirmed number.':'Customer WhatsApp opt-in revoked.';
        });
    }
    public function gmailCheck(Request $r)
    {
        $this->owner($r);
        return $this->respond(function()use($r){
            if(!RateLimiter::attempt('ccs-auto-gmail-check:'.$r->user('web')->id,3,static fn()=>true,60))throw new RuntimeException('Wait before checking Gmail again.');
            return app(CcsNotificationGmail::class)->check();
        });
    }
    public function gmailTest(Request $r)
    {
        $this->owner($r);$r->validate(['confirm'=>'required|accepted']);
        return $this->respond(function()use($r){
            if(!RateLimiter::attempt('ccs-auto-gmail-test:'.$r->user('web')->id,1,static fn()=>true,120))throw new RuntimeException('A test was attempted recently. Check the sender inbox first.');
            app(CcsNotificationGmail::class)->check();
            app(CcsGmailDelivery::class)->send((string)config('ccs_gmail.sender'),'CCS Solutions - Email API connection test','CCS Solutions Gmail API connection test. No customer data is included.');
            return 'Gmail API accepted the test email. Check the configured sender inbox to verify delivery.';
        });
    }
}
