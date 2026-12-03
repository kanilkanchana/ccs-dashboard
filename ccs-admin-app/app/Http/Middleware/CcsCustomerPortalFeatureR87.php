<?php
namespace App\Http\Middleware;
use App\Services\CcsFeaturesR87;
use Closure;
use Illuminate\Http\Request;
final class CcsCustomerPortalFeatureR87 {
    public function handle(Request $r,Closure $next){
        if($r->routeIs('customer.logout')||CcsFeaturesR87::on('customer_login'))return $next($r);
        if($r->expectsJson()||$r->is('customer/api/*'))return response()->json(['message'=>'Customer portal is temporarily unavailable.'],503)->header('Cache-Control','no-store, private');
        return response()->view('customer.r87-unavailable',[],503)->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow');
    }
}
