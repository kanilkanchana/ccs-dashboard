<?php
namespace App\Http\Controllers;

use App\Services\{CcsAdministration,CcsCustomerLoginScopeR77 as Scope,CcsVehicleShareR78 as Share};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash,RateLimiter};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Staff-authorized password administration, without changing vehicle ownership or invoices. */
final class CcsStaffCustomerAccessR81Controller extends Controller
{
    private function staff(Request $r): object
    {
        $u=$r->user('web');$admin=app(CcsAdministration::class);
        abort_unless($admin->loginAllowed($u)&&in_array($admin->role($u),['owner','manager'],true),403);
        return $u;
    }
    private function customer(int $id, bool $lock=false): object
    {
        $q=DB::table('customers')->where('id',$id)->whereNull('deleted_at')->where('is_system_walkin',false);
        if($lock)$q->lockForUpdate();$c=$q->first(['id','name','customer_code','phone']);abort_unless($c,404);return $c;
    }
    private function noCache($response)
    {
        return $response->header('Cache-Control','no-store, private')->header('Referrer-Policy','no-referrer')->header('X-Robots-Tag','noindex, nofollow');
    }
    public function form(Request $r,int $id)
    {
        $this->staff($r);$customer=$this->customer($id);
        $account=DB::table('customer_portal_accounts')->where('customer_id',$id)->first();
        $vehicles=DB::table('vehicles')->where('customer_id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->orderBy('registration_number')->get(['id','registration_number','make','model']);
        $selected=(int)$r->query('vehicle_id',0);if($selected)abort_unless($vehicles->contains('id',$selected),404);
        $accountReady=$account&&$account->active&&!str_starts_with((string)$account->username,'otp-');
        foreach($vehicles as $v)$v->share_active=$accountReady&&Share::current($account,(int)$v->id)!==null;
        return $this->noCache(response()->view('ccs.r81-customer-access',compact('customer','vehicles','selected','accountReady')));
    }
    public function save(Request $r,int $id)
    {
        $staff=$this->staff($r);
        $d=$r->validate(['action'=>'required|in:account_set,account_generate,vehicle_set,vehicle_generate,vehicle_revoke','vehicle_id'=>'nullable|integer|min:1','password'=>'nullable|string|max:72|confirmed','current_password'=>'required|string|max:200','verified'=>'accepted']);
        $action=$d['action'];$vehicleAction=str_starts_with($action,'vehicle_');
        if(!RateLimiter::attempt('r81:staff-password:'.$staff->id,5,static fn()=>true,300))throw ValidationException::withMessages(['current_password'=>'Too many attempts. Try again in five minutes.']);
        // Check the staff credential, never require or reveal the customer's old password.
        if(strlen($d['current_password'])>72||!Hash::check($d['current_password'],$staff->getAuthPassword()))throw ValidationException::withMessages(['current_password'=>'Your staff password is incorrect.']);
        $manual=in_array($action,['account_set','vehicle_set'],true);
        $secret=null;
        if($manual){
            $secret=$d['password']??'';$min=$vehicleAction?8:5;
            if(mb_strlen($secret)<$min||strlen($secret)>72||trim($secret)!==$secret)throw ValidationException::withMessages(['password'=>'Use at least '.$min.' characters, at most 72 bytes, without leading/trailing spaces.']);
            if(hash_equals($d['current_password'],$secret))throw ValidationException::withMessages(['password'=>'Do not use your staff password as a customer password.']);
        }elseif($action!=='vehicle_revoke')$secret=bin2hex(random_bytes(12));
        $vehicleId=$vehicleAction?(int)($d['vehicle_id']??0):null;
        if($vehicleAction&&!$vehicleId)throw ValidationException::withMessages(['vehicle_id'=>'Choose the vehicle.']);
        DB::transaction(function()use($id,$action,$vehicleAction,$vehicleId,$secret,$staff){
            $this->customer($id,true);
            $a=DB::table('customer_portal_accounts')->where('customer_id',$id)->lockForUpdate()->first();
            $now=now();
            if($vehicleAction){
                $v=DB::table('vehicles')->where('id',$vehicleId)->where('customer_id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();abort_unless($v,404);
                if($action==='vehicle_revoke'){
                    DB::table('ccs_system_settings')->where('key',Share::key($vehicleId))->delete();
                }else{
                    if(!$a||!$a->active||str_starts_with((string)$a->username,'otp-'))throw ValidationException::withMessages(['vehicle_id'=>'Activate the registered customer account before issuing vehicle-only access.']);
                    if(Hash::check($secret,$a->password))throw ValidationException::withMessages(['password'=>'Use a different password from the customer account password.']);
                    $this->differentShare($a,$secret,null);
                    $value=['customer_id'=>(int)$a->customer_id,'account_id'=>(int)$a->id,'account_version'=>(int)$a->access_version,'epoch'=>Share::epoch(),'hash'=>Hash::make($secret),'revision'=>bin2hex(random_bytes(16))];
                    DB::table('ccs_system_settings')->upsert([['key'=>Share::key($vehicleId),'value'=>json_encode($value,JSON_THROW_ON_ERROR),'created_at'=>$now,'updated_at'=>$now]],['key'],['value','updated_at']);
                    DB::table('ccs_system_settings')->insertOrIgnore(['key'=>'ccs_r78:share-used','value'=>'true','created_at'=>$now,'updated_at'=>$now]);
                }
            }else{
                // Never turn a known vehicle-only password into a customer-wide credential.
                if($a){
                    if(!$a->active&&app(CcsAdministration::class)->role($staff)!=='owner')throw ValidationException::withMessages(['password'=>'Only the owner can reactivate a stopped customer account.']);
                    if(Hash::check($secret,$a->password))throw ValidationException::withMessages(['password'=>'Choose a new password different from the current account password.']);
                    $this->differentShare($a,$secret,null);
                }
                $values=['password'=>Hash::make($secret),'active'=>true,'access_version'=>(int)($a->access_version??0)+1,'remember_token'=>null,'updated_at'=>$now];
                if(!$a||str_starts_with((string)$a->username,'otp-'))$values['username']='plate-'.Str::uuid();
                if($a)DB::table('customer_portal_accounts')->where('id',$a->id)->update($values);
                else DB::table('customer_portal_accounts')->insert($values+['customer_id'=>$id,'created_at'=>$now]);
                DB::table('ccs_r57_access_challenges')->where('customer_id',$id)->whereNull('consumed')->update(['consumed'=>time(),'updated_at'=>$now]);
            }
            app(CcsAdministration::class)->audit($staff->id,'r81_'.$action,$vehicleAction?'vehicle':'customer',$vehicleAction?$vehicleId:$id,['customer_id'=>$id,'staff_verified'=>true]);
        },3);
        // No plaintext credential is stored in the database, audit, URL, or flash session.
        $message=$action==='vehicle_revoke'?'Vehicle-only access revoked.':($vehicleAction?'Vehicle-only password updated. Previous shared access revoked.':'Customer account password saved. Previous account sessions and shared credentials are invalidated.');
        if(!$manual&&$secret!==null){
            return $this->noCache(response()->view('ccs.r81-password-issued',['customer'=>$this->customer($id),'secret'=>$secret,'message'=>$message,'vehicleId'=>$vehicleId]));
        }
        return redirect()->route('ccs.customers.r81-access',['id'=>$id,'vehicle_id'=>$vehicleId])->with('success',$message);
    }
    private function differentShare(object $account,string $secret,?int $except):void
    {
        // Include old share hashes for this account even after their session revision is invalid.
        $rows=DB::table('ccs_system_settings')->where('key','like','ccs_r78:vehicle-share:%')->get(['key','value']);
        foreach($rows as $row){
            if($except!==null&&$row->key===Share::key($except))continue;
            $entry=json_decode((string)$row->value,true);
            if(!is_array($entry)||(int)($entry['customer_id']??0)!==(int)$account->customer_id||!is_string($entry['hash']??null))continue;
            if(Hash::check($secret,$entry['hash']))throw ValidationException::withMessages(['password'=>'Choose a password not already used for vehicle sharing.']);
        }
    }
}
