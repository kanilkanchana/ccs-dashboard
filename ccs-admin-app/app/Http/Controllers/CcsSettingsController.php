<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Services\CcsAdministration;
class CcsSettingsController extends Controller {
 public function uiMode(Request $request){
  $data=$request->validate(['ui_mode'=>'required|in:desktop,touch']);$admin=app(CcsAdministration::class);$prefs=$admin->preferences($request->user()->id);$prefs['touch_mode']=$data['ui_mode']==='touch';
  DB::table('ccs_staff_preferences')->updateOrInsert(['user_id'=>$request->user()->id],['preferences'=>json_encode($prefs),'created_at'=>now(),'updated_at'=>now()]);
  $admin->audit($request->user()->id,'staff_ui_mode_saved','user',$request->user()->id,['ui_mode'=>$data['ui_mode']]);
  return redirect()->to(url($data['ui_mode']==='touch'?'/t/settings':'/ccs/settings'))->with('success','UI mode saved.');
 }
 public function index(Request $request){$admin=app(CcsAdministration::class);$preferences=$admin->preferences($request->user()->id);$owner=$admin->owner($request->user());$idle=$admin->setting('idle_minutes',60);$staffUsers=null;$staffStats=null;if($owner){$staffUsers=DB::table('users')->whereNull('ccs_archived_at')->select('id','name','email','ccs_role','ccs_active')->orderBy('name')->paginate(15,['*'],'staff_page');$staffStats=DB::table('users')->whereNull('ccs_archived_at')->selectRaw('COUNT(*) AS total, SUM(CASE WHEN ccs_active = 1 THEN 1 ELSE 0 END) AS active, SUM(CASE WHEN ccs_active = 0 THEN 1 ELSE 0 END) AS disabled')->first();}return view('ccs.settings',compact('preferences','owner','idle','staffUsers','staffStats'));}
 public function language(Request $request){$data=$request->validate(['language'=>['required',Rule::in(array_keys(config('ccs_admin.locales')))]]);$request->session()->put('ccs_language',$data['language']);$response=$request->expectsJson()?response()->json(['language'=>$data['language']]):back();return $response->cookie('ccs_language',$data['language'],525600,null,null,$request->isSecure(),true);}
 public function theme(Request $request){
  $data=$request->validate(['custom_accent'=>'nullable|boolean','accent_color'=>['nullable','regex:/^#[0-9a-fA-F]{6}$/'],'accent_brightness'=>'nullable|integer|min:40|max:100','theme'=>['required',Rule::in(['light','dark'])]]);
  DB::transaction(function()use($request,$data){$row=DB::table('ccs_staff_preferences')->where('user_id',$request->user()->id)->lockForUpdate()->first();$prefs=$row?(json_decode($row->preferences,true)?:[]):[];$prefs['theme']=$data['theme'];foreach(['custom_accent','accent_color','accent_brightness'] as $k){if(array_key_exists($k,$data))$prefs[$k]=$k==='custom_accent'?(bool)$data[$k]:$data[$k];}DB::table('ccs_staff_preferences')->updateOrInsert(['user_id'=>$request->user()->id],['preferences'=>json_encode($prefs),'created_at'=>$row->created_at??now(),'updated_at'=>now()]);});
  app(CcsAdministration::class)->audit($request->user()->id,'staff_theme_saved','user',$request->user()->id,['theme'=>$data['theme']]);
  return back()->with('success',__('Theme saved.'))->with('ccs_r102_theme_notice',true);
 }
 public function preferences(Request $request){
  $data=$request->validate(['touch_mode'=>'nullable|boolean','scanner'=>'required|in:camera,reader,manual','paper'=>'required|in:a4,80mm,58mm','invoice_locale'=>['required',Rule::in(array_keys(config('ccs_admin.locales')))],'label_width'=>'required|integer|min:25|max:100','label_height'=>'required|integer|min:15|max:100','notify_jobs'=>'nullable|boolean','notify_stock'=>'nullable|boolean','notify_warranty'=>'nullable|boolean','notify_claims'=>'nullable|boolean']);
  foreach(['notify_jobs','notify_stock','notify_warranty','notify_claims'] as $key)$data[$key]=$request->boolean($key);
  $data=array_merge(app(CcsAdministration::class)->preferences($request->user()->id),$data);
  DB::table('ccs_staff_preferences')->updateOrInsert(['user_id'=>$request->user()->id],['preferences'=>json_encode($data),'created_at'=>now(),'updated_at'=>now()]);app(CcsAdministration::class)->audit($request->user()->id,'staff_preferences_saved','user',$request->user()->id);return back()->with('success','Preferences saved.');
 }
 public function inputMethod(Request $request){
  $data=$request->validate(['input_method'=>'required|in:english,phonetic,wijesekara']);
  DB::transaction(function()use($request,$data){
   $row=DB::table('ccs_staff_preferences')->where('user_id',$request->user()->id)->lockForUpdate()->first();
   $prefs=$row?(json_decode($row->preferences,true)?:[]):[];$prefs['input_method']=$data['input_method'];
   DB::table('ccs_staff_preferences')->updateOrInsert(['user_id'=>$request->user()->id],['preferences'=>json_encode($prefs),'created_at'=>$row->created_at??now(),'updated_at'=>now()]);
  });
  if($request->expectsJson())return response()->json(['input_method'=>$data['input_method']])->header('Cache-Control','no-store');
  return back()->with('success','Keyboard input method saved.');
 }
 public function security(Request $request){abort_unless(app(CcsAdministration::class)->owner($request->user()),403);$data=$request->validate(['idle_minutes'=>'required|integer|min:15|max:240']);DB::table('ccs_system_settings')->updateOrInsert(['key'=>'idle_minutes'],['value'=>json_encode((int)$data['idle_minutes']),'created_at'=>now(),'updated_at'=>now()]);app(CcsAdministration::class)->audit($request->user()->id,'security_settings_saved','setting',null,$data);return back()->with('success','Session timeout saved.');}
 public function users(Request $request){
  abort_unless(app(CcsAdministration::class)->owner($request->user()),403);
  $data=$request->validate(['q'=>'nullable|string|max:150','status'=>'nullable|in:active,inactive']);
  $admin=app(CcsAdministration::class);
  $query=DB::table('users')->whereNull('ccs_archived_at')->orderBy('name');
  if(!empty($data['q']))$query->where(fn($q)=>$q->where('name','like','%'.$data['q'].'%')->orWhere('email','like','%'.$data['q'].'%'));
  if(!empty($data['status']))$query->where('ccs_active',$data['status']==='active');
  $users=$query->get(['id','name','email','ccs_role','ccs_active','ccs_archived_at']);
  $groups=['cashier'=>$users->filter(fn($u)=>$admin->role($u)==='cashier'),'technician'=>$users->filter(fn($u)=>$admin->role($u)==='technician'),'manager'=>$users->filter(fn($u)=>in_array($admin->role($u),['manager','owner'],true))];
  $staffLogs=DB::table('audit_logs as a')->leftJoin('users as u','a.user_id','=','u.id')->where(fn($q)=>$q->where('a.action','like','staff_%')->orWhere('a.action','like','technician_%')->orWhere('a.action','owner_password_changed'))->orderByDesc('a.id')->limit(25)->get(['a.created_at','a.action','a.entity_id','u.name as actor']);
  return view('ccs.staff-users',compact('groups','staffLogs'));
 }
 private function removeStaffAccount(Request $request){
  $data=$request->validate(['id'=>'required|integer|min:1','confirm_remove'=>'required|accepted','current_password'=>'required|current_password:web']);
  DB::transaction(function()use($request,$data){
   $staff=DB::table('users')->where('id',$data['id'])->lockForUpdate()->first();abort_unless($staff,404);
   if((int)$staff->id===(int)$request->user()->id)throw ValidationException::withMessages(['confirm_remove'=>'You cannot delete your own owner account.']);
   if($staff->ccs_archived_at!==null)return;
   DB::table('users')->where('id',$staff->id)->update(['ccs_archived_at'=>now(),'ccs_active'=>false,'ccs_session_version'=>(int)$staff->ccs_session_version+1,'remember_token'=>null,'updated_at'=>now()]);
   DB::table('sessions')->where('user_id',$staff->id)->delete();
   app(CcsAdministration::class)->audit($request->user()->id,'staff_account_removed','user',$staff->id,['role'=>$staff->ccs_role]);
  },3);
  return redirect()->route('ccs.settings.users')->with('success','Staff record removed and sign-in revoked. Historical job and audit references retained.');
 }
 public function saveUser(Request $request){
  $admin=app(CcsAdministration::class);abort_unless($admin->owner($request->user()),403);
  if($request->input('staff_action')==='remove')return $this->removeStaffAccount($request);
  $data=$request->validate(['id'=>['nullable','integer',Rule::exists('users','id')->whereNull('ccs_archived_at')],'name'=>'required|string|max:150','role'=>'required|in:owner,manager,cashier,technician','active'=>'required|boolean']);
  $name=trim($data['name']);if($name==='')throw ValidationException::withMessages(['name'=>'Enter a name.']);
  $tech=$data['role']==='technician';
  if(!$tech){$request->merge(['email'=>mb_strtolower(trim((string)$request->input('email')))]);$data+=$request->validate(['email'=>['required','email','max:255',Rule::unique('users','email')->ignore($data['id']??null)],'password'=>['nullable','string','min:6','max:128','confirmed']]);}
  DB::transaction(function()use($request,$data,$name,$tech,$admin){
   $existing=isset($data['id'])?DB::table('users')->where('id',$data['id'])->whereNull('ccs_archived_at')->lockForUpdate()->first():null;
   if(isset($data['id'])&&!$existing)throw ValidationException::withMessages(['id'=>'Staff record is no longer available.']);
   $wasOwner=$existing&&$admin->role($existing)==='owner';$wasTech=$existing&&$admin->role($existing)==='technician';
   if(($data['role']==='owner')!==$wasOwner)throw ValidationException::withMessages(['role'=>'Owner privileges cannot be created or transferred here.']);
   if($wasOwner&&($data['email']!==mb_strtolower($existing->email)||(!$request->boolean('active')&&(int)$existing->id===(int)$request->user()->id)))throw ValidationException::withMessages(['active'=>'Keep your own owner account active. Owner email cannot be changed here.']);
   if($wasOwner&&!empty($data['password']))throw ValidationException::withMessages(['password'=>'Use Security to change your own Owner Account.']);
   if(!$tech&&in_array($data['email'],config('ccs_admin.owner_emails',[]),true)&&!$wasOwner)throw ValidationException::withMessages(['email'=>'This email is reserved for an owner.']);
   if(!$tech&&(!$existing||$wasTech)&&empty($data['password']))throw ValidationException::withMessages(['password'=>'Set a new password of at least 6 characters for this login account.']);
   if($tech){
    $email=$wasTech?$existing->email:'technician-'.bin2hex(random_bytes(16)).'@personnel.invalid';
    $duplicate=DB::table('users')->where('ccs_role','technician')->whereNull('ccs_archived_at')->when($existing,fn($q)=>$q->where('id','!=',$existing->id))->whereRaw('LOWER(TRIM(name)) = ?',[mb_strtolower($name)])->exists();
    if($duplicate)throw ValidationException::withMessages(['name'=>'A technician with this name already exists.']);
   }else{$email=$data['email'];}
   $changes=['name'=>$name,'email'=>$email,'ccs_role'=>$data['role'],'ccs_active'=>$request->boolean('active'),'updated_at'=>now()];
   if($tech)$changes['password']=Hash::make(bin2hex(random_bytes(48)));
   elseif(!empty($data['password']))$changes['password']=Hash::make($data['password']);
   if($existing){
    $changes['ccs_session_version']=(int)$existing->ccs_session_version+1;$changes['remember_token']=null;
    DB::table('users')->where('id',$existing->id)->update($changes);$id=$existing->id;
    if((int)$id===(int)$request->user()->id){$request->session()->put('ccs_staff_version',$changes['ccs_session_version']);}
    else DB::table('sessions')->where('user_id',$id)->delete();
   }else{$changes['created_at']=now();$id=DB::table('users')->insertGetId($changes);}
   $admin->audit($request->user()->id,$existing?'staff_account_updated':'staff_account_created','user',$id,['role'=>$data['role'],'active'=>$request->boolean('active'),'login_allowed'=>!$tech]);
  },3);
  return redirect()->route('ccs.settings.users')->with('success','Staff record saved. Other sessions revoked where applicable.');
 }
 // CCS_OWNER_ACCOUNT_R4: separate authenticated self-service actions; preserve the existing user ID.
 public function ownerPassword(Request $request){
  $admin=app(CcsAdministration::class);
  abort_unless($admin->owner($request->user('web')),403);
  $base=$request->validate([
   'owner_action'=>'required|in:name,email,password',
   'current_password'=>'required|string|current_password:web',
  ]);
  $action=$base['owner_action'];
  // Only the selected section may change its own fields. Ignore fields from other sections.
  if($action==='name'){
   $value=$request->input('owner_name');
   if(is_string($value))$request->merge(['owner_name'=>trim($value)]);
   $data=$request->validate(['owner_name'=>'required|string|max:150']);
  }elseif($action==='email'){
   foreach(['owner_email','owner_email_confirmation'] as $key){
    $value=$request->input($key);
    if(is_string($value))$request->merge([$key=>mb_strtolower(trim($value))]);
   }
   $data=$request->validate([
    'owner_email'=>'required|string|email|max:255|confirmed',
    'owner_email_confirmation'=>'required|string|email|max:255',
   ]);
  }else{
   $data=$request->validate(['password'=>'required|string|min:6|max:128|confirmed']);
  }
  $id=(int)$request->user('web')->id;
  $hash=$action==='password'?Hash::make($data['password']):null;
  $result=DB::transaction(function()use($request,$admin,$id,$hash,$data,$action){
   $user=DB::table('users')->where('id',$id)->lockForUpdate()->first();
   abort_unless($user&&$admin->owner($user),403);
   if(!Hash::check($request->input('current_password'),$user->password))throw ValidationException::withMessages(['current_password'=>'Current password has changed. Sign in again.']);
   $email=$action==='email'?$data['owner_email']:$user->email;
   $name=$action==='name'?$data['owner_name']:$user->name;
   $emailChanged=$email!==$user->email;$nameChanged=$name!==$user->name;
   if($emailChanged){
    // R3: only reclaim an archived, disabled, non-privileged staff account's email.
    $reserved=array_map(fn($value)=>mb_strtolower(trim((string)$value)),array_merge(config('ccs_admin.owner_emails',[]),config('ccs_warranty.approver_emails',[])));
    if($email!==mb_strtolower((string)$user->email)&&in_array($email,$reserved,true))throw ValidationException::withMessages(['owner_email'=>'This address is reserved for a privileged account. Use a different email.']);
    $matches=DB::table('users')->where('id','!=',$id)->whereRaw('LOWER(email) = ?',[$email])->orderBy('id')->lockForUpdate()->get();
    foreach($matches as $match){
     if(empty($match->ccs_archived_at)||(bool)$match->ccs_active||!in_array($admin->role($match),['cashier','manager'],true)||in_array(mb_strtolower((string)$match->email),$reserved,true))throw ValidationException::withMessages(['owner_email'=>'That email belongs to another active, non-archived or protected account. No accounts were changed.']);
    }
    foreach($matches as $match){
     $replacement='archived-staff-'.$match->id.'-'.bin2hex(random_bytes(12)).'@archive.invalid';
     $updated=DB::table('users')->where('id',$match->id)->where('ccs_active',false)->whereNotNull('ccs_archived_at')->update(['email'=>$replacement,'email_verified_at'=>null,'remember_token'=>null,'ccs_session_version'=>(int)$match->ccs_session_version+1,'updated_at'=>now()]);
     if($updated!==1)throw ValidationException::withMessages(['owner_email'=>'The archived account changed. Reload and try again.']);
     DB::table('sessions')->where('user_id',$match->id)->delete();
     $admin->audit($id,'archived_staff_email_released','user',$match->id,['reassigned_to_owner_id'=>$id]);
    }
    // Invalidate reset tokens for both addresses before ownership changes.
    // Otherwise a token issued to the former account could reset the new owner.
    DB::table('password_reset_tokens')->whereRaw('LOWER(email) = ?',[$email])->delete();
    DB::table('password_reset_tokens')->whereRaw('LOWER(email) = ?',[mb_strtolower((string)$user->email)])->delete();
   }
   // Persist only the role already verified above. Never accept a role or target ID from the form.
   if(!$emailChanged&&!$nameChanged&&$hash===null)return null;
   $version=(int)$user->ccs_session_version+1;
   $changes=['ccs_role'=>'owner','remember_token'=>null,'ccs_session_version'=>$version,'updated_at'=>now()];
   if($nameChanged)$changes['name']=$name;
   if($emailChanged){$changes['email']=$email;$changes['email_verified_at']=null;}
   if($hash!==null){
    $changes['password']=$hash;
    DB::table('password_reset_tokens')->whereRaw('LOWER(email) = ?',[mb_strtolower((string)$user->email)])->delete();
   }
   DB::table('users')->where('id',$id)->update($changes);
   DB::table('sessions')->where('user_id',$id)->where('id','!=',$request->session()->getId())->delete();
   $admin->audit($id,'owner_account_updated','user',$id,['name_changed'=>$nameChanged,'email_changed'=>$emailChanged,'password_changed'=>$hash!==null]);
   if($hash!==null)$admin->audit($id,'owner_password_changed','user',$id);
   return ['version'=>$version,'fingerprint'=>hash('sha256',$hash??$user->password)];
  },3);
  if($result===null)return redirect()->route('ccs.settings')->withFragment('settings-security')->with('success','No account changes to save.');
  $request->session()->put('ccs_staff_version',$result['version']);
  $request->session()->put('ccs_password_fingerprint',$result['fingerprint']);
  $request->session()->regenerate();
  $message=match($action){
   'name'=>'Display name updated. Other sessions revoked.',
   'email'=>'Login email updated. Other sessions revoked. Use the new email at your next login.',
   'password'=>'Password updated. Other sessions revoked.',
  };
  return redirect()->route('ccs.settings')->withFragment('settings-security')->with('success',$message);
 }
 public function audit(Request $request){
   // R98: reuse the existing staff-guarded audit route; owner-only full contact details.
   if($request->query('r98_whatsapp_json')==='1'||$request->query('r98_whatsapp')==='1'){
       abort_unless($request->user('web')&&app(\App\Services\CcsAdministration::class)->owner($request->user('web')),403);
       if($request->query('r98_whatsapp_json')==='1')return response()->json(app(\App\Services\CcsNotificationAutomation::class)->r98AuditSnapshot())->header('Cache-Control','no-store, private');
       return response()->view('ccs.audit',['r98Whatsapp'=>true])->header('Cache-Control','no-store, private');
   }
   $request->validate(['q'=>'nullable|string|max:100']);$q=trim((string)$request->input('q',''));$logs=DB::table('audit_logs as a')->leftJoin('users as u','u.id','=','a.user_id')->when($q!=='',fn($x)=>$x->where(fn($w)=>$w->where('a.action','like','%'.$q.'%')->orWhere('u.name','like','%'.$q.'%')->orWhere('a.entity_type','like','%'.$q.'%')))->orderByDesc('a.id')->paginate(40,['a.id','a.action','a.entity_type','a.entity_id','a.created_at','u.name as staff_name'])->withQueryString();return view('ccs.audit',compact('logs','q'));}
 public function emailPrintedInvoice(Request $request, int $id){
  $result=app(\App\Services\CcsInvoiceEmailR19::class)->send($id,'print');
  $messages=['submitted'=>'Invoice submitted to Gmail for delivery.','already_handled'=>'An invoice email attempt already exists. Check Email history before sending again.','no_consent_or_contact'=>'Invoice not emailed: registered customer needs a valid unique confirmed email address.','skipped'=>'Invoice must be finalized before emailing.','review'=>'Email attempt failed or is uncertain. Review notification history; do not retry blindly.','unavailable'=>'Gmail is not connected or invoice preparation failed. Check Invoice Email settings.'];
  if($result==='already_handled'){
   $status=app(\App\Services\CcsPosCheckoutR20::class)->state($id)['delivery'];
   $messages['already_handled']=$status==='submitted'?'Gmail already accepted this invoice. No duplicate email sent.':'An attempt already exists ('.$status.'). Review Email history; do not retry blindly.';
  }
  if($result==='no_consent_or_contact')$messages[$result]='Invoice not emailed: confirm the saved customer address using the Email invoice box. No OTP or Google login required.';
  return response()->json(['message'=>$messages[$result]??'Invoice email status unknown.','state'=>$result],in_array($result,['review','unavailable'],true)?502:200);
 }
 public function printView(Request $request,int $id){$data=app(CcsAdminController::class)->invoice($id)->getData();$invoice=$data['invoice'];$prefs=app(CcsAdministration::class)->preferences($request->user()->id);$locale=$invoice->print_locale?:$prefs['invoice_locale'];abort_unless(array_key_exists($locale,config('ccs_admin.locales')),422);app()->setLocale($locale);$payments=DB::table('payments')->where('invoice_id',$id)->orderBy('paid_at')->orderBy('id')->get();$paid=$payments->reduce(fn($sum,$p)=>round($sum+(float)$p->amount_lkr,2),0);$paper=$invoice->print_paper?:$prefs['paper'];return response()->view('ccs.invoice-print',array_merge($data,compact('payments','paid','paper')))->header('Cache-Control','no-store, private');}
 public function invoicePrint(Request $request,int $id){$data=$request->validate(['print_locale'=>['required',Rule::in(array_keys(config('ccs_admin.locales')))],'print_paper'=>'required|in:a4,80mm,58mm']);abort_unless(DB::table('invoices')->where('id',$id)->exists(),404);DB::table('invoices')->where('id',$id)->update($data+['updated_at'=>now()]);app(CcsAdministration::class)->audit($request->user()->id,'invoice_print_preferences_saved','invoice',$id,$data);return back()->with('success','Invoice print preferences saved.');}
}
