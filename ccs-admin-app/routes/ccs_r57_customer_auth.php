<?php
// CCS_R78_LOGIN_SHARE
use Illuminate\Support\Facades\Route;
// Included inside the existing customer. prefix/name/middleware group.
$auth=\App\Http\Controllers\CcsR57CustomerAuthController::class;
Route::get('/login',[$auth,'form'])->name('login');
Route::post('/identify',[$auth,'identify'])->middleware('throttle:8,1,ccs-r57-identify:')->name('r57.identify');
Route::post('/plate/login',[$auth,'login'])->middleware('throttle:8,1,ccs-r57-login:')->name('plate.login');
Route::post('/email/confirm',[$auth,'confirmEmail'])->middleware('throttle:5,1,ccs-r58-email:')->name('r58.email.confirm');
Route::post('/forgot',[$auth,'forgot'])->middleware('throttle:4,1,ccs-r57-forgot:')->name('r57.forgot');
Route::get('/access',[$auth,'linkPage'])->middleware('throttle:30,1')->name('r57.link');
Route::post('/access/open',[$auth,'openLink'])->middleware('throttle:10,1')->name('r57.open');
Route::post('/access/verify',[$auth,'verifyOtp'])->middleware('throttle:8,1')->name('r57.otp');
Route::post('/plate/password',[$auth,'setPassword'])->middleware('throttle:6,1')->name('plate.password');
// Keep old route names resolvable, but do not allow the former OTP/plate-only bypasses.
Route::post('/plate/code',[$auth,'retired'])->name('plate.request');
Route::post('/plate/verify',[$auth,'retired'])->name('plate.verify');
Route::post('/email/request',[$auth,'retired'])->name('email.request');
Route::post('/email/verify',[$auth,'retired'])->name('email.verify');
Route::post('/login',[$auth,'retired'])->name('login.submit');

// R60: authenticated customers may establish a missing recovery email.
Route::middleware([\App\Http\Middleware\CustomerPortalAccess::class])->group(function(){
 Route::get('/share-vehicle',[\App\Http\Controllers\CcsVehicleShareR78Controller::class,'form'])->name('r78.share');
 Route::post('/share-vehicle',[\App\Http\Controllers\CcsVehicleShareR78Controller::class,'save'])->middleware('throttle:5,1,ccs-r78-share:')->name('r78.share.save');
 Route::get('/email/add',[\App\Http\Controllers\CcsR60EmailController::class,'form'])->name('r60.email');
 Route::post('/email/add',[\App\Http\Controllers\CcsR60EmailController::class,'send'])->middleware('throttle:4,1,ccs-r60-email-add')->name('r60.email.send');
});
Route::get('/email/confirm-address',[\App\Http\Controllers\CcsR60EmailController::class,'link'])->middleware('throttle:30,1')->name('r60.email.link');
Route::post('/email/confirm-address',[\App\Http\Controllers\CcsR60EmailController::class,'verify'])->middleware('throttle:10,1')->name('r60.email.verify');

Route::post('/email/enroll',[$auth,'enrollEmail'])->middleware('throttle:6,1,ccs-r61-enroll:')->name('r61.email.enroll');
