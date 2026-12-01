<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CcsR58EmailReviewController;
Route::middleware(['auth:web',\App\Http\Middleware\CcsStaffGuard::class,\App\Http\Middleware\CcsLanguage::class])->prefix('ccs/customer-access/email-review')->name('ccs.r58-email-review.')->group(function(){
    Route::get('/',[CcsR58EmailReviewController::class,'index'])->name('index');
    Route::post('/{id}',[CcsR58EmailReviewController::class,'decide'])->whereNumber('id')->middleware('throttle:6,1,ccs-r58-review:')->name('decide');
});

// R61: private workshop-issued key; not an email approval queue.
Route::middleware(['auth:web',\App\Http\Middleware\CcsStaffGuard::class,\App\Http\Middleware\CcsLanguage::class])->prefix('ccs/customer-access/activation-keys')->name('ccs.r61-keys.')->group(function(){
 Route::get('/',[\App\Http\Controllers\CcsR61ActivationController::class,'form'])->name('index');
 Route::post('/',[\App\Http\Controllers\CcsR61ActivationController::class,'issue'])->middleware('throttle:5,1,ccs-r61-keys:')->name('issue');
});
