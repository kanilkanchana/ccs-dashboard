<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class CcsPaymentOverviewController extends Controller
{
 public function index(Request $request){
  $data=$request->validate(['q'=>['nullable','string','max:150'],'status'=>['nullable','in:draft,issued,partially_paid,paid'],'page'=>['nullable','integer','min:1','max:100000'],'customer_id'=>['nullable','integer','min:1']]);
  $q=trim((string)($data['q']??''));$status=$data['status']??'';$linkedCustomerId=(int)($data['customer_id']??0);
  $invoices=DB::table('invoices as i')->join('repair_jobs as j','j.id','=','i.repair_job_id')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
   ->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->where('i.status','!=','void')
   // CCS_COUNTER_REGISTERED_R2_FILTER: exact ID includes ordinary and counter invoices.
   ->when($linkedCustomerId>0,fn($query)=>$query->where(fn($x)=>$x->where('c.id',$linkedCustomerId)->orWhereRaw('('.\App\Services\CcsWalkInSale::registeredCustomerSql().') = ?',[$linkedCustomerId])))
   ->when($status!=='',fn($query)=>$query->where('i.status',$status))
   ->when($q!=='',function($query)use($q){
    $like='%'.strtr($q,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
    $query->where(function($x)use($q,$like){
     $x->whereRaw("c.name LIKE ? ESCAPE '!'",[$like]);
     // CCS_WALKIN_R1_SEARCH: counter-sale identity belongs to its invoice, not the shared account.
     $x->orWhere(fn($w)=>$w->where('j.is_system_walkin',true)->whereRaw("j.approved_work LIKE ? ESCAPE '!'",[$like]));
     foreach(['c.customer_code','c.nic','c.phone','c.address','j.job_number','i.invoice_number','v.registration_number'] as $field){
      $x->orWhereRaw("$field LIKE ? ESCAPE '!'",[$like]);
     }
     if(preg_match('/^\+?[0-9 ()-]+$/D',$q)){
      $digits=preg_replace('/\D/','',$q);
      if(strlen($digits)>=3){
       $forms=[$digits];
       if(str_starts_with($digits,'0094'))$forms[]=substr($digits,2);
       elseif(str_starts_with($digits,'0'))$forms[]='94'.substr($digits,1);
       if(str_starts_with($digits,'94')&&strlen($digits)>2)$forms[]='0'.substr($digits,2);
       $phone="REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(c.phone,' ',''),'-',''),'(',''),')',''),'+','')";
       foreach(array_unique($forms) as $number){
        $x->orWhereRaw("$phone LIKE ?",['%'.$number.'%']);
        $x->orWhere(fn($w)=>$w->where('j.is_system_walkin',true)->where('j.approved_work','like','%'.$number.'%'));
       }
      }
     }
    });
   })
   ->select('i.id','i.invoice_number','i.repair_job_id','i.status','i.total_lkr','i.created_at','i.issued_at','j.job_number','c.name as customer_name','c.customer_code','c.nic','c.phone','c.address as customer_location','v.registration_number','j.is_system_walkin','j.approved_work as walkin_details')
   ->orderByDesc('i.id')->paginate(20)->withQueryString();
  $receipts=DB::table('payments')->whereIn('invoice_id',$invoices->pluck('id'))->get(['invoice_id','amount_lkr'])->groupBy('invoice_id');
  foreach($invoices as $invoice){\App\Services\CcsWalkInSale::applyDisplay($invoice);$cents=$receipts->get($invoice->id,collect())->sum(fn($p)=>(int)round((float)$p->amount_lkr*100));$invoice->paid_lkr=$cents/100;$invoice->due_lkr=max(0,(int)round((float)$invoice->total_lkr*100)-$cents)/100;$invoice->display_status=$invoice->status==='draft'?'draft':($invoice->due_lkr<=0?'paid':($cents>0?'partially_paid':'issued'));}
  return response()->view('ccs.payment-finalization',compact('invoices','q','status'))->header('Cache-Control','no-store, private');
 }
}
