<?php
namespace App\Http\Controllers;

use App\Services\{CcsAdministration,CcsHumanRules,CcsInvoiceCorrection,CcsInvoiceCorrectionMath};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Staff may propose a correction. Only a currently authenticated owner can apply it. */
final class CcsInvoiceCorrectionController extends Controller
{
    private function staff(Request $r): object {
        $user=$r->user('web');abort_unless(app(CcsAdministration::class)->loginAllowed($user),403);return $user;
    }
    private function owner(Request $r): object {
        $user=$this->staff($r);abort_unless(app(CcsAdministration::class)->owner($user),403,'Only the owner may approve invoice corrections.');return $user;
    }
    public function index(Request $r) {
        $user=$this->staff($r);$owner=app(CcsAdministration::class)->owner($user);
        $data=$r->validate(['invoice_id'=>'nullable|integer|min:1','invoice_number'=>'nullable|string|max:40','request_id'=>'nullable|integer|min:1']);
        $invoiceId=(int)($data['invoice_id']??0);
        if(!empty($data['invoice_number'])){
            $invoice=DB::table('invoices')->where('invoice_number',trim($data['invoice_number']))->first();
            if(!$invoice)throw ValidationException::withMessages(['invoice_number'=>'Invoice number not found.']);
            return redirect()->route('ccs.pos.rules.corrections',['invoice_id'=>$invoice->id]);
        }
        $invoice=null;$items=[];$payments=[];$stateHash=null;$parts=collect();$units=collect();$paid=0;$customer=null;
        if($invoiceId){
            [$invoice,$items,$payments]=DB::transaction(fn()=>app(CcsInvoiceCorrection::class)->currentState($invoiceId),3);
            $stateHash=CcsInvoiceCorrection::stateHash($invoice,$items,$payments);
            foreach($payments as $p)$paid+=CcsInvoiceCorrectionMath::cents($p['amount_lkr']);
            $customer=DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')->where('j.id',$invoice->repair_job_id)->first(['c.name','v.registration_number','j.job_number']);
            if(in_array($invoice->status,CcsInvoiceCorrection::FINAL,true)){
                $parts=DB::table('inventory_items')->where('active',true)->where('is_battery_module',false)->where('quantity_on_hand','>',0)->whereNotNull('selling_price_lkr')->orderBy('name')->get(['id','name','sku','selling_price_lkr','quantity_on_hand','has_serial']);
                $units=DB::table('stock_units as u')->join('inventory_items as p','p.id','=','u.inventory_item_id')->where('p.active',true)->where('p.is_battery_module',false)->where('p.quantity_on_hand','>',0)->whereNotNull('p.selling_price_lkr')->where('u.status','available')->whereNull('u.invoice_id')->orderBy('u.serial_number')->get(['u.id','u.inventory_item_id','u.serial_number']);
            }
        }
        $query=DB::table('ccs_rule_approvals as a')->leftJoin('users as u','u.id','=','a.requested_by')->leftJoin('users as o','o.id','=','a.decided_by')->where('a.kind',CcsInvoiceCorrection::KIND)->select('a.*','u.name as requester_name','o.name as owner_name');
        if($invoiceId)$query->where('a.details','like','{"invoice_id":'.$invoiceId.',%');
        if(!$owner)$query->where(fn($q)=>$q->where('a.requested_by',$user->id)->orWhere('a.status','used'));
        if(!empty($data['request_id']))$query->where('a.id',$data['request_id']);
        $requests=$query->orderByRaw("CASE WHEN a.status = 'pending' THEN 0 ELSE 1 END")->orderByDesc('a.id')->paginate(15)->withQueryString();
        return view('ccs.invoice-corrections',compact('invoice','items','stateHash','paid','parts','units','customer','requests','owner'));
    }
    public function propose(Request $r,int $id) {
        $user=$this->staff($r);
        $d=$r->validate(['line_id'=>'required|integer|min:1','type'=>'required|in:price,replace','unit_price'=>'required_if:type,price|nullable|numeric|min:0|max:9999999999.99|decimal:0,2','part_id'=>'required_if:type,replace|nullable|integer|min:1','unit_id'=>'nullable|integer|min:1','stock_verified'=>'required_if:type,replace|nullable|accepted','reason'=>'required|string|min:5|max:1000','confirmation'=>'required|accepted','state_hash'=>'required|size:64|regex:/^[a-f0-9]{64}$/D']);
        $intent=['line_id'=>(int)$d['line_id'],'type'=>$d['type'],'reason'=>trim($d['reason'])];
        if(mb_strlen($intent['reason'])<5)throw ValidationException::withMessages(['reason'=>'Enter a meaningful correction reason.']);
        if($d['type']==='price'){try{$intent['unit_price']=CcsInvoiceCorrectionMath::decimal(CcsInvoiceCorrectionMath::cents($d['unit_price']));}catch(\InvalidArgumentException $e){throw ValidationException::withMessages(['unit_price'=>$e->getMessage()]);}}
        else{$intent['part_id']=(int)$d['part_id'];$intent['unit_id']=isset($d['unit_id'])?(int)$d['unit_id']:null;$intent['stock_verified']=$r->boolean('stock_verified');}
        $requestId=DB::transaction(function()use($r,$user,$id,$d,$intent){
            app(CcsHumanRules::class)->lock();$service=app(CcsInvoiceCorrection::class);$plan=$service->plan($id,$intent);
            if(!hash_equals($plan['state_hash'],$d['state_hash']))throw ValidationException::withMessages(['correction'=>'The invoice changed. Reload it and review before requesting a correction.']);
            $fingerprint=CcsInvoiceCorrection::fingerprint($plan);
            $open=CcsInvoiceCorrection::journal($id)->whereIn('status',['pending','approved'])->lockForUpdate()->first();
            if($open){if((int)$open->requested_by===(int)$user->id&&hash_equals($open->fingerprint,$fingerprint))return (int)$open->id;throw ValidationException::withMessages(['correction'=>'This invoice already has an open correction request. The owner must decide it first.']);}
            $encoded=CcsInvoiceCorrection::encode($plan);if(strlen($encoded)>28000)throw ValidationException::withMessages(['correction'=>'Invoice history is too large for this correction journal. Manual reconciliation required.']);
            $key=DB::table('ccs_rule_approvals')->insertGetId(['kind'=>CcsInvoiceCorrection::KIND,'requested_by'=>$user->id,'fingerprint'=>$fingerprint,'details'=>$encoded,'status'=>'pending','created_at'=>now(),'updated_at'=>now()]);
            app(CcsAdministration::class)->audit($user->id,'invoice_correction_requested','invoice',$id,['correction_id'=>$key,'type'=>$intent['type'],'reason'=>$intent['reason'],'difference_cents'=>$plan['amounts']['difference']]);
            return (int)$key;
        },3);
        return redirect()->route('ccs.pos.rules.corrections',['invoice_id'=>$id,'request_id'=>$requestId])->with('success','Correction request saved. No invoice, payment, stock or warranty has changed. Owner approval is required.');
    }
    public function decide(Request $r,int $id) {
        // This check is independent of editable Cashier Rules policy, and cannot be bypassed by POST fields.
        $owner=$this->owner($r);
        $d=$r->validate(['decision'=>'required|in:apply,reject','decision_reason'=>'required|string|min:5|max:1000','current_password'=>'required|current_password:web','confirmation'=>'required|accepted','stock_confirmed'=>'nullable|accepted','refund_confirmed'=>'nullable|accepted','refund_amount'=>'nullable|numeric|min:0|max:9999999999.99|decimal:0,2','refund_method'=>'nullable|in:cash,bank_transfer,card,other','refund_reference'=>'nullable|string|max:60']);
        $result=DB::transaction(function()use($r,$id,$d,$owner){
            app(CcsHumanRules::class)->lock();
            $fresh=DB::table('users')->where('id',$owner->id)->lockForUpdate()->first();
            abort_unless($fresh&&app(CcsAdministration::class)->owner($fresh)&&\Illuminate\Support\Facades\Hash::check($r->input('current_password'),$fresh->password),403,'Owner credentials changed. Sign in again.');
            $row=DB::table('ccs_rule_approvals')->where('id',$id)->where('kind',CcsInvoiceCorrection::KIND)->lockForUpdate()->first();abort_unless($row,404);
            $plan=json_decode($row->details,true,512,JSON_THROW_ON_ERROR);$invoiceId=(int)$plan['invoice_id'];
            if($row->status==='used')return [$invoiceId,'This correction was already applied. No duplicate changes were made.'];
            if($row->status==='rejected')return [$invoiceId,'This correction was already rejected.'];
            abort_unless(in_array($row->status,['pending','approved'],true),409);
            if($d['decision']==='reject'){
                DB::table('ccs_rule_approvals')->where('id',$id)->update(['status'=>'rejected','decided_by'=>$owner->id,'decision_reason'=>trim($d['decision_reason']),'updated_at'=>now()]);
                app(CcsAdministration::class)->audit($owner->id,'invoice_correction_rejected','invoice',$invoiceId,['correction_id'=>$id,'reason'=>$d['decision_reason']]);
                return [$invoiceId,'Request rejected. Original invoice is unchanged.'];
            }
            if(!hash_equals($row->fingerprint,CcsInvoiceCorrection::fingerprint($plan)))throw ValidationException::withMessages(['correction'=>'The saved approval snapshot is invalid. Reject and recreate the request.']);
            $service=app(CcsInvoiceCorrection::class);$current=$service->plan($invoiceId,$plan['intent']);
            if(!hash_equals($row->fingerprint,CcsInvoiceCorrection::fingerprint($current)))throw ValidationException::withMessages(['correction'=>'Invoice, payment, stock or warranty changed after this request. Reject it and request a fresh correction.']);
            if($plan['intent']['type']==='replace'&&!$r->boolean('stock_confirmed'))throw ValidationException::withMessages(['stock_confirmed'=>'Owner must verify the actual stock and replacement serial before applying.']);
            $money=$current['amounts'];$settlement=['method'=>null,'reference'=>null];
            if($money['refund']>0){
                if(!$r->boolean('refund_confirmed')||!isset($d['refund_amount'])||CcsInvoiceCorrectionMath::cents($d['refund_amount'])!==$money['refund']||empty($d['refund_method']))throw ValidationException::withMessages(['refund_amount'=>'Record the exact actual refund amount and method, and confirm the money was returned. No money is transferred automatically.']);
                $settlement=['method'=>$d['refund_method'],'reference'=>$d['refund_reference']??null];
            }
            $plan['result']=$service->apply($current,$id,(int)$owner->id,$settlement);
            $plan['settlement']=$settlement;$plan['applied_at']=now()->toIso8601String();
            $encoded=CcsInvoiceCorrection::encode($plan);if(strlen($encoded)>60000)throw ValidationException::withMessages(['correction'=>'The complete revision journal exceeds its safe size. No system changes committed; reconcile any external refund.']);
            $n=DB::table('ccs_rule_approvals')->where('id',$id)->whereIn('status',['pending','approved'])->update(['status'=>'used','details'=>$encoded,'decided_by'=>$owner->id,'decision_reason'=>trim($d['decision_reason']),'consumed_at'=>now(),'updated_at'=>now()]);
            if($n!==1)throw ValidationException::withMessages(['correction'=>'Correction is no longer pending.']);
            app(CcsAdministration::class)->audit($owner->id,'invoice_correction_applied','invoice',$invoiceId,['correction_id'=>$id,'requested_by'=>$row->requested_by,'reason'=>$plan['intent']['reason'],'owner_reason'=>$d['decision_reason'],'before_total'=>$plan['before']['invoice']['total_lkr'],'after_total'=>CcsInvoiceCorrectionMath::decimal($money['total']),'refund_lkr'=>CcsInvoiceCorrectionMath::decimal($money['refund']),'line_id'=>$plan['intent']['line_id']]);
            return [$invoiceId,'Owner-approved correction applied. Original values and payment history are retained in the correction journal.'];
        },3);
        return redirect()->route('ccs.pos.rules.corrections',['invoice_id'=>$result[0],'request_id'=>$id])->with('success',$result[1]);
    }
}
