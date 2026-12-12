<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CcsAdminController extends Controller
{
    private const STATUSES = ['new_enquiry','vehicle_received','vehicle_for_assessment','inspection_booked','repair_in_progress','awaiting_parts','awaiting_approval','testing','ready','delivered','completed','closed'];

    // Manual selection is deliberately smaller than the historical/internal status vocabulary.
    public const MANUAL_JOB_STATUSES = [
        'vehicle_received'=>'Received',
        'new_enquiry'=>'New Enquiry',
        'testing'=>'Testing',
        'ready'=>'Ready',
        'delivered'=>'Delivered',
        'closed'=>'Closed',
    ];

    public static function manualJobStatusAllowed(string $target, string $current): bool
    {
        if($current==='completed')return $target==='completed';
        // Preserve an existing legacy/automatic status when only notes or technician change.
        return isset(self::MANUAL_JOB_STATUSES[$target]) || ($target === $current && in_array($target,self::STATUSES,true));
    }

    public function loginForm(Request $request) {
        $request->session()->forget('ccs_show_device_login');
        if (Auth::check()) return redirect()->route('ccs.dashboard');
        return response()->view('ccs.login')->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow');
    }
    public function setup(Request $request) { if($request->query('step')==='install' && $request->cookie('ccs_setup_done'))return redirect()->route('ccs.login');return response()->view('ccs.first-setup',['step'=>$request->query('step')==='install'?'install':'language'])->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow'); }
    public function setupLanguage(Request $request) {
        $data=$request->validate(['language'=>['required',\Illuminate\Validation\Rule::in(array_keys(config('ccs_admin.locales')))]]);
        $request->session()->put('ccs_language',$data['language']);
        return redirect()->route('ccs.setup',['step'=>'install'])->cookie('ccs_language',$data['language'],525600,null,null,$request->isSecure(),true)->withoutCookie('ccs_setup_done');
    }
    public function setupComplete(Request $request) { return redirect()->route('ccs.login')->cookie('ccs_setup_done','1',525600,null,null,$request->isSecure(),true); }

    public function login(Request $request)
    {
        $data = $request->validate(['email'=>'required|email','password'=>'required|string']);
        if (!Auth::attempt($data)){app(\App\Services\CcsAdministration::class)->audit(null,'staff_login_failed','session');throw ValidationException::withMessages(['email'=>'Incorrect login details.']);}
        if(!app(\App\Services\CcsAdministration::class)->loginAllowed(Auth::user())){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();throw ValidationException::withMessages(['email'=>'This account cannot sign in. Contact the owner.']);}
        $request->session()->regenerate();$request->session()->put('ccs_restore_epoch',app(\App\Services\CcsSqliteBackup::class)->epoch());$request->session()->put('ccs_staff_version',(int)Auth::user()->ccs_session_version);$request->session()->put('ccs_last_activity',time());
        app(\App\Services\CcsAdministration::class)->audit(Auth::id(),'staff_login','user',Auth::id());
        $request->session()->forget('ccs_show_device_login');
        $language=$request->input('language');
        if(!in_array($language,['si','en'],true))$language=$request->session()->get('ccs_language','en');
        if(!array_key_exists($language,config('ccs_admin.locales')))$language='en';
        $request->session()->put('ccs_language',$language);
        return redirect()->route('ccs.dashboard')->cookie('ccs_language',$language,525600,null,null,$request->isSecure(),true)->cookie('ccs_setup_done','1',525600,null,null,$request->isSecure(),true);
    }

    public function logout(Request $request)
    {
        $userId = Auth::id();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if ($userId) {
            try {
                app(\App\Services\CcsAdministration::class)->audit($userId, 'staff_logout', 'user', $userId);
            } catch (\Throwable $error) {
                report($error);
            }
        }
        return redirect()->route('ccs.login');
    }

    public function dashboard(Request $request)
    {
        if(app(\App\Services\CcsAdministration::class)->role($request->user())==='cashier')return redirect()->route('ccs.jobs');
        $filters=$request->validate(['period'=>'nullable|in:7,30,90','screen'=>'nullable|in:overview,charts,alerts','v2_data'=>'nullable|in:1']);
        $overview=app(\App\Services\CcsV2Overview::class)->data($request->user(),(int)($filters['period']??30));
        if($request->boolean('v2_data'))return response()->json($overview)->header('Cache-Control','no-store, private');
        if ($request->header('X-CCS-R64-Fragment') === '1') return response()->view('ccs.partials.r64-dashboard-fragment',['overview'=>$overview,'screen'=>$filters['screen']??'overview'])->header('X-CCS-Smart-Fragment','r64')->header('Cache-Control','no-store, private');
  return view('ccs.dashboard',['overview'=>$overview,'screen'=>$filters['screen']??'overview']);
    }

    public function updateCustomer(Request $request,int $id)
    {
        $data=$request->validateWithBag('customerEdit',[
            'email'=>\App\Services\CcsFeaturesR87::emailRule(),'name'=>['required','string','max:150'], 'phone'=>['nullable','string','max:30'],
            'whatsapp'=>['nullable','string','max:30'], 'nic'=>['nullable','string','max:20'],
            'address'=>['nullable','string','max:500'], 'notes'=>['nullable','string','max:2000'],
        ]);
        $data['name']=trim($data['name']);if($request->attributes->has('rules_nic_key'))$data['rules_key']=$request->attributes->get('rules_nic_key');
        if($data['name']==='')throw \Illuminate\Validation\ValidationException::withMessages(['name'=>__('Customer name is required.')])->errorBag('customerEdit');
        DB::transaction(function()use($request,$id,$data){
            $customer=DB::table('customers')->where('id',$id)->whereNull('deleted_at')->lockForUpdate()->first();abort_unless($customer,404);
            if (array_key_exists('email', $data)
                && \App\Services\CcsVerifiedEmail::normalize($data['email']) !== \App\Services\CcsVerifiedEmail::normalize($customer->email)) {
                $data['ccs_verified_email_hash'] = null;
            }
            DB::table('customers')->where('id',$id)->update(array_merge($data,['updated_at'=>now()]));
            app(\App\Services\CcsCustomerWhatsAppR94::class)->save($request,$id,$customer);
            DB::table('audit_logs')->insert(['user_id'=>$request->user()->id,'action'=>'customer_updated','entity_type'=>'customer','entity_id'=>$id,'metadata'=>json_encode(['fields'=>array_keys($data)]),'created_at'=>now(),'updated_at'=>now()]);
        });
        return redirect()->route('ccs.customers.show',$id)->with('success',__('Customer details updated.'));
    }
    public function customers(Request $request)
    {
        $search=trim((string)$request->query('q',''));
        $query=DB::table('customers as c')->where('c.is_system_walkin',false)->whereNull('c.deleted_at')
            ->select('c.*')->orderByDesc('c.id');
        if ($search !== '') {
            $like='%'.addcslashes($search,'%_\\').'%';
            $query->where(function($q)use($like){
                $q->where('c.name','like',$like)->orWhere('c.customer_code','like',$like)
                  ->orWhere('c.phone','like',$like)->orWhereExists(function($sub)use($like){
                      $sub->selectRaw('1')->from('vehicles as v')->whereColumn('v.customer_id','c.id')->whereNull('v.deleted_at')->where('v.registration_number','like',$like);
                  });
            });
        }
        $customers=$query->paginate(15)->withQueryString();
        return view('ccs.customers',compact('customers','search'));
    }

    private function vehicleFields(Request $request,bool $required): array
    {
        return array_merge($request->validate(['registration_number'=>[$required?'required':'nullable','string','max:30'],'make'=>[$required?'required':'nullable','string','max:80'],'model'=>[$required?'required':'nullable','string','max:100'],'generation'=>'nullable|string|max:40','manufacture_year'=>'nullable|integer|between:1950,2100','colour'=>'nullable|string|max:40','current_mileage_km'=>'nullable|integer|min:0|max:2000000']),app(\App\Services\CcsHumanRules::class)->vehicleExtras($request));
    }
    private function createRegisteredVehicle(int $customerId,array $data): int
    {
        $data['model'] = mb_strtoupper(trim($data['model']), 'UTF-8');
        $plate=trim($data['registration_number']);$key=mb_strtoupper(str_replace([' ','-'],'',$plate));
        if($key==='')throw ValidationException::withMessages(['registration_number'=>'Enter a valid number plate.']);
        if(DB::table('vehicles')->whereNull('deleted_at')->whereRaw("UPPER(REPLACE(REPLACE(registration_number, ' ', ''), '-', '')) = ?",[$key])->exists())throw ValidationException::withMessages(['registration_number'=>'This number plate is already registered. Open its existing customer/vehicle record.']);
        $id=DB::table('vehicles')->insertGetId(array_merge($data,['customer_id'=>$customerId,'registration_number'=>$plate,'vehicle_code'=>'PENDING-'.Str::uuid(),'created_at'=>now(),'updated_at'=>now()]));
        DB::table('vehicles')->where('id',$id)->update(['vehicle_code'=>sprintf('CCS-V%06d',$id)]);return $id;
    }
    public function saveCustomer(Request $request)
    {
        $data=$request->validate(['email'=>\App\Services\CcsFeaturesR87::emailRule(),'name'=>'required|string|max:150','phone'=>'required|string|max:30','nic'=>'nullable|string|max:20','address'=>'nullable|string|max:500','whatsapp'=>'required|string|max:30','notes'=>'nullable|string|max:2000','customer_code'=>['nullable','string','max:32','regex:/\A[A-Za-z0-9][A-Za-z0-9._-]*\z/'],'include_vehicle'=>'nullable|boolean','next_action'=>'nullable|in:profile,job']);
        $data['rules_key']=$request->attributes->get('rules_nic_key');$include=$request->boolean('include_vehicle')||$request->filled('registration_number');$vehicle=$this->vehicleFields($request,$include);
        if($request->input('next_action')==='job' && !$include)throw ValidationException::withMessages(['registration_number'=>'Add a vehicle to continue to a repair job.']);
        $result=DB::transaction(function()use($data,$vehicle,$include,$request){
            $requestedCode=$data['customer_code']??null;unset($data['customer_code'],$data['include_vehicle'],$data['next_action']);$id=DB::table('customers')->insertGetId(array_merge($data,['customer_code'=>'PENDING-'.bin2hex(random_bytes(12)),'created_at'=>now(),'updated_at'=>now()]));
            app(\App\Services\CcsCustomerCode::class)->assign($id,$requestedCode);$vehicleId=$include?$this->createRegisteredVehicle($id,$vehicle):null;
            app(\App\Services\CcsCustomerWhatsAppR94::class)->save($request,(int)$id);
            DB::table('audit_logs')->insert(['user_id'=>$request->user()->id,'action'=>'customer_registered','entity_type'=>'customer','entity_id'=>$id,'metadata'=>json_encode(['vehicle_id'=>$vehicleId]),'created_at'=>now(),'updated_at'=>now()]);return ['customer_id'=>$id,'vehicle_id'=>$vehicleId];
        });
        if($request->input('next_action')==='job')return redirect()->route('ccs.jobs',['new'=>1,'vehicle_id'=>$result['vehicle_id']])->with('success','Customer and vehicle registered. Add the repair details.');
        return redirect()->route('ccs.customers.show',$result['customer_id'])->with('success',$include?'Customer and vehicle registered.':'Customer registered.');
    }
    public function customerShow(Request $request,int $id)
    {
        $request->validate(['vehicle_id'=>['nullable','integer','min:1']]);$customer=DB::table('customers')->where('is_system_walkin',false)->whereNull('deleted_at')->find($id);abort_unless($customer,404);
        $vehicles=DB::table('vehicles')->where('customer_id',$id)->whereNull('deleted_at')->orderByDesc('id')->get();$selectedVehicle=$request->filled('vehicle_id')?$vehicles->firstWhere('id',(int)$request->query('vehicle_id')):null;if($request->filled('vehicle_id'))abort_unless($selectedVehicle,404);
        $query=DB::table('repair_jobs as j')->where('j.is_system_walkin',false)->join('vehicles as v','v.id','=','j.vehicle_id')->where('v.customer_id',$id)->whereNull('v.deleted_at')->whereNull('j.deleted_at')->select('j.*','v.registration_number','v.make','v.model');
        if($selectedVehicle)$query->where('v.id',$selectedVehicle->id);$jobs=$query->orderByDesc('j.id')->paginate(15)->withQueryString();
        $invoices=DB::table('invoices')->whereIn('repair_job_id',$jobs->pluck('id'))->orderByDesc('id')->get()->groupBy('repair_job_id');$statusLabels=$this->jobStatusLabels();
        return view('ccs.customer-show',compact('customer','vehicles','jobs','invoices','selectedVehicle','statusLabels'));
    }
    public function saveVehicle(Request $request)
    {
        $request->validate(['customer_id'=>['required','integer',\Illuminate\Validation\Rule::exists('customers','id')->whereNull('deleted_at')],'next_action'=>'nullable|in:profile,job']);$data=$this->vehicleFields($request,true);
        $id=DB::transaction(function()use($request,$data){$owner=DB::table('customers')->where('id',$request->input('customer_id'))->whereNull('deleted_at')->lockForUpdate()->first();abort_unless($owner,404);$id=$this->createRegisteredVehicle($owner->id,$data);DB::table('audit_logs')->insert(['user_id'=>$request->user()->id,'action'=>'vehicle_registered','entity_type'=>'vehicle','entity_id'=>$id,'metadata'=>json_encode(['customer_id'=>$owner->id]),'created_at'=>now(),'updated_at'=>now()]);return $id;});
        if ($request->input('next_action') === 'job') {
            $destination = ['new' => 1, 'vehicle_id' => $id];
            if ($request->expectsJson() && $request->header('X-CCS-Job-Vehicle') === '1') {
                $destination['vehicle_result'] = 1;
                return redirect()->route('ccs.jobs', $destination, 303);
            }

            return redirect()->route('ccs.jobs', $destination)->with('success', 'Vehicle registered. Add the repair details.');
        }
        return redirect()->route('ccs.customers.show',['id'=>$request->input('customer_id'),'vehicle_id'=>$id])->with('success','Vehicle registered.');
    }

    private function jobQuery()
    {
        return DB::table('repair_jobs as j')->where('j.is_system_walkin',false)->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
            ->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')
            ->select('j.*','v.registration_number','v.make','v.model','c.name as customer_name','c.phone','c.id as customer_id')
            ->selectSub(function($q){$q->from('battery_service_records as b')->selectRaw('COUNT(*)')->whereColumn('b.repair_job_id','j.id');},'battery_record_count');
    }
    private function jobStatusLabels(): array
    {
        return ['new_enquiry'=>'New Enquiry','vehicle_received'=>'Received','vehicle_for_assessment'=>'For Assessment','inspection_booked'=>'Inspection Booked','repair_in_progress'=>'In Progress','awaiting_parts'=>'Awaiting Parts','awaiting_approval'=>'Awaiting Approval','testing'=>'Testing','ready'=>'Ready','delivered'=>'Delivered','completed'=>'Completed','closed'=>'Closed'];
    }
    public function jobs(Request $request)
    {
        if(app(\App\Services\CcsAdministration::class)->role($request->user())==='technician')return app(CcsTechnicianController::class)->jobs($request);
        $request->validate(['q'=>['nullable','string','max:150'],'category'=>['nullable','in:hybrid_battery,abs_brakes,diagnostics,parts_other'],'job_status'=>['nullable','in:'.implode(',',self::STATUSES)],'workshop_status'=>['nullable','in:pending,in_progress,ready,completed,delivered,cancelled'],'customer_id'=>['nullable','integer','exists:customers,id'],'job_id'=>['nullable','integer','min:1'],'stage'=>['nullable','in:received,in_progress,awaiting_parts,awaiting_approval,ready,completed,delivered'],'vehicle_id'=>['nullable','integer','min:1'],'received_date'=>['nullable','date_format:Y-m-d'],'technician'=>['nullable','string','max:150'],'repeat_job_id'=>['nullable','integer','min:1']]);
        $search=trim((string)$request->query('q',''));$category=(string)$request->query('category','');$jobStatus=(string)$request->query('job_status','');$stage=(string)$request->query('stage','');$selectedCustomerId=$request->filled('customer_id')?(int)$request->query('customer_id'):null;
        $customers=DB::table('customers')->where('is_system_walkin',false)->whereNull('deleted_at')->orderBy('name')->get(['id','name','phone','customer_code']);
        // Repeat intake reads an existing delivered job; only the normal save action creates a new job.
        $repeatJob = null;
        if ($request->boolean('new') && $request->filled('repeat_job_id')) {
            $repeatJob = $this->jobQuery()
                ->where('j.id', (int) $request->query('repeat_job_id'))
                ->whereIn('j.status', ['delivered', 'closed'])
                ->where(fn ($q) => $q->whereNull('j.service_type')->orWhere('j.service_type', '!=', \App\Services\CcsRegisteredPos::SERVICE))
                ->first();
            abort_unless($repeatJob, 404);
        }
        $intakeVehicleId = (int) old('vehicle_id', $repeatJob?->vehicle_id ?? $request->query('vehicle_id', 0));
        $vehicles=DB::table('vehicles as v')->join('customers as c','c.id','=','v.customer_id')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->where('v.id',$intakeVehicleId)->select('v.*','c.name as customer_name','c.customer_code','c.phone')->get();
        if ($request->expectsJson() && $request->boolean('new') &&
            ($request->boolean('vehicle_result') || $request->header('X-CCS-Job-Vehicle') === '1')) {
            $vehicle = DB::table('vehicles as v')->join('customers as c','c.id','=','v.customer_id')
                ->where('v.id', (int) $request->query('vehicle_id'))
                ->whereNull('v.deleted_at')->whereNull('c.deleted_at')
                ->first(['v.id', 'v.registration_number', 'v.make', 'v.model',
                    'v.current_mileage_km', 'c.name as customer_name', 'c.customer_code', 'c.phone']);
            abort_unless($request->filled('vehicle_id') && $vehicle, 404);

            return response()->json(['data' => $vehicle]);
        }
        $query=$this->jobQuery()->where(fn($q)=>$q->whereNull('j.service_type')->orWhere('j.service_type','!=',\App\Services\CcsRegisteredPos::SERVICE));
        if($search!=='')$query->where(function($q)use($search){foreach(['j.job_number','c.name','c.customer_code','c.phone','c.nic','v.registration_number','v.make','v.model','j.service_type','j.complaint'] as $i=>$field){if($i===0)$q->where($field,'like','%'.$search.'%');else $q->orWhere($field,'like','%'.$search.'%');}});
        if($selectedCustomerId)$query->where('c.id',$selectedCustomerId);
        if($category!=='')$query->where('j.job_category',$category);
        if ($request->filled('received_date')) $query->whereDate('j.received_at', $request->query('received_date'));
        if ($request->filled('technician')) $query->where('j.technician_name', $request->query('technician'));
        if($jobStatus!=='')$query->where('j.status',$jobStatus);
        $workshopGroups=['pending'=>['new_enquiry','vehicle_received','vehicle_for_assessment','inspection_booked','awaiting_approval','awaiting_parts'],'in_progress'=>['repair_in_progress','testing'],'ready'=>['ready'],'completed'=>['completed'],'delivered'=>['delivered','closed'],'cancelled'=>[]];
        $workshopStatus=(string)$request->query('workshop_status','');if($workshopStatus!=='')$query->whereIn('j.status',$workshopGroups[$workshopStatus]);
        $groups=['received'=>['new_enquiry','vehicle_received','vehicle_for_assessment','inspection_booked'],'in_progress'=>['repair_in_progress','testing'],'awaiting_parts'=>['awaiting_parts'],'awaiting_approval'=>['awaiting_approval'],'ready'=>['ready'],'completed'=>['completed'],'delivered'=>['delivered','closed']];
        if($stage!=='')$query->whereIn('j.status',$groups[$stage]);
        $statusCounts=(clone $query)->reorder()->select('j.status',DB::raw('COUNT(*) as total'))->groupBy('j.status')->pluck('total','status');
        // CCS_JOBS_READY_PRIORITY_R2
        if ($request->query('view') !== 'list' || $workshopStatus === 'ready' || $stage === 'ready' || $jobStatus === 'ready') {
            $query->orderByRaw(<<<'SQL'
CASE WHEN j.status = 'ready' THEN COALESCE((
    SELECT CASE
        WHEN ccs_r2_invoice.status = 'draft' THEN 0
        WHEN ROUND(ccs_r2_invoice.total_lkr * 100, 0) <= COALESCE((SELECT SUM(ROUND(ccs_r2_payment.amount_lkr * 100, 0)) FROM payments AS ccs_r2_payment WHERE ccs_r2_payment.invoice_id = ccs_r2_invoice.id), 0) THEN 4
        WHEN COALESCE((SELECT SUM(ROUND(ccs_r2_payment.amount_lkr * 100, 0)) FROM payments AS ccs_r2_payment WHERE ccs_r2_payment.invoice_id = ccs_r2_invoice.id), 0) <= 0 THEN 1
        ELSE 2 END
    FROM invoices AS ccs_r2_invoice
    WHERE ccs_r2_invoice.repair_job_id = j.id AND ccs_r2_invoice.status != 'void'
    ORDER BY ccs_r2_invoice.id DESC LIMIT 1
), 3) ELSE 3 END ASC
SQL
            );
        }
        $jobs=$query->orderByDesc('j.id')->paginate(15)->withQueryString();
        $selectedId=(int)$request->query('job_id',$jobs->first()->id??0);
        $selectedJob=$selectedId?$this->jobQuery()->where('j.id',$selectedId)->first():null;
        if($request->filled('job_id'))abort_unless($selectedJob,404);
        $ids=$jobs->pluck('id');if($selectedJob)$ids=$ids->push($selectedJob->id)->unique();
        $invoiceSummaries=DB::table('invoices')->whereIn('repair_job_id',$ids)->where('status','!=','void')->orderByDesc('id')->get()->unique('repair_job_id')->keyBy('repair_job_id');
        $receipts=DB::table('payments')->whereIn('invoice_id',$invoiceSummaries->pluck('id'))->get(['invoice_id','amount_lkr'])->groupBy('invoice_id');
        foreach($invoiceSummaries as $invoice){$paid=$receipts->get($invoice->id,collect())->sum(fn($p)=>(int)round((float)$p->amount_lkr*100));$invoice->paid_lkr=$paid/100;$invoice->due_lkr=max(0,(int)round((float)$invoice->total_lkr*100)-$paid)/100;}
        $linkedParts=DB::table('invoice_items as item')->join('invoices as inv','inv.id','=','item.invoice_id')->whereIn('inv.repair_job_id',$ids)->where('inv.status','!=','void')->select('item.description','item.serial_number','item.quantity','item.item_origin','item.stock_managed','inv.repair_job_id','inv.invoice_number','inv.id as invoice_id','inv.status')->get()->groupBy('repair_job_id');
        $employees=app(\App\Services\CcsEmployeeNames::class)->all();$statuses=self::STATUSES;$statusLabels=$this->jobStatusLabels();$manualStatusLabels=self::MANUAL_JOB_STATUSES;
        return view('ccs.jobs',compact('customers','vehicles','jobs','selectedJob','statuses','statusLabels','search','category','jobStatus','stage','selectedCustomerId','linkedParts','invoiceSummaries','employees','statusCounts','manualStatusLabels','repeatJob','intakeVehicleId'));
    }
    private function jobFields(Request $request): array
    {
        return $request->validate(['complaint'=>'required|string|max:5000','diagnosis'=>'nullable|string|max:5000','mileage_at_service_km'=>'nullable|integer|min:0|max:2000000','job_category'=>'nullable|in:hybrid_battery,abs_brakes,diagnostics,parts_other','service_type'=>'nullable|string|max:120','fault_codes'=>'nullable|string|max:1000','recommended_work'=>'nullable|string|max:5000','approved_work'=>'nullable|string|max:5000','technician_name'=>'nullable|string|max:150','parts_notes'=>'nullable|string|max:3000','estimated_minutes'=>'nullable|integer|min:0|max:100000','next_service_date'=>'nullable|date_format:Y-m-d','next_service_km'=>'nullable|integer|min:0|max:2000000','warranty_notes'=>'nullable|string|max:3000']);
    }
    public function saveJob(Request $request)
    {
        $request->validate(['vehicle_id'=>['required','integer','exists:vehicles,id'],'next_action'=>['nullable','in:jobs,pos']]);$data=$this->jobFields($request);
        $data['job_category']=$data['job_category']??'parts_other';$data['service_type']=$data['service_type']??'Repair / service';$data['technician_name']=isset($data['technician_name'])?trim($data['technician_name']):null;
        $batteryIntake=app(CcsBatteryController::class)->intakeData($request);
        $id=DB::transaction(function()use($request,$data,$batteryIntake){
            $vehicle=DB::table('vehicles as v')->join('customers as c','c.id','=','v.customer_id')->where('v.id',$request->input('vehicle_id'))->whereNull('v.deleted_at')->whereNull('c.deleted_at')->first(['v.id']);abort_unless($vehicle,404);
            $id=DB::table('repair_jobs')->insertGetId(array_merge($data,['vehicle_id'=>$vehicle->id,'job_number'=>'PENDING-'.Str::uuid(),'status'=>'vehicle_received','received_at'=>now(),'created_at'=>now(),'updated_at'=>now()]));
            DB::table('repair_jobs')->where('id',$id)->update(['job_number'=>sprintf('CCS-J%06d',$id)]);
            if($batteryIntake!==null)app(CcsBatteryController::class)->storeIntake($request,$id,$batteryIntake);
            DB::table('audit_logs')->insert(['user_id'=>$request->user()->id,'action'=>'repair_job_created','entity_type'=>'repair_job','entity_id'=>$id,'metadata'=>json_encode(['status'=>'vehicle_received','technician'=>$data['technician_name']??null]),'created_at'=>now(),'updated_at'=>now()]);return $id;
        });
        return redirect()->route($request->input('next_action')==='pos'?'ccs.pos':'ccs.jobs',['job_id'=>$id])->with('success','Repair job created.');
    }
    public function updateJob(Request $request,int $id)
    {
        if(app(\App\Services\CcsAdministration::class)->role($request->user())==='technician')return app(CcsTechnicianController::class)->update($request,$id);
        $data=$request->validate(['status'=>['required','in:'.implode(',',self::STATUSES)],'diagnosis'=>'nullable|string|max:5000','technician_name'=>'nullable|string|max:150']);
        $statusChanged = DB::transaction(function()use($request,$id,$data){
            $job=DB::table('repair_jobs')->where('id',$id)->whereNull('deleted_at')->lockForUpdate()->first();abort_unless($job,404);
            abort_unless($this->jobQuery()->where('j.id',$id)->exists(),404);
            if($job->status==='completed'&&$data['status']!=='completed')throw ValidationException::withMessages(['status'=>'Completed job status is locked.']);
            if(!self::manualJobStatusAllowed($data['status'],$job->status))throw ValidationException::withMessages(['status'=>'Choose Received, New Enquiry, Testing, Ready, Delivered or Closed.']);
            if (in_array($data['status'], ['delivered', 'closed'], true) && $data['status'] !== $job->status
                && DB::table('invoices')->where('repair_job_id', $id)->where('status', 'draft')->exists()) {
                throw ValidationException::withMessages(['status' => 'Finalize or cancel the draft invoice before delivering or closing this job.']);
            }
            $updates=['status'=>$data['status'],'completed_at'=>in_array($data['status'],['ready','delivered','completed','closed'],true)?($job->completed_at??now()):null,'updated_at'=>now()];
            if($data['status']===$job->status && !isset(self::MANUAL_JOB_STATUSES[$job->status]))$updates['completed_at']=$job->completed_at;
            if(array_key_exists('diagnosis',$data))$updates['diagnosis']=$data['diagnosis'];
            if(array_key_exists('technician_name',$data))$updates['technician_name']=$data['technician_name'];
            DB::table('repair_jobs')->where('id',$id)->update($updates);
            DB::table('audit_logs')->insert(['user_id'=>$request->user()->id,'action'=>'repair_job_status_updated','entity_type'=>'repair_job','entity_id'=>$id,'metadata'=>json_encode(['from'=>$job->status,'to'=>$data['status'],'previous_completed_at'=>$job->completed_at,'completed_at'=>$updates['completed_at'],'previous_technician'=>$job->technician_name??null,'technician'=>array_key_exists('technician_name',$updates)?$updates['technician_name']:$job->technician_name]),'created_at'=>now(),'updated_at'=>now()]);
            return $job->status !== $data['status'];
        });
        if ($statusChanged) {
            app(\App\Services\CcsVerifiedEmail::class)->repair($id, $data['status']);
        }
        return back()->with('success','Repair status and technician updated.');
    }
    public function jobCard(int $id)
    {
        $job=$this->jobQuery()->where('j.id',$id)->first();abort_unless($job,404);
        $employees=app(\App\Services\CcsEmployeeNames::class)->all();$statusLabels=$this->jobStatusLabels();
        $parts=DB::table('invoice_items as item')->join('invoices as inv','inv.id','=','item.invoice_id')->where('inv.repair_job_id',$id)->where('inv.status','!=','void')->get(['item.description','item.quantity','item.serial_number','inv.invoice_number','inv.status']);
        return view('ccs.job-card',compact('job','employees','statusLabels','parts'));
    }
    public function updateJobDetails(Request $request,int $id)
    {
        $data=$this->jobFields($request);
        DB::transaction(function()use($request,$id,$data){$job=$this->jobQuery()->where('j.id',$id)->first();abort_unless($job,404);DB::table('repair_jobs')->where('id',$id)->update(array_merge($data,['updated_at'=>now()]));DB::table('audit_logs')->insert(['user_id'=>$request->user()->id,'action'=>'repair_job_details_updated','entity_type'=>'repair_job','entity_id'=>$id,'metadata'=>json_encode(['fields'=>array_keys($data)]),'created_at'=>now(),'updated_at'=>now()]);});
        return back()->with('success','Job card details saved.');
    }

    public function pos(Request $request)
    {
        $request->validate(['job_id'=>['nullable','integer','min:1']]);$preselectedJob=null;
        if($request->filled('job_id')){
            $preselectedJob=$this->jobQuery()->where('j.id',(int)$request->query('job_id'))->first();abort_unless($preselectedJob,404);
            $existing=DB::table('invoices')->where('repair_job_id',$preselectedJob->id)->where('status','!=','void')->orderByDesc('id')->value('id');
            if($existing)return redirect()->route('ccs.invoices.show',$existing)->with('success','This job already has an invoice.');
        }
        $posJobs=app(\App\Services\CcsRegisteredPos::class);
        $jobs=$posJobs->jobs('',50);

        $invoices=DB::table('invoices as i')->join('repair_jobs as j','j.id','=','i.repair_job_id')->select('i.*','j.job_number')->orderByDesc('i.id')->limit(50)->get();
        
        $rules=DB::table('warranty_rules')->orderByDesc('id')->get();

        $dueInvoices = DB::table('invoices as i')
            ->join('repair_jobs as j', 'j.id', '=', 'i.repair_job_id')
            ->join('vehicles as v', 'v.id', '=', 'j.vehicle_id')
            ->join('customers as c', 'c.id', '=', 'v.customer_id')
            ->select('i.*', 'c.name as customer_name', 'v.registration_number','j.is_system_walkin','j.approved_work as walkin_details')
            ->where('i.status','!=','void')->orderByDesc('i.updated_at')
            ->limit(300)
            ->get();
            
        // Load all receipt/item rows in two queries rather than two queries per invoice.
        $dueInvoiceIds=$dueInvoices->pluck('id');
        $receiptGroups=DB::table('payments')->whereIn('invoice_id',$dueInvoiceIds)->orderByDesc('paid_at')->orderByDesc('id')->get()->groupBy('invoice_id');
        $itemGroups=DB::table('invoice_items')->whereIn('invoice_id',$dueInvoiceIds)->orderBy('id')->get(['invoice_id','description','quantity','line_total_lkr'])->groupBy('invoice_id');
        foreach($dueInvoices as $di) {
            \App\Services\CcsWalkInSale::applyDisplay($di);
            $payments=$receiptGroups->get($di->id,collect());
            $paidCents=$payments->sum(fn($payment)=>(int)round((float)$payment->amount_lkr*100));
            $di->balance=max(0,(int)round((float)$di->total_lkr*100)-$paidCents)/100;
            $di->payments_history=$payments->map(function($payment){return ['date'=>\Illuminate\Support\Carbon::parse($payment->paid_at)->format('Y-m-d'),'amount'=>$payment->amount_lkr,'method'=>$payment->method];})->values()->toArray();
            $di->items=$itemGroups->get($di->id,collect())->map(fn($item)=>(object)['description'=>$item->description,'quantity'=>$item->quantity,'line_total_lkr'=>$item->line_total_lkr]);
            $lastPayment=$payments->first();$di->last_paid_date=$lastPayment?\Illuminate\Support\Carbon::parse($lastPayment->paid_at)->format('Y-m-d'):'No payments yet';
        }

        if($preselectedJob){
            $preselectedJob=$posJobs->jobs('',1,(int)$preselectedJob->id)->first();
            if(!$preselectedJob || !\App\Services\CcsJobBillingGate::allowed($preselectedJob->status)){
                $request->session()->flash('success',__('Choose an unbilled registered Job Card saved as Ready or Completed.'));
                $preselectedJob=null;
            }elseif(!$jobs->contains('id',$preselectedJob->id))$jobs->prepend($preselectedJob);
        }
        $stockEnabled=app(\App\Services\CcsStockService::class)->enabled();
        return view('ccs.pos',compact('jobs','invoices','rules','dueInvoices','stockEnabled','preselectedJob'));
    }

    public function posJobSearch(Request $request)
    {
        $request->validate(['q'=>['nullable','string','max:150'],'counter'=>['nullable','in:1']]);
        // CCS_COUNTER_REGISTERED_R2_SEARCH: authorized staff, including customers without vehicles.
        if($request->boolean('counter'))return response()->json(['customers'=>\App\Services\CcsWalkInSale::searchRegistered((string)$request->query('q','')),'data'=>[]])->header('Cache-Control','no-store, private');
        $jobs=app(\App\Services\CcsRegisteredPos::class)->jobs((string)$request->query('q',''),50);
        return response()->json(['customers'=>[],'data'=>$jobs])->header('Cache-Control','no-store, private');
    }

    public function createInvoice(Request $request)
    {
        if(\App\Services\CcsRegisteredPos::direct($request)) throw ValidationException::withMessages(['repair_job_id'=>'Select a registered customer’s actual Ready/Completed Job Card. Direct sales are disabled.']);
        if($request->filled('initial_request_token')){$prior=DB::table('invoices')->where('rules_request_token',$request->input('initial_request_token'))->first();if($prior){$hash=app(\App\Services\CcsInvoiceInput::class)->hash($request);if(!hash_equals((string)$prior->rules_payload_hash,$hash))throw ValidationException::withMessages(['rules'=>'Invoice request token already used for different details.']);return redirect()->route('ccs.invoices.show',$prior->id);}}
        $data=$request->validate([
            'repair_job_id'=>'required|integer|exists:repair_jobs,id',
            'description'=>'required|array|min:1|max:20','description.*'=>'required|string|max:200',
            'quantity'=>'required|array','quantity.*'=>'required|numeric|gt:0|lte:10000|decimal:0,2',
            'unit_price'=>'required|array','unit_price.*'=>'required|numeric|min:0|lte:99999999|decimal:0,2',
            'item_year'=>'nullable|array|max:20', 'item_year.*'=>'nullable|string|max:50',
            'item_condition'=>'nullable|array|max:20', 'item_condition.*'=>'nullable|string|max:80',
            'item_supplier'=>'nullable|array|max:20', 'item_supplier.*'=>'nullable|string|max:150',
            'expected_warranty_rule_id'=>'nullable|array|max:20','expected_warranty_rule_id.*'=>'nullable|integer|min:1',
            'inventory_item_id'=>'nullable|array|max:20','inventory_item_id.*'=>'nullable|integer|min:1',
            'stock_unit_id'=>'nullable|array|max:20','stock_unit_id.*'=>'nullable|integer|min:1',
            'module_voltage'=>'nullable|array|max:20','module_voltage.*'=>'nullable|numeric|min:0|max:99999.999','module_position'=>'nullable|array|max:20','module_position.*'=>'nullable|integer|min:1|max:100','requires_serial'=>'nullable|array|max:20','requires_serial.*'=>'nullable|boolean','is_battery_module'=>'nullable|array|max:20','is_battery_module.*'=>'nullable|boolean','manual_serial'=>'nullable|array|max:20','manual_serial.*'=>'nullable|string|max:100',
            'item_origin'=>'nullable|array|max:20','item_origin.*'=>'nullable|in:service,manual_part,customer_supplied',
            'discount'=>'nullable|numeric|min:0|decimal:0,2|max:9999999999.99',
            'displayed_tax_rate_bps'=>'nullable|integer|min:0|max:10000',
            'is_credit_sale'=>'nullable|boolean',
            'invoice_locale'=>'nullable|in:en,si,ta,si_LK,ta_LK','initial_received'=>'nullable|numeric|min:0|decimal:0,2|max:9999999999.99',
            'initial_method'=>'nullable|in:cash,card,bank_transfer,other','initial_reference'=>'nullable|string|max:100',
            'initial_request_token'=>'required|uuid',
            'credit_nic'=>'nullable|string|max:20',
            'credit_address'=>'nullable|string|max:500',
            'credit_email'=>'nullable|email:rfc|max:254',
        ]);

        if(count($data['description'])!==count($data['quantity']) || count($data['description'])!==count($data['unit_price']))
            throw ValidationException::withMessages(['description'=>'Line item arrays must be same length.']);
        
        $lines=[];
        foreach($data['description'] as $key=>$desc){
            if(!isset($data['quantity'][$key],$data['unit_price'][$key])) throw ValidationException::withMessages(['description'=>'Missing quantity or price.']);
            $qty=(float)$data['quantity'][$key]; $price=(float)$data['unit_price'][$key];
            $serial=trim((string)($data['manual_serial'][$key]??''));
            $origin=$data['item_origin'][$key]??'service';
            if(empty($data['inventory_item_id'][$key])&&(!empty($data['requires_serial'][$key])||!empty($data['is_battery_module'][$key]))&&($origin==='service'||$qty!=1))throw ValidationException::withMessages(['description'=>'Serialized parts and battery modules must be part lines with quantity 1.']);
            if($origin==='service'&&empty($data['inventory_item_id'][$key])&&$serial!=='')throw ValidationException::withMessages(['description'=>'A service cannot have a part serial number.']);
            if($serial!==''&&$qty!=1)throw ValidationException::withMessages(['description'=>'Add each serialized manual part as a separate item with quantity 1.']);
            try {
                $line = \App\Services\CcsInvoiceCorrectionMath::decimal(
                    \App\Services\CcsInvoiceCorrectionMath::lineTotal(
                        \App\Services\CcsInvoiceCorrectionMath::cents($data['quantity'][$key]),
                        \App\Services\CcsInvoiceCorrectionMath::cents($data['unit_price'][$key])
                    )
                );
            } catch (\InvalidArgumentException $e) {
                throw ValidationException::withMessages(['unit_price' => $e->getMessage()]);
            }
            $lines[$key]=['description'=>$desc,'quantity'=>$qty,'unit_price_lkr'=>$price,'line_total_lkr'=>$line,'item_year'=>$data['item_year'][$key]??null,'item_condition'=>$data['item_condition'][$key]??null,'item_supplier'=>$data['item_supplier'][$key]??null,'module_voltage'=>$data['module_voltage'][$key]??null,'module_position'=>$data['module_position'][$key]??null,'requires_serial'=>!empty($data['requires_serial'][$key])||!empty($data['is_battery_module'][$key]),'is_battery_module'=>!empty($data['is_battery_module'][$key]),'serial_number'=>$serial!==''?$serial:null,'item_origin'=>$origin];
        }
        
        $savedReceipt=DB::table('payments as p')->join('invoices as i','i.id','=','p.invoice_id')->where('p.request_token',$data['initial_request_token'])->where('i.repair_job_id',$data['repair_job_id'])->value('i.id');
        if($savedReceipt)return redirect()->route('ccs.invoices.show',$savedReceipt)->with('success','This invoice and initial payment were already saved.');
        $lines=app(\App\Services\CcsStockService::class)->prepareLines($lines,$data);
        // CCS_WALKIN_R1_GATE: only the server-created counter job can use the direct parts route.
        $walkInJob=(int)$request->attributes->get(\App\Services\CcsWalkInSale::CONTEXT,0);
        if($walkInJob>0){
            if($walkInJob!==(int)$data['repair_job_id'])throw ValidationException::withMessages(['repair_job_id'=>'Invalid counter-sale context.']);
            \App\Services\CcsWalkInSale::assertPreparedLines($lines);
        }
        $serialsInBill=[];
        foreach($lines as $line){if(isset($line['serial_number'])&&$line['serial_number']!==''){$serialKey=mb_strtoupper($line['serial_number']);if(isset($serialsInBill[$serialKey]))throw ValidationException::withMessages(['stock'=>'A serial number appears twice in this invoice.']);$serialsInBill[$serialKey]=true;}}
        $subtotalCents = array_sum(array_map(
            \App\Services\CcsInvoiceCorrectionMath::cents(...),
            array_column($lines, 'line_total_lkr')
        ));
        if ($subtotalCents > \App\Services\CcsInvoiceCorrectionMath::MAX_CENTS) {
            throw ValidationException::withMessages(['unit_price' => 'Invoice subtotal exceeds the supported limit.']);
        }
        $discountCents = \App\Services\CcsInvoiceCorrectionMath::cents($data['discount'] ?? 0);
        if ($discountCents > $subtotalCents) {
            throw ValidationException::withMessages(['discount' => 'Discount cannot exceed subtotal.']);
        }
        $subtotal = \App\Services\CcsInvoiceCorrectionMath::decimal($subtotalCents);
        $discount = \App\Services\CcsInvoiceCorrectionMath::decimal($discountCents);
        $initialReceived=(float)($data['initial_received']??0);
        $taxRate = (int)config('ccs_finance.pos_tax_rate_bps', 0);
        if ($taxRate < 0 || $taxRate > 10000 || $taxRate !== (int)($data['displayed_tax_rate_bps'] ?? 0)) {
            throw ValidationException::withMessages(['discount' => 'The invoice tax configuration changed. Reload and review the total.']);
        }
        $taxCents = \App\Services\CcsInvoiceCorrectionMath::tax($subtotalCents - $discountCents, $taxRate);
        $totalCents = $subtotalCents - $discountCents + $taxCents;
        if ($totalCents > \App\Services\CcsInvoiceCorrectionMath::MAX_CENTS) {
            throw ValidationException::withMessages(['unit_price' => 'Invoice total exceeds the supported limit.']);
        }
        if($totalCents===0&&$initialReceived>0)throw ValidationException::withMessages(['initial_received'=>'No payment is needed for a zero-total invoice.']);
        $isCreditSale = $request->boolean('is_credit_sale') || ($initialReceived>0 && (int)round($initialReceived*100)<$totalCents);
        $invoiceStatus = 'draft'; // POS prepares the invoice; finalization is the only payment commit point.
        if(($data['initial_method']??'cash')!=='cash' && (int)round($initialReceived*100)>$totalCents)throw ValidationException::withMessages(['initial_received'=>'This payment exceeds the invoice total.']); 

        $invoiceId=DB::transaction(function()use($data,$lines,$subtotal,$discount,$totalCents,$taxCents,$taxRate,$isCreditSale,$invoiceStatus,$request,$walkInJob,$initialReceived){
            DB::table('repair_jobs')->where('id',$data['repair_job_id'])->lockForUpdate()->first();
            
            $prior=DB::table('payments')->where('request_token',$data['initial_request_token'])->first();
            if($prior){
                $priorInvoice=DB::table('invoices')->where('id',$prior->invoice_id)->first();
                if($priorInvoice && (int)$priorInvoice->repair_job_id===(int)$data['repair_job_id'])return $priorInvoice->id;
                throw ValidationException::withMessages(['initial_received'=>'Payment token already used. Refresh the POS page.']);
            }
            app(\App\Services\CcsJobBillingGate::class)->check((int)$data['repair_job_id']);
            if($walkInJob>0){
                $counter=DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')->where('j.id',$walkInJob)->where('j.is_system_walkin',true)->where('v.is_system_walkin',true)->where('c.is_system_walkin',true)->where('c.customer_code','CCS-WALKIN')->where('v.vehicle_code','CCS-WALKIN')->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->first(['j.approved_work']);
                if(!$counter)throw ValidationException::withMessages(['repair_job_id'=>'Counter-sale job is unavailable.']);
                if(\App\Services\CcsWalkInSale::creditNeeded((int)round($initialReceived*100),$totalCents,$isCreditSale)&&!\App\Services\CcsWalkInSale::creditReady($counter->approved_work))throw ValidationException::withMessages(['credit_address'=>'Confirm the walk-in customer details before saving an outstanding balance.']);
            }elseif (!DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')->where('j.id',(int)$data['repair_job_id'])->where('j.is_system_walkin',false)->where(fn($q)=>$q->whereNull('j.service_type')->orWhere('j.service_type','!=',\App\Services\CcsRegisteredPos::SERVICE))->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->exists()) throw ValidationException::withMessages(['repair_job_id'=>__('Select a registered customer and eligible job card before billing.')]);
            if(DB::table('invoices')->where('repair_job_id',$data['repair_job_id'])->where('status','!=','void')->exists())
                throw ValidationException::withMessages(['repair_job_id'=>'This job already has an invoice.']);
            
            if ($isCreditSale && !$walkInJob) {
                $job = DB::table('repair_jobs')->where('id', $data['repair_job_id'])->first();
                if ($job) {
                    $vehicle = DB::table('vehicles')->where('id', $job->vehicle_id)->first();
                    if ($vehicle) {
                        $customer=DB::table('customers')->where('id',$vehicle->customer_id)->whereNull('deleted_at')->lockForUpdate()->first();abort_unless($customer,404);
                        $email=\App\Services\CcsVerifiedEmail::normalize($data['credit_email']??$customer->email);
                        $address=trim((string)($data['credit_address']??$customer->address));
                        Validator::make(['credit_email'=>$email?:null,'credit_address'=>$address?:null],['credit_email'=>\App\Services\CcsFeaturesR87::emailRule(),'credit_address'=>'required|string|max:500'])->validate();
                        $updateData = [];
                        if($email!=='' && $email!==\App\Services\CcsVerifiedEmail::normalize($customer->email)){$updateData['email']=$email;$updateData['ccs_verified_email_hash']=null;}
                        if (!empty($data['credit_nic'])) {$updateData['nic'] = $data['credit_nic'];$updateData['rules_key']=app(\App\Services\CcsHumanRules::class)->nicKey($data['credit_nic']);}
                        if (!empty($data['credit_address'])) $updateData['address'] = $data['credit_address'];
                        // R87: the saved customer phone is never overwritten at credit confirmation.
                        
                        if (!empty($updateData)) {
                            DB::table('customers')->where('id', $vehicle->customer_id)->update($updateData+['updated_at'=>now()]);
                        }
                    }
                }
            }

            $lines=app(\App\Services\CcsPartRequirements::class)->recordPopup((int)$data['repair_job_id'],$lines,$request->user()->id);
            if($invoiceStatus!=='draft')app(\App\Services\CcsPartRequirements::class)->check((int)$data['repair_job_id'],$lines);
            $id=DB::table('invoices')->insertGetId([
                'rules_discount_authorized_by'=>$request->attributes->get('rules_discount_authorized_by')??(app(\App\Services\CcsHumanRules::class)->owner($request->user())?$request->user()->id:($request->attributes->get('rules_discount_approval')?DB::table('ccs_rule_approvals')->where('id',$request->attributes->get('rules_discount_approval'))->value('decided_by'):null)),'rules_request_token'=>$data['initial_request_token'],'rules_payload_hash'=>$request->attributes->get('rules_walkin_hash')??app(\App\Services\CcsInvoiceInput::class)->hash($request),'invoice_number'=>'PENDING-'.Str::uuid(),'print_locale'=>$data['invoice_locale']??app(\App\Services\CcsAdministration::class)->preferences($request->user()->id)['invoice_locale'],
                'repair_job_id'=>$data['repair_job_id'],
                'status'=>$invoiceStatus,
                'is_credit_sale'=>$isCreditSale, 
                'subtotal_lkr'=>$subtotal,
                'discount_lkr'=>$discount,
                'tax_lkr'=>\App\Services\CcsInvoiceCorrectionMath::decimal($taxCents),
                'tax_rate_bps'=>$taxRate,
                'total_lkr'=>\App\Services\CcsInvoiceCorrectionMath::decimal($totalCents),
                'issued_at'=>$invoiceStatus!=='draft' ? now() : null,
                'created_at'=>now(),
                'updated_at'=>now()
            ]);
            DB::table('invoices')->where('id',$id)->update(['invoice_number'=>sprintf('CCS-I%06d',$id)]);
            $lines=app(\App\Services\CcsStockService::class)->reserve(DB::table('invoices')->where('id',$id)->first(),$lines,$request->user()->id);
            foreach($lines as $line){DB::table('invoice_items')->insert(array_merge($line,['invoice_id'=>$id,'created_at'=>now(),'updated_at'=>now()]));}
            app(\App\Services\CcsStockWarrantyService::class)->issueInvoice($id,$request->user()->id);

            return $id;
        });
        
        $request->session()->put('ccs_pos_payment.'.$invoiceId,['amount'=>$initialReceived,'method'=>$data['initial_method']??'cash','reference'=>$data['initial_reference']??'']);
        return redirect()->route('ccs.invoices.show',$invoiceId)->with('success','Draft invoice saved. Review the amount and method, then finalize to record payment.');
    }

    public function invoice(int $id)
    {
        $invoice=DB::table('invoices as i')->join('repair_jobs as j','j.id','=','i.repair_job_id')
            ->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
            ->select('i.*','j.job_number','j.is_system_walkin','j.approved_work as walkin_details','v.registration_number','v.make','v.model','c.name as customer_name','c.phone')->where('i.id',$id)->first();
        if ($invoice) \App\Services\CcsWalkInSale::applyDisplay($invoice);
        abort_unless($invoice,404);
        
        $items=DB::table('invoice_items')->where('invoice_id',$id)->get();
        
        $invoiceWarranties = DB::table('warranties as w')
            ->join('warranty_rules as r','r.id','=','w.warranty_rule_id')->where('w.repair_job_id',$invoice->repair_job_id)
            ->where('r.approved_by_owner',true)->select('w.*')->orderByDesc('w.id')->get()
            ->filter(function($entry){$terms=json_decode($entry->terms_snapshot,true);return is_array($terms)&&($terms['provisional']??true)===false;})
            ->map(function($entry){$terms=json_decode($entry->terms_snapshot,true);$entry->rule_name=$terms['name']??'Warranty';$entry->duration_months=$terms['duration_months']??null;$entry->benefits=app(\App\Services\CcsWarrantyBenefits::class)->summary($entry->id,$terms);return $entry;});
        return view('ccs.invoice',compact('invoice','items','invoiceWarranties'));
    }

    // POS credit sales and customer receipts share the Credit Ledger source.
    private function customerCreditQuery(bool $creditOnly = true)
    {
        return DB::table('invoices as i')
            ->join('repair_jobs as j', 'j.id', '=', 'i.repair_job_id')
            ->join('vehicles as v', 'v.id', '=', 'j.vehicle_id')
            ->join('customers as c', 'c.id', '=', 'v.customer_id')
            ->whereIn('i.status', ['issued', 'partially_paid', 'paid'])
            ->when($creditOnly, function ($query) {
                $query->where(function ($credit) {
                    $credit->where('i.is_credit_sale', true)->orWhereNull('i.is_credit_sale')->orWhereIn('i.status',['issued','partially_paid']);
                });
            })
            ->select('i.*', 'j.job_number', 'c.name as customer_name', 'c.nic',
                'c.phone', 'c.address', 'v.registration_number','j.is_system_walkin','j.approved_work as walkin_details');
    }

    public function purchases(Request $request)
    {
        $request->validate(['date' => ['nullable', 'date_format:Y-m-d']]);
        $selectedDateStr = $request->query('date') ?: null;
        $dateLabel = $selectedDateStr ?: __('All Dates');
        $sales = $this->customerCreditQuery(false);
        $start = $selectedDateStr ? \App\Services\CcsBusinessDate::start($selectedDateStr) : null;
        $from = $start ? \App\Services\CcsBusinessDate::utc($start) : null;
        $until = $start ? \App\Services\CcsBusinessDate::utc($start->addDay()) : null;
        $balances = DB::table('payments')->select('invoice_id')
            ->selectRaw('SUM(ROUND(amount_lkr * 100)) AS paid_cents, MAX(paid_at) AS last_paid_at')
            ->groupBy('invoice_id');
        $sales->leftJoinSub($balances, 'balance', 'balance.invoice_id', '=', 'i.id')
            ->addSelect('balance.last_paid_at')
            ->selectRaw('COALESCE(balance.paid_cents, 0) AS paid_cents')
            ->selectRaw('ROUND(i.total_lkr * 100) - COALESCE(balance.paid_cents, 0) AS balance_cents')
            ->orderByDesc('i.created_at')->orderByDesc('i.id');
        $outstandingDues = (clone $sales)->whereRaw('ROUND(i.total_lkr * 100) > COALESCE(balance.paid_cents, 0)')->get();
        $periodSales = (clone $sales)->when($start, fn ($q) => $q
            ->whereRaw('COALESCE(i.issued_at, i.created_at) >= ?', [$from])
            ->whereRaw('COALESCE(i.issued_at, i.created_at) < ?', [$until]));
        $dailySales = $periodSales->get();
        $itemsByInvoice = DB::table('invoice_items')
            ->whereIn('invoice_id', (clone $periodSales)->reorder()->select('i.id'))
            ->orderBy('id')->get()->groupBy('invoice_id');

        foreach ([$dailySales, $outstandingDues] as $records) {
            foreach ($records as $invoice) {
                \App\Services\CcsWalkInSale::applyDisplay($invoice);
                $invoice->book_items = $itemsByInvoice->get($invoice->id, collect());
                $invoice->last_payment_date = $invoice->last_paid_at
                    ? \App\Services\CcsBusinessDate::local($invoice->last_paid_at)->toDateString() : null;
                $invoice->paid_amount = $invoice->paid_cents / 100;
                $invoice->balance = max(0, $invoice->balance_cents) / 100;
                $invoice->sale_date = \App\Services\CcsBusinessDate::local($invoice->issued_at ?: $invoice->created_at)->toDateString();
            }
        }

        $ledger = DB::table('payments as p')->join('invoices as i', 'i.id', '=', 'p.invoice_id')
            ->join('repair_jobs as j', 'j.id', '=', 'i.repair_job_id')
            ->join('vehicles as v', 'v.id', '=', 'j.vehicle_id')
            ->join('customers as c', 'c.id', '=', 'v.customer_id')
            ->select('p.*', 'i.invoice_number', 'i.total_lkr', 'i.status as invoice_status', 'c.name as customer_name')
            ->selectRaw('SUM(ROUND(p.amount_lkr * 100)) OVER (PARTITION BY p.invoice_id ORDER BY p.paid_at, p.id) AS running_cents');
        $paymentHistory = DB::query()->fromSub($ledger, 'ledger')
            ->when($start, fn ($q) => $q->where('paid_at', '>=', $from)->where('paid_at', '<', $until))
            ->orderByDesc('paid_at')->orderByDesc('id')->get();
        foreach ($paymentHistory as $payment) {
            $amount = (int)round((float)$payment->amount_lkr * 100);
            $total = (int)round((float)$payment->total_lkr * 100);
            $payment->paid_at = \App\Services\CcsBusinessDate::local($payment->paid_at)->toDateTimeString();
            $payment->previous_balance = max(0, $total - $payment->running_cents + $amount) / 100;
            $payment->remaining_balance = max(0, $total - $payment->running_cents) / 100;
            $payment->payment_status = $amount < 0 ? __('Refund / reversal')
                : ($payment->invoice_status === 'void' ? __('Invoice voided')
                    : ($payment->remaining_balance > 0 ? __('Partially Paid') : __('Paid')));
        }
        $salesCents = $dailySales->sum(fn ($invoice) => (int)round((float)$invoice->total_lkr * 100));
        $totalDueCents = $outstandingDues->sum('balance_cents');
        $receiptsCents = $paymentHistory->sum(fn ($payment) => (int)round((float)$payment->amount_lkr * 100));
        return view('ccs.purchases', [
            'selectedDateStr' => $selectedDateStr, 'dateLabel' => $dateLabel,
            'dailySales' => $dailySales, 'outstandingDues' => $outstandingDues,
            'paymentHistory' => $paymentHistory, 'totalOutstandingDue' => $totalDueCents / 100,
            'salesTotal' => $salesCents / 100, 'paymentsTotal' => $receiptsCents / 100,
        ]);
    }

    public function updateInvoiceItemDetails(Request $request, int $id)
    {
        $data = $request->validate([
            'item_year' => ['nullable', 'string', 'max:50'],
            'item_condition' => ['nullable', 'string', 'max:80'],
            'item_supplier' => ['nullable', 'string', 'max:150'],
        ]);
        DB::transaction(function () use ($id, $data, $request) {
            $item = DB::table('invoice_items')->where('id', $id)->lockForUpdate()->first();
            abort_unless($item, 404);
            DB::table('invoice_items')->where('id', $id)->update([
                'item_year' => $data['item_year'] ?? null,
                'item_condition' => $data['item_condition'] ?? null,
                'item_supplier' => $data['item_supplier'] ?? null,
                'updated_at' => now(),
            ]);
            DB::table('audit_logs')->insert([
                'user_id' => $request->user()->id, 'action' => 'invoice_item_details_updated',
                'entity_type' => 'invoice_item', 'entity_id' => $id,
                'metadata' => json_encode(['invoice_id' => $item->invoice_id,
                    'before' => ['item_year' => $item->item_year, 'item_condition' => $item->item_condition, 'item_supplier' => $item->item_supplier],
                    'after' => $data]),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        });
        return back()->with('success', 'Year, condition and supplier details saved.');
    }

    // --- CREDIT LEDGER MANAGEMENT FUNCTIONS ---
    public function creditLedgerView(Request $request)
    {
        // Keep old bookmarks working; all balances and payments are in Payment Finalization.
        $data=$request->validate(['q'=>['nullable','string','max:150']]);
        $search=trim((string)($data['q']??''));
        return redirect()->route('ccs.payments.index',$search!==''?['q'=>$search]:[]);
    }

    public function searchCustomerByNic(Request $request)
    {
        $nic = trim($request->query('nic'));
        $customer = DB::table('customers')->where('nic', $nic)->whereNull('deleted_at')->first();
        
        if (!$customer) {
            return response()->json(['found' => false]);
        }

        $invoices = $this->customerCreditQuery()->where(function($q)use($customer){$q->where('c.id',$customer->id)->orWhereRaw('('.\App\Services\CcsWalkInSale::registeredCustomerSql().') = ?',[(int)$customer->id]);})->get();

        $totalOrig = 0;
        $totalPaid = 0;
        $totalBal = 0;
        $firstInvId = null;

        foreach($invoices as $inv) {
            $paid = DB::table('payments')->where('invoice_id', $inv->id)->sum('amount_lkr');
            $totalOrig += $inv->total_lkr;
            $totalPaid += $paid;
            $bal = max(0, $inv->total_lkr - $paid);
            $totalBal += $bal;
            if ($bal > 0 && !$firstInvId) {
                $firstInvId = $inv->id;
            }
        }

        if (!$firstInvId && count($invoices) > 0) {
            $firstInvId = $invoices[0]->id;
        }

        return response()->json([
            'found' => true,
            'customer' => $customer,
            'total_credit' => $totalOrig,
            'total_paid' => $totalPaid,
            'balance' => $totalBal,
            'invoice_id' => $firstInvId
        ]);
    }
}
