<?php
use App\Http\Controllers\{CcsYCloudController,CcsNotificationController};
use Illuminate\Support\Facades\Route;
Route::prefix('ccs/settings/ycloud')->name('ccs.settings.ycloud.')->middleware([\App\Http\Middleware\CcsDatabaseLock::class,'auth:web',\App\Http\Middleware\CcsStaffGuard::class,\App\Http\Middleware\CcsLanguage::class])->group(function(){
    Route::get('/',[CcsYCloudController::class,'index'])->name('index');
    Route::post('/preview',[CcsYCloudController::class,'preview'])->middleware('throttle:12,1,ccs-r14-preview:')->name('preview');
    Route::post('/send',[CcsYCloudController::class,'send'])->middleware('throttle:6,1,ccs-r14-send:')->name('send');
    Route::post('/test',[CcsYCloudController::class,'test'])->middleware('throttle:6,1,ccs-r14-test:')->name('test');
    Route::post('/automation',[CcsNotificationController::class,'configure'])->middleware('throttle:6,1,ccs-r14-automation:')->name('automation');
    Route::post('/consent',[CcsNotificationController::class,'consent'])->middleware('throttle:10,1,ccs-r14-consent:')->name('consent');
    Route::post('/gmail-check',[CcsNotificationController::class,'gmailCheck'])->middleware('throttle:12,1,ccs-r14-gmail-check:')->name('gmail-check');
    Route::post('/gmail-test',[CcsNotificationController::class,'gmailTest'])->middleware('throttle:12,1,ccs-r14-gmail-test:')->name('gmail-test');
    Route::post('/message-status',[CcsYCloudController::class,'refreshMessage'])->middleware('throttle:12,1,ccs-r14-status:')->name('status');
});
