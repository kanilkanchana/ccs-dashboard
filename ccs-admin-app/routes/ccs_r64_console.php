<?php
use Illuminate\Support\Facades\{DB,Schedule};
// Telemetry only. Does not run or re-send existing jobs.
Schedule::call(function () {
    if (app()->isDownForMaintenance()) return;
    $f=null;
    try {
        $f=fopen(app(\App\Services\CcsSqliteBackup::class)->root().'/database.lock','c');
        if(!$f||!flock($f,LOCK_SH|LOCK_NB))return;
        DB::table('ccs_system_settings')->updateOrInsert(['key'=>'ccs_r64:heartbeat'],['value'=>json_encode(['at'=>now()->toIso8601String()]),'created_at'=>now(),'updated_at'=>now()]);
    } catch (\Throwable $e) { /* Read-only monitor will report the missing/stale heartbeat. */ }
    finally { if(is_resource($f)){flock($f,LOCK_UN);fclose($f);} }
})->everyMinute()->name('ccs-r64-smart-sync-heartbeat');
