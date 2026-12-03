<?php
namespace App\Http\Controllers;
use App\Models\CcsDeveloperAccount;
use App\Services\{CcsDeveloperPasskeyR89,CcsSqliteBackup};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Log};
use Illuminate\Validation\ValidationException;

final class CcsDeveloperPasskeyR89Controller extends Controller {
    private function respond(callable $fn) {
        try{return response()->json($fn())->header('Cache-Control','no-store, private');}
        catch(ValidationException $e){throw $e;}
        catch(\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e){throw $e;}
        catch(\Throwable $e){Log::warning('CCS R90 passkey operation failed',['route'=>request()->route()?->getName(),'type'=>get_class($e),'code'=>$e instanceof \lbuchs\WebAuthn\WebAuthnException?(int)$e->getCode():0]);throw ValidationException::withMessages(['passkey'=>'Passkey verification unavailable or invalid. Check Device Sign-in diagnostics or use your developer password.']);}
    }
    private function actor(Request $r): CcsDeveloperAccount { $a=$r->attributes->get('ccs_developer');abort_unless($a instanceof CcsDeveloperAccount&&$a->active,403);return $a; }
    private function account(Request $r): CcsDeveloperAccount {
        $d=$r->validate(['email'=>'required|email|max:255']);$a=CcsDeveloperAccount::where('email',mb_strtolower(trim($d['email'])))->where('active',true)->first();
        if(!$a)throw ValidationException::withMessages(['passkey'=>'No usable passkey. Sign in with your developer password to register one.']);return $a;
    }
    private function event(int $id,string $action): void {DB::table('ccs_developer_events')->insert(['developer_account_id'=>$id,'action'=>$action,'details'=>'{}','created_at'=>now(),'updated_at'=>now()]);}
    public function index(Request $r,CcsDeveloperPasskeyR89 $svc) {
        $developer=$this->actor($r);$available=$svc::available();$count=0;
        if($available){try{$count=$svc->count((int)$developer->id);}catch(\Throwable $e){$available=false;}}
        return view('developer.r89-passkeys',compact('developer','available','count'));
    }
    public function enrollOptions(Request $r,CcsDeveloperPasskeyR89 $svc) {return $this->respond(function()use($r,$svc){
        $id=(int)$this->actor($r)->id;
        $d=$r->validate(['recent_login'=>'sometimes|boolean','password'=>'nullable|string|max:128']);
        $recent=($d['recent_login']??false)===true||($d['recent_login']??false)===1||($d['recent_login']??false)==='1';
        if(!$recent&&(!isset($d['password'])||$d['password']===''))throw ValidationException::withMessages(['password'=>'Current developer password is required.']);
        if($recent&&isset($d['password'])&&$d['password']!=='')throw ValidationException::withMessages(['passkey'=>'Choose either recent login or password verification.']);
        return $svc->enrollOptions($r,$id,$d['password']??null,$recent);
    });}
    public function enrollFinish(Request $r,CcsDeveloperPasskeyR89 $svc) {return $this->respond(function()use($r,$svc){$id=(int)$this->actor($r)->id;$d=$r->validate(['id'=>'required|string|max:4096','clientDataJSON'=>'required|string|max:8192','attestationObject'=>'required|string|max:131072']);$svc->enrollFinish($r,$id,$d);$this->event($id,'developer_passkey_registered');return ['ok'=>true];});}
    public function loginOptions(Request $r,CcsDeveloperPasskeyR89 $svc) {return $this->respond(fn()=>$svc->loginOptions($r,$this->account($r)));}
    public function loginFinish(Request $r,CcsDeveloperPasskeyR89 $svc) {return $this->respond(function()use($r,$svc){
        $d=$r->validate(['id'=>'required|string|max:4096','clientDataJSON'=>'required|string|max:8192','authenticatorData'=>'required|string|max:16384','signature'=>'required|string|max:16384','userHandle'=>'nullable|string|max:1024']);
        $a=$svc->loginFinish($r,$this->account($r),$d);
        $fresh=CcsDeveloperAccount::find($a->id);if(!$fresh||!$fresh->active||$fresh->access_version!==$a->access_version||!hash_equals($fresh->password,$a->password))abort(403);
        // Preserve the existing developer guard, session version, epoch and inactivity rules.
        Auth::guard('ccs_developer')->login($fresh,false);$r->session()->forget(['ccs_r91_enroll_grant','ccs_r91_passkey_offer']);$r->session()->regenerate();$r->session()->put(['ccs_dev_version'=>$fresh->access_version,'ccs_dev_password'=>hash('sha256',$fresh->password),'ccs_dev_epoch'=>app(CcsSqliteBackup::class)->epoch(),'ccs_dev_last'=>time()]);
        $this->event((int)$fresh->id,'developer_passkey_signed_in');return ['ok'=>true,'redirect'=>route('developer.home')];
    });}
    public function revoke(Request $r,CcsDeveloperPasskeyR89 $svc) {return $this->respond(function()use($r,$svc){$id=(int)$this->actor($r)->id;$d=$r->validate(['password'=>'required|string|max:128']);$svc->revoke($r,$id,$d['password']);$this->event($id,'developer_passkeys_revoked');return ['ok'=>true];});}
}
