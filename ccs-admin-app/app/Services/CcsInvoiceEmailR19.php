<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/** A finalized invoice has at most one automatic/manual print email attempt. */
final class CcsInvoiceEmailR19 {
 public function send(int $id,string $source):string {
  $invoice=DB::table('invoices as i')->join('repair_jobs as j','j.id','=','i.repair_job_id')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
   ->where('i.id',$id)->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->where('j.is_system_walkin',false)->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)->whereIn('i.status',['issued','partially_paid','paid'])
   ->first(['i.*','j.job_number','v.registration_number','v.make','v.model','c.id as customer_id','c.name as customer_name','c.customer_code','c.phone','c.email','c.ccs_verified_email_hash','c.is_system_walkin']);
  if(!$invoice)return 'skipped';
  $to=CcsInvoiceContactR21::address($invoice);if(!$to)return 'no_consent_or_contact';
  $key='ccs_auto_v1:email_send:'.hash('sha256','invoice:'.$id);
  if(DB::table('ccs_system_settings')->where('key',$key)->exists())return 'already_handled';
  $gmail=app(CcsGmailDelivery::class);if(!$gmail->ready())return 'unavailable';
  // Prepare attachment before reserving; local errors cannot represent a submitted message.
  try {
   $payments=DB::table('payments')->where('invoice_id',$id)->orderBy('paid_at')->orderBy('id')->get()->map(fn($p)=>(array)$p)->all();
   $paid=round(array_sum(array_column($payments,'amount_lkr')),2);
   $snapshot=['invoice'=>(array)$invoice,'customer'=>['name'=>$invoice->customer_name,'code'=>$invoice->customer_code],'paid'=>$paid,'due'=>max(0,round((float)$invoice->total_lkr-$paid,2)),'payments'=>$payments,'items'=>DB::table('invoice_items')->where('invoice_id',$id)->orderBy('id')->get()->map(fn($i)=>(array)$i)->all()];
   $snapshot['invoice']['print_locale']=$invoice->print_locale?:'en';
   $hasPdf=is_file(base_path('ccs-care-pdf/vendor/autoload.php'));
   $filename=preg_replace('/[^A-Za-z0-9_-]/','-',$invoice->invoice_number).($hasPdf?'.pdf':'.html');
   $attachment=$hasPdf?app(CcsCarePdf::class)->bytes($snapshot):view('ccs.care-invoice-pdf',['s'=>$snapshot])->render();
   $details=app(\App\Http\Controllers\CcsAdminController::class)->invoice($id)->getData();
   $html=view('ccs.care-invoice-pdf',['s'=>$snapshot,'forEmail'=>true,'warranties'=>$details['invoiceWarranties']])->render();
   $summary="Your CCS Solutions invoice is attached.\nTotal: LKR ".number_format((float)$invoice->total_lkr,2)."\nPaid: LKR ".number_format($paid,2)."\nBalance due: LKR ".number_format($snapshot['due'],2);
  }catch(\Throwable $e){Log::warning('CCS invoice attachment preparation failed.',['invoice_id'=>$id,'type'=>get_class($e)]);return 'unavailable';}
  // Recheck the verified recipient and final status immediately before reserving.
  $fresh=DB::table('customers')->where('id',$invoice->customer_id)->whereNull('deleted_at')->first(['id','email','ccs_verified_email_hash','is_system_walkin']);
  if(!$fresh||CcsInvoiceContactR21::address($fresh)!==$to)return 'no_consent_or_contact';
  if(!DB::table('invoices')->where('id',$id)->whereIn('status',['issued','partially_paid','paid'])->exists())return 'skipped';
  $record=['kind'=>'ccs_invoice','reference'=>$invoice->invoice_number,'customer_id'=>(int)$invoice->customer_id,'source'=>$source,'channel'=>'email','state'=>'reserved','attachment'=>$hasPdf?'pdf':'html'];
  if(!DB::table('ccs_system_settings')->insertOrIgnore(['key'=>$key,'value'=>json_encode($record,JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]))return 'already_handled';
  try{$record['message_id']=$gmail->send($to,'CCS Solutions invoice '.$invoice->invoice_number,$summary,$attachment,$filename,$hasPdf?'application/pdf':'text/html',$html);$record['state']='submitted';$record['provider_status']='GMAIL_ACCEPTED';}
  catch(\Throwable $e){$record['state']='review';$record['provider_status']='REVIEW';$record['error_type']=get_class($e);Log::warning('CCS invoice email uncertain.',['invoice_id'=>$id,'type'=>get_class($e)]);}
  DB::table('ccs_system_settings')->where('key',$key)->update(['value'=>json_encode($record,JSON_THROW_ON_ERROR),'updated_at'=>now()]);
  return $record['state'];
 }
}
