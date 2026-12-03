<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use RuntimeException;

/** R98: read-only audit projection and bounded CLI timing watch. No browser-triggered sends. */
trait CcsWhatsAppTimingR98
{
    private static function r98Epoch($value): ?int
    {
        if ($value === null || $value === '') return null;
        if (is_int($value)) return $value > 0 ? $value : null;
        try { return Carbon::parse($value)->timestamp; } catch (\Throwable $e) { return null; }
    }
    public static function r98GoodReceipt(array $v): bool
    {
        return empty($v['error_code']) && in_array(strtoupper((string)($v['provider_status']??'')), ['SENT','DELIVERED','READ'], true);
    }
    public static function r98FailedReceipt(array $v): bool
    {
        return !empty($v['error_code']) || ($v['state']??'')==='review' || in_array(strtoupper((string)($v['provider_status']??'')), ['FAILED','UNDELIVERABLE','UNDELIVERED','REJECTED','CANCELED','CANCELLED','FILTERED','ERROR'], true);
    }
    public static function r98StampReceipt(array &$v, bool $initial=false, ?int $priorConfirmed=null): void
    {
        if ($initial && !isset($v['r98_submitted_at'])) $v['r98_submitted_at']=now()->timestamp;
        if (self::r98GoodReceipt($v) && !isset($v['r98_confirmed_at'])) $v['r98_confirmed_at']=$priorConfirmed??now()->timestamp;
    }
    private static function r98ConfirmedAt(array $v, object $row): ?int
    {
        return self::r98Epoch($v['r98_confirmed_at']??null)??self::r98Epoch($row->updated_at??null);
    }
    /** Exact R97 invoice eligibility projection, without a provider request or write. */
    private function r98InvoiceGate(int $invoiceId, ?int $issued=null): array
    {
        $now=now()->timestamp;
        $delay=self::r97Delay('ccs_invoice','whatsapp');
        if ($issued===null) $issued=self::r98Epoch(DB::table('audit_logs')->where('entity_type','invoice')->where('entity_id',$invoiceId)->where('action','invoice_issued')->orderByDesc('id')->value('created_at'));
        $base=$issued===null?null:$issued+$delay;
        $result=['due_at'=>$base,'state'=>'ready','poll'=>false,'reason'=>'Eligible after the invoice delay'];
        if ($base!==null&&$base>$now) {$result['state']='countdown';$result['reason']='Waiting for the invoice issue delay';}
        $job=DB::table('invoices as i')->join('repair_jobs as j','j.id','=','i.repair_job_id')->where('i.id',$invoiceId)->first(['j.id','j.job_number','j.status','j.is_system_walkin']);
        if (!$job||$job->is_system_walkin) return $result;
        $audit=$this->r86Completion((int)$job->id);
        if (!$audit) return $result;
        $wait=['due_at'=>null,'state'=>'blocked','poll'=>false,'reason'=>'Waiting for the related Completed WhatsApp message'];
        if ($job->status!=='completed') {$wait['reason']='Related job is not Completed';return $wait;}
        try {$d=app(CcsYCloudRecords::class)->details('ccs_job_update',$job->job_number);$row=$this->r86CompletionReceipt($d,$audit);} catch (\Throwable $e) {$wait['reason']='Completed message or eligible customer record unavailable';return $wait;}
        if (!$row) return $wait;
        $v=json_decode((string)$row->value,true)?:[];
        if (self::r98FailedReceipt($v)) {$wait['reason']='Completed message failed / needs review; invoice not released';return $wait;}
        if (($v['state']??'')!=='submitted'||empty($v['message_id'])) {$wait['reason']='Completed attempt is not yet confirmed by YCloud';return $wait;}
        if (!self::r98GoodReceipt($v)) {
            $wait['reason']='Awaiting YCloud confirmation of Completed message';
            $wait['poll']=($base===null||$base<=$now)&&$now>=(self::r98Epoch($row->updated_at)??$now)+10;
            return $wait;
        }
        $confirmed=self::r98ConfirmedAt($v,$row);
        if ($confirmed===null) return $wait;
        $due=max($base??0,$confirmed+$delay);
        return ['due_at'=>$due,'state'=>$due>$now?'countdown':'ready','poll'=>false,'reason'=>$due>$now?'Waiting after confirmed Completed message':'Invoice and Completed confirmation delays satisfied'];
    }
    /** Check just the head of each ordered cursor. Never call YCloud from this pre-check. */
    private function r98NeedsTick(array $config): bool
    {
        if (empty($config['enabled'])) return false;
        $now=now()->timestamp;
        foreach (['ccs_job_update','ccs_invoice'] as $kind) {
            if (!in_array($kind,$config['kinds']??[],true)||!isset($config['cursor'][$kind])) continue;
            $row=$this->events($kind,(int)$config['cursor'][$kind])->first();
            if (!$row) continue;
            if ($kind==='ccs_invoice'&&!self::r88InvoiceAutoEnabled((int)$row->entity_id)) return true;
            $created=self::r98Epoch($row->created_at);
            if ($created===null) return true;
            if ($created+self::r97Delay($kind,'whatsapp')>$now) continue;
            if ($kind==='ccs_job_update') return true;
            $gate=$this->r98InvoiceGate((int)$row->entity_id,$created);
            if ($gate['state']==='ready'||$gate['poll']) return true;
        }
        return false;
    }
    private static function r98StatePath(): string
    {
        return app(CcsSqliteBackup::class)->root().'/notification-timing-r98.json';
    }
    private static function r98Beat(array $data): void
    {
        $path=self::r98StatePath();$tmp=$path.'.'.getmypid().'.tmp';
        if (file_put_contents($tmp,json_encode($data+['at'=>now()->timestamp],JSON_THROW_ON_ERROR),LOCK_EX)===false) throw new RuntimeException('Timing heartbeat unavailable.');
        @chmod($tmp,0600);
        if (!rename($tmp,$path)) { @unlink($tmp); throw new RuntimeException('Timing heartbeat unavailable.'); }
    }
    private static function r98WorkerState(): array
    {
        $p=self::r98StatePath();$s=is_file($p)?json_decode((string)@file_get_contents($p),true):null;
        if (!is_array($s)) $s=[];
        $at=(int)($s['at']??0);$age=$at>0?max(0,now()->timestamp-$at):null;
        return ['active'=>$age!==null&&$age<=85,'last_beat'=>$at?:null,'interval'=>5,'error'=>!empty($s['error']),'last_tick'=>$s['last_tick']??null,'deferred'=>array_values(array_slice((array)($s['deferred']??[]),0,8))];
    }
    /** Invoked only via explicit CLI --send --timing-watch; one bounded cycle per cron minute. */
    public function r98Watch(): array
    {
        if (PHP_SAPI!=='cli') throw new RuntimeException('CLI timing watch only.');
        if (app()->isDownForMaintenance()) throw new RuntimeException('Maintenance mode is active.');
        $f=fopen(app(CcsSqliteBackup::class)->root().'/notification-timing-r98.lock','c');
        if (!$f||!flock($f,LOCK_EX|LOCK_NB)) { if ($f) fclose($f);return ['mode'=>'timing-watch','state'=>'already running']; }
        $start=hrtime(true);$deadline=$start+50_000_000_000;$budget=5;$full=false;$ticks=0;$attempts=0;$errors=0;$deferred=[];$lastTick=null;$backoffUntil=0;
        try {
            // Keep the original full run once per minute. Extra ticks handle only job and bill WhatsApp.
            do {
                if (app()->isDownForMaintenance()) break;
                try {
                    self::r98Beat(['last_tick'=>$lastTick,'deferred'=>$deferred,'error'=>false]);
                    if (!$full) {$result=$this->run(true,false,$budget);$full=true;}
                    elseif ($budget>0&&now()->timestamp>=$backoffUntil) {$result=$this->run(true,true,$budget);$ticks++;}
                    else {$result=[];}
                    $wa=$result['whatsapp']??[];
                    $n=(int)($wa['submitted']??0)+(int)($wa['review']??0);$budget=max(0,$budget-$n);$attempts+=$n;
                    if ($result&&!($wa['r98_idle']??false)) {$lastTick=now()->timestamp;$deferred=$wa['deferred']??[];if(!$n&&array_filter($deferred,fn($d)=>str_contains($d,'unavailable')||str_contains($d,'mismatch')))$backoffUntil=now()->timestamp+15;}
                    self::r98Beat(['last_tick'=>$lastTick,'deferred'=>$deferred,'error'=>false]);
                } catch (\Throwable $e) {
                    $errors++;
                    try {self::r98Beat(['last_tick'=>$lastTick,'deferred'=>$deferred,'error'=>true]);}catch(\Throwable $ignored){}
                    // Only lock contention is safe to retry in this cycle; a send may be uncertain.
                    if (get_class($e)!==RuntimeException::class||!str_contains($e->getMessage(),'notification operation is running')) break;
                }
                if ($budget<=0&&$full) break;
                $remaining=$deadline-hrtime(true);if($remaining<5_000_000_000)break;
                usleep(5_000_000); // CLI only, outside DB/provider locks
            } while (hrtime(true)<$deadline);
            return ['mode'=>'timing-watch','full_run'=>$full,'extra_ticks'=>$ticks,'whatsapp_attempts'=>$attempts,'errors'=>$errors,'interval_seconds'=>5];
        } finally {flock($f,LOCK_UN);fclose($f);}
    }
    private function r98JobQuery()
    {
        return DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id');
    }
    private function r98CustomerFields(?object $r): array
    {
        return ['customer_id'=>$r?(int)$r->customer_id:null,'customer'=>$r->name??'','customer_code'=>$r->customer_code??'','whatsapp'=>$r->whatsapp??'','address'=>$r->address??'','plate'=>$r->registration_number??'','vehicle'=>trim(($r->make??'').' '.($r->model??'')),'job'=>$r->job_number??''];
    }
    private function r98Fields(): array
    {
        return ['c.id as customer_id','c.name','c.customer_code','c.whatsapp','c.address','v.registration_number','v.make','v.model','j.job_number'];
    }
    private function r98PendingRow(string $kind, object $row, bool $behind, bool $pastCursor=false): array
    {
        $created=self::r98Epoch($row->created_at);$delay=self::r97Delay($kind,'whatsapp');$now=now()->timestamp;
        $due=$created===null?null:$created+$delay;$state=$due!==null&&$due>$now?'countdown':'ready';$reason='Eligible; awaiting scheduler';
        $ref='';$status='';$q=$this->r98JobQuery();$fields=$this->r98Fields();
        if ($kind==='ccs_invoice') {
            $r=$q->join('invoices as i','i.repair_job_id','=','j.id')->where('i.id',$row->entity_id)->first(array_merge($fields,['i.invoice_number','i.status as invoice_status']));
            $ref=$r->invoice_number??'';$status=$r->invoice_status??'';
        } else {
            $r=$q->where('j.id',$row->entity_id)->first(array_merge($fields,['j.status as job_status']));
            $ref=$r->job_number??'';$meta=json_decode((string)$row->metadata,true)?:[];$status=(string)($meta['to']??$meta['status']??'');
        }
        if ($pastCursor) {$state='processed';$reason='At or before the automation cursor; see attempt history. Sent, skipped or pre-activation cannot be inferred from the cursor alone.';$due=null;}
        elseif (!$r||!$ref) {$state='blocked';$reason='Record unavailable';$due=null;}
        elseif ($created===null||$created<$now-172800) {$state='blocked';$reason='Event outside 48-hour processing window';$due=null;}
        elseif ($kind==='ccs_invoice'&&!self::r88InvoiceAutoEnabled((int)$row->entity_id)) {$state='blocked';$reason='Automatic invoice WhatsApp OFF';$due=null;}
        else {
            try {
                $d=$this->resolve($kind,$row,'whatsapp');
                if (!$d) {$state='blocked';$reason='Superseded, ineligible or missing contact';$due=null;}
                elseif (DB::table('ccs_system_settings')->where('key','ycloud_send_v1:'.hash('sha256',$d['event']))->exists()||$this->r86CompletionAlreadyAttempted($d)) {$state='blocked';$reason='Attempt already recorded; see history';$due=null;}
                elseif (!$this->recipient($d,'whatsapp',(int)$row->id)) {$state='blocked';$reason='No valid consent / contact for this event';$due=null;}
                elseif ($kind==='ccs_invoice') {$gate=$this->r98InvoiceGate((int)$row->entity_id,$created);$due=$gate['due_at'];$state=$gate['state'];$reason=$gate['reason'];}
                elseif ($state==='countdown') {$reason='Waiting for the saved job-status delay';}
            } catch (\Throwable $e) {$state='blocked';$reason='Contact or record needs review';$due=null;}
        }
        if ($behind&&$state==='ready') {$state='queued';$reason='Waiting behind an earlier event in this notification type';}
        return $this->r98CustomerFields($r)+['key'=>$kind.':'.$row->id,'kind'=>$kind,'reference'=>$ref,'record_status'=>$status,'event_at'=>$created,'delay'=>$delay,'due_at'=>$due,'state'=>$state,'reason'=>$reason];
    }
    private function r98HistoryRow(object $row): array
    {
        $v=json_decode((string)$row->value,true);if(!is_array($v))return [];
        $kind=(string)($v['kind']??'Unknown');$ref=(string)($v['reference']??'');$cid=(int)($v['customer_id']??0);$r=null;
        if($cid>0){
            $q=$this->r98JobQuery()->where('c.id',$cid);$fields=$this->r98Fields();
            if (in_array($kind,['ccs_invoice','ccs_payment_received'],true)) $r=$q->join('invoices as i','i.repair_job_id','=','j.id')->where('i.invoice_number',$ref)->first($fields);
            elseif($kind==='ccs_job_update')$r=$q->where('j.job_number',$ref)->first($fields);
            elseif(in_array($kind,['ccs_warranty_issued','ccs_warranty_expiry'],true)&&preg_match('/^CCS-W([0-9]+)$/D',$ref,$m))$r=$q->join('warranties as w','w.repair_job_id','=','j.id')->where('w.id',(int)$m[1])->first($fields);
            if(!$r)$r=DB::table('customers')->where('id',$cid)->first(['id as customer_id','name','customer_code','whatsapp','address']);
        }
        $state=self::r98FailedReceipt($v)?'review':(self::r98GoodReceipt($v)?'confirmed':(($v['state']??'')==='submitted'?'submitted':'reserved'));
        return $this->r98CustomerFields($r)+['kind'=>$kind,'reference'=>$ref,'source'=>(string)($v['source']??'manual / recorded'),'state'=>$state,'provider'=>(string)($v['provider_status']??$v['state']??'Unknown'),'recipient_last4'=>(string)($v['recipient_last4']??''),'attempt_at'=>self::r98Epoch($row->created_at),'submitted_at'=>self::r98Epoch($v['r98_submitted_at']??null),'confirmed_at'=>self::r98Epoch($v['r98_confirmed_at']??null),'updated_at'=>self::r98Epoch($row->updated_at)];
    }
    /** Owner-only controller calls this bounded read-only method. No provider API, cursor writes or sends. */
    public function r98AuditSnapshot(): array
    {
        $cfg=$this->config('whatsapp');$pending=[];$recent=[];$truncated=false;
        if(!empty($cfg['enabled']))foreach(['ccs_job_update','ccs_invoice'] as $kind){
            if(!in_array($kind,$cfg['kinds']??[],true)||!isset($cfg['cursor'][$kind]))continue;
            $rows=$this->events($kind,(int)$cfg['cursor'][$kind]);$truncated=$truncated||$rows->count()>12;$behind=false;
            foreach($rows->take(12) as $row){$item=$this->r98PendingRow($kind,$row,$behind);$pending[]=$item;$behind=true;}
        }
        foreach(['ccs_job_update','ccs_invoice'] as $kind){
            if(!isset($cfg['cursor'][$kind]))continue;
            $rows=DB::table('audit_logs')->whereIn('action',self::AUDIT_ACTIONS[$kind])->where('id','<=',(int)$cfg['cursor'][$kind])->where('created_at','>=',now()->subHours(48))->orderByDesc('id')->limit(6)->get(['id','action','entity_id','metadata','created_at']);
            foreach($rows as $row)$recent[]=$this->r98PendingRow($kind,$row,false,true);
        }
        usort($recent,fn($a,$b)=>($b['event_at']??0)<=>($a['event_at']??0));
        $history=[];
        foreach(DB::table('ccs_system_settings')->where('key','like','ycloud_send_v1:%')->orderByDesc('created_at')->limit(25)->get(['value','created_at','updated_at']) as $row){$item=$this->r98HistoryRow($row);if($item)$history[]=$item;}
        $last=self::setting('ccs_auto_v1:last_run',[])?:[];
        return ['server_now'=>now()->timestamp,'timing'=>self::r97Timing(),'enabled'=>!empty($cfg['enabled']),'kinds'=>array_values($cfg['kinds']??[]),'worker'=>self::r98WorkerState(),'last_scheduler'=>$last['at']??null,'last_deferred'=>array_values(array_slice((array)($last['whatsapp']['deferred']??[]),0,8)),'pending'=>$pending,'truncated'=>$truncated,'recent'=>$recent,'history'=>$history];
    }
}
