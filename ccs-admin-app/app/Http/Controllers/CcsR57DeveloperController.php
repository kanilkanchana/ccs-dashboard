<?php
namespace App\Http\Controllers;
use App\Services\{CcsR57Transport,CcsR57Notifications,CcsNotificationAutomation,CcsGmailDelivery,CcsNotificationGmail};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash,Schema};
use Illuminate\Support\Str;
final class CcsR57DeveloperController extends Controller {
 private function authorized(Request $r,bool $write=false){$d=$r->attributes->get('ccs_developer');abort_unless($d&&(!$write||$d->can_manage_accounts),403);return $d;}
 public function index(Request $r){$developer=$this->authorized($r);$cfg=CcsR57Transport::config();$migrated=Schema::hasTable('ccs_r57_message_events');$events=$migrated?DB::table('ccs_r57_message_events')->select('id','kind','wa_state','email_state','created_at')->latest('id')->limit(30)->get():collect();$last=CcsNotificationAutomation::setting('ccs_r57:last_run',[]);$gmail=app(CcsGmailDelivery::class)->ready();$legacy=['email'=>app(CcsNotificationAutomation::class)->config('email'),'whatsapp'=>app(CcsNotificationAutomation::class)->config('whatsapp')];return view('developer.r57-customer-auth',compact('developer','cfg','migrated','events','last','gmail','legacy'));}
 public function save(Request $r){
  $developer=$this->authorized($r,true);
  $d=$r->validate(['action'=>'required|in:email_only,whatsapp_email,notifications','name'=>'required|string|regex:/^[a-z0-9_]{1,100}$/D','language'=>'required|in:en,en_US,en_GB','password'=>'required|string|max:200']);
  if(!Hash::check($d['password'],$developer->password))return back()->withErrors(['password'=>'Developer password is incorrect.']);
  $old=CcsR57Transport::config();$cfg=$old;$pending=false;
  if($d['action']==='notifications'){
   // Keep the verified authentication mode and template; settings only.
   $cfg['wa_updates']=$old['mode']==='whatsapp_otp'&&$r->boolean('wa_updates');
   $cfg['email_updates']=$r->boolean('email_updates');
   $notice='New transactional notification options saved. Login method and existing customer passwords are unchanged.';
  }else{
   $wanted=$d['action']==='whatsapp_email'?'whatsapp_otp':'email_link';
   $cfg['requested_mode']=$wanted;$cfg['name']=$d['name'];$cfg['language']=$d['language'];
   $cfg['mode']='email_link';$cfg['wa_updates']=false;$cfg['email_updates']=true;
   if($wanted==='whatsapp_otp'){
    try{CcsR57Transport::otpMinutes(app(CcsR57Transport::class)->template($cfg['name'],$cfg['language']));$cfg['mode']='whatsapp_otp';$cfg['wa_updates']=true;}
    catch(\Throwable $e){$pending=true;}
   }
   $notice=$pending?'WhatsApp + Email preference saved. Email-only is active because the Authentication Copy Code template is not approved or readable. When ready, enter your developer password and click Switch to WhatsApp + Email again. No messages were sent.':($cfg['mode']==='whatsapp_otp'?'WhatsApp OTP + Email is active. Both new transactional notification channels are enabled.':'Email-only is active. New transactional WhatsApp notifications are off; Email notifications are on.');
  }
  // Invalidate challenges only when the actual authentication configuration changes.
  $changed=$old['mode']!==$cfg['mode']||($cfg['mode']==='whatsapp_otp'&&($old['name']!==$cfg['name']||$old['language']!==$cfg['language']));
  if($changed){$cfg['revision']=(string)Str::uuid();$notice.=' Outstanding access links and OTP challenges must be requested again.';}
  DB::transaction(function()use($cfg,$developer,$old,$d,$pending){
   // Refuse to overwrite a concurrent settings update.
   if(CcsR57Transport::config()!==$old)throw \Illuminate\Validation\ValidationException::withMessages(['mode'=>'Settings changed in another session. Reload and try again.']);
   CcsNotificationAutomation::save('ccs_r57:auth',$cfg);
   DB::table('ccs_developer_events')->insert(['developer_account_id'=>$developer->id,'action'=>'customer_auth_mode_changed','details'=>json_encode(['mode'=>$cfg['mode'],'requested_mode'=>$cfg['requested_mode']??$cfg['mode'],'action'=>$d['action'],'pending'=>$pending,'template'=>$cfg['name'],'language'=>$cfg['language'],'wa_updates'=>$cfg['wa_updates'],'email_updates'=>$cfg['email_updates']]),'created_at'=>now(),'updated_at'=>now()]);
  },3);
  return redirect()->route('developer.r57-auth')->with('r57_notice',$notice);
 }
 public function check(Request $r){$this->authorized($r,true);$cfg=CcsR57Transport::config();$result=[];
  if($r->input('provider')==='gmail'){
   try{$result['Gmail']=app(CcsNotificationGmail::class)->check();}catch(\Throwable $e){$result['Gmail']='Not ready. Check existing Gmail settings.';}
  }else{
   try{$t=app(CcsR57Transport::class)->template($cfg['name'],$cfg['language']);CcsR57Transport::otpMinutes($t);$result['Authentication']='Approved Copy Code template.';}catch(\Throwable $e){$result['Authentication']='Not ready or not approved. Keep Email link mode.';}
   try{$result+=app(CcsR57Transport::class)->utilityStatuses(CcsR57Notifications::KINDS);}catch(\Throwable $e){$result+=array_fill_keys(CcsR57Notifications::KINDS,'Unavailable');}
  }
  return redirect()->route('developer.r57-auth')->with('r57_check',$result);
 }
}
