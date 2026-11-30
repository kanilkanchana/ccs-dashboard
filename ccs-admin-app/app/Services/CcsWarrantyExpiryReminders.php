<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;

/** Opt-in production reminders using the existing verified customer email and Gmail sender. */
final class CcsWarrantyExpiryReminders
{
    private const PREFIX='warranty_expiry_reminder_v1:';
    private function key($row,string $stage): string {return self::PREFIX.$row->id.':'.$row->expires_on.':'.$stage;}
    private function write(string $key,array $value): void {DB::table('ccs_system_settings')->updateOrInsert(['key'=>$key],['value'=>json_encode($value,JSON_THROW_ON_ERROR),'updated_at'=>now(),'created_at'=>now()]);}
    public function run(bool $send=false): array
    {
        $stats=['enabled'=>app(CcsAdministration::class)->setting('warranty_expiry_reminders_enabled',false)===true,'gmail_ready'=>app(CcsGmailDelivery::class)->ready(),'due'=>0,'no_verified_email'=>0,'already_handled'=>0,'review'=>0,'sent'=>0,'messages'=>0,'at'=>now('Asia/Colombo')->toIso8601String()];
        if(app()->isDownForMaintenance())throw new \RuntimeException('Database maintenance in progress.');
        if($send&&!$stats['enabled'])return $stats;
        if($send&&!$stats['gmail_ready'])throw new \RuntimeException('Gmail sender is not configured.');
        $lock=fopen(app(CcsSqliteBackup::class)->root().'/database.lock','c');
        if(!$lock||!flock($lock,LOCK_SH|LOCK_NB)){if($lock)fclose($lock);throw new \RuntimeException('Database maintenance lock is active.');}
        $runLock=fopen(app(CcsSqliteBackup::class)->root().'/warranty-expiry-reminders.lock','c');
        if(!$runLock||!flock($runLock,LOCK_EX|LOCK_NB)){if($runLock)fclose($runLock);flock($lock,LOCK_UN);fclose($lock);throw new \RuntimeException('Another reminder run is active.');}
        try{
            $today=now('Asia/Colombo')->toDateString();$upper=now('Asia/Colombo')->addDays(32)->toDateString();
            $query=DB::table('warranties as w')->join('warranty_rules as r','r.id','=','w.warranty_rule_id')->join('repair_jobs as j','j.id','=','w.repair_job_id')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
                ->where('r.approved_by_owner',true)->where('r.active',true)->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')
                ->where('j.is_system_walkin',false)->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)
                ->where('w.expires_on','>',$today)->where('w.expires_on','<=',$upper)->where('w.starts_on','<=',$today)
                ->select('w.id','w.starts_on','w.expires_on','w.terms_snapshot','w.invoice_item_id','v.registration_number','j.job_number','c.id as customer_id','c.email','c.ccs_verified_email_hash','c.is_system_walkin');
            // Collect by customer/expiry/milestone; many battery modules produce a single email.
            $groups=[];$emailCache=[];
            foreach($query->orderBy('w.id')->cursor() as $row){
                $snapshot=json_decode($row->terms_snapshot,true);
                if(!is_array($snapshot)||($snapshot['provisional']??true)!==false||($snapshot['revoked']??false)||($snapshot['coverage_kind']??'')==='no_warranty'||(int)($snapshot['duration_months']??0)<=0||!in_array($snapshot['limit_basis']??'',['time_first','whichever_first'],true))continue;
                $stage=CcsWarrantyReminderDates::stage((string)$row->starts_on,(string)$row->expires_on,$today);if(!$stage)continue;
                // A void/draft invoice can never produce an expiry email.
                if($row->invoice_item_id&&!DB::table('invoice_items as i')->join('invoices as inv','inv.id','=','i.invoice_id')->where('i.id',$row->invoice_item_id)->whereIn('inv.status',['issued','partially_paid','paid'])->exists())continue;
                $key=$this->key($row,$stage);
                $saved=DB::table('ccs_system_settings')->where('key',$key)->value('value');
                if($saved!==null){$state=json_decode($saved,true)['state']??'review';$stats['already_handled']++;if($state!=='sent')$stats['review']++;continue;}
                $stats['due']++;
                if(!array_key_exists($row->customer_id,$emailCache))$emailCache[$row->customer_id]=CcsVerifiedEmail::address($row);
                $email=$emailCache[$row->customer_id];if(!$email){$stats['no_verified_email']++;continue;}
                $group=$row->customer_id.':'.$row->expires_on.':'.$stage;
                $groups[$group][]=['row'=>$row,'snapshot'=>$snapshot,'stage'=>$stage,'key'=>$key,'email'=>$email];
            }
            if(!$send)return $stats;
            foreach($groups as $entries){foreach(array_chunk($entries,50) as $batch){
                $reserved=[];
                // Recheck current customer email immediately before transmission.
                $customer=DB::table('customers')->where('id',$batch[0]['row']->customer_id)->whereNull('deleted_at')->first(['email','ccs_verified_email_hash','is_system_walkin']);
                $email=$customer?CcsVerifiedEmail::address($customer):null;
                if(!$email||$email!==$batch[0]['email']){$stats['no_verified_email']+=count($batch);continue;}
                if(app(CcsAdministration::class)->setting('warranty_expiry_reminders_enabled',false)!==true)break 2;
                foreach($batch as $entry){
                    // Do not send against a revoked card or changed expiry, even after collecting.
                    $fresh=DB::table('warranties as w')->join('warranty_rules as r','r.id','=','w.warranty_rule_id')->join('repair_jobs as j','j.id','=','w.repair_job_id')->join('vehicles as v','v.id','=','j.vehicle_id')->where('w.id',$entry['row']->id)->where('r.approved_by_owner',true)->where('r.active',true)->whereNull('j.deleted_at')->whereNull('v.deleted_at')->where('v.customer_id',$entry['row']->customer_id)->first(['w.expires_on','w.terms_snapshot','w.invoice_item_id']);
                    if(!$fresh||$fresh->expires_on!==$entry['row']->expires_on||$fresh->terms_snapshot!==$entry['row']->terms_snapshot)continue;
                    if($fresh->invoice_item_id&&!DB::table('invoice_items as i')->join('invoices as inv','inv.id','=','i.invoice_id')->where('i.id',$fresh->invoice_item_id)->whereIn('inv.status',['issued','partially_paid','paid'])->exists())continue;
                    // Reserve before sending, not after. On uncertain delivery do not auto-retry.
                    if(DB::table('ccs_system_settings')->insertOrIgnore(['key'=>$entry['key'],'value'=>json_encode(['state'=>'reserved','at'=>$stats['at']]),'created_at'=>now(),'updated_at'=>now()]))$reserved[]=$entry;
                }
                if(!$reserved)continue;
                $expiry=$reserved[0]['row']->expires_on;$stage=$reserved[0]['stage'];
                $subject='CCS Solutions - warranty expiry reminder ('.$expiry.')';
                $body="Your warranty date is approaching.\nExpiry date: {$expiry}\n\n";
                foreach($reserved as $entry){$r=$entry['row'];$s=$entry['snapshot'];$body.=sprintf('CCS-W%06d',$r->id).' | '.CcsWarrantyType::label($s,$r->invoice_item_id).' | '.$r->registration_number.' | '.$r->job_number."\n";}
                $body.="\nPlease sign in to your CCS Solutions customer account to review the agreed terms and contact the workshop if needed. This is a date reminder, not a decision on claim eligibility.\nhttps://ccssolutions.lk/contact.html\n";
                try{app(CcsGmailDelivery::class)->send($email,$subject,$body);foreach($reserved as $entry)$this->write($entry['key'],['state'=>'sent','at'=>$stats['at']]);$stats['sent']+=count($reserved);$stats['messages']++;}
                catch(\Throwable $error){foreach($reserved as $entry)$this->write($entry['key'],['state'=>'review','at'=>$stats['at'],'error_type'=>get_class($error)]);$stats['review']+=count($reserved);\Illuminate\Support\Facades\Log::warning('CCS warranty reminder delivery uncertain; manual review needed.',['type'=>get_class($error)]);}
            }}
            $this->write('warranty_expiry_reminders_last_run',$stats);
            return $stats;
        }finally{flock($runLock,LOCK_UN);fclose($runLock);flock($lock,LOCK_UN);fclose($lock);}
    }
}
