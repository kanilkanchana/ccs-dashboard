<?php
// CCS_R78_LOGIN_SHARE
// CCS_R77_SCOPED_PORTAL
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class CustomerPortalAccess
{
    public function handle(Request $request, Closure $next){
        $guard=Auth::guard('customer_portal');$account=$guard->user();
        $allowed=(string)$request->session()->get('customer_restore_epoch','initial')===app(\App\Services\CcsSqliteBackup::class)->epoch() && $account && $account->active
            && (int)$request->session()->get('customer_portal_version',0)===(int)$account->access_version
            && DB::table('customers')->where('id',$account->customer_id)->whereNull('deleted_at')->exists();
        // CCS R77: old sessions must sign in again; never default to all vehicles.
        $scope=$allowed?\App\Services\CcsCustomerLoginScopeR77::resolve($request,$account):false;
        if(!$allowed||$scope===false){
            $guard->logout();$request->session()->forget(['customer_portal_version',\App\Services\CcsCustomerLoginScopeR77::KEY]);
            if($request->expectsJson()||$request->is('customer/api/*'))return response()->json(['message'=>'Please sign in to your customer account.'],401)->header('Cache-Control','no-store, private');
            return redirect()->route('customer.login');
        }
        $request->attributes->set(\App\Services\CcsCustomerLoginScopeR77::ATTR,$scope);
        if(is_int($scope)){
            // Fail closed for any future customer endpoint until its vehicle scope is reviewed.
            $reviewed=['customer.home','customer.api.me','customer.api.vehicles','customer.api.search','customer.api.serial-lookup','customer.api.history','customer.api.service','customer.api.warranties','customer.api.service-book-r76','customer.jobs.index','customer.jobs.document','customer.warranty-page','customer.r60.email','customer.r60.email.send'];
            abort_unless(in_array($request->route()?->getName(),$reviewed,true),403);
        }
        // R78: delegated credentials are read-only and cannot modify recovery contact or sharing.
        if(\App\Services\CcsCustomerLoginScopeR77::guest($request)){
            $guestRoutes=['customer.home','customer.api.me','customer.api.vehicles','customer.api.search','customer.api.serial-lookup','customer.api.history','customer.api.service','customer.api.warranties','customer.api.service-book-r76','customer.jobs.index','customer.jobs.document','customer.warranty-page'];
            abort_unless(in_array($request->route()?->getName(),$guestRoutes,true)&&$request->isMethod('GET'),403);
        }
        $request->attributes->set('portal_account',$account);
        $response=$next($request);
        $response->headers->set('Cache-Control','no-store, private');
        $response->headers->set('Vary','Cookie');
        return $response;
    }
}
