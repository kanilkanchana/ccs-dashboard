<?php
namespace App\Services;

use Illuminate\Support\Facades\{DB,RateLimiter};
use Illuminate\Validation\ValidationException;

/** A customer proves possession of the registered WhatsApp account by sending a
 * message themselves. No outgoing authentication template or admin approval. */
final class CcsR59EmailEnrollment
{
    public const URL='https://admin.ccssolutions.lk/customer/ycloud-email-confirmation';
    public const EVENT='whatsapp.inbound_message.received';
    private const PREFIX='ccs_r59:email:';
    public static function secretPath(): string {return storage_path('app/private/ycloud/r59-webhook.secret');}
    public static function secret(): ?string {
        $p=self::secretPath();
        if(!is_file($p)||is_link($p)||!is_readable($p)||(fileperms($p)&0077)!==0)return null;
        $s=trim((string)file_get_contents($p));
        return preg_match('/^[A-Za-z0-9_-]{20,256}$/D',$s)?$s:null;
    }
    public static function signatureValid(string $body,string $header,string $secret,int $now): bool {
        if(strlen($body)>65536||strlen($header)>512||!preg_match('/^t=(\d{1,12}),\s*s=([a-fA-F0-9]{64})$/D',trim($header),$m))return false;
        return abs($now-(int)$m[1])<=300&&hash_equals(hash_hmac('sha256',$m[1].'.'.$body,$secret),strtolower($m[2]));
    }
    private static function digest(string $v): string {return CcsR57Transport::digest('r59:'.$v);}
    private static function phoneHash(string $p): string {return CcsR57Transport::digest('phone:'.$p);}
    private static function epoch(): string {return (string)app(CcsSqliteBackup::class)->epoch();}
    private static function phone(?object $c): ?string {try{return $c?CcsYCloud::phone((string)$c->whatsapp):null;}catch(\Throwable $e){return null;}}
    private static function uniquePhone(object $c,string $phone): bool {
        foreach(DB::table('customers')->whereNull('deleted_at')->where('is_system_walkin',false)->where('id','!=',$c->id)->whereNotNull('whatsapp')->select('id','whatsapp')->cursor() as $other){if(self::phone($other)===$phone)return false;}
        return true;
    }
    private static function current(int $id): array {
        $value=DB::table('ccs_system_settings')->where('key',self::PREFIX.$id)->value('value');
        return json_decode((string)$value,true)?:[];
    }
    private static function save(int $id,array $entry): void {CcsNotificationAutomation::save(self::PREFIX.$id,$entry);}
    private static function matches(object $c,array $e): bool {
        if(!$e||($e['expires']??0)<time()||($e['epoch']??'')!==self::epoch()||($e['revision']??'')!==CcsR57Transport::config()['revision']||($c->deleted_at??null)!==null||($c->is_system_walkin??true))return false;
        $phone=self::phone($c);$email=(string)($e['email']??'');$original=CcsVerifiedEmail::normalize($c->email??null);
        if(!$phone||!hash_equals((string)($e['phone_hash']??''),self::phoneHash($phone))||!self::uniquePhone($c,$phone)||$original!==($e['original_email']??null)||!filter_var($email,FILTER_VALIDATE_EMAIL)||($original!==''&&$original!==$email)||!CcsR58EmailEnrollment::unique($email,(int)$c->id))return false;
        $v=DB::table('vehicles')->whereNull('deleted_at')->where('is_system_walkin',false)->whereRaw("UPPER(REPLACE(REPLACE(registration_number, ' ', ''), '-', '')) = ?",[(string)($e['plate']??'')])->limit(2)->pluck('customer_id');
        if($v->count()!==1||(int)$v->first()!==(int)$c->id)return false;
        $a=DB::table('customer_portal_accounts')->where('customer_id',$c->id)->first();
        return (!$a||$a->active)&&(int)($a->id??0)===(int)($e['account_id']??0)&&(int)($a->access_version??0)===(int)($e['account_version']??0);
    }
    /** Keep the new email out of the customer record until both channels are verified. */
    public static function start(object $c,array $identity,?string $proposed,string $session): array {
        $id=(int)$c->id;
        if(!self::secret())throw ValidationException::withMessages(['email'=>'Automatic email setup is not ready. Please contact CCS.']);
        $saved=CcsR58EmailEnrollment::saved($c);$original=CcsVerifiedEmail::normalize($c->email??null);
        if(!$saved&&$original!=='')throw ValidationException::withMessages(['email'=>'Your saved email needs a correction. Contact CCS.']);
        $email=$saved??CcsVerifiedEmail::normalize($proposed);
        if(!filter_var($email,FILTER_VALIDATE_EMAIL))throw ValidationException::withMessages(['email'=>'Enter a valid email address.']);
        if(!RateLimiter::attempt('r59:start:'.self::digest((string)$id),3,static fn()=>true,3600))throw ValidationException::withMessages(['email'=>'Please wait before requesting another confirmation.']);
        return DB::transaction(function()use($id,$email,$original,$identity,$session){
            $fresh=DB::table('customers')->where('id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
            $a=DB::table('customer_portal_accounts')->where('customer_id',$id)->first();
            $token=bin2hex(random_bytes(24));$request=$id.'-'.$token;
            $e=['state'=>'waiting','email'=>$email,'original_email'=>$original,'plate'=>$identity['plate'],'phone_hash'=>$identity['phone_hash'],'session_hash'=>self::digest('session:'.$session),'request_hash'=>self::digest('request:'.$request),'created'=>time(),'expires'=>time()+600,'epoch'=>self::epoch(),'revision'=>CcsR57Transport::config()['revision'],'account_id'=>$a->id??null,'account_version'=>$a->access_version??0];
            if(!$fresh||!self::matches($fresh,$e)||CcsVerifiedEmail::address($fresh))throw ValidationException::withMessages(['email'=>'Automatic setup is unavailable for these details. Check your details or contact CCS.']);
            $prior=self::current($id);
            if(($prior['state']??'')==='verified'&&self::matches($fresh,$prior))throw ValidationException::withMessages(['email'=>'A confirmation is already active. Return to the original request or wait for it to expire.']);
            self::save($id,$e);
            return ['request'=>$request,'email'=>$email,'plate'=>$identity['plate'],'expires'=>$e['expires']];
        },3);
    }
    public static function sessionState(object $c,array $request,string $session): ?string {
        $e=self::current((int)$c->id);
        if(!self::matches($c,$e)||!hash_equals((string)($e['request_hash']??''),self::digest('request:'.($request['request']??'')))||!hash_equals((string)($e['session_hash']??''),self::digest('session:'.$session)))return null;
        return in_array($e['state']??'',['waiting','verified'],true)?$e['state']:null;
    }
    public static function message(array $request): string {
        return 'CCS EMAIL CONFIRM '.$request['request'].' EMAIL '.$request['email'].' PLATE '.$request['plate'];
    }
    public static function whatsappUrl(array $request): string {return 'https://wa.me/'.ltrim(CcsYCloud::SENDER,'+').'?text='.rawurlencode(self::message($request));}
    /** Only signed real customer inbound text for the correct business number is accepted. */
    public static function accept(array $event): void {
        if(($event['type']??null)!==self::EVENT||($event['apiVersion']??null)!=='v2')return;
        $m=$event['whatsappInboundMessage']??null;
        if(!is_array($m)||($m['wabaId']??null)!==CcsYCloud::WABA||($m['type']??null)!=='text'||!empty($m['groupId'])||!is_string($m['to']??null)||!is_string($m['from']??null))return;
        $to=trim($m['to']);if(preg_match('/^[1-9][0-9]{7,14}$/D',$to))$to='+'.$to;
        if($to!==CcsYCloud::SENDER)return;
        try{$from=CcsYCloud::phone($m['from']);}catch(\Throwable $e){return;}
        $text=$m['text']['body']??null;
        if(!is_string($text)||strlen($text)>600||!preg_match('/^CCS EMAIL CONFIRM ([1-9][0-9]{0,17}-[a-f0-9]{48}) EMAIL (\S{1,254}) PLATE ([A-Z0-9]{2,30})$/D',trim($text),$parts))return;
        $id=(int)explode('-',$parts[1],2)[0];
        if(!is_string($m['sendTime']??null)||!($sent=strtotime($m['sendTime']))||$sent>time()+120)return;
        DB::transaction(function()use($id,$parts,$from,$sent){
            $c=DB::table('customers')->where('id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
            $e=self::current($id);
            if(!$c||($e['state']??'')!=='waiting'||!self::matches($c,$e)||$sent<(int)$e['created']-5||!hash_equals((string)$e['request_hash'],self::digest('request:'.$parts[1]))||$parts[2]!==$e['email']||$parts[3]!==$e['plate']||!hash_equals($e['phone_hash'],self::phoneHash($from)))return;
            $e['state']='verified';$e['verified_at']=time();$e['expires']=time()+1200;self::save($id,$e);
            DB::table('audit_logs')->insert(['user_id'=>null,'action'=>'customer_email_whatsapp_confirmed_r59','entity_type'=>'customer','entity_id'=>$id,'metadata'=>json_encode(['channel'=>'inbound_whatsapp']),'created_at'=>now(),'updated_at'=>now()]);
        },3);
    }
    public static function candidate(object $c): ?string {
        $e=self::current((int)$c->id);
        return ($e['state']??'')==='verified'&&self::matches($c,$e)?$e['email']:null;
    }
    /** Invoked within R57's atomic single-use password-creation transaction. */
    public static function finish(object $c,string $hash): bool {
        $fresh=DB::table('customers')->where('id',$c->id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
        $email=$fresh?self::candidate($fresh):null;
        if(!$email||!hash_equals($hash,CcsR57Transport::digest('email:'.$email)))return false;
        $n=DB::table('customers')->where('id',$fresh->id)->whereNull('deleted_at')->where('email',$fresh->email)->update(['email'=>$email,'ccs_verified_email_hash'=>CcsVerifiedEmail::fingerprint($email),'updated_at'=>now()]);
        if($n!==1)throw new \RuntimeException('Customer email changed');
        DB::table('ccs_system_settings')->whereIn('key',[self::PREFIX.$fresh->id,CcsR58EmailEnrollment::PREFIX.$fresh->id])->delete();
        DB::table('audit_logs')->insert(['user_id'=>null,'action'=>'customer_email_self_enrolled_r59','entity_type'=>'customer','entity_id'=>$fresh->id,'metadata'=>json_encode(['channels'=>['inbound_whatsapp','email_link']]),'created_at'=>now(),'updated_at'=>now()]);
        return true;
    }
}
