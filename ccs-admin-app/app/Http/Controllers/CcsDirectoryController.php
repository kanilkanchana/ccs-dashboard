<?php
namespace App\Http\Controllers;
use App\Services\CcsDirectoryQueries;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class CcsDirectoryController extends Controller
{
 public function customers(Request $request,CcsDirectoryQueries $directory){
  $request->validate(['q'=>['nullable','string','max:150'],'credit'=>['nullable','in:1'],'page'=>['nullable','integer','min:1','max:100000']]);$search=trim((string)$request->query('q',''));$credit=$request->boolean('credit');
  $base=$directory->customers();
  if($search!=='')$base->where(function($q)use($search){foreach(['c.name','c.customer_code','c.phone','c.whatsapp'] as $n=>$field){if($n===0)$q->where($field,'like','%'.$search.'%');else $q->orWhere($field,'like','%'.$search.'%');}$q->orWhereExists(function($v)use($search){$v->selectRaw('1')->from('vehicles as v')->whereColumn('v.customer_id','c.id')->whereNull('v.deleted_at')->where('v.registration_number','like','%'.$search.'%');});});
  $query=DB::query()->fromSub($base,'directory');if($credit)$query->where('credit_balance','>',0);$customers=$query->orderByDesc('id')->paginate(20)->withQueryString();
  $metrics=DB::query()->fromSub($directory->customers(),'directory')->selectRaw('COUNT(*) as customers, COALESCE(SUM(vehicle_count),0) as vehicles, COALESCE(SUM(credit_balance),0) as outstanding')->first();
  $activeThisMonth=DB::query()->fromSub($directory->customers(),'directory')->where('last_visit','>=',now()->startOfMonth()->toDateTimeString())->count();
  return view('ccs.customers',compact('customers','search','credit','metrics','activeThisMonth'));
 }
 public function vehicles(Request $request,CcsDirectoryQueries $directory){
  $request->validate(['q'=>['nullable','string','max:150'],'customer_id'=>['nullable','integer','min:1'],'page'=>['nullable','integer','min:1','max:100000']]);$search=trim((string)$request->query('q',''));$selectedCustomer=(int)$request->query('customer_id',0);$query=$directory->vehicles();
  if($request->boolean('archived')){
   $request->validate(['vehicle_id'=>'nullable|integer|min:1']);
   $archive=DB::table('vehicles as v')->join('customers as c','c.id','=','v.customer_id')->whereNull('v.deleted_at')->whereNotNull('c.deleted_at')->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)->select('v.*','c.customer_code','c.deleted_at as owner_archived_at');
   if($search!=='')$archive->where(function($q)use($search){foreach(['v.registration_number','v.vehicle_code','v.make','v.model','c.customer_code'] as $field)$q->orWhere($field,'like','%'.$search.'%');});
   if($selectedCustomer)$archive->where('c.id',$selectedCustomer);
   $archivedVehicles=(clone $archive)->orderByDesc('v.id')->paginate(20)->withQueryString();
   $selected=$request->filled('vehicle_id')?(clone $archive)->where('v.id',(int)$request->query('vehicle_id'))->first():null;
   if($request->filled('vehicle_id'))abort_unless($selected,404);
   $archivedJobs=$selected?DB::table('repair_jobs')->where('vehicle_id',$selected->id)->orderByDesc('id')->limit(100)->get(['id','job_number','status','created_at','deleted_at']):collect();
   $archivedInvoices=$selected?DB::table('invoices as i')->join('repair_jobs as j','j.id','=','i.repair_job_id')->where('j.vehicle_id',$selected->id)->orderByDesc('i.id')->limit(100)->get(['i.invoice_number','i.status','i.total_lkr']):collect();
   return view('ccs.r92-archived-vehicles',compact('archivedVehicles','selected','archivedJobs','archivedInvoices','search'));
  }
  if($search!=='')$query->where(function($q)use($search){foreach(['v.registration_number','v.vehicle_code','v.make','v.model','c.name','c.phone','c.customer_code'] as $i=>$field){if($i===0)$q->where($field,'like','%'.$search.'%');else $q->orWhere($field,'like','%'.$search.'%');}});
  if($selectedCustomer)$query->where('c.id',$selectedCustomer);$vehicles=$query->orderByDesc('v.id')->paginate(20)->withQueryString();$customers=DB::table('customers')->where('is_system_walkin',false)->whereNull('deleted_at')->orderBy('name')->get(['id','name','phone','customer_code']);
  if ($request->header('X-CCS-R64-Fragment') === '1') return response()->view('ccs.partials.r64-vehicle-fragment',compact('vehicles','customers','search','selectedCustomer'))->header('X-CCS-Smart-Fragment','r64')->header('Cache-Control','no-store, private');
  return view('ccs.vehicles',compact('vehicles','customers','search','selectedCustomer'));
 }
}
