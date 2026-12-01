<?php
namespace App\Services;
use Illuminate\Support\Facades\{DB,Log,Schema};

/** Only transaction-specific, consented notifications; never contains an access token or password. */
final class CcsR57Notifications {
 public const KINDS=['ccs_website_request_received','ccs_website_reviewed','ccs_website_cancelled','ccs_booking_confirmed','ccs_account_request','ccs_account_activated','ccs_password_changed'];
 private static function hashContact(object $c): string {return CcsR57Transport::digest('contact:'.trim((string)($c->whatsapp??'')).':'.mb_strtolower(trim((string)($c->email??''))));}
 private static function epoch(): string {return (string)app(CcsSqliteBackup::class)->epoch();}
 private static function record(string $kind,int $id,string $event,object $subject,array $payload,bool $wa,bool $email): void {
  try{if(!Schema::hasTable('ccs_r57_message_events'))return;$cfg=CcsR57Transport::config();
   DB::table('ccs_r57_message_events')->insertOrIgnore(['event_key'=>hash('sha256',$event),'kind'=>$kind,'subject_id'=>$id,'contact_hash'=>self::hashContact($subject),'payload'=>json_encode($payload+['epoch'=>self::epoch()],JSON_THROW_ON_ERROR),'wa_state'=>$wa&&$cfg['wa_updates']?'pending':'disabled','email_state'=>$email&&$cfg['email_updates']?'pending':'disabled','created_at'=>now(),'updated_at'=>now()]);
  }catch(\Throwable $e){Log::warning('CCS R57 notification queue unavailable',['type'=>get_class($e)]);}
 }
 public static function account(string $kind,object $c,string $event,string $purpose,bool $consent,bool $email): void {
  try{$saved=app(CcsNotificationAutomation::class)->consentValid($c);
   // A matched plate and phone do not prove identity. Only after link/OTP verification may fresh opt-in be used.
   $verified=$kind!=='ccs_account_request';$wa=CcsR57Transport::config()['mode']==='whatsapp_otp'&&($saved||($verified&&$consent));
   self::record($kind,(int)$c->id,'account:'.$kind.':'.$event,$c,['type'=>'account','plate'=>(string)$c->matched_plate,'purpose'=>$purpose,'explicit'=>$verified&&$consent,'changed_at'=>now('Asia/Colombo')->format('d M Y, h:i A')],$wa,$email);
  }catch(\Throwable $e){Log::warning('CCS R57 account notification unavailable',['type'=>get_class($e)]);}
 }
 public static function websiteReceived(array $r): void {
  if(!empty($r['duplicate'])||empty($r['reference']))return;
  try{$b=DB::table('ccs_website_requests')->where('public_reference',$r['reference'])->first();if($b)self::website($b,'ccs_website_request_received');}catch(\Throwable $e){Log::warning('CCS R57 intake notification unavailable',['type'=>get_class($e)]);}
 }
 public static function websiteStatus(object $b,string $previous,?string $action,?string $oldDate=null,?string $oldTime=null): void {
  try{$kind=match($b->status){'reviewing'=>'ccs_website_reviewed','cancelled'=>'ccs_website_cancelled','confirmed'=>'ccs_booking_confirmed',default=>null};
   if(!$kind)return;
   if($b->status===$previous&&($b->status!=='confirmed'||($oldDate===(string)$b->confirmed_date&&$oldTime===(string)$b->confirmed_time)))return;
   self::website($b,$kind,$action==='cancel_no_response');
  }catch(\Throwable $e){Log::warning('CCS R57 website status notification unavailable',['type'=>get_class($e)]);}
 }
 private static function website(object $b,string $kind,bool $noResponse=false): void {
  if(empty($b->contact_consent))return;
  $event='website:'.$b->id.':'.$kind;
  if($kind==='ccs_booking_confirmed')$event.=':'.$b->confirmed_date.':'.$b->confirmed_time;
  // No internal notes, diagnoses, staff comments or authentication credentials in notifications.
  $payload=['type'=>'website','status'=>(string)$b->status,'date'=>(string)($b->confirmed_date??''),'time'=>(string)($b->confirmed_time??''),'no_response'=>$noResponse];
  self::record($kind,(int)$b->id,$event,$b,$payload,trim((string)($b->whatsapp??''))!=='',filter_var((string)($b->email??''),FILTER_VALIDATE_EMAIL)!==false);
 }
 private function uniqueWhatsApp(object $c,string $p): bool {
  foreach(DB::table('customers')->whereNull('deleted_at')->where('is_system_walkin',false)->where('id','!=',$c->id)->whereNotNull('whatsapp')->select('id','whatsapp')->cursor() as $other){try{if(CcsYCloud::phone((string)$other->whatsapp)===$p)return false;}catch(\Throwable $e){}}
  return true;
 }
 private function details(object $e): ?array {
  $p=json_decode($e->payload,true);if(!is_array($p)||($p['epoch']??'')!==self::epoch())return null;
  $k=$e->kind;
  if($p['type']==='website'){
   $c=DB::table('ccs_website_requests')->where('id',$e->subject_id)->first();
   if(!$c||!$c->contact_consent||!hash_equals($e->contact_hash,self::hashContact($c)))return null;
   if($k!=='ccs_website_request_received'&&$c->status!==$p['status'])return null;
   if($k==='ccs_booking_confirmed'&&((string)$c->confirmed_date!==$p['date']||(string)$c->confirmed_time!==$p['time']))return null;
   $f=['name'=>$c->name,'reference'=>$c->public_reference,'plate'=>trim((string)($c->registration_number??''))?:trim((string)($c->vehicle??''))?:'Not provided','service'=>trim((string)($c->service??''))?:'Workshop request','status'=>'Reviewed','details'=>'Our team will contact you to arrange the next step.','reason'=>$p['no_response']?'Unable to reach you after follow-ups.':'Request cancelled. Please contact CCS for details.','date'=>$k==='ccs_booking_confirmed'?(string)$c->confirmed_date:substr((string)$c->created_at,0,10),'time'=>substr((string)($c->confirmed_time??''),0,5)];
   $wa=trim((string)($c->whatsapp??''));$email=filter_var((string)($c->email??''),FILTER_VALIDATE_EMAIL)?$c->email:null;
  }else{
   $c=DB::table('customers')->where('id',$e->subject_id)->whereNull('deleted_at')->where('is_system_walkin',false)->first();
   if(!$c||!hash_equals($e->contact_hash,self::hashContact($c)))return null;
   $plate=(string)$p['plate'];$norm=strtoupper(preg_replace('/[\s-]+/','',$plate));
   if(!DB::table('vehicles')->where('customer_id',$c->id)->whereNull('deleted_at')->where('is_system_walkin',false)->whereRaw("UPPER(REPLACE(REPLACE(registration_number,' ',''),'-','')) = ?",[$norm])->exists())return null;
   $wa=null;try{$n=CcsYCloud::phone((string)$c->whatsapp);$saved=app(CcsNotificationAutomation::class)->consent($c);$allowed=app(CcsNotificationAutomation::class)->consentValid($c)||(!empty($p['explicit'])&&($saved['enabled']??null)!==false);if($allowed&&$this->uniqueWhatsApp($c,$n))$wa=$n;}catch(\Throwable $ex){}
   if(CcsR57Transport::config()['mode']!=='whatsapp_otp')$wa=null;
   $email=CcsVerifiedEmail::address($c);$f=['name'=>$c->name,'customer_id'=>$c->customer_code,'plate'=>$plate,'request_type'=>$p['purpose']==='setup'?'Account Activation':'Password Reset','changed_at'=>$p['changed_at']];
  }
  if($wa){try{$wa=CcsYCloud::phone($wa);}catch(\Throwable $ex){$wa=null;}}
  return ['fields'=>$f,'whatsapp'=>$wa,'email'=>$email];
 }
 private function emailText(string $kind,array $f): array {
  $title=match($kind){'ccs_website_request_received'=>'Service request received','ccs_website_reviewed'=>'Service request reviewed','ccs_website_cancelled'=>'Service request cancelled','ccs_booking_confirmed'=>'Service booking confirmed','ccs_account_activated'=>'Customer account activated','ccs_password_changed'=>'Password changed',default=>'Customer account request'};
  $lines=['Dear '.$f['name'].',','',$title.'.'];foreach(['reference'=>'Reference','plate'=>'Vehicle','service'=>'Service','date'=>'Date','time'=>'Time','reason'=>'Reason','changed_at'=>'Date and time'] as $key=>$label){if(!empty($f[$key])&&($key!=='reason'||$kind==='ccs_website_cancelled'))$lines[]=$label.': '.$f[$key];}
  if($kind==='ccs_website_reviewed')$lines[]='Our team will contact you regarding the next step.';
  if($kind==='ccs_password_changed')$lines[]='If you did not request this change, contact CCS immediately.';
  $lines[]='';$lines[]='CCS Solutions | https://ccssolutions.lk/';return [$title,implode("\n",$lines)];
 }
 private function state(int $id,string $ch,string $state,?string $receipt=null): void {
  $d=[$ch.'_state'=>$state,'updated_at'=>now()];if($receipt!==null)$d[$ch.'_id']=$receipt;DB::table('ccs_r57_message_events')->where('id',$id)->update($d);
 }
 public function run(): array {
  if(!Schema::hasTable('ccs_r57_message_events'))return ['status'=>'migration_required'];
  $cfg=CcsR57Transport::config();$out=['submitted'=>0,'waiting'=>0,'review'=>0,'skipped'=>0];
  $dbLock=fopen(app(CcsSqliteBackup::class)->root().'/database.lock','c');if(!$dbLock||!flock($dbLock,LOCK_SH|LOCK_NB)){if($dbLock)fclose($dbLock);return ['status'=>'maintenance_lock'];}
  try{
   // Retain only fresh transactional messages; no historical backfill or blind retries.
   foreach(['wa','email'] as $ch){$field=$ch.'_state';DB::table('ccs_r57_message_events')->whereIn($field,['pending','waiting'])->where('created_at','<',now()->subHours(48))->update([$field=>'expired','updated_at'=>now()]);
    if(!($ch==='wa'?$cfg['wa_updates']:$cfg['email_updates']))continue;
    $events=DB::table('ccs_r57_message_events')->where(function($q)use($field){$q->where($field,'pending')->orWhere(fn($s)=>$s->where($field,'waiting')->where('updated_at','<',now()->subMinutes(10)));})->orderBy('id')->limit(8)->get();
    foreach($events as $e){
     try{$d=$this->details($e);}catch(\Throwable $ex){$d=null;}
     $to=$d[$ch==='wa'?'whatsapp':'email']??null;if(!$to||!in_array($e->kind,self::KINDS,true)){$this->state($e->id,$ch,'skipped');$out['skipped']++;continue;}
     // Read-only preflight before claiming a message. Recheck approval at send time.
     try{if($ch==='wa'){$transport=app(CcsR57Transport::class);$template=$transport->template($e->kind,'en');CcsR57Transport::utilityComponents($template,$d['fields']);}else{if(!app(CcsGmailDelivery::class)->ready())throw new \RuntimeException();}}
     catch(\Throwable $ex){$this->state($e->id,$ch,'waiting');$out['waiting']++;continue;}
     if(DB::table('ccs_r57_message_events')->where('id',$e->id)->whereIn($field,['pending','waiting'])->update([$field=>'sending','updated_at'=>now()])!==1)continue;
     try{
      if($ch==='wa')$receipt=$transport->utility($e->kind,$to,$d['fields'],'event:'.$e->event_key);
      else{[$title,$body]=$this->emailText($e->kind,$d['fields']);$receipt=app(CcsGmailDelivery::class)->send($to,'CCS Solutions - '.$title,$body);}
      $this->state($e->id,$ch,'submitted',$receipt);$out['submitted']++;
     }catch(\Throwable $ex){$this->state($e->id,$ch,'review');$out['review']++;}
    }
   }
   // Retain consumed/expired challenge metadata briefly; never store raw codes or links.
   DB::table('ccs_r57_access_challenges')->where('expires','<',time()-86400)->delete();
   CcsNotificationAutomation::save('ccs_r57:last_run',['at'=>now('Asia/Colombo')->toIso8601String(),'result'=>$out]);return $out;
  }finally{flock($dbLock,LOCK_UN);fclose($dbLock);}
 }
}
