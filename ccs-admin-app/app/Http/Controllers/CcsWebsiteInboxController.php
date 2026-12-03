<?php
namespace App\Http\Controllers;
use App\Services\{CcsAdministration,CcsWebsiteIntake};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Schema};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class CcsWebsiteInboxController extends Controller {
 // R47 settings navigation context
 public const STATES=['new','reviewing','confirmed','in_progress','resolved','cancelled','converted'];
 private function access(Request $r): void {abort_unless(in_array(app(CcsAdministration::class)->role($r->user('web')),['owner','manager','cashier','legacy'],true),403);abort_unless(Schema::hasTable('ccs_website_requests'),503,'Run the website migration first.');}
 private function reviewHistory(int $requestId)
 {
  return DB::table('audit_logs as audit')
   ->leftJoin('users as staff', 'staff.id', '=', 'audit.user_id')
   ->where('audit.entity_type', 'website_request')
   ->where('audit.entity_id', $requestId)
   ->whereIn('audit.action', ['website_request_reviewed', 'website_request_linked', 'website_request_vehicle_saved'])
   ->orderByDesc('audit.id')
   ->select('audit.action', 'audit.metadata', 'audit.created_at', 'staff.name as staff_name');
 }
 private function reviewedRequests($query): void
 {
  $query->where('status', '<>', 'new')
   ->orWhereNotNull('customer_id')
   ->orWhereNotNull('vehicle_id')
   ->orWhereNotNull('repair_job_id')
   ->orWhereExists(function ($audit) {
    $audit->selectRaw('1')->from('audit_logs')
     ->whereColumn('audit_logs.entity_id', 'ccs_website_requests.id')
     ->where('audit_logs.entity_type', 'website_request')
     ->whereIn('audit_logs.action', ['website_request_reviewed', 'website_request_linked']);
   });
 }
 // R45: check submitted request metadata only; never call arbitrary external URLs.
 private function r45SiteStats(array $origins): array {
  if(!$origins)return [];
  $rows=DB::table('ccs_website_requests')->whereIn('source_origin',$origins)->selectRaw('source_origin, COUNT(*) AS total, MAX(id) AS newest, SUM(version) AS revisions')->groupBy('source_origin')->get()->keyBy('source_origin');
  $result=[];foreach($origins as $url){$row=$rows->get($url);$result[$url]=[(int)($row->total??0),(int)($row->newest??0),(int)($row->revisions??0)];}return $result;
 }
 private function r45SiteConfig(): array {
  $settings=app(\App\Services\CcsWebsiteSettings::class)->values();if(empty($settings['enabled']))return [];
  $urls=array_slice($settings['origins']??[],0,40);$stats=$this->r45SiteStats($urls);$out=[];foreach($urls as $url){$timing=$settings['origin_timing'][$url]??[];$out[]=['origin'=>$url,'scan'=>(int)($timing['scan']??2),'refresh'=>(int)($timing['refresh']??2),'state'=>$stats[$url]];}return $out;
 }
 public function index(Request $r)
 {
  $this->access($r);
  if($r->query('__ccs_r45_scan')==='1'){
   $validated=$r->validate(['origins'=>'required|array|min:1|max:40','origins.*'=>'required|string|max:255']);
   $values=app(\App\Services\CcsWebsiteSettings::class)->values();
   $allowed=!empty($values['enabled'])?($values['origins']??[]):[];
   $origins=array_values(array_intersect(array_unique($validated['origins']),$allowed));
   return response()->json(['states'=>$this->r45SiteStats($origins)])->header('Cache-Control','no-store, private');
  }
  $filters = $r->validate([
   'scope' => 'nullable|in:pending,reviewed',
   'q' => 'nullable|string|max:150',
   'kind' => 'nullable|in:inspection,quote,contact,warranty,complaint',
   'status' => 'nullable|in:'.implode(',', self::STATES),
   'date' => 'nullable|date_format:Y-m-d',
  ]);
  $status = $filters['status'] ?? null;
  $scope = $filters['scope'] ?? ($status && $status !== 'new' ? 'reviewed' : 'pending');

  $requests = DB::table('ccs_website_requests');
  $reviewed = function ($query): void { $this->reviewedRequests($query); };
  $pendingCount = (clone $requests)->whereNot($reviewed)->count();
  $counts = (clone $requests)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total','status');
  $reviewedCount = $counts->sum() - $pendingCount;
  $counts['new'] = $pendingCount;

  $itemsQuery = $scope === 'reviewed' ? $requests->where($reviewed) : $requests->whereNot($reviewed);
  if (($filters['q'] ?? '') !== '') {
   $itemsQuery->where(function ($query) use ($filters) {
    foreach (['public_reference','name','phone','vehicle','registration_number','reference'] as $field) {
     $query->orWhere($field, 'like', '%'.$filters['q'].'%');
    }
   });
  }
  if (!empty($filters['kind'])) $itemsQuery->where('kind', $filters['kind']);
  if ($scope === 'reviewed' && $status) $itemsQuery->where('status', $status);
  if (!empty($filters['date'])) {
   $itemsQuery->where(fn($query) => $query->where('preferred_date', $filters['date'])
    ->orWhere('confirmed_date', $filters['date']));
  }

  $items = $itemsQuery->orderByDesc('id')->paginate(20)->withQueryString();
  $panelRequest = $items->getCollection()->first(fn($item) => (string) $item->id === (string) $r->query('details')) ?? $items->first();
  $reviewHistory = $panelRequest ? $this->reviewHistory((int) $panelRequest->id)->limit(5)->get() : collect();
  $r45Sites=$this->r45SiteConfig();
  if ($r->header('X-CCS-R64-Fragment') === '1') return response()->view('ccs.partials.r64-website-fragment', compact('items', 'counts', 'reviewHistory', 'scope', 'pendingCount', 'reviewedCount','r45Sites'))->header('X-CCS-Smart-Fragment','r64')->header('Cache-Control','no-store, private');
  return view('ccs.website-inbox', compact('items', 'counts', 'reviewHistory', 'scope', 'pendingCount', 'reviewedCount','r45Sites'));
 }
 public function show(Request $r,int $id){
  $this->access($r);$item=DB::table('ccs_website_requests')->where('id',$id)->first();abort_unless($item,404);
  $query=mb_substr(trim((string)$r->query('find','')),0,150);
  $phone=app(CcsWebsiteIntake::class)->phone((string)$item->phone);
  $plate=preg_replace('/[\s-]/u','',mb_strtoupper((string)$item->registration_number));
  $customers=DB::table('customers')->whereNull('deleted_at')->get(['id','name','customer_code','phone','whatsapp'])->filter(function($c)use($query,$phone,$item){
   if((int)$item->customer_id===(int)$c->id)return true;
   if($query!=='')return collect([$c->name,$c->phone,$c->whatsapp,$c->customer_code])->contains(fn($v)=>mb_stripos((string)$v,$query)!==false)||app(CcsWebsiteIntake::class)->phone((string)$c->phone)===app(CcsWebsiteIntake::class)->phone($query);
   $contacts=array_filter([$this->reviewPhone($item->phone),$this->reviewPhone($item->whatsapp??'')]);
   return in_array($this->reviewPhone($c->phone),$contacts,true)||in_array($this->reviewPhone($c->whatsapp),$contacts,true)||$this->reviewName($c->name)===$this->reviewName($item->name);
  });
  $vehicles=DB::table('vehicles as v')->join('customers as c','c.id','=','v.customer_id')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->get(['v.id','v.registration_number','v.make','v.model','v.customer_id','c.name','c.customer_code','c.phone'])->filter(function($v)use($customers,$query,$plate,$item){return (int)$v->id===(int)$item->vehicle_id||$customers->contains('id',$v->customer_id)||($query!==''?mb_stripos($v->registration_number,$query)!==false:($plate!==''&&preg_replace('/[\s-]/u','',mb_strtoupper($v->registration_number))===$plate));})->sortByDesc(fn($v)=>((int)$v->id===(int)$item->vehicle_id))->take(30)->values();
  $extraIds=$vehicles->pluck('customer_id');
  $customers=$customers->merge(DB::table('customers')->whereIn('id',$extraIds)->whereNull('deleted_at')->get(['id','name','customer_code','phone','whatsapp']))->unique('id')->sortByDesc(fn($c)=>(int)$c->id===(int)$item->customer_id)->take(30)->values();
  $linkedJob=$item->repair_job_id?DB::table('repair_jobs')->where('id',$item->repair_job_id)->whereNull('deleted_at')->first():null;
  $reviewHistory = $this->reviewHistory($id)->paginate(20, ['*'], 'review_page')->withQueryString()->fragment('review-history');
  $reviewCandidates=$r->session()->get('errors')?->has('review_customer')?$this->reviewCandidates($item):collect();
  return view('ccs.website-request',compact('item','vehicles','customers','query','linkedJob','reviewHistory','reviewCandidates'));
 }
 // Serialize customer creation with normal staff customer writes and website conversions.
 private function lockCustomerWrites(): void
 {
  if(Schema::hasTable('ccs_rules_mutex'))app(\App\Services\CcsHumanRules::class)->lock();
 }
 private function reviewPhone($raw): string
 {
  $phone=app(CcsWebsiteIntake::class)->phone((string)$raw);
  if(str_starts_with($phone,'0094'))$phone=substr($phone,2);
  if(preg_match('/^[1-9][0-9]{8}$/D',$phone))$phone='94'.$phone;
  return preg_match('/^[1-9][0-9]{7,14}$/D',$phone)?$phone:'';
 }
 private function reviewName($raw): string
 {
  return mb_strtolower(trim(preg_replace('/\s+/u',' ',(string)$raw)));
 }
 private function reviewCandidates(object $item)
 {
  $contacts=array_values(array_unique(array_filter([$this->reviewPhone($item->phone),$this->reviewPhone($item->whatsapp??'')])));
  $query=DB::table('customers')->whereNull('deleted_at');
  if(Schema::hasColumn('customers','is_system_walkin'))$query->where('is_system_walkin',false);
  return $query->get(['id','name','phone','whatsapp','customer_code'])->filter(fn($customer)=>
   in_array($this->reviewPhone($customer->phone),$contacts,true)||in_array($this->reviewPhone($customer->whatsapp),$contacts,true))->values();
 }
 private function r87NewCustomerEmail(Request $r,object $item): ?string {
  $raw=$r->input('customer_email',$r->input('booking_email',$item->email??null));
  \Illuminate\Support\Facades\Validator::make(['customer_email'=>$raw],['customer_email'=>'nullable|string|max:254'])->validate();
  $email=\App\Services\CcsVerifiedEmail::normalize($raw);
  \Illuminate\Support\Facades\Validator::make(['customer_email'=>$email?:null],['customer_email'=>\App\Services\CcsFeaturesR87::emailRule()])->validate();
  return $email?:null;
 }
 private function reviewedCustomerId(Request $r,object $item,array $data): array
 {
  if($item->customer_id){
   $query=DB::table('customers')->where('id',$item->customer_id)->whereNull('deleted_at');
   if(Schema::hasColumn('customers','is_system_walkin'))$query->where('is_system_walkin',false);
   if(!$query->exists())throw ValidationException::withMessages(['review_customer'=>'The linked customer is no longer active. Review the customer record before saving.']);
   return [(int)$item->customer_id,'linked'];
  }
  $name=trim((string)$item->name);$phone=$this->reviewPhone($item->phone);$wa=$this->reviewPhone($item->whatsapp??'');
  if($name===''||mb_strlen($name)>150||$phone===''||(!empty($item->whatsapp)&&$wa===''))throw ValidationException::withMessages(['review_customer'=>'The submitted customer details are incomplete. Verify the name and contact numbers in Customer & vehicle before saving.']);
  $matches=$this->reviewCandidates($item);
  if(!empty($data['review_customer_id'])){
   $chosen=$matches->first(fn($c)=>(int)$c->id===(int)$data['review_customer_id']);
   if(!$chosen||!$r->boolean('review_customer_verified'))throw ValidationException::withMessages(['review_customer'=>'Choose a matching customer and confirm their identity before linking.']);
   return [(int)$chosen->id,'matched'];
  }
  if($matches->count()===1&&$this->reviewName($matches->first()->name)===$this->reviewName($name))return [(int)$matches->first()->id,'matched'];
  if($matches->isNotEmpty())throw ValidationException::withMessages(['review_customer'=>'A customer already uses one of these contact numbers. Verify and choose the correct customer to avoid duplicates.']);
  $customerId=DB::table('customers')->insertGetId(['customer_code'=>'PENDING-'.Str::uuid(),'name'=>$name,'phone'=>$phone,'whatsapp'=>$wa?:null,'email'=>$this->r87NewCustomerEmail($r,$item),'created_at'=>now(),'updated_at'=>now()]);
  DB::table('customers')->where('id',$customerId)->update(['customer_code'=>sprintf('CCS-C%06d',$customerId)]);
  app(CcsAdministration::class)->audit($r->user('web')->id,'customer_registered','customer',$customerId,['source'=>'website_review','request_id'=>$item->id]);
  return [(int)$customerId,'created'];
 }
 public function update(Request $r,int $id){
  $this->access($r);$d=$r->validate(['version'=>'required|integer|min:1','status'=>'required|in:'.implode(',',self::STATES),'internal_notes'=>'nullable|string|max:5000','confirmed_date'=>'nullable|date_format:Y-m-d','confirmed_time'=>'nullable|date_format:H:i','booking_email'=>'sometimes|nullable|email:rfc|max:254','booking_notify'=>'sometimes|boolean','booking_action'=>'nullable|in:review,cancel_no_response','review_customer_id'=>'nullable|integer|min:1','review_customer_verified'=>'nullable|boolean']);
  if($d['status']==='confirmed'&&(empty($d['confirmed_date'])||empty($d['confirmed_time'])))throw ValidationException::withMessages(['confirmed_date'=>'Confirm both the date and time after agreeing with the customer.']);
  $action = $r->input('booking_action');
  if ($action === 'review') $d['status'] = 'reviewing';
  if ($action === 'cancel_no_response') {
   $d['status'] = 'cancelled';
   $reason = 'Customer did not respond to follow-ups.';
   if (!str_contains((string)($d['internal_notes'] ?? ''), $reason)) $d['internal_notes'] = trim(($d['internal_notes'] ?? '')."\nCancellation reason: ".$reason);
  }
  $notify = $r->boolean('booking_notify') || in_array($action, ['review','cancel_no_response'], true);
  if ($notify && !in_array($d['status'], ['new','reviewing','confirmed','cancelled'], true)) {
   throw ValidationException::withMessages(['status'=>'Choose Reviewing, Confirmed or Cancelled before notifying the customer.']);
  }
  $saved = DB::transaction(function()use($r,$id,$d,$notify){$this->lockCustomerWrites();$item=DB::table('ccs_website_requests')->where('id',$id)->lockForUpdate()->first();abort_unless($item,404);if((int)$item->version!==(int)$d['version'])throw ValidationException::withMessages(['version'=>'Another staff member updated this request. Refresh before saving.']);
   if($d['status']==='converted'&&!$item->repair_job_id)throw ValidationException::withMessages(['status'=>'Use the Link / Create Job action before marking converted.']);
   $email = array_key_exists('booking_email', $d) ? $d['booking_email'] : ($item->email ?? null);
   $canNotify = $notify && (bool)$item->contact_consent;
   $recipient = $canNotify ? app(\App\Services\CcsWebsiteBookingConfirmation::class)->recipient($item) : '';

   if($item->status==='new'&&$d['status']==='new')$d['status']='reviewing';
   $changes = ['status'=>$d['status'],'internal_notes'=>$d['internal_notes']??null,'confirmed_date'=>$d['confirmed_date']??null,'confirmed_time'=>$d['confirmed_time']??null,'updated_by'=>$r->user('web')->id,'version'=>$item->version+1,'updated_at'=>now()];
   $customerResult='unchanged';
   if($d['status']!=='cancelled'){
    [$customerId,$customerResult]=$this->reviewedCustomerId($r,$item,$d);
    $changes['customer_id']=$customerId;
   }
   if (array_key_exists('booking_email', $d) && Schema::hasColumn('ccs_website_requests','email')) {
    $changes['email'] = $email;
   }
   $affected = DB::table('ccs_website_requests')->where('id',$id)->where('version',$item->version)->update($changes);
   if ($affected !== 1) {
    throw ValidationException::withMessages(['version'=>'Another staff member updated this request. Refresh before saving.']);
   }app(CcsAdministration::class)->audit($r->user('web')->id,'website_request_reviewed','website_request',$id,[
    'from'=>$item->status,
    'to'=>$d['status'],
    'customer_id'=>$changes['customer_id']??$item->customer_id,
    'customer_result'=>$customerResult,
    'notes_changed'=>($item->internal_notes ?? null) !== ($d['internal_notes'] ?? null),
    'notes'=>$d['internal_notes'] ?? null,
    'confirmed_date'=>$d['confirmed_date'] ?? null,
    'confirmed_time'=>$d['confirmed_time'] ?? null,
   ]);
   return [(object) array_replace((array) $item, $changes), $recipient, $canNotify?$email:null, $customerResult, (string)$item->status, (string)($item->confirmed_date??''), (string)($item->confirmed_time??'')];
  },3);

  $customerResult=$saved[3];
  $success=match($customerResult){'created'=>'Review saved. Customer added to the database.','matched'=>'Review saved. Existing customer linked.','linked'=>'Review saved. Customer record remains linked.',default=>'Review saved.'};
  $response = back()->with('success',$action === 'cancel_no_response' ? 'Request cancelled because the customer did not respond.' : $success);
  \App\Services\CcsR57Notifications::websiteStatus($saved[0],$saved[4],$action,$saved[5],$saved[6]);
  return $response;
 }
 public function saveRequestCustomer(Request $r, int $id)
 {
    $this->access($r);
    $data = $r->validate([
        'version'=>'required|integer|min:1',
        'customer_name'=>'required|string|max:150',
        'phone'=>'required|string|max:30',
        'whatsapp'=>'nullable|string|max:30',
        'phone_is_whatsapp'=>'nullable|boolean',
    ]);
    $name = trim($data['customer_name']);
    $intake = app(CcsWebsiteIntake::class);
    $phone = $intake->phone($data['phone']);
    $whatsapp = $r->boolean('phone_is_whatsapp') ? $phone : $intake->phone((string)($data['whatsapp'] ?? ''));
    if ($name === '') throw ValidationException::withMessages(['customer_name'=>'Enter the customer name.']);
    if (!preg_match('/^[1-9][0-9]{7,14}$/D', $phone)) throw ValidationException::withMessages(['phone'=>'Confirm a valid customer phone number.']);
    if (!empty($data['whatsapp']) && !$r->boolean('phone_is_whatsapp') && !preg_match('/^[1-9][0-9]{7,14}$/D', $whatsapp)) {
        throw ValidationException::withMessages(['whatsapp'=>'Enter a valid optional WhatsApp number.']);
    }

    $customerId = DB::transaction(function () use ($r, $id, $data, $name, $phone, $whatsapp, $intake) {
        $this->lockCustomerWrites();
        $item = DB::table('ccs_website_requests')->where('id', $id)->lockForUpdate()->first();
        abort_unless($item, 404);
        if ($item->repair_job_id || $item->customer_id || (int)$item->version !== (int)$data['version']) {
            throw ValidationException::withMessages(['customer_name'=>'This request was updated already. Reload it and select its saved customer.']);
        }
        $contacts = array_values(array_filter([$phone, $whatsapp]));
        $duplicate = DB::table('customers')->whereNull('deleted_at')->get(['phone','whatsapp'])
            ->contains(fn ($customer) => in_array($intake->phone((string)$customer->phone), $contacts, true)
                || in_array($intake->phone((string)$customer->whatsapp), $contacts, true));
        if ($duplicate) {
            throw ValidationException::withMessages(['phone'=>'A customer already uses this phone or WhatsApp number. Search and select that customer.']);
        }

        $customerId = DB::table('customers')->insertGetId([
            'customer_code'=>'PENDING-'.Str::uuid(), 'name'=>$name, 'phone'=>$phone,
            'whatsapp'=>$whatsapp ?: null, 'email'=>$this->r87NewCustomerEmail($r,$item), 'created_at'=>now(), 'updated_at'=>now(),
        ]);
        DB::table('customers')->where('id', $customerId)->update(['customer_code'=>sprintf('CCS-C%06d', $customerId)]);
        $updated = DB::table('ccs_website_requests')->where('id', $id)->where('version', $item->version)
            ->update(['customer_id'=>$customerId,'version'=>$item->version+1,'updated_by'=>$r->user('web')->id,'updated_at'=>now()]);
        if ($updated !== 1) throw ValidationException::withMessages(['customer_name'=>'The request changed. Reload it and try again.']);
        app(CcsAdministration::class)->audit($r->user('web')->id, 'customer_registered', 'customer', $customerId,
            ['source'=>'website_review','request_id'=>$id]);
        return $customerId;
    });

    return redirect()->route('ccs.website.show', ['id'=>$id, 'find'=>sprintf('CCS-C%06d', $customerId)]+($r->query('ccs_settings')==='1'?['ccs_settings'=>'1']:[]))
        ->withInput(['customer_id'=>$customerId] + $r->only(['registration_number','make','model','manufacture_year','plate_kind','province','chassis_number']))
        ->with('success', 'Customer saved. Select or add their vehicle to create the job card.');
 }
 public function saveVehicle(Request $r,int $id){
  $this->access($r);
  $d=$r->validate(['version'=>'required|integer|min:1','customer_id'=>'nullable|integer|min:1','create_customer'=>'nullable|boolean','vehicle_verified'=>'accepted','customer_name'=>'nullable|string|max:150','phone'=>'nullable|string|max:30','registration_number'=>'required|string|max:30','make'=>'required|string|max:80','model'=>'required|string|max:100','manufacture_year'=>'nullable|integer|between:1950,2100','chassis_number'=>'nullable|string|max:80','colour'=>'nullable|string|max:40']);
  DB::transaction(function()use($r,$id,$d){
   $this->lockCustomerWrites();
   $item=DB::table('ccs_website_requests')->where('id',$id)->lockForUpdate()->first();abort_unless($item,404);
   if((int)$item->version!==(int)$d['version'])throw ValidationException::withMessages(['version'=>'Request changed. Refresh before saving the vehicle.']);
   if($item->vehicle_id)throw ValidationException::withMessages(['vehicle_id'=>'A vehicle is already linked to this request. Refresh the page.']);
   $plate=mb_strtoupper(preg_replace('/\s+/u',' ',trim($d['registration_number'])));$norm=preg_replace('/[\s-]/u','',$plate);
   if(DB::table('vehicles')->whereRaw("UPPER(REPLACE(REPLACE(registration_number,' ',''),'-','')) = ?",[$norm])->exists())throw ValidationException::withMessages(['registration_number'=>'This plate already exists. Choose the existing vehicle instead.']);
   if(!empty($d['customer_id'])){$customerId=(int)$d['customer_id'];abort_unless(DB::table('customers')->where('id',$customerId)->whereNull('deleted_at')->exists(),422,'Choose an active customer.');}
   else{
    if(!$r->boolean('create_customer')||empty(trim((string)($d['customer_name']??'')))||empty($d['phone']))throw ValidationException::withMessages(['customer_id'=>'Select an existing customer or confirm the new customer details.']);
    $phone=app(CcsWebsiteIntake::class)->phone($d['phone']);if(!preg_match('/^[1-9][0-9]{7,14}$/D',$phone))throw ValidationException::withMessages(['phone'=>'Enter a valid customer phone number.']);
    $matches=DB::table('customers')->whereNull('deleted_at')->get(['id','phone','whatsapp'])->contains(fn($c)=>app(CcsWebsiteIntake::class)->phone((string)$c->phone)===$phone||app(CcsWebsiteIntake::class)->phone((string)$c->whatsapp)===$phone);
    if($matches)throw ValidationException::withMessages(['customer_id'=>'A customer with this phone number already exists. Select that customer.']);
    $customerId=DB::table('customers')->insertGetId(['name'=>trim($d['customer_name']),'phone'=>$phone,'email'=>$this->r87NewCustomerEmail($r,$item),'customer_code'=>'PENDING-'.Str::uuid(),'created_at'=>now(),'updated_at'=>now()]);DB::table('customers')->where('id',$customerId)->update(['customer_code'=>sprintf('CCS-C%06d',$customerId)]);
    app(CcsAdministration::class)->audit($r->user('web')->id,'customer_registered','customer',$customerId,['source'=>'website_review']);
   }
   $vehicleId=DB::table('vehicles')->insertGetId(['customer_id'=>$customerId,'registration_number'=>$plate,'make'=>trim($d['make']),'model'=>trim($d['model']),'manufacture_year'=>$d['manufacture_year']??null,'chassis_number'=>$d['chassis_number']??null,'colour'=>$d['colour']??null,'vehicle_code'=>'PENDING-'.Str::uuid(),'created_at'=>now(),'updated_at'=>now()]);DB::table('vehicles')->where('id',$vehicleId)->update(['vehicle_code'=>sprintf('CCS-V%06d',$vehicleId)]);
   DB::table('ccs_website_requests')->where('id',$id)->where('version',$item->version)->update(['customer_id'=>$customerId,'vehicle_id'=>$vehicleId,'updated_by'=>$r->user('web')->id,'version'=>$item->version+1,'updated_at'=>now()]);
   app(CcsAdministration::class)->audit($r->user('web')->id,'website_request_vehicle_saved','website_request',$id,['vehicle_id'=>$vehicleId,'customer_id'=>$customerId]);
  });
  return redirect()->route('ccs.website.show',['id'=>$id]+($r->query('ccs_settings')==='1'?['ccs_settings'=>'1']:[]))->with('success','Customer and vehicle saved. Create a job card separately when ready.');
 }
 public function convert(Request $r,int $id){
  $r->merge(['website_action'=>$r->input('website_action') ?? $r->input('request_workflow_action')]);
  $r->validate(['website_action'=>'required_with:request_workflow_action|nullable|in:customer,vehicle,job']);
  if ($r->input('request_workflow_action', $r->input('website_action')) === 'customer') {
   $this->access($r);
   return $this->saveRequestCustomer($r, $id);
  }
  $this->access($r);$d=$r->validate(['version'=>'required|integer|min:1','confirm'=>'accepted','existing_job_id'=>'nullable|integer|min:1','vehicle_id'=>'nullable|integer|min:1','customer_id'=>'nullable|integer|min:1','create_customer'=>'nullable|boolean','customer_name'=>'nullable|string|max:150','phone'=>'nullable|string|max:30','whatsapp'=>'nullable|string|max:30','phone_is_whatsapp'=>'nullable|boolean','registration_number'=>'nullable|string|max:30','make'=>'nullable|string|max:80','model'=>'nullable|string|max:100','manufacture_year'=>'nullable|integer|between:1950,2100']);
  $vehicleOnly = $r->input('website_action') === 'vehicle';
  $jobId=DB::transaction(function()use($r,$id,$d,$vehicleOnly){
   $this->lockCustomerWrites();
   $item=DB::table('ccs_website_requests')->where('id',$id)->lockForUpdate()->first();abort_unless($item,404);if($item->repair_job_id){
    if($vehicleOnly)throw ValidationException::withMessages(['registration_number'=>'This request is already linked to a job.']);
    return (int)$item->repair_job_id;
   }
   if ($vehicleOnly && ($item->vehicle_id || !empty($d['existing_job_id']) || !empty($d['vehicle_id']))) {
    throw ValidationException::withMessages(['registration_number'=>'A vehicle is already selected or saved for this request. Use it in the existing vehicle form.']);
   }
   if((int)$item->version!==(int)$d['version'])throw ValidationException::withMessages(['version'=>'Request changed. Refresh before linking a job.']);
   if($item->vehicle_id && empty($d['existing_job_id'])){ $d['vehicle_id']=$item->vehicle_id; } /* website_request_uses_saved_vehicle */
   if(!empty($d['existing_job_id'])){$job=DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')->where('j.id',$d['existing_job_id'])->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->first(['j.id','v.id as vehicle_id','v.customer_id']);abort_unless($job,422,'Choose an active existing job.');$vehicleId=$job->vehicle_id;$customerId=$job->customer_id;$jobId=$job->id;}
   else{
    if(!empty($d['vehicle_id'])){$vehicle=DB::table('vehicles as v')->join('customers as c','c.id','=','v.customer_id')->where('v.id',$d['vehicle_id'])->whereNull('v.deleted_at')->whereNull('c.deleted_at')->first(['v.id','v.customer_id']);abort_unless($vehicle,422,'Choose an active vehicle.');$vehicleId=$vehicle->id;$customerId=$vehicle->customer_id;}
    else{
     foreach(['registration_number','make','model'] as $field)if(empty(trim((string)($d[$field]??''))))throw ValidationException::withMessages([$field=>'Confirm the plate, make and model before creating a vehicle.']);
     $plate=mb_strtoupper(preg_replace('/\s+/u',' ',trim($d['registration_number'])));$norm=preg_replace('/[\s-]/u','',$plate);
     if(DB::table('vehicles')->whereRaw("UPPER(REPLACE(REPLACE(registration_number,' ',''),'-','')) = ?",[$norm])->exists())throw ValidationException::withMessages(['registration_number'=>'This plate already exists (possibly archived). Select/review its existing record.']);
     if(!empty($d['customer_id'])){$customerId=(int)$d['customer_id'];abort_unless(DB::table('customers')->where('id',$customerId)->whereNull('deleted_at')->exists(),422,'Choose an active customer.');}
     else{
      if(!$r->boolean('create_customer')||empty(trim((string)($d['customer_name']??'')))||empty($d['phone']))throw ValidationException::withMessages(['customer_id'=>'Select an existing customer or explicitly confirm creation with a verified name and phone.']);
      $phone=app(CcsWebsiteIntake::class)->phone($d['phone']);if(!preg_match('/^[1-9][0-9]{7,14}$/D',$phone))throw ValidationException::withMessages(['phone'=>'Confirm a valid customer phone number.']);
      $matches=DB::table('customers')->whereNull('deleted_at')->get(['id','phone','whatsapp'])->contains(fn($c)=>app(CcsWebsiteIntake::class)->phone((string)$c->phone)===$phone||app(CcsWebsiteIntake::class)->phone((string)$c->whatsapp)===$phone);
      if($matches)throw ValidationException::withMessages(['customer_id'=>'A customer with this contact number exists. Search and select that customer instead of creating a duplicate.']);
      $whatsapp = null;
      if (!empty($d['phone_is_whatsapp'])) {
       $whatsapp = $phone;
      } elseif (isset($d['whatsapp']) && trim($d['whatsapp']) !== '') {
       $whatsapp = app(\App\Services\CcsWebsiteIntake::class)->phone($d['whatsapp']);
       if (!preg_match('/^[1-9][0-9]{7,14}$/D', $whatsapp)) {
        throw \Illuminate\Validation\ValidationException::withMessages(['whatsapp'=>'Enter a valid optional WhatsApp number.']);
       }
      }
      $customerId=DB::table('customers')->insertGetId(['name'=>trim($d['customer_name']),'phone'=>$phone,'whatsapp'=>$whatsapp,'email'=>$this->r87NewCustomerEmail($r,$item),'customer_code'=>'PENDING-'.Str::uuid(),'created_at'=>now(),'updated_at'=>now()]);DB::table('customers')->where('id',$customerId)->update(['customer_code'=>sprintf('CCS-C%06d',$customerId)]);
      app(CcsAdministration::class)->audit($r->user('web')->id,'customer_registered','customer',$customerId,['source'=>'website_review']);
     }
     $vehicleId=DB::table('vehicles')->insertGetId(['customer_id'=>$customerId,'registration_number'=>$plate,'make'=>$d['make'],'model'=>mb_strtoupper(trim($d['model']), 'UTF-8'),'manufacture_year'=>$d['manufacture_year']??null,'vehicle_code'=>'PENDING-'.Str::uuid(),'created_at'=>now(),'updated_at'=>now()]);DB::table('vehicles')->where('id',$vehicleId)->update(['vehicle_code'=>sprintf('CCS-V%06d',$vehicleId)]);
    }
    if ($vehicleOnly) {
     DB::table('ccs_website_requests')->where('id',$id)->update([
      'vehicle_id'=>$vehicleId,'customer_id'=>$customerId,'updated_by'=>$r->user('web')->id,
      'version'=>$item->version+1,'updated_at'=>now(),
     ]);
     app(CcsAdministration::class)->audit($r->user('web')->id,'website_request_vehicle_saved','website_request',$id,['vehicle_id'=>$vehicleId]);
     return null;
    }
    $jobId=DB::table('repair_jobs')->insertGetId(['vehicle_id'=>$vehicleId,'job_number'=>'PENDING-'.Str::uuid(),'status'=>$item->status==='confirmed'?'inspection_booked':'new_enquiry','complaint'=>$item->message?:'Website '.$item->kind.' request '.$item->public_reference,'service_type'=>mb_substr($item->service?:'Website inspection / enquiry',0,120),'job_category'=>'parts_other','received_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);DB::table('repair_jobs')->where('id',$jobId)->update(['job_number'=>sprintf('CCS-J%06d',$jobId)]);
    app(CcsAdministration::class)->audit($r->user('web')->id,'repair_job_created','repair_job',$jobId,['source'=>'website_review','request_id'=>$id,'technician'=>null]);
   }
   DB::table('ccs_website_requests')->where('id',$id)->update(['repair_job_id'=>$jobId,'vehicle_id'=>$vehicleId,'customer_id'=>$customerId,'status'=>'converted','updated_by'=>$r->user('web')->id,'version'=>$item->version+1,'updated_at'=>now()]);app(CcsAdministration::class)->audit($r->user('web')->id,'website_request_linked','website_request',$id,['repair_job_id'=>$jobId]);return (int)$jobId;
  });
  if ($vehicleOnly) {
   return redirect()->to(route('ccs.website.show',['id'=>$id]+($r->query('ccs_settings')==='1'?['ccs_settings'=>'1']:[])).'#web-registered-vehicle')
    ->with('success','Vehicle saved. It is selected below for creating a Job Card.');
  }
  return redirect()->route('ccs.jobs',['job_id'=>$jobId])->with('success','Website request linked to the job. Review the job before using POS.');
 }
}
