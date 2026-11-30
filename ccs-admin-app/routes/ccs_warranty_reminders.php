<?php
use Illuminate\Support\Facades\{Artisan,Schedule};
Artisan::command('ccs:warranty-reminders {--send : Deliver due reminders if enabled by an approver}',function(){
    try{$stats=app(\App\Services\CcsWarrantyExpiryReminders::class)->run((bool)$this->option('send'));$this->line(json_encode($stats,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));$this->info($this->option('send')?'Reminder run complete. Reserved/uncertain deliveries are not automatically repeated.':'DRY RUN - no emails sent or reminder states saved.');return 0;}
    catch(\Throwable $e){$this->error('Reminder run stopped: '.get_class($e).'. Check configuration, maintenance mode and private server logs.');return 1;}
})->purpose('Warranty expiry reminders to verified customer email addresses');
Schedule::command('ccs:warranty-reminders --send')->dailyAt('09:00')->timezone('Asia/Colombo')->withoutOverlapping(120);
