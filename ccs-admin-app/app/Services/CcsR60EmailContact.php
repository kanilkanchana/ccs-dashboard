<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/** Only a unique already-registered address is eligible for public access links.
 * A missing address may be enrolled after successful account authentication. */
final class CcsR60EmailContact
{
    private const PREFIX='ccs_r60:email-add:';
    private static function digest(string $v): string {return CcsR57Transport::digest('r60:'.$v);}
    private static function epoch(): string {return (string)app(CcsSqliteBackup::class)->epoch();}
    public static function address(object $c): ?string
    {
        if(($c->deleted_at??null)!==null||($c->is_system_walkin??true))return null;
        $email=CcsVerifiedEmail::normalize($c->email??null);
        return filter_var($email,FILTER_VALIDATE_EMAIL)&&CcsR58EmailEnrollment::unique($email,(int)$c->id)?$email:null;
    }
    public static function mask(string $email): string
    {
        [$local,$domain]=explode('@',$email,2);$parts=explode('.',$domain);$suffix=count($parts)>1?'.'.end($parts):'';
        return substr($local,0,1).'***@'.substr($domain,0,1).'***'.$suffix;
    }
    public static function canAdd(object $c): bool
    {return ($c->deleted_at??null)===null&&!($c->is_system_walkin??true)&&!self::address($c);}
    public static function verifySavedAfterLink(object $c,string $hash): void
    {
        $fresh=DB::table('customers')->where('id',$c->id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
        $email=$fresh?self::address($fresh):null;
        if(!$email||!hash_equals($hash,CcsR57Transport::digest('email:'.$email)))throw new \RuntimeException('Registered email changed');
        if(!CcsVerifiedEmail::address($fresh)){
            if(DB::table('customers')->where('id',$fresh->id)->where('email',$fresh->email)->whereNull('deleted_at')->update(['ccs_verified_email_hash'=>CcsVerifiedEmail::fingerprint($email),'updated_at'=>now()])!==1)throw new \RuntimeException('Registered email changed');
        }
        DB::table('ccs_system_settings')->whereIn('key',[CcsR58EmailEnrollment::PREFIX.$fresh->id,'ccs_r59:email:'.$fresh->id])->delete();
    }
    private static function error(string $message): never {throw ValidationException::withMessages(['email'=>$message]);}
    private static function get(int $id): array {return json_decode((string)DB::table('ccs_system_settings')->where('key',self::PREFIX.$id)->value('value'),true)?:[];}
    private static function accountMatches(?object $a,int $id,int $version): bool
    {return $a&&$a->active&&(int)$a->id===$id&&(int)$a->access_version===$version;}
    /** Called only under CustomerPortalAccess, with the authenticated account as subject. */
    public static function request(object $account,string $proposed): string
    {
        $email=CcsVerifiedEmail::normalize($proposed);$id=(int)$account->customer_id;
        if(!filter_var($email,FILTER_VALIDATE_EMAIL))self::error('Enter a valid email address.');
        if(!app(CcsGmailDelivery::class)->ready())self::error('Email service is temporarily unavailable.');
        if(!RateLimiter::attempt('r60:email-add:'.self::digest((string)$id),3,static fn()=>true,3600))self::error('Please wait before requesting another email link.');
        $token=$id.'-'.bin2hex(random_bytes(32));$hash=self::digest('add:'.$token);
        DB::transaction(function()use($id,$account,$email,$hash){
            $c=DB::table('customers')->where('id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
            $a=DB::table('customer_portal_accounts')->where('customer_id',$id)->lockForUpdate()->first();
            if(!$c||!self::canAdd($c)||!self::accountMatches($a,(int)$account->id,(int)$account->access_version)||!CcsR58EmailEnrollment::unique($email,$id))self::error('Email cannot be added to this account.');
            CcsNotificationAutomation::save(self::PREFIX.$id,['email'=>$email,'hash'=>$hash,'expires'=>time()+600,'epoch'=>self::epoch(),'account_id'=>(int)$a->id,'version'=>(int)$a->access_version,'before'=>self::digest('previous-email:'.json_encode($c->email??null))]);
        },3);
        try {
            $url='https://admin.ccssolutions.lk/customer/email/confirm-address#'.$token;
            $html=view('customer.r60-email-add-mail',['url'=>$url])->render();
            app(CcsGmailDelivery::class)->send($email,'CCS Solutions - Confirm your email',"Confirm the email address you requested while signed in to CCS Solutions.\n\n{$url}\n\nValid for 10 minutes. If you did not request this, ignore this email.",null,'invoice.pdf','application/pdf',$html);
        } catch(\Throwable $e){
            DB::transaction(function()use($id,$hash){$c=DB::table('customers')->where('id',$id)->lockForUpdate()->first();if($c&&hash_equals((string)(self::get($id)['hash']??''),$hash))DB::table('ccs_system_settings')->where('key',self::PREFIX.$id)->delete();});
            self::error('Email could not be submitted. Please try again later.');
        }
        return self::mask($email);
    }
    public static function finish(string $token): bool
    {
        if(!preg_match('/^([1-9][0-9]{0,17})-[a-f0-9]{64}$/D',$token,$m))return false;
        $id=(int)$m[1];$hash=self::digest('add:'.$token);
        return DB::transaction(function()use($id,$hash){
            $c=DB::table('customers')->where('id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
            $a=DB::table('customer_portal_accounts')->where('customer_id',$id)->lockForUpdate()->first();
            $e=self::get($id);$email=(string)($e['email']??'');
            if(!$c||!self::canAdd($c)||($e['expires']??0)<time()||($e['epoch']??'')!==self::epoch()||!hash_equals((string)($e['hash']??''),$hash)||!hash_equals((string)($e['before']??''),self::digest('previous-email:'.json_encode($c->email??null)))||!self::accountMatches($a,(int)($e['account_id']??0),(int)($e['version']??0))||!filter_var($email,FILTER_VALIDATE_EMAIL)||!CcsR58EmailEnrollment::unique($email,$id))return false;
            $q=DB::table('customers')->where('id',$id)->whereNull('deleted_at');
            $q=$c->email===null?$q->whereNull('email'):$q->where('email',$c->email);
            $n=$q->update(['email'=>$email,'ccs_verified_email_hash'=>CcsVerifiedEmail::fingerprint($email),'updated_at'=>now()]);
            if($n!==1)return false;
            DB::table('ccs_system_settings')->whereIn('key',[self::PREFIX.$id,CcsR58EmailEnrollment::PREFIX.$id,'ccs_r59:email:'.$id])->delete();
            DB::table('audit_logs')->insert(['user_id'=>null,'action'=>'customer_email_self_enrolled_r60','entity_type'=>'customer','entity_id'=>$id,'metadata'=>json_encode(['source'=>'authenticated_account','account_id'=>$a->id]),'created_at'=>now(),'updated_at'=>now()]);
            return true;
        },3);
    }
}
