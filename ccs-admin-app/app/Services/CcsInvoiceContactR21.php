<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/** Staff-recorded billing consent is deliberately separate from identity/OTP verification. */
final class CcsInvoiceContactR21
{
    private static function emailKey(int $id):string { return 'ccs_r21:invoice_email_consent:'.$id; }
    public function customer(int $id):?object
    {
        return DB::table('invoices as i')->join('repair_jobs as j','j.id','=','i.repair_job_id')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
            ->where('i.id',$id)->whereIn('i.status',['draft','issued','partially_paid','paid'])->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')
            ->where('j.is_system_walkin',false)->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)
            ->first(['c.id','c.email','c.whatsapp','c.ccs_verified_email_hash','c.is_system_walkin','c.customer_code','i.status as invoice_status','i.invoice_number']);
    }
    public static function uniqueEmail(object $customer):?string
    {
        $email=CcsVerifiedEmail::normalize($customer->email??'');
        if(!empty($customer->is_system_walkin)||!filter_var($email,FILTER_VALIDATE_EMAIL))return null;
        $ids=DB::table('customers')->whereNull('deleted_at')->whereRaw('LOWER(TRIM(email)) = ?',[$email])->pluck('id');
        $id=(int)($customer->customer_id??$customer->id??0);
        return $ids->count()===1&&(int)$ids->first()===$id?$email:null;
    }
    public static function address(object $customer):?string
    {
        $email=self::uniqueEmail($customer);if(!$email)return null;
        $id=(int)($customer->customer_id??$customer->id??0);
        $consent=CcsNotificationAutomation::setting(self::emailKey($id),null);
        if(is_array($consent)&&array_key_exists('enabled',$consent)){
            if($consent['enabled']!==true)return null;
            if(hash_equals((string)($consent['email_hash']??''),CcsVerifiedEmail::fingerprint($email)))return $email;
        }
        return CcsVerifiedEmail::address($customer);
    }
    public function approve(int $invoiceId,string $channel,string $displayed,int $staff):void
    {
        $c=$this->customer($invoiceId);if(!$c)throw new RuntimeException('Registered customer required.');
        if($channel==='email'){
            $email=self::uniqueEmail($c);
            if(!$email||$email!==CcsVerifiedEmail::normalize($displayed))throw new RuntimeException('Saved email changed, is invalid or is shared. Refresh the invoice and check the customer record.');
            CcsNotificationAutomation::save(self::emailKey((int)$c->id),['enabled'=>true,'email_hash'=>CcsVerifiedEmail::fingerprint($email),'actor'=>$staff,'at'=>now()->toIso8601String(),'scope'=>'invoice_only']);
        }elseif($channel==='whatsapp'){
            app(CcsNotificationAutomation::class)->setConsent($c->customer_code,true,$staff,$displayed);
        }else throw new RuntimeException('Invalid channel.');
        app(CcsAdministration::class)->audit($staff,'invoice_contact_consent_recorded','customer',$c->id,['channel'=>$channel,'invoice_id'=>$invoiceId]);
    }
    public function revoke(int $invoiceId,string $channel,int $staff):void
    {
        $c=$this->customer($invoiceId);if(!$c)throw new RuntimeException('Registered customer required.');
        if($channel==='email')CcsNotificationAutomation::save(self::emailKey((int)$c->id),['enabled'=>false,'actor'=>$staff,'at'=>now()->toIso8601String(),'scope'=>'invoice_only']);
        elseif($channel==='whatsapp')app(CcsNotificationAutomation::class)->setConsent($c->customer_code,false,$staff);
        else throw new RuntimeException('Invalid channel.');
        app(CcsAdministration::class)->audit($staff,'invoice_contact_consent_revoked','customer',$c->id,['channel'=>$channel,'invoice_id'=>$invoiceId]);
    }
    public function state(int $id):array
    {
        $c=$this->customer($id);$auto=app(CcsNotificationAutomation::class);
        $email=$c?self::uniqueEmail($c):null;$wa=null;
        if($c){try{$wa=CcsYCloud::phone((string)$c->whatsapp);}catch(RuntimeException $e){}}
        $last=CcsNotificationAutomation::setting('ccs_auto_v1:last_run',[]);
        $out=['customer'=>$c,'final'=>$c&&in_array($c->invoice_status,['issued','partially_paid','paid'],true),'channels'=>[]];
        foreach(['email','whatsapp'] as $ch){
            $cfg=$auto->config($ch);$on=!empty($cfg['enabled'])&&in_array('ccs_invoice',$cfg['kinds']??[],true);
            if($ch==='whatsapp'&&$out['final'])$on=$on&&CcsNotificationAutomation::r88InvoiceAutoEnabled($id);
            $prefix=$ch==='email'?'ccs_auto_v1:email_send:':'ycloud_send_v1:';
            $r=CcsNotificationAutomation::setting($prefix.hash('sha256','invoice:'.$id),[])?:[];
            $contact=$ch==='email'?$email:$wa;
            $allowed=$c&&($ch==='email'?self::address($c)!==null:$auto->consentValid($c));
            $provider=strtoupper((string)($r['provider_status']??''));$state=$r['state']??'none';
            $failed=!empty($r['error_code'])||in_array($provider,['FAILED','UNDELIVERABLE','REJECTED','CANCELED','CANCELLED','FILTERED','ERROR'],true);
            $pendingTemplate=false;foreach($last['whatsapp']['deferred']??[] as $d)if(str_starts_with((string)$d,'ccs_invoice '))$pendingTemplate=true;
            $label=match(true){$failed=>'Failed', $state==='review'=>'Needs review', $state==='reserved'=>'Processing / review', $state==='submitted'&&$ch==='email'=>'Email submitted successfully', $state==='submitted'&&in_array($provider,['DELIVERED','READ'],true)=>'WhatsApp delivered', $state==='submitted'&&$provider==='SENT'=>'WhatsApp sent successfully', $state==='submitted'=>'WhatsApp accepted / queued', !$c=>'Not available', !$contact=>'Check saved contact', !$allowed=>'Confirm customer consent', $ch==='whatsapp'&&$pendingTemplate=>'Awaiting template approval', !$out['final']=>'Ready after finalization', $on=>'Not sent / pending', default=>'Not sent'};
            $out['channels'][$ch]=['contact'=>$contact,'allowed'=>$allowed,'automatic'=>$on,'state'=>$state,'provider'=>$provider,'label'=>$label,'record'=>$r,'good'=>$state==='submitted'&&!$failed&&($ch==='email'||in_array($provider,['SENT','DELIVERED','READ'],true)),'pending_template'=>$pendingTemplate,'ready'=>$ch==='email'?app(CcsGmailDelivery::class)->ready():is_readable(storage_path('app/private/ycloud/api.key'))];
        }
        return $out;
    }
    public static function message(string $state,string $channel):string
    {
        return match($state){
            'submitted'=>$channel==='email'?'Gmail accepted the invoice. Check inbox and spam.':'YCloud accepted the invoice. Delivery is not yet confirmed.',
            'already_handled'=>'This invoice already has a delivery attempt. No duplicate sent.',
            'no_consent_or_contact'=>'Check the saved contact and confirm customer consent first.',
            'template_pending'=>'WhatsApp invoice template is not approved or does not match. No message sent.',
            'wallet_unavailable'=>'YCloud wallet balance is unavailable or insufficient.',
            'limit'=>'Daily WhatsApp limit reached.',
            'review','reserved'=>'Delivery failed or is uncertain. Review provider history before retrying.',
            'completion_pending'=>'Invoice is waiting for the configured WhatsApp delay and any required confirmed Completed message. If automatic invoice delivery is OFF, use Manual Send again when ready.',
            'unavailable','deferred'=>'Provider or invoice preparation unavailable. Review settings and try again.',
            'skipped'=>'Only a finalized registered-customer invoice can be sent.',
            default=>'Delivery status needs review.',
        };
    }
}
