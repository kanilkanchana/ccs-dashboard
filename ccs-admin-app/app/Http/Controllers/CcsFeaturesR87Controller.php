<?php
namespace App\Http\Controllers;
use App\Services\CcsFeaturesR87;
use App\Services\CcsNotificationAutomation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash};
use Illuminate\Validation\ValidationException;
final class CcsFeaturesR87Controller extends Controller {
    private function actor(Request $r){$d=$r->attributes->get('ccs_developer');abort_unless($d&&$d->active,403);return $d;}
    public function index(Request $r){return view('developer.r87-features',['developer'=>$this->actor($r),'flags'=>CcsFeaturesR87::values()]);}
    public function save(Request $r){
        $dev=$this->actor($r);abort_unless($dev->can_manage_accounts,403);
        $d=$r->validate(['require_email'=>'required|boolean','customer_login'=>'required|boolean','website_offers'=>'required|boolean','version'=>'required|string|size:64','current_password'=>'required|string|max:128']);
        if(!Hash::check($d['current_password'],$dev->password))throw ValidationException::withMessages(['current_password'=>'Developer password is incorrect.']);
        $flags=[];foreach(CcsFeaturesR87::DEFAULTS as $key=>$v)$flags[$key]=$r->boolean($key);
        DB::transaction(function()use($r,$d,$dev,$flags){
            app(\App\Services\CcsHumanRules::class)->lock();$old=CcsFeaturesR87::values();
            if(!hash_equals(hash('sha256',json_encode($old)),$d['version']))throw ValidationException::withMessages(['version'=>'Settings changed. Reload and review.']);
            CcsNotificationAutomation::save('ccs_r87:features',$flags);
            DB::table('ccs_developer_events')->insert(['developer_account_id'=>$dev->id,'action'=>'r87_features_changed','details'=>json_encode(['before'=>$old,'after'=>$flags]),'created_at'=>now(),'updated_at'=>now()]);
        },3);
        return back()->with('success','Feature settings saved. No customer messages were sent.');
    }
}
