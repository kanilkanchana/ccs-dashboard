<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/** Bounded post-commit polling of the existing audit/payment records; no business-table writes. */
final class CcsNotificationAutomation
{
    use CcsWhatsAppTimingR98;
    public const KINDS=['ccs_invoice','ccs_payment_received','ccs_job_update','ccs_warranty_issued','ccs_warranty_expiry'];
    public const LABELS=['ccs_invoice'=>'Invoice issued','ccs_payment_received'=>'Payment received','ccs_job_update'=>'Job status update','ccs_warranty_issued'=>'Warranty issued','ccs_warranty_expiry'=>'Warranty expiry reminder'];
    private const JOB_ACTIONS=['repair_job_created','repair_job_status_updated','technician_job_updated'];
    private const AUDIT_ACTIONS=['ccs_invoice'=>['invoice_issued'],'ccs_job_update'=>self::JOB_ACTIONS,'ccs_warranty_issued'=>['warranty_issued','stock_warranty_issued','warranty_record_approved']];
    public static function setting(string $key,$default=null){return app(CcsAdministration::class)->setting($key,$default);}
    public static function save(string $key,$value): void
    { DB::table('ccs_system_settings')->updateOrInsert(['key'=>$key],['value'=>json_encode($value,JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]); }
    /** R88: per-invoice delivery choice, recorded with the committed invoice_issued event. */
    public static function r88InvoiceAutoEnabled(int $id): bool
    {
        $metadata=DB::table('audit_logs')->where('entity_type','invoice')->where('entity_id',$id)
            ->where('action','invoice_issued')->orderByDesc('id')->value('metadata');
        $m=json_decode((string)$metadata,true);
        return !is_array($m)||($m['r88_whatsapp_auto']??true)!==false;
    }
    private function key(string $channel): string {return 'ccs_auto_v1:'.$channel;}
    public function config(string $channel): array {return self::setting($this->key($channel),[])?:[];}
    public function lock(callable $fn) {
        $f=fopen(app(CcsSqliteBackup::class)->root().'/notification-automation.lock','c');
        if(!$f||!flock($f,LOCK_EX|LOCK_NB)){if($f)fclose($f);throw new RuntimeException('A notification operation is running. Try again shortly.');}
        try{return $fn();}finally{flock($f,LOCK_UN);fclose($f);}
    }
    public function configure(string $channel,array $selected,bool $enabled): void
    {
        if(!in_array($channel,['whatsapp','email'],true))throw new RuntimeException('Invalid channel.');
        $this->lock(function()use($channel,$selected,$enabled){
            DB::transaction(function()use($channel,$selected,$enabled){
            $old=$this->config($channel);$c=$old;
            $c['enabled']=$enabled;$c['kinds']=array_values(array_intersect(self::KINDS,$selected));
            $c['cursor']=$old['cursor']??[];
            foreach(self::KINDS as $kind){
                if($kind==='ccs_warranty_expiry')continue;
                if(!$enabled||!($old['enabled']??false)||!in_array($kind,$old['kinds']??[],true)||!isset($c['cursor'][$kind]))
                    $c['cursor'][$kind]=(int)DB::table($kind==='ccs_payment_received'?'payments':'audit_logs')->max('id');
            }
            self::save($this->key($channel),$c);
            if($channel==='email')self::save('warranty_expiry_reminders_enabled',$c['enabled']&&in_array('ccs_warranty_expiry',$c['kinds'],true));
            },3);
        });
    }
    public function customer(string $code): ?object
    {return DB::table('customers')->where('customer_code',$code)->whereNull('deleted_at')->where('is_system_walkin',false)->first(['id','customer_code','name','whatsapp','email','ccs_verified_email_hash','is_system_walkin']);}
    private function consentKey(int $id): string {return 'ccs_auto_v1:wa_consent:'.$id;}
    private function phoneHash(string $number): string {return hash_hmac('sha256','ccs-auto-wa:'.$number,(string)config('app.key'));}
    public function consent(object $customer): array
    {return self::setting($this->consentKey((int)$customer->id),[])?:[];}
    public function setConsent(string $code,bool $allowed,int $actor,?string $confirmedPhone=null): void
    {
        $this->lock(function()use($code,$allowed,$actor,$confirmedPhone){
            $c=$this->customer($code);if(!$c)throw new RuntimeException('Customer code not found.');
            if(!$allowed){self::save($this->consentKey((int)$c->id),['enabled'=>false,'at'=>now()->toIso8601String(),'actor'=>$actor]);return;}
            $number=CcsYCloud::phone((string)$c->whatsapp);
            if($confirmedPhone===null||CcsYCloud::phone($confirmedPhone)!==$number)throw new RuntimeException('Confirm the saved WhatsApp number before recording consent.');
            $this->checkUniquePhone($c->id,$number);
            self::save($this->consentKey((int)$c->id),['enabled'=>true,'phone_hash'=>$this->phoneHash($number),'at'=>now()->toIso8601String(),'actor'=>$actor,'audit_after'=>(int)DB::table('audit_logs')->max('id'),'payment_after'=>(int)DB::table('payments')->max('id')]);
        });
    }
    private function checkUniquePhone(int $id,string $number): void
    {
        foreach(DB::table('customers')->whereNull('deleted_at')->where('is_system_walkin',false)->where('id','!=',$id)->whereNotNull('whatsapp')->select('id','whatsapp')->cursor() as $other){
            try{$p=CcsYCloud::phone((string)$other->whatsapp);}catch(RuntimeException $e){continue;}
            if($p===$number)throw new RuntimeException('WhatsApp number is shared by multiple customers. Correct the customer directory first.');
        }
    }
    public function consentValid(object $customer): bool
    {
        $v=$this->consent($customer);
        try{return ($v['enabled']??false)===true&&hash_equals((string)($v['phone_hash']??''),$this->phoneHash(CcsYCloud::phone((string)$customer->whatsapp)));}catch(RuntimeException $e){return false;}
    }
    private function recipient(array $details,string $channel,?int $sourceId): ?string
    {
        $c=DB::table('customers')->where('id',$details['customer_id'])->whereNull('deleted_at')->where('is_system_walkin',false)->first(['id','whatsapp','email','ccs_verified_email_hash','is_system_walkin']);
        if(!$c)return null;
        if($channel==='email')return $details['kind']==='ccs_invoice'?CcsInvoiceContactR21::address($c):CcsVerifiedEmail::address($c);
        if(!$this->consentValid($c))return null;
        $v=$this->consent($c);
        if($sourceId!==null&&$sourceId<=(int)($v[$details['kind']==='ccs_payment_received'?'payment_after':'audit_after']??PHP_INT_MAX))return null;
        $number=CcsYCloud::phone((string)$c->whatsapp);
        if($number!==$details['to'])return null;
        $this->checkUniquePhone((int)$c->id,$number);
        return $number;
    }
    // R85: a committed status update must not wait for a provider request.
    // The audit/payment cursor is the durable queue. Do not consume a too-fresh event.
    private const R85_DELAYS=['ccs_job_update'=>5,'ccs_invoice'=>10,'ccs_payment_received'=>15,'ccs_warranty_issued'=>20];
    private static function r85Order(array $kinds): array
    {
        return array_values(array_intersect(array_keys(self::R85_DELAYS),$kinds));
    }
    // R97: separately stored owner-only WhatsApp timing; never reset event cursors.
    private const R97_TIMING_KEY='ccs_auto_v1:whatsapp_timing';
    private const R97_MAX_SECONDS=3599;
    public static function r97Timing(): array
    {
        $raw=self::setting(self::R97_TIMING_KEY,[]);
        $out=['ccs_job_update'=>self::R85_DELAYS['ccs_job_update'],'ccs_invoice'=>self::R85_DELAYS['ccs_invoice']];
        if(is_array($raw))foreach($out as $kind=>$default){
            $value=$raw[$kind]??null;
            if(is_int($value)&&$value>=0&&$value<=self::R97_MAX_SECONDS)$out[$kind]=$value;
        }
        return $out;
    }
    public function r97SaveTiming(int $statusSeconds,int $invoiceSeconds): void
    {
        foreach([$statusSeconds,$invoiceSeconds] as $n)if($n<0||$n>self::R97_MAX_SECONDS)throw new RuntimeException('Enter 0-59 minutes and 0-59 seconds.');
        $this->lock(function()use($statusSeconds,$invoiceSeconds){
            self::save(self::R97_TIMING_KEY,['ccs_job_update'=>$statusSeconds,'ccs_invoice'=>$invoiceSeconds]);
        });
    }
    public static function r97Delay(string $kind,string $channel): int
    {
        if($channel==='whatsapp'&&in_array($kind,['ccs_job_update','ccs_invoice'],true))return self::r97Timing()[$kind];
        return self::R85_DELAYS[$kind]??5;
    }
    private static function r85Due(string $kind,int $created,int $now,string $channel): bool
    {
        return $now >= $created + self::r97Delay($kind,$channel);
    }
    // Manual and automatic invoice entry points share the invoice audit and completion gates.
    private function r97InvoiceIssueDue(int $invoiceId): bool
    {
        $created=DB::table('audit_logs')->where('entity_type','invoice')->where('entity_id',$invoiceId)
            ->where('action','invoice_issued')->orderByDesc('id')->value('created_at');
        return !$created||self::r85Due('ccs_invoice',\Illuminate\Support\Carbon::parse($created)->timestamp,now()->timestamp,'whatsapp');
    }
    // Do not jump a pending POS completion event if this channel can process it.
    // A disabled/unavailable job template must not suppress otherwise valid invoices.
    private function r85CompletionPending(string $kind,object $row,int $jobCursor): bool
    {
        if(!in_array($kind,['ccs_invoice','ccs_payment_received'],true))return false;
        $invoiceId=(int)($kind==='ccs_invoice'?$row->entity_id:$row->invoice_id);
        $jobId=DB::table('invoices')->where('id',$invoiceId)->value('repair_job_id');
        if(!$jobId)return false;
        foreach(DB::table('audit_logs')->where('entity_type','repair_job')->where('entity_id',$jobId)
            ->where('action','repair_job_status_updated')->where('id','>',$jobCursor)
            ->where('created_at','>=',now()->subHours(48))->orderBy('id')->cursor() as $audit){
            $meta=json_decode((string)$audit->metadata,true);
            if(is_array($meta)&&($meta['source']??null)==='pos_finalized'&&($meta['to']??null)==='completed'
                &&(int)($meta['invoice_id']??0)===$invoiceId)return true;
        }
        return false;
    }
    // R86: the provider must confirm the related completion was sent before invoice delivery.
    // An uncertain provider attempt is not retried automatically: its original reservation is retained.
    private function r86Completion(int $jobId): ?object
    {
        foreach(DB::table('audit_logs')->where('entity_type','repair_job')->where('entity_id',$jobId)
            ->whereIn('action',self::JOB_ACTIONS)->where('created_at','>=',now()->subHours(48))->orderByDesc('id')->cursor() as $row){
            $m=json_decode((string)$row->metadata,true)?:[];
            if(($m['to']??$m['status']??null)==='completed'&&($m['from']??null)!=='completed')return $row;
        }
        return null;
    }
    private function r86CompletionReceipt(array $d,object $audit): ?object
    {
        foreach(DB::table('ccs_system_settings')->where('key','like','ycloud_send_v1:%')
            ->where('created_at','>=',$audit->created_at)->where('value','like','%ccs_job_update%')->orderByDesc('created_at')->cursor() as $row){
            $v=json_decode((string)$row->value,true)?:[];
            if(($v['kind']??null)==='ccs_job_update'&&($v['reference']??null)===$d['reference']
                &&(int)($v['customer_id']??0)===(int)$d['customer_id']&&($v['recipient_last4']??null)===substr($d['to'],-4)
                &&((int)($v['r86_completion_audit']??0)===(int)$audit->id
                    ||$row->key==='ycloud_send_v1:'.hash('sha256','job:'.$audit->entity_id.':completed:'.$audit->created_at)
                    ||$row->key==='ycloud_send_v1:'.hash('sha256',$d['event'])))return $row;
        }
        return null;
    }
    public function r86CompletionAuditId(array $d): ?int
    {
        if($d['kind']!=='ccs_job_update'||strtolower((string)($d['values'][3]??''))!=='completed')return null;
        $id=(int)DB::table('repair_jobs')->where('job_number',$d['reference'])->value('id');
        $audit=$this->r86Completion($id);return $audit?(int)$audit->id:null;
    }
    public function r86CompletionAlreadyAttempted(array $d): bool
    {
        if($d['kind']!=='ccs_job_update'||strtolower((string)($d['values'][3]??''))!=='completed')return false;
        $id=(int)DB::table('repair_jobs')->where('job_number',$d['reference'])->value('id');
        $audit=$this->r86Completion($id);
        return $audit!==null&&$this->r86CompletionReceipt($d,$audit)!==null;
    }
    // Call only under the existing notification lock. No waiting or sleeping in checkout.
    public function r86InvoiceReady(int $invoiceId): bool
    {
        if(!$this->r97InvoiceIssueDue($invoiceId))return false;
        $job=DB::table('invoices as i')->join('repair_jobs as j','j.id','=','i.repair_job_id')
            ->where('i.id',$invoiceId)->first(['j.id','j.job_number','j.status','j.is_system_walkin']);
        if(!$job||$job->is_system_walkin)return true;
        $audit=$this->r86Completion((int)$job->id);
        if(!$audit)return true; // historical jobs with no recent completion event are not replayed
        if($job->status!=='completed')return false;
        try{$d=app(CcsYCloudRecords::class)->details('ccs_job_update',$job->job_number);}
        catch(\Throwable $e){return false;}
        $row=$this->r86CompletionReceipt($d,$audit);
        if(!$row)return false;
        $v=json_decode((string)$row->value,true)?:[];
        if(($v['state']??null)!=='submitted'||empty($v['message_id'])||self::r98FailedReceipt($v))return false;
        if(!self::r98GoodReceipt($v)){
            if(now()->timestamp<(self::r98Epoch($row->updated_at)??now()->timestamp)+10)return false;
            try{$receipt=app(CcsYCloud::class)->messageStatus($v['message_id']);}
            catch(\Throwable $e){return false;}
            $v['provider_status']=$receipt['status'];$v['error_code']=$receipt['error_code']??null;
            self::r98StampReceipt($v);
            DB::table('ccs_system_settings')->where('key',$row->key)->update(['value'=>json_encode($v,JSON_THROW_ON_ERROR),'updated_at'=>now()]);
            return false; // start the full delay after observing provider confirmation
        }
        return now()->timestamp>=(self::r98ConfirmedAt($v,$row)??now()->timestamp)+self::r97Delay('ccs_invoice','whatsapp');
    }
    private function events(string $kind,int $after)
    {
        if($kind==='ccs_payment_received')return DB::table('payments')->where('id','>',$after)->orderBy('id')->limit(40)->get(['id','invoice_id','created_at']);
        return DB::table('audit_logs')->whereIn('action',self::AUDIT_ACTIONS[$kind])->where('id','>',$after)->orderBy('id')->limit(40)->get(['id','action','entity_id','metadata','created_at']);
    }
    private function resolve(string $kind,object $row,string $channel): ?array
    {
        // Skip stale transactions and never send pre-activation history.
        if(!$row->created_at||\Illuminate\Support\Carbon::parse($row->created_at)->lt(now()->subHours(48)))return null;
        $payment=null;
        if($kind==='ccs_payment_received'){$ref=DB::table('invoices')->where('id',$row->invoice_id)->value('invoice_number');$payment=(int)$row->id;}
        elseif($kind==='ccs_invoice')$ref=DB::table('invoices')->where('id',$row->entity_id)->value('invoice_number');
        elseif($kind==='ccs_job_update'){
            $meta=json_decode((string)$row->metadata,true)?:[];
            $status=$meta['to']??$meta['status']??null;
            if(!$status||(isset($meta['from'])&&$meta['from']===$status))return null;
            $job=DB::table('repair_jobs')->where('id',$row->entity_id)->first(['job_number','status']);
            if(!$job||$job->status!==$status)return null;
            // Never send intermediate stale statuses or a duplicate from a later notes-only edit.
            foreach(DB::table('audit_logs')->where('entity_type','repair_job')->where('entity_id',$row->entity_id)->whereIn('action',self::JOB_ACTIONS)->where('id','>',$row->id)->orderBy('id')->cursor() as $later){
                $m=json_decode((string)$later->metadata,true)?:[];
                if(isset($m['to'])&&($m['from']??null)!==$m['to'])return null;
            }
            $ref=$job->job_number;
        }else{
            $meta=json_decode((string)$row->metadata,true)?:[];
            $id=$row->action==='warranty_issued'?($meta['warranty_id']??0):$row->entity_id;
            $ref=$id?sprintf('CCS-W%06d',$id):null;
        }
        if(!$ref)return null;
        try{return app(CcsYCloudRecords::class)->details($kind,(string)$ref,$payment,$channel==='whatsapp');}
        catch(RuntimeException $e){if(get_class($e)!==RuntimeException::class)throw $e;return null;}
    }
    public static function emailBody(array $d): string
    {
        $v=$d['values'];
        $fields=match($d['kind']){
            'ccs_invoice'=>['Invoice No: '.$v[1],'Total Amount: LKR '.$v[2]],
            'ccs_payment_received'=>['Invoice No: '.$v[1],'Amount Paid: LKR '.$v[2],'Outstanding Balance: LKR '.$v[3]],
            'ccs_job_update'=>['Job No: '.$v[1],'Vehicle No: '.$v[2],'Status: '.$v[3]],
            'ccs_warranty_issued'=>['Warranty No: '.$v[1],'Item or Service: '.$v[2],'Expiry Date: '.$v[3]],
            default=>['Warranty No: '.$v[1],'Item or Service: '.$v[2],'Expiry Date: '.$v[3]],
        };
        return 'Hello '.$v[0].",\n\n".self::LABELS[$d['kind']]."\n\n".implode("\n",$fields)."\n\nView your details in your CCS Solutions customer account.\nhttps://ccssolutions.lk/\n\nThank you, CCS Solutions.";
    }
    private function attempt(array $d,string $channel,?int $sourceId,array $templates,string $source='automatic'): string
    {
        if($channel==='whatsapp'&&$source==='automatic'&&$d['kind']==='ccs_invoice'){
            $id=(int)DB::table('invoices')->where('invoice_number',$d['reference'])->value('id');
            if($id&&!self::r88InvoiceAutoEnabled($id))return 'skipped';
        }
        if($channel==='whatsapp'&&$this->r86CompletionAlreadyAttempted($d))return 'already_handled';
        $event=$d['event'];$key=($channel==='whatsapp'?'ycloud_send_v1:':'ccs_auto_v1:email_send:').hash('sha256',$event);
        if(DB::table('ccs_system_settings')->where('key',$key)->exists())return 'already_handled';
        try{$to=$this->recipient($d,$channel,$sourceId);}catch(RuntimeException $e){if(get_class($e)!==RuntimeException::class)throw $e;return 'no_consent_or_contact';}
        if(!$to)return 'no_consent_or_contact';
        if($channel==='email'&&$d['kind']==='ccs_invoice'){
            $id=(int)DB::table('invoices')->where('invoice_number',$d['reference'])->value('id');
            $result=app(CcsInvoiceEmailR19::class)->send($id,'automatic');
            return $result==='unavailable'?'deferred':$result;
        }
        if($channel==='whatsapp')CcsYCloud::render($templates[$d['kind']],$d['kind'],$d['values']);
        $v=['kind'=>$d['kind'],'reference'=>$d['reference'],'customer_id'=>$d['customer_id'],'source'=>$source,'channel'=>$channel,'state'=>'reserved','recipient_last4'=>$channel==='whatsapp'?substr($to,-4):null];
        if($channel==='whatsapp'&&($auditId=$this->r86CompletionAuditId($d)))$v['r86_completion_audit']=$auditId;
        if(!DB::table('ccs_system_settings')->insertOrIgnore(['key'=>$key,'value'=>json_encode($v,JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]))return 'already_handled';
        try{
            if($channel==='whatsapp'){
                $r=app(CcsYCloud::class)->sendTemplate($d['kind'],$to,$d['values'],'ccs-'.substr(hash('sha256',$event),0,40),$templates[$d['kind']]);
                $v['state']='submitted';$v['message_id']=$r['id'];$v['provider_status']=$r['status'];$v['error_code']=$r['error_code']??null;
                self::r98StampReceipt($v,true);
                if(!empty($v['error_code'])||in_array($v['provider_status'],['FAILED','UNDELIVERABLE','REJECTED','CANCELED','CANCELLED','FILTERED','ERROR'],true))$v['state']='review';
            }else{
                app(CcsGmailDelivery::class)->send($to,'CCS Solutions - '.self::LABELS[$d['kind']].' '.$d['reference'],self::emailBody($d));
                $v['state']='submitted';$v['provider_status']='GMAIL_ACCEPTED';
            }
        }catch(\Throwable $e){$v['state']='review';$v['provider_status']='REVIEW';$v['error_type']=get_class($e);}
        DB::table('ccs_system_settings')->where('key',$key)->update(['value'=>json_encode($v,JSON_THROW_ON_ERROR),'updated_at'=>now()]);
        return $v['state'];
    }
    /** Manual/finalization path shares cron's lock, limits, consent and exact event ledger. */
    public function invoiceWhatsApp(int $id,string $source='manual_checkout'): string
    {
        try{return $this->lock(function()use($id,$source){
            $ref=DB::table('invoices')->where('id',$id)->whereIn('status',['issued','partially_paid','paid'])->value('invoice_number');
            if(!$ref)return 'skipped';
            $key='ycloud_send_v1:'.hash('sha256','invoice:'.$id);
            if(DB::table('ccs_system_settings')->where('key',$key)->exists())return 'already_handled';
            try{$d=app(CcsYCloudRecords::class)->details('ccs_invoice',(string)$ref);if(!$this->recipient($d,'whatsapp',null))return 'no_consent_or_contact';}
            catch(RuntimeException $e){return 'no_consent_or_contact';}
            if($source==='automatic'&&!self::r88InvoiceAutoEnabled($id))return 'skipped';
            if(!$this->r86InvoiceReady($id))return 'completion_pending';
            if($this->dayCap()<=0)return 'limit';
            $api=app(CcsYCloud::class);$templates=$api->templates();
            try{CcsYCloud::render($templates['ccs_invoice']??[],'ccs_invoice',$d['values']);}catch(RuntimeException $e){return 'template_pending';}
            $balance=$api->balance();if(!is_numeric($balance['amount']??null)||(float)$balance['amount']<=0)return 'wallet_unavailable';
            return $this->attempt($d,'whatsapp',null,$templates,$source);
        });}catch(\Throwable $e){return 'unavailable';}
    }
    private function dayCap(): int
    {
        // Includes manual sends and tests in the same ledger. Conservative local-day cap, not Meta's rolling quota.
        $start=now('Asia/Colombo')->startOfDay()->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s');
        return max(0,50-DB::table('ccs_system_settings')->where('key','like','ycloud_send_v1:%')->where('created_at','>=',$start)->count());
    }
    public function run(bool $send,bool $r98Tick=false,int $r98WaLimit=5): array
    {
        $stats=['mode'=>$send?'send':'dry-run','at'=>now('Asia/Colombo')->toIso8601String(),'whatsapp'=>[],'email'=>[]];
        if(app()->isDownForMaintenance())throw new RuntimeException('Maintenance mode is active.');
        $dbLock=fopen(app(CcsSqliteBackup::class)->root().'/database.lock','c');
        if(!$dbLock||!flock($dbLock,LOCK_SH|LOCK_NB)){if($dbLock)fclose($dbLock);throw new RuntimeException('Database maintenance lock active.');}
        try{return $this->lock(function()use($send,$stats,$r98Tick,$r98WaLimit){
            foreach($r98Tick?['whatsapp']:['whatsapp','email'] as $channel){
                $config=$this->config($channel);$stats[$channel]=['enabled'=>(bool)($config['enabled']??false),'kinds'=>$config['kinds']??[],'submitted'=>0,'review'=>0,'no_consent_or_contact'=>0,'already_handled'=>0,'skipped'=>0,'deferred'=>[]];
                $s=&$stats[$channel];
                if(!$s['enabled']){unset($s);continue;}
                $templates=[];$gmailChecked=false;$budget=$channel==='whatsapp'?min(5,$this->dayCap(),max(0,$r98WaLimit)):5;
                if($r98Tick&&($budget<=0||!$this->r98NeedsTick($config))){$s['r98_idle']=true;unset($s);continue;}
                if(!$send){$s['cursor']=$config['cursor']??[];unset($s);continue;}
                if($channel==='whatsapp'){
                    try{$api=app(CcsYCloud::class);$balance=$api->balance();$templates=$api->templates();if(!is_numeric($balance['amount']??null)||(float)$balance['amount']<=0)throw new RuntimeException('No available wallet funds.');}
                    catch(\Throwable $e){$s['deferred'][]='YCloud or wallet unavailable';unset($s);continue;}
                }else if(!app(CcsGmailDelivery::class)->ready()){$s['deferred'][]='Gmail configuration missing';unset($s);continue;}
                $r85JobReady=false;
                foreach(self::r85Order($r98Tick?array_values(array_intersect($s['kinds'],['ccs_job_update','ccs_invoice'])):$s['kinds']) as $kind){
                    if(!in_array($kind,self::KINDS,true)||$kind==='ccs_warranty_expiry')continue;
                    if($channel==='whatsapp'){
                        try{CcsYCloud::render($templates[$kind]??[],$kind,array_fill(0,CcsYCloud::TEMPLATES[$kind],'Sample'));}
                        catch(RuntimeException $e){$s['deferred'][]=$kind.' unavailable or template mismatch';continue;}
                    }
                    if($kind==='ccs_job_update')$r85JobReady=true;
                    foreach($this->events($kind,(int)($config['cursor'][$kind]??PHP_INT_MAX)) as $row){
                        // A deliberate OFF is consumed, not deferred; do not block the next invoice.
                        if($channel==='whatsapp'&&$kind==='ccs_invoice'&&!self::r88InvoiceAutoEnabled((int)$row->entity_id)){
                            $s['skipped']++;$config['cursor'][$kind]=(int)$row->id;self::save($this->key($channel),$config);continue;
                        }
                        if($budget<=0)break;
                        if($row->created_at&&!self::r85Due($kind,\Illuminate\Support\Carbon::parse($row->created_at)->timestamp,now()->timestamp,$channel)){
                            $s['deferred'][]='Waiting: '.$kind.' (minimum '.self::r97Delay($kind,$channel).' seconds after event).';
                            break; // Preserve cursor: never discard a waiting event or leapfrog it.
                        }
                        // R98: never let an ineligible invoice hold the completed-message gate and block later invoices.
                        if($channel==='whatsapp'&&$kind==='ccs_invoice'){
                            $r98Data=$this->resolve($kind,$row,$channel);
                            $r98Skip=null;
                            if(!$r98Data||!isset($r98Data['values']))$r98Skip='skipped';
                            else{
                                try{if(!$this->recipient($r98Data,$channel,(int)$row->id))$r98Skip='no_consent_or_contact';}
                                catch(RuntimeException $e){if(get_class($e)!==RuntimeException::class)throw $e;$r98Skip='no_consent_or_contact';}
                            }
                            if($r98Skip!==null){$s[$r98Skip]++;$config['cursor'][$kind]=(int)$row->id;self::save($this->key($channel),$config);continue;}
                        }
                        if($r85JobReady&&$this->r85CompletionPending($kind,$row,(int)($config['cursor']['ccs_job_update']??PHP_INT_MAX))){
                            $s['deferred'][]='R85: '.$kind.' is waiting for the related completed-job event.';
                            break;
                        }
                        if($channel==='whatsapp'&&$kind==='ccs_invoice'&&!$this->r86InvoiceReady((int)$row->entity_id)){
                            $s['deferred'][]='R97: invoice waiting for configured delay ('.self::r97Delay('ccs_invoice','whatsapp').'s) and any required confirmed completion.';break;
                        }
                        $d=$this->resolve($kind,$row,$channel);
                        if(!$d||!isset($d['values']))$result='skipped';
                        else {
                            if($channel==='email'&&!$gmailChecked&&$this->recipient($d,$channel,(int)$row->id)){
                                try{app(CcsNotificationGmail::class)->check();$gmailChecked=true;}
                                catch(RuntimeException $e){$s['deferred'][]='Gmail OAuth check failed';break 2;}
                            }
                            $result=$this->attempt($d,$channel,(int)$row->id,$templates);if(in_array($result,['submitted','review'],true))$budget--;}
                        if($result==='deferred'){$s['deferred'][]='Invoice attachment or Gmail configuration unavailable; event retained.';break;}
                        $s[$result]++;$config['cursor'][$kind]=(int)$row->id;self::save($this->key($channel),$config);
                    }
                }
                // Email expiry remains the R10 grouped scheduler; do not send it twice.
                if(!$r98Tick&&$channel==='whatsapp'&&in_array('ccs_warranty_expiry',$s['kinds'],true)&&now('Asia/Colombo')->hour>=9&&$budget>0){
                    try{CcsYCloud::render($templates['ccs_warranty_expiry']??[],'ccs_warranty_expiry',array_fill(0,5,'Sample'));$expiryReady=true;}
                    catch(RuntimeException $e){$expiryReady=false;$s['deferred'][]='ccs_warranty_expiry unavailable or template mismatch';}
                    if($expiryReady){
                        $today=now('Asia/Colombo')->toDateString();$upper=now('Asia/Colombo')->addDays(32)->toDateString();
                        foreach(DB::table('warranties')->where('expires_on','>',$today)->where('expires_on','<=',$upper)->where('starts_on','<=',$today)->orderBy('id')->cursor() as $w){
                            if($budget<=0)break;
                            if(!CcsWarrantyReminderDates::stage((string)$w->starts_on,(string)$w->expires_on,$today))continue;
                            try{$d=app(CcsYCloudRecords::class)->details('ccs_warranty_expiry',sprintf('CCS-W%06d',$w->id));}catch(RuntimeException $e){if(get_class($e)!==RuntimeException::class)throw $e;continue;}
                            $result=$this->attempt($d,$channel,null,$templates);$s[$result]++;if(in_array($result,['submitted','review'],true))$budget--;
                        }
                    }
                }
                unset($s);
            }
            if($send&&!$r98Tick)self::save('ccs_auto_v1:last_run',$stats);
            return $stats;
        });}finally{flock($dbLock,LOCK_UN);fclose($dbLock);}
    }
}
