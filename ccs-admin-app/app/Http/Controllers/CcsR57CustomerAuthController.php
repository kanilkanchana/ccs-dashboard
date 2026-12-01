<?php
namespace App\Http\Controllers;

use App\Models\CustomerPortalAccount;
use App\Services\CcsCustomerLoginScopeR77 as LoginScope;
use App\Services\{CcsR57Transport,CcsR57Notifications,CcsR58EmailEnrollment,CcsR60EmailContact,CcsR61EmailEnrollment,CcsVerifiedEmail,CcsYCloud,CcsGmailDelivery,CcsSqliteBackup};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Hash,RateLimiter,Log,Schema};
use Illuminate\Support\Str;

final class CcsR57CustomerAuthController extends Controller {
 private const WAIT='If the details match an eligible registered customer, check the registered contact method. If nothing arrives, contact CCS Solutions.';
 private const INVALID='The request is invalid, expired or already used. Please start again.';
 private function ready(): void {abort_unless(Schema::hasTable('ccs_r57_access_challenges'),503,'Customer access is being updated. Please try again later.');}
 private static function digest(string $s): string {return CcsR57Transport::digest($s);}
 private static function epoch(): string {return (string)app(CcsSqliteBackup::class)->epoch();}
 private function normalizePlate(string $p): ?string {$p=strtoupper(preg_replace('/[\s-]+/','',trim($p)));return preg_match('/^[A-Z0-9]{2,30}$/D',$p)?$p:null;}
 private function customer(string $plate): ?object {
  $v=DB::table('vehicles as v')->join('customers as c','c.id','=','v.customer_id')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)->whereRaw("UPPER(REPLACE(REPLACE(v.registration_number, ' ', ''), '-', '')) = ?",[$plate])->limit(2)->get(['c.*','v.registration_number as matched_plate','v.id as matched_vehicle_id']);
  return $v->count()===1?$v->first():null;
 }
 private function phone(?object $c): ?string {try{$p=$c?LoginScope::normalizePhone((string)$c->whatsapp):null;return $p?CcsYCloud::phone($p):null;}catch(\Throwable $e){return null;}}
 private function uniquePhone(object $c,string $number): bool {
  foreach(DB::table('customers')->whereNull('deleted_at')->where('is_system_walkin',false)->where('id','!=',$c->id)->whereNotNull('whatsapp')->select('id','whatsapp')->cursor() as $other){if($this->phone($other)===$number)return false;}return true;
 }
 private function account(int $id): ?CustomerPortalAccount {return CustomerPortalAccount::where('customer_id',$id)->first();}
 private function needsSetup(?CustomerPortalAccount $a): bool {return !$a||($a->active&&str_starts_with((string)$a->username,'otp-'));}
 // Match only a currently registered contact. A changed or ambiguous number invalidates access links.
 private function matchingContact(?object $c,string $hash): ?string {
  if(!$c)return null;
  foreach(array_unique([(string)($c->phone??''),(string)($c->whatsapp??'')]) as $raw){$p=LoginScope::normalizePhone($raw);if($p&&hash_equals($hash,self::digest('phone:'.$p))){$owner=LoginScope::customerByPhone($p);if($owner&&(int)$owner->id===(int)$c->id)return $p;}}
  return null;
 }
 private function registerPhone(Request $r){
  $d=$r->validate(['registration_phone'=>'required|string|max:30','purpose'=>'required|in:setup,reset']);
  $p=LoginScope::normalizePhone($d['registration_phone']);$contact=$p?LoginScope::customerByPhone($p):null;
  $generic=fn()=>redirect()->route('customer.login',['step'=>'registration-sent']);
  if(!$contact)return $generic();
  // Keep the original challenge's vehicle binding, chosen on the server, never from a public plate field.
  $c=null;$plate=null;
  foreach(DB::table('vehicles')->where('customer_id',$contact->id)->whereNull('deleted_at')->where('is_system_walkin',false)->orderBy('id')->cursor() as $v){$key=$this->normalizePlate((string)$v->registration_number);$match=$key?$this->customer($key):null;if($match&&(int)$match->id===(int)$contact->id){$plate=$key;$c=$match;break;}}
  if(!$c)return $generic();$a=$this->account((int)$c->id);
  if(($a&&!$a->active)||($d['purpose']==='setup'&&!$this->needsSetup($a))||($d['purpose']==='reset'&&$this->needsSetup($a)))return $generic();
  $i=['customer_id'=>(int)$c->id,'plate'=>$plate,'phone_hash'=>self::digest('phone:'.$p),'epoch'=>self::epoch(),'expires'=>time()+900,'consent'=>false];
  $r->session()->regenerate();$r->session()->put('r57_identity',$i);$r->session()->put('r60_email_purpose',$d['purpose']);
  // An explicitly chosen WhatsApp channel must be active, unique and bound to the actual recipient.
  if($r->input('access_channel')==='whatsapp'&&CcsR57Transport::config()['mode']==='whatsapp_otp'){
   $wa=$this->phone($c);$owner=$wa?LoginScope::customerByPhone($wa):null;
   if($owner&&(int)$owner->id===(int)$c->id){
    $i['phone_hash']=self::digest('phone:'.$wa);$r->session()->put('r57_identity',$i);
    return $this->issue($r,$i,$c,$d['purpose'],false,null,true);
   }
  }
  // Automatic email to the existing unique address. Generic response avoids exposing account existence.
  if(CcsR60EmailContact::address($c))$this->issue($r,$i,$c,$d['purpose'],true);
  $this->clear($r);$r->session()->forget(['r60_sent_hint','r57_status']);return $generic();
 }
 private function checked(array $i): ?object {
  if(empty($i['expires'])||$i['expires']<time()||($i['epoch']??'')!==self::epoch())return null;
  $c=$this->customer((string)$i['plate']);
  return $c&&(int)$c->id===(int)$i['customer_id']&&$this->matchingContact($c,(string)$i['phone_hash'])?$c:null;
 }
 private function clear(Request $r): void {$r->session()->forget(['r57_identity','r57_grant','r57_otp','r58_contact','r59_email_request','r60_email_purpose','ccs_plate_challenge','ccs_plate_password','ccs_email_challenge','ccs_email_address','ccs_email_reference','ccs_signup_email_choice','r75_wa_unavailable']);}
 private function fail(Request $r,string $message=self::INVALID) {$this->clear($r);return redirect()->route('customer.login')->with('r57_status',$message);}
 private function view(string $stage,array $extra=[]) {return response()->view('customer.r57-login',['stage'=>$stage]+$extra)->header('Cache-Control','no-store, private')->header('Pragma','no-cache')->header('Referrer-Policy','no-referrer')->header('X-Robots-Tag','noindex, nofollow')->header('X-Frame-Options','DENY')->header('X-Content-Type-Options','nosniff');}
 public function form(Request $r){
  $this->ready();$step=$r->query('step');
  if($step==='registration-sent')return $this->view('registration-sent');
  if($step==='register'||$step==='recover'){$this->clear($r);$cfg=CcsR57Transport::config();return $this->view('registration',['recovery'=>$step==='recover','waAvailable'=>$cfg['mode']==='whatsapp_otp']);}
  if($step==='sent'&&is_string($r->session()->get('r60_sent_hint')))return $this->view('email-sent',['emailHint'=>$r->session()->get('r60_sent_hint')]);
  if($step==='email'){
   $i=$r->session()->get('r57_identity');$c=is_array($i)?$this->checked($i):null;$purpose=$r->session()->get('r60_email_purpose')??$r->session()->get('r58_contact');
   if(!$c||!in_array($purpose,['setup','reset'],true))return $this->fail($r);
   $email=CcsR60EmailContact::address($c);
   $cfg=CcsR57Transport::config();
   $waRequested=($cfg['requested_mode']??$cfg['mode'])==='whatsapp_otp'||$cfg['mode']==='whatsapp_otp';
   $waAvailable=$waRequested&&$cfg['mode']==='whatsapp_otp'&&!$r->session()->get('r75_wa_unavailable',false);
   return $this->view('email',['emailHint'=>$email?CcsR60EmailContact::mask($email):null,'canSend'=>(bool)$email,'waRequested'=>$waRequested,'waAvailable'=>$waAvailable]);
  }
  if($step==='password'&&is_array($r->session()->get('r57_identity')))return $this->view('password');
  if($step==='otp'&&is_array($r->session()->get('r57_otp')))return $this->view('otp');
  if($step==='set'&&is_array($r->session()->get('r57_grant')))return $this->view('set');
  $this->clear($r);
  if($step==='identify')return $this->view('identify',['waAuthEnabled'=>CcsR57Transport::config()['mode']==='whatsapp_otp']);
  return $this->view('direct',['loginKind'=>$r->query('mode')==='phone'?'phone':'plate']);
 }
 public function identify(Request $r){
  $this->ready();$this->clear($r);
  if($r->has('registration_phone'))return $this->registerPhone($r);
  $d=$r->validate(['plate'=>'required|string|max:80','whatsapp'=>'required|string|max:30']);
  $plate=$this->normalizePlate($d['plate']);$c=$plate?$this->customer($plate):null;$stored=$this->phone($c);
  try{$p=LoginScope::normalizePhone($d['whatsapp']);$entered=$p?CcsYCloud::phone($p):null;}catch(\Throwable $e){$entered=null;}
  if(!$c||!$stored||!$entered||!hash_equals($stored,$entered)||!$this->matchingContact($c,self::digest('phone:'.$stored)))return redirect()->route('customer.login')->with('r57_status',self::WAIT);
  $a=$this->account((int)$c->id);if($a&&!$a->active)return redirect()->route('customer.login')->with('r57_status',self::WAIT);
  $i=['customer_id'=>(int)$c->id,'plate'=>$plate,'phone_hash'=>self::digest('phone:'.$stored),'epoch'=>self::epoch(),'expires'=>time()+900,'consent'=>CcsR57Transport::config()['mode']==='whatsapp_otp'&&$r->boolean('whatsapp_updates')];
  $r->session()->regenerate();$r->session()->put('r57_identity',$i);
  if(!$this->needsSetup($a))return redirect()->route('customer.login',['step'=>'password']);
  return $this->issue($r,$i,$c,'setup');
 }
 public function login(Request $r){
  $this->ready();
  if($r->has('identifier')||$r->has('login_kind'))return $this->directLogin($r);
  $p=$r->validate(['password'=>'required|string|max:200'])['password'];$i=$r->session()->get('r57_identity');$c=is_array($i)?$this->checked($i):null;
  if(!$c)return $this->fail($r);$a=$this->account((int)$c->id);
  $key='r57:password:'.self::digest((string)$c->id);
  if(!RateLimiter::attempt($key,8,static fn()=>true,900))return back()->withErrors(['password'=>'Too many attempts. Try again later or use password recovery.']);
  if(!$a||!$a->active||$this->needsSetup($a)||!Hash::check($p,$a->password))return back()->withErrors(['password'=>'Password is incorrect.']);
  RateLimiter::clear($key);return $this->signIn($r,$a,'plate',(int)$c->matched_vehicle_id);
 }
 private function directLogin(Request $r){
  $d=$r->validate(['identifier'=>'required|string|max:80','password'=>'required|string|max:200']);
  $identifier=trim($d['identifier']);$kind=LoginScope::normalizePhone($identifier)!==null?'phone':'plate';
  $error=fn()=>redirect()->route('customer.login',['mode'=>$kind])->withErrors(['password'=>'The login details are incorrect, or the account is unavailable. For first-time access or recovery, use the link below.'])->withInput(['identifier'=>$identifier]);
  $plate=$kind==='plate'?$this->normalizePlate($identifier):null;
  $c=$kind==='plate'?($plate?$this->customer($plate):null):LoginScope::customerByPhone($identifier);
  if(!$c)return $error();
  $a=$this->account((int)$c->id);
  // Share the existing per-account limiter across BOTH login methods and the legacy password step.
  $key='r57:password:'.self::digest((string)$c->id);
  if(!RateLimiter::attempt($key,8,static fn()=>true,900))return redirect()->route('customer.login',['mode'=>$kind])->withErrors(['password'=>'Too many attempts. Try again later or use password recovery.']);
  if(!$a||!$a->active||$this->needsSetup($a))return $error();
  $id=$kind==='plate'?(int)$c->matched_vehicle_id:null;
  if($id!==null&&!LoginScope::ownsVehicle((int)$a->customer_id,$id))return $error();
  $share=null;
  if(strlen($d['password'])>72)return $error();
  if(!Hash::check($d['password'],$a->password)){
   if($kind!=='plate'||!($share=\App\Services\CcsVehicleShareR78::verify($a,$id,$d['password'])))return $error();
  }
  RateLimiter::clear($key);return $this->signIn($r,$a,$kind,$id,$share);
 }
 public function forgot(Request $r){
  $this->ready();$i=$r->session()->get('r57_identity');$c=is_array($i)?$this->checked($i):null;$a=$c?$this->account((int)$c->id):null;
  if(!$c||!$a||!$a->active)return $this->fail($r);
  return $this->issue($r,$i,$c,$this->needsSetup($a)?'setup':'reset');
 }
 public function confirmEmail(Request $r){
  $this->ready();$i=$r->session()->get('r57_identity');$c=is_array($i)?$this->checked($i):null;$purpose=$r->session()->get('r60_email_purpose')??$r->session()->get('r58_contact');
  if(!$c||!in_array($purpose,['setup','reset'],true))return $this->fail($r);
  // R75: The same session-bound, throttled POST handles the explicit channel choice.
  // The requested/display mode is never authority to send an authentication OTP.
  if($r->input('access_channel')==='whatsapp'){
   if(CcsR57Transport::config()['mode']!=='whatsapp_otp')return redirect()->route('customer.login',['step'=>'email'])->with('r57_status','WhatsApp verification is currently unavailable. Please continue with email.');
   return $this->issue($r,$i,$c,$purpose,false,null,true);
  }
  // Do not accept an email address from an unauthenticated request.
  return $this->issue($r,$i,$c,$purpose,true);
 }
 public function enrollEmail(Request $r){
  $this->ready();$i=$r->session()->get('r57_identity');$c=is_array($i)?$this->checked($i):null;$purpose=$r->session()->get('r60_email_purpose');
  if(!$c||!in_array($purpose,['setup','reset'],true))return $this->fail($r);
  $v=\Illuminate\Support\Facades\Validator::make($r->only(['email','activation_key']),['email'=>'required|email:rfc|max:254','activation_key'=>'required|string|max:64']);
  if($v->fails())return redirect()->route('customer.login',['step'=>'email'])->withErrors($v);
  $d=$v->validated();
  try{CcsR61EmailEnrollment::limit($c);$email=CcsR61EmailEnrollment::check($c,$d['email'],$d['activation_key']);}
  catch(\Illuminate\Validation\ValidationException $e){return redirect()->route('customer.login',['step'=>'email'])->withErrors($e->errors());}
  return $this->issue($r,$i,$c,$purpose,true,['email'=>$email,'key'=>$d['activation_key']]);
 }
 private function issue(Request $r,array $i,object $c,string $purpose,bool $confirmedEmail=false,?array $enrollment=null,bool $whatsappRequested=false){
  $key=self::digest((string)$c->id);$r->session()->forget(['r57_grant','r57_otp']);
  $a=$this->account((int)$c->id);if(($a&&!$a->active)||($purpose==='setup'&&!$this->needsSetup($a))||($purpose==='reset'&&$this->needsSetup($a)))return $this->fail($r);
  $cfg=CcsR57Transport::config();
  $showChoice=($cfg['requested_mode']??$cfg['mode'])==='whatsapp_otp'||$cfg['mode']==='whatsapp_otp';
  if(!$confirmedEmail&&!$enrollment&&!$whatsappRequested&&$showChoice){
   $r->session()->forget(['r59_email_request','r75_wa_unavailable']);$r->session()->put('r60_email_purpose',$purpose);
   return redirect()->route('customer.login',['step'=>'email']);
  }
  if($whatsappRequested&&$cfg['mode']!=='whatsapp_otp')return redirect()->route('customer.login',['step'=>'email'])->with('r57_status','WhatsApp verification is currently unavailable. Please continue with email.');
  $channel=$enrollment?'email_enroll':($whatsappRequested&&$cfg['mode']==='whatsapp_otp'?'whatsapp_otp':'email_link');$to=$this->phone($c);$email=$enrollment?$enrollment['email']:CcsR60EmailContact::address($c);$t=null;$minutes=10;
  if($channel==='whatsapp_otp'){
   try{if(!$to||!$this->uniquePhone($c,$to)||!$this->matchingContact($c,self::digest('phone:'.$to)))throw new \RuntimeException();$i['phone_hash']=self::digest('phone:'.$to);$r->session()->put('r57_identity',$i);$t=app(CcsR57Transport::class)->template($cfg['name'],$cfg['language']);$minutes=CcsR57Transport::otpMinutes($t);}catch(\Throwable $e){$r->session()->put('r75_wa_unavailable',true);return redirect()->route('customer.login',['step'=>'email'])->with('r57_status','WhatsApp verification is currently unavailable. Please continue with email.');}
  }
  $viaEmail=in_array($channel,['email_link','email_enroll'],true);
  if($viaEmail){
   $r->session()->forget('r59_email_request');$r->session()->put('r60_email_purpose',$purpose);
   if(!$email)return redirect()->route('customer.login',['step'=>'email']);
   if(!app(CcsGmailDelivery::class)->ready())return redirect()->route('customer.login',['step'=>'email'])->with('r57_status','Email delivery is temporarily unavailable. Please try again later.');
  }
  // Count actual delivery attempts only, not plate matching, email preview or missing email.
  if(RateLimiter::tooManyAttempts('r57:link-cooldown:'.$key,1)||RateLimiter::tooManyAttempts('r57:link-hour:'.$key,5))return $viaEmail?redirect()->route('customer.login',['step'=>'email'])->with('r57_status','Please wait before requesting another access link.'):$this->fail($r,'Please wait before requesting another access link.');
  if(!RateLimiter::attempt('r57:link-cooldown:'.$key,1,static fn()=>true,60)||!RateLimiter::attempt('r57:link-hour:'.$key,5,static fn()=>true,3600))return $this->fail($r,'Please wait before requesting another access link.');
  $id=bin2hex(random_bytes(24));$secret=$viaEmail?bin2hex(random_bytes(32)):str_pad((string)random_int(0,999999),6,'0',STR_PAD_LEFT);
  $row=['id'=>$id,'customer_id'=>$c->id,'plate'=>$i['plate'],'phone_hash'=>$i['phone_hash'],'email_hash'=>$viaEmail?self::digest('email:'.$email):null,'channel'=>$channel,'purpose'=>$purpose,'secret_hash'=>self::digest($viaEmail?'link:'.$secret:'otp:'.$id.':'.$secret),'consent'=>(bool)$i['consent'],'session_hash'=>$channel==='whatsapp_otp'?self::digest('session:'.$r->session()->token()):null,'revision'=>$cfg['revision'],'epoch'=>self::epoch(),'account_id'=>$a?->id,'account_version'=>$a?->access_version??0,'expires'=>time()+$minutes*60,'attempts'=>0,'consumed'=>null,'created_at'=>now(),'updated_at'=>now()];
  try{
   DB::transaction(function()use($row,$enrollment){
    $fresh=DB::table('customers')->where('id',$row['customer_id'])->whereNull('deleted_at')->lockForUpdate()->first();
    if(!$fresh||$fresh->is_system_walkin)throw new \RuntimeException('Customer changed');
    if($row['channel']==='email_link'){$target=CcsR60EmailContact::address($fresh);if(!$target||!hash_equals($row['email_hash'],self::digest('email:'.$target)))throw new \RuntimeException('Email changed');}
    if($row['channel']==='email_enroll')CcsR61EmailEnrollment::bind($fresh,$row,$enrollment['email'],$enrollment['key']);
    DB::table('ccs_r57_access_challenges')->where('customer_id',$row['customer_id'])->delete();DB::table('ccs_r57_access_challenges')->insert($row);
   },3);
   if($viaEmail){
    // Fragment keeps the bearer secret out of the server's request URL and most access logs.
    $url='https://admin.ccssolutions.lk/customer/access#'.$secret;$title=$purpose==='setup'?'Set up your CCS account':'Reset your CCS password';
    $html=view('customer.r57-access-email',['customer'=>$c,'title'=>$title,'url'=>$url,'minutes'=>$minutes])->render();
    app(CcsGmailDelivery::class)->send($email,'CCS Solutions - '.$title,"Hello {$c->name},\n\nUse this single-use link within {$minutes} minutes:\n{$url}\n\nIf you did not request this, ignore this email.",null,'invoice.pdf','application/pdf',$html);
    try{CcsR57Notifications::account('ccs_account_request',$c,$id,$purpose,(bool)$i['consent'],false);}catch(\Throwable $e){Log::warning('CCS account request notification could not be queued',['type'=>get_class($e)]);}
   }else{
    $current=CcsR57Transport::config();if($current['mode']!=='whatsapp_otp'||$current['revision']!==$cfg['revision']||$current['name']!==$cfg['name']||$current['language']!==$cfg['language'])throw new \RuntimeException('Authentication configuration changed');
    app(CcsR57Transport::class)->otp($t,$to,$secret,'otp:'.$id);
    $r->session()->put('r57_otp',['id'=>$id,'consent'=>(bool)$i['consent']]);
    return redirect()->route('customer.login',['step'=>'otp']);
   }
  }catch(\Throwable $e){DB::table('ccs_r57_access_challenges')->where('id',$id)->update(['consumed'=>time()]);Log::warning('CCS R60 access delivery failed',['type'=>get_class($e)]);return $viaEmail?redirect()->route('customer.login',['step'=>'email'])->with('r57_status','Email could not be submitted. Please wait before trying again.'):$this->whatsappFallback($r);}
  $hint=CcsR60EmailContact::mask($email);$this->clear($r);
  return redirect()->route('customer.login',['step'=>'sent'])->with('r60_sent_hint',$hint);
 }
 private function whatsappFallback(Request $r){
  $r->session()->put('r75_wa_unavailable',true);
  return redirect()->route('customer.login',['step'=>'email'])->with('r57_status','WhatsApp verification could not be submitted. Continue with email; wait at least 60 seconds if a delivery attempt was made.');
 }
 // GET is deliberately read-only, including when email security scanners follow a link.
 public function linkPage(Request $r){$this->ready();return $this->view('link');}
 private function valid(object $row): ?object {
  if($row->consumed!==null||(int)$row->expires<time()||$row->epoch!==self::epoch()||$row->revision!==CcsR57Transport::config()['revision'])return null;
  $c=$this->customer($row->plate);$p=$this->phone($c);
  if(!$c||(int)$c->id!==(int)$row->customer_id||!$this->matchingContact($c,(string)$row->phone_hash))return null;
  if($row->channel==='email_link'){$e=CcsR60EmailContact::address($c);if(!$e||!hash_equals((string)$row->email_hash,self::digest('email:'.$e)))return null;}
  elseif($row->channel==='email_enroll'){if(!CcsR61EmailEnrollment::candidate($c,$row))return null;}
  elseif($row->channel==='whatsapp_otp'){if(CcsR57Transport::config()['mode']!=='whatsapp_otp'||!$p||!hash_equals((string)$row->phone_hash,self::digest('phone:'.$p))||!$this->uniquePhone($c,$p))return null;}else return null;
  $a=$this->account((int)$c->id);if(($a&&!$a->active)||(int)($a?->id??0)!==(int)($row->account_id??0)||(int)($a?->access_version??0)!==(int)$row->account_version)return null;
  if($row->purpose==='setup'&&!$this->needsSetup($a)||$row->purpose==='reset'&&$this->needsSetup($a))return null;
  return $c;
 }
 private function grant(Request $r,object $row,bool $consent=false){$this->clear($r);$r->session()->regenerate();$r->session()->put('r57_grant',['id'=>$row->id,'proof'=>$row->secret_hash,'expires'=>(int)$row->expires,'consent'=>$consent]);return redirect()->route('customer.login',['step'=>'set']);}
 public function openLink(Request $r){
  $this->ready();$s=$r->input('token');if(!is_string($s)||!preg_match('/^[a-f0-9]{64}$/D',$s))return $this->fail($r);
  $row=DB::table('ccs_r57_access_challenges')->whereIn('channel',['email_link','email_enroll'])->where('secret_hash',self::digest('link:'.$s))->first();
  if(!$row||!$this->valid($row))return $this->fail($r);
  return $this->grant($r,$row,(bool)$row->consent);
 }
 public function verifyOtp(Request $r){
  $this->ready();$otp=$r->session()->get('r57_otp');$code=$r->input('code');
  if(!is_array($otp)||!is_string($code)||!preg_match('/^[0-9]{6}$/D',$code))return back()->withErrors(['code'=>'Enter the 6-digit code.']);
  $row=DB::table('ccs_r57_access_challenges')->where('id',$otp['id'])->where('channel','whatsapp_otp')->first();
  if(!$row||!hash_equals((string)$row->session_hash,self::digest('session:'.$r->session()->token()))||!$this->valid($row))return $this->fail($r);
  $affected=DB::table('ccs_r57_access_challenges')->where('id',$row->id)->whereNull('consumed')->where('expires','>=',time())->where('attempts','<',5)->increment('attempts');
  if($affected!==1)return $this->fail($r);
  if(!hash_equals($row->secret_hash,self::digest('otp:'.$row->id.':'.$code)))return back()->withErrors(['code'=>'Code is incorrect or expired.']);
  return $this->grant($r,$row,(bool)($otp['consent']??false));
 }
 public function setPassword(Request $r){
  $this->ready();$d=$r->validate(['password'=>'required|string|min:5|max:72|confirmed']);if(strlen($d['password'])>72)return back()->withErrors(['password'=>'Use at most 72 bytes.']);
  $g=$r->session()->get('r57_grant');if(!is_array($g)||$g['expires']<time())return $this->fail($r);
  try{$result=DB::transaction(function()use($g,$d){
   $row=DB::table('ccs_r57_access_challenges')->where('id',$g['id'])->lockForUpdate()->first();
   if(!$row||!hash_equals($row->secret_hash,$g['proof'])||!($c=$this->valid($row)))return null;
   // Atomic single-use claim before any account write; rollback on failure.
   if(DB::table('ccs_r57_access_challenges')->where('id',$row->id)->whereNull('consumed')->where('expires','>=',time())->update(['consumed'=>time(),'updated_at'=>now()])!==1)return null;
   if(in_array($row->channel,['email_link','email_enroll'],true)){
    $matchedPlate=$c->matched_plate;$matchedVehicleId=$c->matched_vehicle_id;
    if($row->channel==='email_enroll')CcsR61EmailEnrollment::complete($c,$row);else CcsR60EmailContact::verifySavedAfterLink($c,(string)$row->email_hash);
    $c=DB::table('customers')->where('id',$c->id)->first();$c->matched_plate=$matchedPlate;$c->matched_vehicle_id=$matchedVehicleId;
   }
   $a=CustomerPortalAccount::where('customer_id',$c->id)->lockForUpdate()->first();
   if((int)($a?->id??0)!==(int)($row->account_id??0)||(int)($a?->access_version??0)!==(int)$row->account_version||($a&&!$a->active))throw new \RuntimeException('Account changed.');
   if(!$a){$a=new CustomerPortalAccount();$a->customer_id=$c->id;$a->username='plate-'.Str::uuid();$a->active=true;$a->access_version=0;}
   elseif(str_starts_with((string)$a->username,'otp-'))$a->username='plate-'.Str::uuid();
   $a->password=Hash::make($d['password']);$a->access_version++;$a->remember_token=null;$a->save();
   DB::table('audit_logs')->insert(['user_id'=>null,'action'=>$row->purpose==='setup'?'customer_portal_activated_r57':'customer_portal_password_changed_r57','entity_type'=>'customer','entity_id'=>$c->id,'metadata'=>json_encode(['account_id'=>$a->id,'channel'=>$row->channel]),'created_at'=>now(),'updated_at'=>now()]);
   return [$a,$c,$row->purpose,$row->id];
  },3);}catch(\Throwable $e){Log::warning('CCS R57 password transaction failed',['type'=>get_class($e)]);return $this->fail($r,'Account setup could not be completed. Please request a fresh link or contact CCS.');}
  if(!$result)return $this->fail($r);
  [$a,$c,$purpose,$id]=$result;
  try{CcsR57Notifications::account($purpose==='setup'?'ccs_account_activated':'ccs_password_changed',$c,$id,$purpose,(bool)($g['consent']??false),true);}catch(\Throwable $e){Log::warning('CCS account notification could not be queued',['type'=>get_class($e)]);}
  return $this->signIn($r,$a,'phone',null);
 }
 private function signIn(Request $r,CustomerPortalAccount $a,string $mode,?int $vehicleId,?string $shareRevision=null){
  if($mode==='plate')abort_unless($vehicleId&&LoginScope::ownsVehicle((int)$a->customer_id,$vehicleId),403);
  else abort_unless($mode==='phone'&&$vehicleId===null,403);
  $this->clear($r);$r->session()->forget(LoginScope::KEY);Auth::guard('customer_portal')->login($a,false);$r->session()->regenerate(true);LoginScope::store($r,$a,$mode,$vehicleId,$shareRevision);$r->session()->put('customer_portal_version',$a->access_version);$r->session()->put('customer_restore_epoch',self::epoch());$c=DB::table('customers')->where('id',$a->customer_id)->whereNull('deleted_at')->first();return $shareRevision===null&&$c&&CcsR60EmailContact::canAdd($c)?redirect()->route('customer.r60.email'):redirect()->route('customer.home');}
 public function retired(Request $r){return $this->fail($r,'Customer access has changed. Use the new login page.');}
}
