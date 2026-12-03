<?php
namespace App\Services;

use App\Models\CcsDeveloperAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use lbuchs\WebAuthn\WebAuthn;

/** WebAuthn verification uses the pinned upstream library, never browser-only trust. */
final class CcsDeveloperPasskeyR89
{
    private const ORIGIN = 'https://admin.ccssolutions.lk';
    private const RP = 'admin.ccssolutions.lk';
    public static function libraryPath(): string { return storage_path('app/private/ccs-r89-webauthn'); }
    public static function available(): bool { return extension_loaded('openssl') && is_file(self::libraryPath().'/src/WebAuthn.php') && is_file(self::libraryPath().'/.verified-r89'); }
    private static function fail(string $message='Passkey verification failed. Try again or sign in with your developer password.'): never
    { throw ValidationException::withMessages(['passkey'=>$message]); }
    public static function encode(string $bytes): string { return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '='); }
    public static function decode(string $value): string {
        if($value==='' || strlen($value)>140000 || !preg_match('/\A[A-Za-z0-9_-]+\z/D',$value))self::fail();
        $bytes=base64_decode(strtr($value,'-_','+/'),true);
        if($bytes===false || self::encode($bytes)!==$value)self::fail();
        return $bytes;
    }
    private static function key(): string {
        $key=(string)config('app.key');if($key==='')self::fail('Passkey configuration unavailable.');return $key;
    }
    private static function signature(array $data): string {return hash_hmac('sha256',json_encode($data,JSON_THROW_ON_ERROR),self::key());}
    private static function binding(CcsDeveloperAccount $account): string {
        return self::signature([(int)$account->id,(int)$account->access_version,(string)$account->password,(string)app(CcsSqliteBackup::class)->epoch()]);
    }
    private static function sessionBinding(Request $r): string {return hash_hmac('sha256',$r->session()->getId(),self::key());}
    private static function userHandle(CcsDeveloperAccount $a): string {return hash_hmac('sha256','ccs-r89-dev:'.$a->id,self::key(),true);}
    private static function root(): string {
        $p=storage_path('app/private/ccs-r89-developer-passkeys');
        if(!is_dir($p)&&!mkdir($p,0700,true)&&!is_dir($p))self::fail('Passkey storage unavailable.');
        if(is_link($p))self::fail('Passkey storage unavailable.');return $p;
    }
    private static function read(string $p): ?array {
        if(!is_file($p))return null;
        $v=json_decode((string)file_get_contents($p),true,32,JSON_THROW_ON_ERROR);
        if(!is_array($v)||!is_array($v['data']??null)||!is_string($v['mac']??null)||!hash_equals(self::signature($v['data']),$v['mac']))self::fail('Passkey storage needs review.');
        return $v['data'];
    }
    private static function write(string $p,array $data): void {
        $json=json_encode(['data'=>$data,'mac'=>self::signature($data)],JSON_THROW_ON_ERROR);
        $tmp=tempnam(dirname($p),'.r89-');if(!$tmp)self::fail('Passkey storage unavailable.');
        try{if(!chmod($tmp,0600)||file_put_contents($tmp,$json,LOCK_EX)!==strlen($json)||!rename($tmp,$p))self::fail('Passkey storage unavailable.');}finally{if(is_file($tmp))unlink($tmp);}
    }
    private function withAccount(int $id,callable $fn) {
        $root=self::root();$f=fopen($root.'/'.$id.'.lock','c');
        if(!$f||!flock($f,LOCK_EX|LOCK_NB)){if($f)fclose($f);self::fail('Another passkey operation is active. Try again.');}
        try{
            $a=CcsDeveloperAccount::find($id);if(!$a||!$a->active)self::fail();
            $path=$root.'/'.$id.'.json';$pending=$root.'/'.$id.'.challenge';
            $binding=self::binding($a);$data=self::read($path);
            if(!$data||!hash_equals($binding,(string)($data['binding']??'')))$data=['binding'=>$binding,'credentials'=>[]];
            return $fn($a,$data,$path,$pending);
        }finally{flock($f,LOCK_UN);fclose($f);}
    }
    private function webauthn(): WebAuthn {
        if(!self::available())self::fail('Passkey library is not installed. Use password sign-in.');
        if(!class_exists(WebAuthn::class,false)){
            $root=self::libraryPath().'/src/';
            spl_autoload_register(static function(string $class)use($root){$prefix='lbuchs\\WebAuthn\\';if(!str_starts_with($class,$prefix))return;$suffix=substr($class,strlen($prefix));if(!preg_match('/\A[A-Za-z0-9_\\\\]+\z/D',$suffix))return;$file=$root.str_replace('\\','/',$suffix).'.php';if(is_file($file))require_once $file;});
        }
        return new WebAuthn('CCS Solutions Developer',self::RP,['none'],true);
    }
    private function guardOrigin(Request $r): void {
        if($r->getSchemeAndHttpHost()!==self::ORIGIN || !hash_equals(self::ORIGIN,(string)$r->headers->get('Origin','')))self::fail('Secure origin could not be verified. Open https://admin.ccssolutions.lk directly. If it persists, check server HTTPS/proxy configuration.');
    }
    private function client(string $data,string $type): void {
        $v=json_decode($data,true,16,JSON_THROW_ON_ERROR);
        if(!is_array($v)||($v['type']??null)!==$type||($v['origin']??null)!==self::ORIGIN||!empty($v['crossOrigin']))self::fail();
    }
    private function challenge(Request $r,string $path,string $type,string $binding,WebAuthn $web): void {
        self::write($path,['type'=>$type,'binding'=>$binding,'session'=>self::sessionBinding($r),'challenge'=>self::encode($web->getChallenge()->getBinaryString()),'expires'=>time()+120]);
    }
    private function consume(Request $r,string $path,string $type,string $binding): string {
        $p=self::read($path);
        if(!$p||($p['type']??null)!==$type||($p['expires']??0)<time()||!hash_equals($binding,(string)($p['binding']??''))||!hash_equals(self::sessionBinding($r),(string)($p['session']??'')))self::fail('Passkey request expired. Start again.');
        if(!unlink($path))self::fail();return self::decode($p['challenge']);
    }
    private function checkDeveloper(Request $r,CcsDeveloperAccount $a): void {
        $current=$r->attributes->get('ccs_developer');
        if(!$current||(int)$current->id!==(int)$a->id||!hash_equals(self::binding($current),self::binding($a)))self::fail();
    }
    public function count(int $id): int {return $this->withAccount($id,fn($a,$data)=>count($data['credentials']));}
    // R91: offer only after a verified password login; never retain the raw password.
    public static function offerAfterPasswordLogin(Request $r,CcsDeveloperAccount $account): void {
        $r->session()->forget(['ccs_r91_enroll_grant','ccs_r91_passkey_offer']);
        $r->session()->put('ccs_r91_enroll_grant',[
            'binding'=>self::binding($account),'session'=>self::sessionBinding($r),
            'expires'=>time()+180,'nonce'=>bin2hex(random_bytes(16))
        ]);
        $r->session()->flash('ccs_r91_passkey_offer',true);
    }
    private function consumeRecentPasswordLogin(Request $r,CcsDeveloperAccount $account): void {
        $grant=$r->session()->pull('ccs_r91_enroll_grant');
        if(!is_array($grant)||($grant['expires']??0)<time()
            ||!hash_equals(self::binding($account),(string)($grant['binding']??''))
            ||!hash_equals(self::sessionBinding($r),(string)($grant['session']??''))
            ||!is_string($grant['nonce']??null)||!preg_match('/\A[a-f0-9]{32}\z/D',$grant['nonce']))
            self::fail('Your recent password confirmation expired. Open Device Sign-in and enter your developer password.');
        // Atomic cache claim protects against concurrent requests sharing an old session snapshot.
        if(!\Illuminate\Support\Facades\Cache::add('ccs:r91:enroll:'.$grant['nonce'],true,240))
            self::fail('This password confirmation was already used. Open Device Sign-in to register again.');
    }
    public function enrollOptions(Request $r,int $id,?string $password,bool $recentLogin=false): object {
        $this->guardOrigin($r);
        return $this->withAccount($id,function($a,$data,$path,$pending)use($r,$password,$recentLogin){
            $this->checkDeveloper($r,$a);
            if($recentLogin){$this->consumeRecentPasswordLogin($r,$a);}
            elseif($password===null||!Hash::check($password,$a->password))self::fail('Current developer password is incorrect.');
            if(count($data['credentials'])>=5)self::fail('Maximum 5 passkeys. Revoke old passkeys before adding another.');
            $web=$this->webauthn();$ids=array_map(fn($c)=>self::decode($c['id']),$data['credentials']);
            $opts=$web->getCreateArgs(self::userHandle($a),$a->email,$a->name?:$a->email,60,'preferred',true,false,$ids);
            $this->challenge($r,$pending,'create',$data['binding'],$web);return $opts;
        });
    }
    public function enrollFinish(Request $r,int $id,array $input): void {
        $this->guardOrigin($r);
        $this->withAccount($id,function($a,$data,$path,$pending)use($r,$input){
            $this->checkDeveloper($r,$a);$challenge=$this->consume($r,$pending,'create',$data['binding']);
            $client=self::decode($input['clientDataJSON']);$this->client($client,'webauthn.create');
            $web=$this->webauthn();$result=$web->processCreate($client,self::decode($input['attestationObject']),$challenge,true,true,true,true);
            $raw=$result->credentialId;if(is_object($raw)&&method_exists($raw,'getBinaryString'))$raw=$raw->getBinaryString();
            $id=self::encode($raw);if(!hash_equals($id,$input['id'])||!$result->userVerified||count($data['credentials'])>=5)self::fail();
            foreach($data['credentials'] as $c)if(hash_equals($c['id'],$id))self::fail('This passkey is already registered.');
            $data['credentials'][]=['id'=>$id,'pem'=>$result->credentialPublicKey,'counter'=>(int)($result->signatureCounter??0),'created'=>now()->toIso8601String()];
            self::write($path,$data);
        });
    }
    public function loginOptions(Request $r,CcsDeveloperAccount $a): object {
        $this->guardOrigin($r);
        return $this->withAccount((int)$a->id,function($a,$data,$path,$pending)use($r){
            if(!$data['credentials'])self::fail('No usable passkey. Sign in with your developer password to register one.');
            $web=$this->webauthn();$opts=$web->getGetArgs(array_map(fn($c)=>self::decode($c['id']),$data['credentials']),60,false,false,false,false,true,true);
            // R90: do not provide an inaccurate transport hint for a stored credential.
            // Windows Hello and other platform passkey providers can use different transports.
            // The credential ID allowlist and server-side required user verification stay enforced.
            foreach($opts->publicKey->allowCredentials as $credential)unset($credential->transports);
            $this->challenge($r,$pending,'get',$data['binding'],$web);return $opts;
        });
    }
    public function loginFinish(Request $r,CcsDeveloperAccount $a,array $input): CcsDeveloperAccount {
        $this->guardOrigin($r);
        return $this->withAccount((int)$a->id,function($a,$data,$path,$pending)use($r,$input){
            $challenge=$this->consume($r,$pending,'get',$data['binding']);$client=self::decode($input['clientDataJSON']);$this->client($client,'webauthn.get');
            if(!empty($input['userHandle'])&&!hash_equals(self::userHandle($a),self::decode($input['userHandle'])))self::fail();
            foreach($data['credentials'] as $i=>$c){
                if(!hash_equals($c['id'],$input['id']))continue;
                $web=$this->webauthn();$ok=$web->processGet($client,self::decode($input['authenticatorData']),self::decode($input['signature']),$c['pem'],$challenge,(int)$c['counter'],true,true);
                if(!$ok)self::fail();$data['credentials'][$i]['counter']=$web->getSignatureCounter()??(int)$c['counter'];
                self::write($path,$data);return $a;
            }
            self::fail();
        });
    }
    public function revoke(Request $r,int $id,string $password): void {
        $this->guardOrigin($r);
        $this->withAccount($id,function($a,$data,$path,$pending)use($r,$password){
            $this->checkDeveloper($r,$a);if(!Hash::check($password,$a->password))self::fail('Current developer password is incorrect.');
            $data['credentials']=[];self::write($path,$data);if(is_file($pending))unlink($pending);
        });
    }
}
