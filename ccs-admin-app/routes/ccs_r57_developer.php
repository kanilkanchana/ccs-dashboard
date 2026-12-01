<?php
use Illuminate\Support\Facades\Route;
Route::prefix('developer')->name('developer.')->middleware([\App\Http\Middleware\CcsDeveloperAccess::class,\App\Http\Middleware\CcsLanguage::class])->group(function(){
 Route::get('/customer-authentication',[\App\Http\Controllers\CcsR57DeveloperController::class,'index'])->name('r57-auth');
 Route::post('/customer-authentication',[\App\Http\Controllers\CcsR57DeveloperController::class,'save'])->middleware('throttle:3,1')->name('r57-auth.save');
 Route::post('/customer-authentication/check',[\App\Http\Controllers\CcsR57DeveloperController::class,'check'])->middleware('throttle:2,1')->name('r57-auth.check');
});

require __DIR__.'/ccs_r58_email.php';

require __DIR__.'/ccs_r59_webhook.php';
