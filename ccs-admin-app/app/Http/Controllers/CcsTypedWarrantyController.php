<?php
namespace App\Http\Controllers;
use App\Services\CcsWarrantyApproval;
use App\Services\CcsWarrantyType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Issue explicit, time-based warranties against saved jobs, billed items and measured serials. */
final class CcsTypedWarrantyController extends Controller
{
    private function jobQuery(){return DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->where('j.is_system_walkin',false)->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)->select('j.id','j.job_number','j.vehicle_id','j.service_type','j.mileage_at_service_km','v.registration_number','v.make','v.model','c.id as customer_id','c.name as customer_name');}
    private function packages(){return DB::table('warranty_rules')->where('approved_by_owner',true)->where('active',true)->where('coverage_kind','!=','no_warranty')->whereIn('limit_basis',['time_first','whichever_first']);}
    private function targets(object $job): array
    {
        $targets=['service'=>['job'=>['label'=>$job->service_type?:'Workshop service','item'=>null,'serial'=>null]],'item'=>[],'serial'=>[]];
        if(str_starts_with($job->job_number,'CCS-POS-'))$targets['service']=[];
        $parts=DB::table('invoice_items as item')->join('invoices as inv','inv.id','=','item.invoice_id')->where('inv.repair_job_id',$job->id)->whereIn('inv.status',['issued','partially_paid','paid'])->orderBy('item.id')->get(['item.id','item.description','item.serial_number','item.item_origin','item.stock_managed','item.item_year','item.quantity','inv.invoice_number']);
        $billedSerial=[];
        foreach($parts as $part){
            $service=!$part->stock_managed&&$part->item_origin==='service'&&trim((string)$part->serial_number)==='';
            $key='item:'.$part->id;$serial=trim((string)$part->serial_number);
            $details=['label'=>$part->description.' · '.$part->invoice_number,'description'=>$part->description,'item'=>$part->id,'serial'=>null,'quantity'=>$part->quantity,'year'=>$part->item_year];
            $targets[$service?'service':'item'][$key]=$details;
            if(!$service&&$serial!==''){$details['serial']=$serial;$details['label']=$serial.' · '.$details['label'];$targets['serial'][$key]=$details;$billedSerial[mb_strtolower($serial)]=$key;}
        }
        $record=DB::table('battery_service_records')->where('repair_job_id',$job->id)->where('vehicle_id',$job->vehicle_id)->orderByDesc('id')->first();
        if($record){foreach(DB::table('battery_module_readings')->where('battery_service_record_id',$record->id)->orderBy('position')->get(['id','position','serial_number','voltage']) as $module){
            $serial=trim((string)$module->serial_number);if($serial==='')continue;
            $k=mb_strtolower($serial);$label='Module '.$module->position.' · '.$serial.($module->voltage!==null?' · '.$module->voltage.' V':'');
            if(isset($billedSerial[$k])){$targets['serial'][$billedSerial[$k]]['label']=$label.' · billed part';continue;}
            $targets['serial']['module:'.$module->id]=['label'=>$label,'description'=>'Battery Module '.$module->position,'item'=>null,'serial'=>$serial,'quantity'=>1,'year'=>null];
        }}
        return $targets;
    }
    public function index(Request $request)
    {
        app(CcsWarrantyApproval::class)->requireApprover($request);
        $input=$request->validate(['customer_id'=>'nullable|integer|min:1','job_id'=>'nullable|integer|min:1']);
        $jobId=(int)($input['job_id']??0);$customerId=(int)($input['customer_id']??0);
        $job=$jobId?$this->jobQuery()->where('j.id',$jobId)->first():null;
        abort_if($jobId&&!$job,404);
        if($job){abort_if($customerId&&$customerId!==(int)$job->customer_id,404);$customerId=(int)$job->customer_id;}
        $customers=DB::table('customers')->whereNull('deleted_at')->where('is_system_walkin',false)->orderBy('name')->get(['id','name','customer_code','phone']);
        abort_if($customerId&&!$customers->contains('id',$customerId),404);
        $jobs=$customerId?$this->jobQuery()->where('c.id',$customerId)->orderByDesc('j.id')->get():collect();
        $packages=$this->packages()->orderBy('name')->get();$targets=$job?$this->targets($job):['service'=>[],'item'=>[],'serial'=>[]];
        $records=$job?DB::table('warranties')->where('repair_job_id',$job->id)->orderByDesc('id')->get():collect();
        $enabled=app(\App\Services\CcsAdministration::class)->setting('warranty_expiry_reminders_enabled',false)===true;
        $last=app(\App\Services\CcsAdministration::class)->setting('warranty_expiry_reminders_last_run',null);
        return view('ccs.warranty-types',compact('customers','customerId','jobs','job','packages','targets','records','enabled','last'));
    }
    public function store(Request $request)
    {
        app(CcsWarrantyApproval::class)->requireApprover($request);
        $data=$request->validate(['job_id'=>'required|integer|min:1','warranty_type'=>'required|in:service,item,serial','warranty_rule_id'=>'required|integer|min:1','starts_on'=>'required|date_format:Y-m-d','starting_mileage_km'=>'nullable|integer|min:0|max:2000000','months'=>'required|array|min:1|max:500','months.*'=>'nullable|integer|min:0|max:120','confirmation'=>'required|accepted']);
        $type=$data['warranty_type'];$chosen=array_filter($data['months'],fn($m)=>(int)$m>0);
        if(!$chosen)throw ValidationException::withMessages(['months'=>'Select a warranty duration for at least one row.']);
        $count=DB::transaction(function()use($data,$chosen,$type,$request){
            // Share the existing write mutex with legacy warranty and invoice operations.
            app(\App\Services\CcsHumanRules::class)->lock();
            $locked=DB::table('repair_jobs')->where('id',$data['job_id'])->whereNull('deleted_at')->lockForUpdate()->first();abort_unless($locked,404);
            $job=$this->jobQuery()->where('j.id',$locked->id)->first();abort_unless($job,404);
            $rule=$this->packages()->where('id',$data['warranty_rule_id'])->lockForUpdate()->first();
            if(!$rule||!trim((string)$rule->terms))throw ValidationException::withMessages(['warranty_rule_id'=>'Choose an active approved time-based package with terms.']);
            if($type!=='service'&&(int)$rule->free_service_count>0)throw ValidationException::withMessages(['warranty_rule_id'=>'Use a package with zero included free services for item/serial warranties.']);
            $base=$data['starting_mileage_km']??$job->mileage_at_service_km;$distance=(int)$rule->distance_km;
            if($distance>0&&$base===null)throw ValidationException::withMessages(['starting_mileage_km'=>'Enter mileage for this package.']);
            $start=Carbon::createFromFormat('Y-m-d',$data['starts_on'])->startOfDay();
            $targets=$this->targets($job)[$type];$existing=DB::table('warranties')->where('repair_job_id',$job->id)->lockForUpdate()->get();$created=0;
            foreach($chosen as $key=>$months){
                $target=$targets[$key]??null;if(!$target)throw ValidationException::withMessages(['months'=>'A selected item or module no longer belongs to this job. Reopen the page.']);
                $months=(int)$months;$end=$start->copy()->addMonthsNoOverflow($months)->subDay()->toDateString();
                foreach($existing as $record){
                    $saved=json_decode($record->terms_snapshot,true)??[];
                    if(($saved['revoked']??false)||($saved['coverage_kind']??'')==='no_warranty'||CcsWarrantyType::of($saved,$record->invoice_item_id)!==$type)continue;
                    $same=$type==='serial'?mb_strtolower(trim((string)($saved['covered_serial']??'')))===mb_strtolower((string)$target['serial']):((int)$record->invoice_item_id===(int)$target['item']);
                    if(!$same)continue;
                    if(!$record->starts_on||!$record->expires_on||($record->starts_on<=$end&&$record->expires_on>=$start->toDateString()))throw ValidationException::withMessages(['months'=>'Overlapping warranty already exists for '.$target['label'].'. Review existing cards before issuing.']);
                }
                $snapshot=['warranty_type'=>$type,'name'=>$rule->name,'category'=>$rule->category,'coverage_kind'=>$rule->coverage_kind,'duration_months'=>$months,'distance_km'=>$rule->distance_km,'limit_basis'=>$rule->limit_basis,'terms'=>$rule->terms,'free_service_count'=>(int)$rule->free_service_count,'covered_serial'=>$target['serial'],'covered_description'=>$target['description']??$target['label'],'battery_year'=>$target['year']??null,'quantity'=>$target['quantity']??1,'starting_mileage_km'=>$base,'provisional'=>false,'approval_pending_reason'=>null,'issued_from'=>'manual_typed_warranty','manual_duration'=>true,'approved_by'=>$request->user('web')->id,'approved_at'=>now()->toIso8601String(),'notice'=>'Approved manual warranty duration.'];
                $id=DB::table('warranties')->insertGetId(['repair_job_id'=>$job->id,'warranty_rule_id'=>$rule->id,'invoice_item_id'=>$target['item'],'starts_on'=>$start->toDateString(),'expires_on'=>$end,'mileage_limit_km'=>$distance>0?(int)$base+$distance:null,'terms_snapshot'=>json_encode($snapshot,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]);
                DB::table('audit_logs')->insert(['user_id'=>$request->user('web')->id,'action'=>'warranty_issued','entity_type'=>'repair_job','entity_id'=>$job->id,'metadata'=>json_encode(['warranty_id'=>$id,'warranty_rule_id'=>$rule->id,'type'=>$type,'duration_months'=>$months]),'created_at'=>now(),'updated_at'=>now()]);
                $existing->push((object)['invoice_item_id'=>$target['item'],'starts_on'=>$start->toDateString(),'expires_on'=>$end,'terms_snapshot'=>json_encode($snapshot)]);$created++;
            }
            return $created;
        },3);
        return redirect()->route('ccs.warranties.typed',['job_id'=>$data['job_id'],'warranty_type'=>$type])->with('success',$count.' approved warranty card(s) saved. They are visible in the customer account.');
    }
    public function reminders(Request $request)
    {
        app(CcsWarrantyApproval::class)->requireApprover($request);
        $data=$request->validate(['enabled'=>'required|boolean']);$enabled=(bool)$data['enabled'];
        if($enabled&&!app(\App\Services\CcsGmailDelivery::class)->ready())throw ValidationException::withMessages(['enabled'=>'Connect the existing Gmail sender before enabling reminders.']);
        DB::table('ccs_system_settings')->updateOrInsert(['key'=>'warranty_expiry_reminders_enabled'],['value'=>json_encode($enabled),'updated_at'=>now(),'created_at'=>now()]);
        app(\App\Services\CcsAdministration::class)->audit($request->user('web')->id,'warranty_reminders_preference','settings',null,['enabled'=>$enabled]);
        return back()->with('success',$enabled?'Expiry reminders enabled. Ensure the daily Laravel scheduler is running.':'Expiry reminders disabled.');
    }
}
