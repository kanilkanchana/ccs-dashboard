<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CcsDeveloperController;
Route::prefix('developer')->name('developer.')->middleware(\App\Http\Middleware\CcsLanguage::class)->group(function(){
 Route::get('/login',[CcsDeveloperController::class,'loginForm'])->name('login');
 Route::post('/login',[CcsDeveloperController::class,'login'])->middleware('throttle:5,1,developer-login')->name('login.submit');
 Route::middleware(\App\Http\Middleware\CcsDeveloperAccess::class)->group(function(){
  Route::get('/features',[\App\Http\Controllers\CcsFeaturesR87Controller::class,'index'])->name('r87-features');
  Route::post('/features',[\App\Http\Controllers\CcsFeaturesR87Controller::class,'save'])->middleware('throttle:3,1,developer-features')->name('r87-features.save');
  Route::get('/database/customer/{id}/delete-preview',[\App\Http\Controllers\CcsDatabaseR87Controller::class,'customer'])->whereNumber('id')->middleware('throttle:10,1,developer-customer-preview')->name('r87-customer.preview');
  Route::post('/database/customer/{id}/delete',[\App\Http\Controllers\CcsDatabaseR87Controller::class,'deleteCustomer'])->whereNumber('id')->middleware('throttle:3,1,developer-customer-delete')->name('r87-customer.delete');
  Route::get('/database/column/delete-preview',[\App\Http\Controllers\CcsDatabaseR87Controller::class,'columnPreview'])->middleware('throttle:10,1,developer-column-preview')->name('r87-column.preview');
  Route::post('/database/column/delete',[\App\Http\Controllers\CcsDatabaseR87Controller::class,'dropColumn'])->middleware('throttle:3,1,developer-column-delete')->name('r87-column.drop');
  Route::get('/master-cleanup', [\App\Http\Controllers\CcsMasterCleanupController::class, 'index'])->name('master-cleanup');
  Route::post('/master-cleanup/preview', [\App\Http\Controllers\CcsMasterCleanupController::class, 'preview'])->middleware('throttle:8,1,master-cleanup-preview')->name('master-cleanup.preview');
  Route::post('/master-cleanup/apply', [\App\Http\Controllers\CcsMasterCleanupController::class, 'apply'])->middleware('throttle:3,1,master-cleanup-apply')->name('master-cleanup.apply');
  Route::get('/team',[\App\Http\Controllers\CcsDeveloperToolsController::class,'team'])->name('team');
  Route::delete('/team/{id}',[\App\Http\Controllers\CcsDeveloperToolsController::class,'removeMember'])->whereNumber('id')->middleware('throttle:5,1,developer-team-remove')->name('team.remove');
  Route::post('/team',[\App\Http\Controllers\CcsDeveloperToolsController::class,'saveMember'])->middleware('throttle:5,1,developer-team')->name('team.save');
  Route::get('/test-data',[\App\Http\Controllers\CcsDeveloperToolsController::class,'testData'])->name('test-data');
  Route::post('/test-data/review',[\App\Http\Controllers\CcsDeveloperToolsController::class,'reviewImport'])->middleware('throttle:10,1,developer-import-review')->name('test-data.review');
  Route::post('/test-data/import',[\App\Http\Controllers\CcsDeveloperToolsController::class,'applyImport'])->middleware('throttle:3,1,developer-import')->name('test-data.import');
  Route::get('/purge',[\App\Http\Controllers\CcsDeveloperPurgeController::class,'index'])->name('purge');
  Route::post('/purge/preview',[\App\Http\Controllers\CcsDeveloperPurgeController::class,'preview'])->middleware('throttle:10,1,developer-purge-preview')->name('purge.preview');
  Route::post('/purge',[\App\Http\Controllers\CcsDeveloperPurgeController::class,'apply'])->middleware('throttle:3,1,developer-purge-apply')->name('purge.apply');
  Route::get('/calendar',[\App\Http\Controllers\CcsDeveloperToolsController::class,'calendar'])->name('calendar');
  Route::post('/test-data/{id}/remove',[\App\Http\Controllers\CcsDeveloperToolsController::class,'removeBatch'])->middleware('throttle:3,1,developer-test-remove')->name('test-data.remove');
  Route::post('/backups',[\App\Http\Controllers\CcsDeveloperToolsController::class,'backup'])->middleware('throttle:3,1,developer-backup')->name('backup');
  Route::get('/backups/{id}',[\App\Http\Controllers\CcsDeveloperToolsController::class,'download'])->middleware('throttle:6,1,developer-download')->name('backup.download');
  Route::get('/',[CcsDeveloperController::class,'home'])->name('home');
  Route::post('/logout',[CcsDeveloperController::class,'logout'])->name('logout');
  Route::post('/cache',[CcsDeveloperController::class,'clearCache'])->middleware('throttle:3,1,developer-cache')->name('cache');
  Route::post('/cleanup',[CcsDeveloperController::class,'prepare'])->middleware('throttle:4,1,developer-prepare')->name('prepare');
  Route::get('/cleanup/{id}',[CcsDeveloperController::class,'review'])->name('review');
  Route::post('/cleanup/{id}',[CcsDeveloperController::class,'apply'])->middleware('throttle:3,1,developer-apply')->name('apply');
 });
});

Route::post('/developer/database', [\App\Http\Controllers\CcsDatabaseViewerController::class, 'connectionProbe'])
    ->middleware([\App\Http\Middleware\CcsDeveloperAccess::class, 'throttle:6,1,developer-db-probe'])
    ->name('developer.database.connection-probe');

Route::middleware(\App\Http\Middleware\CcsDeveloperAccess::class)->group(function () {
    Route::get('/developer/performance', [\App\Http\Controllers\CcsHostingPerformanceController::class, 'index'])->name('developer.performance');
    Route::get('/developer/performance/sample', [\App\Http\Controllers\CcsHostingPerformanceController::class, 'sample'])
        ->middleware('throttle:12,1,developer-performance')->name('developer.performance.sample');
});

require __DIR__.'/ccs_r57_developer.php';
require __DIR__.'/ccs_r89.php';
