<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// A same-origin, stateless Laravel reachability probe. No personal data,
// session, database write, external API or authentication dependency.
Route::get('/ccs-connectivity/ping', static function (Request $request) {
    $nonce = $request->query('n');
    $valid = is_string($nonce) && preg_match('/^[a-f0-9]{16,64}$/D', $nonce) === 1;
    return response()->json($valid ? ['status'=>'ok','nonce'=>$nonce] : ['status'=>'invalid'], $valid ? 200 : 400, [
        'Cache-Control'=>'no-store, no-cache, must-revalidate, private',
        'Pragma'=>'no-cache',
        'Expires'=>'0',
        'X-CCS-Connectivity'=>'r62',
        'X-Content-Type-Options'=>'nosniff',
        'X-Robots-Tag'=>'noindex, nofollow',
    ]);
})->withoutMiddleware('web')->name('ccs.r62.connectivity');
