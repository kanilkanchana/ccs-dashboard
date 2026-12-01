<?php
namespace App\Services;
use Illuminate\Support\Facades\{DB,RateLimiter};
use Illuminate\Validation\ValidationException;

/** A private workshop-issued activation key proves the account association, not just the email. */
final class CcsR61EmailEnrollment {
 public const PREFIX='ccs_r61:activation:';
 private static function digest(string $s): string {return CcsR57Transport::digest('r61:'.$s);}
 private static function epoch(): string {return (string)app(CcsSqliteBackup::class)->epoch();}
 private static function get(int $id): array {return json_decode((string)DB::table('ccs_system_settings')->where('key',self::PREFIX.$id)->value('value'),true)?:[];}
 private static function put(int $id,array $v): void {CcsNotificationAutomation::save(self::PREFIX.$id,$v);}
 private static function phone(object $c): ?string {try{return CcsYCloud::phone((string)$c->whatsapp);}catch(\Throwable $e){return null;}}
 private static function account(int $id): ?object {return DB::table('customer_portal_accounts')->where('customer_id',$id)->first();}
 private static function before(object $c): string {return self::digest('previous-email:'.json_encode($c->email??null));}
 private static function error(string $message='The email or activation key cannot be used. Check the details and try again.'): never {throw ValidationException::withMessages(['email'=>$message]);}
 private static function eligible(object $c): bool {return ($c->deleted_at??null)===null&&!($c->is_system_walkin??true)&&!CcsR60EmailContact::address($c)&&self::phone($c)!==null;}
 private static function matches(object $c,array $e): bool {
  $p=self::phone($c);$a=self::account((int)$c->id);
  return self::eligible($c)&&$p&&($e['expires']??0)>=time()&&($e['epoch']??'')===self::epoch()
   &&hash_equals((string)($e['phone_hash']??''),CcsR57Transport::digest('phone:'.$p))
   &&hash_equals((string)($e['before']??''),self::before($c))&&(!$a||$a->active)
   &&(int)($e['account_id']??0)===(int)($a?->id??0)&&(int)($e['account_version']??0)===(int)($a?->access_version??0);
 }
 /** Issued in a trusted workshop encounter. No email approval, no WhatsApp message. */
 public static function issueKey(string $customerCode,int $owner): string {
  return DB::transaction(function()use($customerCode,$owner){
   $c=DB::table('customers')->where('customer_code',$customerCode)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
   if(!$c||!self::eligible($c))self::error('Choose a registered customer with no usable unique email.');
   $a=self::account((int)$c->id);if($a&&!$a->active)self::error('Customer portal access is stopped.');
   $code=strtoupper(bin2hex(random_bytes(16)));
   self::put((int)$c->id,['hash'=>self::digest('key:'.$code),'phone_hash'=>CcsR57Transport::digest('phone:'.self::phone($c)),'before'=>self::before($c),'epoch'=>self::epoch(),'account_id'=>(int)($a?->id??0),'account_version'=>(int)($a?->access_version??0),'expires'=>time()+30*86400]);
   DB::table('ccs_r57_access_challenges')->where('customer_id',$c->id)->where('channel','email_enroll')->delete();
   DB::table('audit_logs')->insert(['user_id'=>$owner,'action'=>'customer_activation_key_issued_r61','entity_type'=>'customer','entity_id'=>$c->id,'metadata'=>'{}','created_at'=>now(),'updated_at'=>now()]);
   return implode('-',str_split($code,8));
  },3);
 }
 public static function check(object $c,string $proposed,string $key): string {
  $email=CcsVerifiedEmail::normalize($proposed);$key=strtoupper(preg_replace('/[\s-]+/','',$key));$e=self::get((int)$c->id);
  if(!preg_match('/^[A-F0-9]{32}$/D',$key)||!filter_var($email,FILTER_VALIDATE_EMAIL)||!self::matches($c,$e)||!hash_equals((string)($e['hash']??''),self::digest('key:'.$key))||!CcsR58EmailEnrollment::unique($email,(int)$c->id))self::error();
  return $email;
 }
 public static function limit(object $c): void {if(!RateLimiter::attempt('r61:activation:'.self::digest((string)$c->id),8,static fn()=>true,900))self::error('Please wait before trying another activation key.');}
 /** Within the same transaction as challenge creation. Never changes the customer email yet. */
 public static function bind(object $c,array $row,string $email,string $key): void {
  $email=self::check($c,$email,$key);$e=self::get((int)$c->id);
  if(!hash_equals($row['email_hash'],CcsR57Transport::digest('email:'.$email)))self::error();
  $e['challenge']=$row['id'];$e['pending_email']=$email;self::put((int)$c->id,$e);
 }
 public static function candidate(object $c,object $row): ?string {
  $e=self::get((int)$c->id);$email=(string)($e['pending_email']??'');
  if($row->channel!=='email_enroll'||(int)$row->customer_id!==(int)$c->id||!self::matches($c,$e)||($e['challenge']??'')!==$row->id||!filter_var($email,FILTER_VALIDATE_EMAIL)||!CcsR58EmailEnrollment::unique($email,(int)$c->id)||!hash_equals((string)$row->email_hash,CcsR57Transport::digest('email:'.$email)))return null;
  return $email;
 }
 /** Called only after the link is verified and atomically claimed, within password transaction. */
 public static function complete(object $c,object $row): void {
  $fresh=DB::table('customers')->where('id',$c->id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
  $email=$fresh?self::candidate($fresh,$row):null;if(!$email)throw new \RuntimeException('Enrollment contact changed');
  $q=DB::table('customers')->where('id',$fresh->id)->whereNull('deleted_at');
  $q=$fresh->email===null?$q->whereNull('email'):$q->where('email',$fresh->email);
  if($q->update(['email'=>$email,'ccs_verified_email_hash'=>CcsVerifiedEmail::fingerprint($email),'updated_at'=>now()])!==1)throw new \RuntimeException('Customer email changed');
  DB::table('ccs_system_settings')->whereIn('key',[self::PREFIX.$fresh->id,CcsR58EmailEnrollment::PREFIX.$fresh->id,'ccs_r59:email:'.$fresh->id])->delete();
  DB::table('audit_logs')->insert(['user_id'=>null,'action'=>'customer_email_self_enrolled_r61','entity_type'=>'customer','entity_id'=>$fresh->id,'metadata'=>'{}','created_at'=>now(),'updated_at'=>now()]);
 }
}
