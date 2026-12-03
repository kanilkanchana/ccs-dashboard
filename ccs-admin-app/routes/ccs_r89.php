<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CcsDeveloperPasskeyR89Controller;
Route::get('/ccs-app.webmanifest',static function(){return response()->json([
    'id'=>'/ccs-workshop-app','name'=>'CCS Solutions Workshop','short_name'=>'CCS Solutions','start_url'=>'/ccs/login','scope'=>'/','display'=>'standalone','background_color'=>'#090b0e','theme_color'=>'#10141b','prefer_related_applications'=>false,'icons'=>[
        ['src'=>'/ccs-app-icon/192','sizes'=>'192x192','type'=>'image/png','purpose'=>'any'],['src'=>'/ccs-app-icon/512','sizes'=>'512x512','type'=>'image/png','purpose'=>'any']]
],200,['Content-Type'=>'application/manifest+json','Cache-Control'=>'public, max-age=300']);})->name('ccs.r89.manifest');
Route::get('/ccs-app-icon/{size}',static function(string $size){abort_unless(in_array($size,['192','512'],true),404);return response()->file(resource_path('r89-ccs-'.$size.'.png'),['Content-Type'=>'image/png','Cache-Control'=>'public, max-age=86400']);})->name('ccs.r89.icon');
Route::prefix('developer/passkeys')->name('developer.r89-passkeys.')->middleware(\App\Http\Middleware\CcsLanguage::class)->group(function(){
    Route::post('/login/options',[CcsDeveloperPasskeyR89Controller::class,'loginOptions'])->middleware('throttle:5,1,dev-passkey-login-options')->name('login-options');
    Route::post('/login/finish',[CcsDeveloperPasskeyR89Controller::class,'loginFinish'])->middleware('throttle:5,1,dev-passkey-login-finish')->name('login-finish');
    Route::middleware(\App\Http\Middleware\CcsDeveloperAccess::class)->group(function(){
        Route::get('/',[CcsDeveloperPasskeyR89Controller::class,'index'])->name('index');
        Route::post('/enroll/options',[CcsDeveloperPasskeyR89Controller::class,'enrollOptions'])->middleware('throttle:5,1,dev-passkey-enroll-options')->name('enroll-options');
        Route::post('/enroll/finish',[CcsDeveloperPasskeyR89Controller::class,'enrollFinish'])->middleware('throttle:5,1,dev-passkey-enroll-finish')->name('enroll-finish');
        Route::post('/revoke',[CcsDeveloperPasskeyR89Controller::class,'revoke'])->middleware('throttle:5,1,dev-passkey-revoke')->name('revoke');
    });
});
