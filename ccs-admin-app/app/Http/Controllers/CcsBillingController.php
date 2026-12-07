<?php
namespace App\Http\Controllers;
use App\Services\CcsPaymentService;
use App\Services\CcsStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class CcsBillingController extends Controller
{
    public function issue(Request $request,int $id){
        $data=$request->validate(['reference'=>['nullable','string','max:100'],'confirmation'=>['required','accepted'],'amount_received'=>['nullable','numeric','min:0','decimal:0,2','max:9999999999.99'],'method'=>['required','in:cash,bank_transfer,card,other'],'request_token'=>['required','uuid']]);
        $request->validate(['r88_whatsapp_auto'=>'sometimes|required|boolean']);
        $result=DB::transaction(function()use($id,$request,$data){
            $invoice=DB::table('invoices')->where('id',$id)->lockForUpdate()->first();abort_unless($invoice,404);
            $billing = app(CcsPaymentService::class);
            $given = \App\Services\CcsInvoiceCorrectionMath::cents($data['amount_received'] ?? 0);
            $fingerprint = hash('sha256', json_encode([$given, $data['method'], $data['reference'] ?? null], JSON_THROW_ON_ERROR));
            if ($invoice->status !== 'draft') {
                if ($invoice->finalization_request_token === $data['request_token']) {
                    if (!hash_equals((string)$invoice->finalization_fingerprint, $fingerprint)) {
                        throw ValidationException::withMessages(['confirmation' => 'Finalization details differ from the original request.']);
                    }
                    return $billing->replay($id, $given, $data['method'], $data['reference'] ?? null, $data['request_token'])
                        ?? ['duplicate' => true, 'change_cents' => 0];
                }
                if (!$invoice->finalization_request_token && $prior = $billing->replay($id, $given, $data['method'], $data['reference'] ?? null, $data['request_token'])) {
                    return $prior;
                }
                throw ValidationException::withMessages(['confirmation'=>'Invoice already finalized. Use Record Payment for another payment.']);
            }
            if (DB::table('invoices')->where('finalization_request_token', $data['request_token'])->exists()
                || DB::table('payments')->where('request_token', $data['request_token'])->exists()) {
                throw ValidationException::withMessages(['confirmation' => 'This payment token is already in use. Reload the invoice.']);
            }
            app(\App\Services\CcsJobBillingGate::class)->check((int)$invoice->repair_job_id);
            app(\App\Services\CcsPartRequirements::class)->check((int)$invoice->repair_job_id,DB::table('invoice_items')->where('invoice_id',$id)->get());
            $total=(int)round((float)$invoice->total_lkr*100);if($total<0)throw ValidationException::withMessages(['confirmation'=>'Invalid invoice total.']);
            // CCS_WALKIN_R1_FINALIZE: named credit counter sales are allowed; anonymous debt is not.
            $counterJob=DB::table('repair_jobs')->where('id',$invoice->repair_job_id)->first(['is_system_walkin','approved_work']);
            $walkIn=(bool)($counterJob->is_system_walkin??false);
            if(!$walkIn && ($given<$total || $invoice->is_credit_sale)){
                $customer=DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')->where('j.id',$invoice->repair_job_id)->whereNull('c.deleted_at')->first(['c.email','c.address']);
                if(!$customer)throw ValidationException::withMessages(['confirmation'=>'The registered customer is unavailable.']);
                \Illuminate\Support\Facades\Validator::make(['credit_email'=>$customer->email,'credit_address'=>$customer->address],['credit_email'=>\App\Services\CcsFeaturesR87::emailRule(),'credit_address'=>'required|string|max:500'],['credit_email.required'=>'Add a valid email in the customer profile before finalizing this credit invoice.','credit_address.required'=>'Add an address in the customer profile before finalizing this credit invoice.'])->validate();
            }
            if($walkIn){
                \App\Services\CcsWalkInSale::assertPreparedLines(DB::table('invoice_items')->where('invoice_id',$id)->get());
                if(\App\Services\CcsWalkInSale::creditNeeded($given,$total,(bool)$invoice->is_credit_sale)&&!\App\Services\CcsWalkInSale::creditReady($counterJob->approved_work??null))
                    throw ValidationException::withMessages(['amount_received'=>'This anonymous walk-in draft must be paid in full. For credit or partial payment, cancel the draft and recreate it with confirmed customer details in POS.']);
            }
            foreach(['email','whatsapp'] as $channel){
                if(!$request->boolean('r21_'.$channel.'_consent'))continue;
                try{app(\App\Services\CcsInvoiceContactR21::class)->approve($id,$channel,(string)$request->input('r21_'.$channel.'_contact',''),(int)$request->user()->id);}
                catch(\Throwable $e){$request->session()->flash('r21_'.$channel,'Contact consent could not be saved. Check the contact and use the invoice Send button.');}
            }
            DB::table('invoices')->where('id',$id)->update(['status'=>$total===0?'paid':'issued','finalization_request_token'=>$data['request_token'],'finalization_fingerprint'=>$fingerprint,'issued_at'=>now(),'is_credit_sale'=>(bool)$invoice->is_credit_sale||(int)round((float)($data['amount_received']??0)*100)<$total,'updated_at'=>now()]);
            app(CcsStockService::class)->finalize($id, (int)$request->user()->id);
            app(\App\Services\CcsStockWarrantyService::class)->issueInvoice($id,$request->user()->id);
            DB::table('audit_logs')->insert(['user_id'=>$request->user()->id,'action'=>'invoice_issued','entity_type'=>'invoice','entity_id'=>$id,'metadata'=>json_encode(['invoice_number'=>$invoice->invoice_number,'r88_whatsapp_auto'=>$request->boolean('r88_whatsapp_auto',true)],JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]);
            $payment=['duplicate'=>false,'change_cents'=>0];
            if((float)($data['amount_received']??0)>0)$payment=app(CcsPaymentService::class)->record(DB::table('invoices')->where('id',$id)->first(),(float)$data['amount_received'],$data['method'],$data['reference']??null,$data['request_token'],$request->user()->id);
            if(!$payment['duplicate'])app(\App\Services\CcsPosCheckoutR20::class)->closeJob((int)$invoice->repair_job_id,$id,(int)$request->user()->id);
            return $payment;
        },3);
        // R85: the committed invoice, payment and completed-job audit events are
        // the durable notification queue. The scheduled automation sends after a
        // short delay. Never call Gmail/YCloud or wait for delivery in checkout.
        $request->session()->forget('ccs_pos_payment.'.$id);
        // CCS_AUTO_PRINT_AFTER_FINALIZE_R1
        if (!$result['duplicate']) {
            return redirect()
                ->route('ccs.invoices.print', $id)
                ->with('ccs_auto_print_invoice_id', $id)
                ->with('success', 'Invoice finalized successfully.')
                ->with(
                    'payment_change_lkr',
                    $result['change_cents']/100
                );
        }

        return redirect()->route('ccs.invoices.show',$id)->with('success',$result['duplicate']?'Payment already recorded.':'Invoice finalized. Payments and remaining balance are shown below. Enabled notifications will be processed separately.')->with('payment_change_lkr',$result['change_cents']/100);
    }
    public function completeSerials(Request $request,int $id){
        $data=$request->validate(['serials'=>['required','array','max:20'],'serials.*'=>['nullable','string','max:100']]);
        DB::transaction(function()use($request,$id,$data){
            $invoice=DB::table('invoices')->where('id',$id)->lockForUpdate()->first();abort_unless($invoice,404);abort_unless($invoice->status==='draft',409,'Only draft serials can be completed.');
            $lines=DB::table('invoice_items')->where('invoice_id',$id)->get();$seen=[];
            foreach($lines as $line){
                $serial=trim((string)$line->serial_number);
                if(!$line->stock_managed && ($line->requires_serial||$line->is_battery_module)){
                    $serial=trim((string)($data['serials'][$line->id]??$serial));
                    if($serial==='')throw ValidationException::withMessages(['serials'=>'Enter the actual serial for '.$line->description.'.']);
                    if((float)$line->quantity!==1.0)throw ValidationException::withMessages(['serials'=>'Cancel and recreate the draft with one row per serialized unit.']);
                    DB::table('invoice_items')->where('id',$line->id)->update(['serial_number'=>$serial,'updated_at'=>now()]);
                }
                if($serial!==''){$key=mb_strtoupper($serial);if(isset($seen[$key]))throw ValidationException::withMessages(['serials'=>'A serial cannot appear twice in an invoice.']);$seen[$key]=true;}
            }
            DB::table('audit_logs')->insert(['user_id'=>$request->user()->id,'action'=>'draft_serials_completed','entity_type'=>'invoice','entity_id'=>$id,'metadata'=>null,'created_at'=>now(),'updated_at'=>now()]);
        });return back()->with('success','Draft serials saved. Complete module voltage in the Battery Job Card before finalization.');
    }
    public function payment(Request $request,int $id){
        $data=$request->validate(['amount_lkr'=>['required','numeric','gt:0','decimal:0,2','max:9999999999.99'],'method'=>['required','in:cash,bank_transfer,card,other'],'reference'=>['nullable','string','max:100'],'request_token'=>['required','uuid']]);
        $result=DB::transaction(function()use($id,$request,$data){$invoice=DB::table('invoices')->where('id',$id)->lockForUpdate()->first();abort_unless($invoice,404);return app(CcsPaymentService::class)->record($invoice,(float)$data['amount_lkr'],$data['method'],$data['reference']??null,$data['request_token'],$request->user()->id,false);},3);
        return redirect()->route('ccs.invoices.show',$id)->with('success',$result['duplicate']?'Payment already recorded.':'Payment recorded.')->with('payment_change_lkr',$result['change_cents']/100);
    }
}
