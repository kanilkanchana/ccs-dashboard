<?php
namespace App\Http\Controllers;
use App\Services\{CcsCustomerLoginScopeR77 as Scope,CcsVehicleShareR78 as Share};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,RateLimiter};
final class CcsVehicleShareR78Controller extends Controller {
 private function owner(Request $r): object {abort_unless(Scope::vehicle($r)===null&&!Scope::guest($r),403);return $r->attributes->get('portal_account');}
 public function form(Request $r){$a=$this->owner($r);$vehicles=DB::table('vehicles')->where('customer_id',$a->customer_id)->whereNull('deleted_at')->where('is_system_walkin',false)->orderBy('registration_number')->get(['id','registration_number','make','model']);foreach($vehicles as $v)$v->share_active=Share::current($a,(int)$v->id)!==null;return response()->view('customer.r78-share',compact('vehicles'))->header('Cache-Control','no-store, private')->header('Referrer-Policy','no-referrer');}
 public function save(Request $r){$a=$this->owner($r);$d=$r->validate(['vehicle_id'=>'required|integer|min:1','action'=>'required|in:generate,revoke','password'=>'required|string|max:72']);if(!RateLimiter::attempt('r78:share:'.(int)$a->id,5,static fn()=>true,900))return back()->withErrors(['password'=>'Too many attempts. Please try later.']);$secret=Share::change($a,(int)$d['vehicle_id'],$d['action'],$d['password']);return redirect()->route('customer.r78.share')->with('r78_share_result',$secret===null?'Vehicle access revoked.':'New vehicle-only password created.')->with('r78_share_secret',$secret);}
}
