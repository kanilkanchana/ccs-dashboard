<?php
use Illuminate\Support\Facades\Route;
Route::post('ccs/settings/website/seasonal-r2',[\App\Http\Controllers\CcsSeasonalR2Controller::class,'save'])
    ->middleware(['web',\App\Http\Middleware\CcsDatabaseLock::class,'auth:web',\App\Http\Middleware\CcsStaffGuard::class,\App\Http\Middleware\CcsLanguage::class,'throttle:10,1,website-seasonal'])
    ->name('ccs.settings.website.seasonal.save');

// R2.5: dedicated Owner-only Effects tab; existing authenticated POST route retained.
Route::get('ccs/website-content/effects',[\App\Http\Controllers\CcsSeasonalR2Controller::class,'index'])
    ->middleware(['web',\App\Http\Middleware\CcsDatabaseLock::class,'auth:web',\App\Http\Middleware\CcsStaffGuard::class,\App\Http\Middleware\CcsLanguage::class])
    ->name('ccs.website.content.effects');
