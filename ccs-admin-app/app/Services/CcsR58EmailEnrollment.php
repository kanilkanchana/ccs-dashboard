<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/** Owner-approved enrollment only. Public users cannot replace a customer's contact. */
final class CcsR58EmailEnrollment
{
    public const PREFIX='ccs_r58:email_enroll:';
    public static function saved(object $c): ?string
    {
        $email=CcsVerifiedEmail::normalize($c->email??null);
        return filter_var($email,FILTER_VALIDATE_EMAIL)?$email:null;
    }
    public static function mask(string $email): string
    {
        [$local,$domain]=explode('@',$email,2);
        $parts=explode('.',$domain);$suffix=count($parts)>1?'.'.end($parts):'';
        return mb_substr($local,0,1).'***@'.mb_substr($domain,0,1).'***'.$suffix;
    }
    private static function epoch(): string {return (string)app(CcsSqliteBackup::class)->epoch();}
    private static function phone(object $c): ?string {try{return CcsYCloud::phone((string)$c->whatsapp);}catch(\Throwable $e){return null;}}
    private static function digest(string $s): string {return CcsR57Transport::digest($s);}
    public static function unique(string $email,int $id): bool
    {return !DB::table('customers')->whereNull('deleted_at')->where('id','!=',$id)->whereRaw('LOWER(TRIM(email)) = ?',[$email])->exists();}
    public static function entry(int $id): array
    {
        $row=DB::table('ccs_system_settings')->where('key',self::PREFIX.$id)->value('value');
        return json_decode((string)$row,true)?:[];
    }
    private static function write(int $id,array $entry): void {CcsNotificationAutomation::save(self::PREFIX.$id,$entry);}
    public static function eligible(object $c): ?string
    {
        if($email=CcsVerifiedEmail::address($c))return $email;
        if($email=CcsR59EmailEnrollment::candidate($c))return $email;
        $email=self::saved($c);$phone=self::phone($c);$e=self::entry((int)$c->id);
        if(!$email||!$phone||($e['state']??'')!=='approved'||(int)($e['expires']??0)<time()||($e['epoch']??'')!==self::epoch()
            ||($e['email']??'')!==$email||!hash_equals((string)($e['phone_hash']??''),self::digest('phone:'.$phone))||!self::unique($email,(int)$c->id))return null;
        $matches=DB::table('vehicles')->whereNull('deleted_at')->where('is_system_walkin',false)->whereRaw("UPPER(REPLACE(REPLACE(registration_number, ' ', ''), '-', '')) = ?",[(string)($e['plate']??'')])->limit(2)->pluck('customer_id');
        return $matches->count()===1&&(int)$matches->first()===(int)$c->id?$email:null;
    }
    public static function request(object $c,array $identity,?string $proposed): void
    {
        $id=(int)$c->id;$phone=self::phone($c);$saved=self::saved($c);
        // Invalid nonblank saved address also needs a staff correction, never a public overwrite.
        if(!$saved&&trim((string)($c->email??''))!=='')throw ValidationException::withMessages(['email'=>'The saved email needs a workshop correction. Please contact CCS.']);
        $email=$saved??CcsVerifiedEmail::normalize($proposed);
        if(!$phone||!filter_var($email,FILTER_VALIDATE_EMAIL))throw ValidationException::withMessages(['email'=>'Enter a valid email address.']);
        if(!hash_equals((string)$identity['phone_hash'],self::digest('phone:'.$phone)))throw ValidationException::withMessages(['email'=>'Start again.']);
        if(!RateLimiter::attempt('r58:enroll:'.self::digest((string)$id),3,static fn()=>true,3600))throw ValidationException::withMessages(['email'=>'Please wait before making another request.']);
        DB::transaction(function()use($id,$email,$identity){
            $fresh=DB::table('customers')->where('id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
            $p=$fresh?self::phone($fresh):null;
            if(!$fresh||!$p||!hash_equals($identity['phone_hash'],self::digest('phone:'.$p)))return;
            if(self::eligible($fresh))return;
            if(trim((string)$fresh->email)!==''&&self::saved($fresh)!==$email)return;
            if(!self::unique($email,$id))return; // No disclosure of another customer's email.
            $prior=self::entry($id);
            if(($prior['state']??'')==='pending'&&($prior['expires']??0)>=time()&&($prior['epoch']??'')===self::epoch())return;
            self::write($id,['state'=>'pending','request_id'=>bin2hex(random_bytes(16)),'email'=>$email,'plate'=>$identity['plate'],'phone_hash'=>$identity['phone_hash'],'epoch'=>self::epoch(),'created'=>time(),'expires'=>time()+86400]);
        },3);
    }
    public static function decide(int $id,string $requestId,string $decision,int $owner): void
    {
        DB::transaction(function()use($id,$requestId,$decision,$owner){
            $c=DB::table('customers')->where('id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
            $e=self::entry($id);$p=$c?self::phone($c):null;
            if(!$c||!$p||($e['state']??'')!=='pending'||!hash_equals((string)($e['request_id']??''),$requestId)||($e['expires']??0)<time()||($e['epoch']??'')!==self::epoch()||!hash_equals((string)($e['phone_hash']??''),self::digest('phone:'.$p)))throw ValidationException::withMessages(['request'=>'Request expired or customer contact changed.']);
            if($decision==='approve'){
                $email=$e['email'];
                $matches=DB::table('vehicles')->whereNull('deleted_at')->where('is_system_walkin',false)->whereRaw("UPPER(REPLACE(REPLACE(registration_number, ' ', ''), '-', '')) = ?",[$e['plate']])->limit(2)->pluck('customer_id');
                if($matches->count()!==1||(int)$matches->first()!==$id||!filter_var($email,FILTER_VALIDATE_EMAIL)||!self::unique($email,$id)||($c->email!==null&&trim((string)$c->email)!==''&&self::saved($c)!==$email))throw ValidationException::withMessages(['request'=>'Vehicle or email changed, or the email is shared. Review the customer record first.']);
                $a=DB::table('customer_portal_accounts')->where('customer_id',$id)->first();if($a&&!$a->active)throw ValidationException::withMessages(['request'=>'Customer portal access is stopped.']);
                // Do NOT mark email verified until the actual single-use email link is redeemed.
                if(!CcsVerifiedEmail::address($c))DB::table('customers')->where('id',$id)->update(['email'=>$email,'ccs_verified_email_hash'=>null,'updated_at'=>now()]);
                $e['state']='approved';$e['expires']=time()+7*86400;
                DB::table('ccs_r57_access_challenges')->where('customer_id',$id)->update(['consumed'=>time()]);
            }else{$e['state']='rejected';$e['expires']=time();}
            $e['reviewed_by']=$owner;$e['reviewed_at']=time();self::write($id,$e);
            DB::table('audit_logs')->insert(['user_id'=>$owner,'action'=>'customer_email_enrollment_'.$decision.'_r58','entity_type'=>'customer','entity_id'=>$id,'metadata'=>json_encode(['request_id'=>$requestId]),'created_at'=>now(),'updated_at'=>now()]);
        },3);
    }
    public static function verifyAfterLink(object $c,string $emailHash): void
    {
        if(CcsR59EmailEnrollment::finish($c,$emailHash))return;
        $email=self::eligible($c);
        if(!$email||!hash_equals($emailHash,self::digest('email:'.$email)))throw new \RuntimeException('Email changed');
        if(!CcsVerifiedEmail::address($c)){
            $n=DB::table('customers')->where('id',$c->id)->where('email',$c->email)->whereNull('deleted_at')->update(['ccs_verified_email_hash'=>CcsVerifiedEmail::fingerprint($email),'updated_at'=>now()]);
            if($n!==1)throw new \RuntimeException('Email changed');
        }
        DB::table('ccs_system_settings')->where('key',self::PREFIX.$c->id)->delete();
    }
}
