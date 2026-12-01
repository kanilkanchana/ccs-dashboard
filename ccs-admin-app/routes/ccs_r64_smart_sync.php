<?php
use Illuminate\Support\Facades\Route;
Route::get('/ccs/notifications/smart-sync', \App\Http\Controllers\CcsR64SyncController::class)
    ->middleware([\App\Http\Middleware\CcsDatabaseLock::class,'auth:web',\App\Http\Middleware\CcsStaffGuard::class,\App\Http\Middleware\CcsLanguage::class,'throttle:20,1'])
    ->name('ccs.notifications.smart-sync');
