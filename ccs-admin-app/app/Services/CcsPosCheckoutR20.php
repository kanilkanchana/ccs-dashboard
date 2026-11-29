<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

final class CcsPosCheckoutR20
{
    /** Caller holds the invoice transaction. Complete exactly the job attached to this finalized invoice. */
    public function closeJob(int $jobId,int $invoiceId,int $userId):void
    {
        $job=DB::table('repair_jobs')->where('id',$jobId)->whereNull('deleted_at')->lockForUpdate()->first();
        // Existing historical counter-sale drafts can still be resolved, without changing any genuine job.
        if($job && ($job->is_system_walkin||$job->service_type===CcsRegisteredPos::SERVICE))return;
        $linked=DB::table('invoices')->where('id',$invoiceId)->where('repair_job_id',$jobId)->whereIn('status',['issued','partially_paid','paid'])->exists();
        if(!$job||!$linked||!CcsJobBillingGate::allowed($job->status))throw new \RuntimeException('The finalized invoice is not linked to an eligible workshop job.');
        $at=now();
        $count=DB::table('repair_jobs')->where('id',$jobId)->where('status',$job->status)->update(['status'=>'completed','completed_at'=>$job->completed_at??$at,'updated_at'=>$at]);
        if($count!==1)throw new \RuntimeException('Repair job changed during invoice finalization.');
        app(CcsAdministration::class)->audit($userId,'repair_job_status_updated','repair_job',$jobId,['from'=>$job->status,'to'=>'completed','invoice_id'=>$invoiceId,'source'=>'pos_finalized','previous_completed_at'=>$job->completed_at,'completed_at'=>$job->completed_at??$at]);
    }

    public function customer(int $id):?object
    {
        return DB::table('invoices as i')->join('repair_jobs as j','j.id','=','i.repair_job_id')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
            ->where('i.id',$id)->whereIn('i.status',['draft','issued','partially_paid','paid'])->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')
            ->where('j.is_system_walkin',false)->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)
            ->first(['c.id','c.email','c.ccs_verified_email_hash','c.is_system_walkin','c.customer_code','i.status as invoice_status']);
    }
    public function state(int $id):array
    {
        $customer=$this->customer($id);
        $verified=$customer&&CcsVerifiedEmail::address($customer)!==null;
        $email=$customer?CcsVerifiedEmail::normalize($customer->email):'';
        $unique=$customer&&filter_var($email,FILTER_VALIDATE_EMAIL)&&DB::table('customers')->whereNull('deleted_at')->whereRaw('LOWER(TRIM(email)) = ?',[$email])->count()===1;
        $record=json_decode(DB::table('ccs_system_settings')->where('key','ccs_auto_v1:email_send:'.hash('sha256','invoice:'.$id))->value('value')??'{}',true)?:[];
        $config=app(CcsNotificationAutomation::class)->config('email');
        return ['customer'=>$customer,'verified'=>$verified,'email'=>$email,'unique'=>(bool)$unique,'ready'=>app(CcsGmailDelivery::class)->ready(),'automatic'=>!empty($config['enabled'])&&in_array('ccs_invoice',$config['kinds']??[],true),'delivery'=>$record['state']??'none'];
    }
    public static function message(string $state):string
    {
        return match($state){
            'submitted'=>'Invoice submitted to Gmail. Check the customer inbox and spam folder.',
            'already_handled'=>'This invoice already has an email attempt. See delivery status below; no duplicate was sent.',
            'no_consent_or_contact'=>'Invoice saved, but not emailed. Verify the customer email once using the panel below.',
            'review','reserved'=>'Delivery is uncertain or in progress. Review Email history before retrying.',
            'unavailable'=>'Invoice saved. Gmail or PDF preparation is unavailable; check notification health.',
            'skipped'=>'Only a finalized registered-customer invoice can be emailed.',
            default=>'Email status is unknown. Check notification health.',
        };
    }
}
