<?php
use Illuminate\Support\Facades\{Artisan,Schedule};
Artisan::command('ccs:r57-notifications {--send : Process new consented notification events}',function(){
 if(!$this->option('send')){$this->info('Read-only: R57 events are not sent without --send.');return 0;}
 try{$this->line(json_encode(app(\App\Services\CcsR57Notifications::class)->run(),JSON_PRETTY_PRINT));return 0;}
 catch(\Throwable $e){$this->error('R57 notification run stopped. Check private server logs.');return 1;}
})->purpose('Send new website/account notifications with deduplication');
Schedule::command('ccs:r57-notifications --send')->everyMinute()->withoutOverlapping(10);
Artisan::command('ccs:r57-health',function(){
 $c=\App\Services\CcsR57Transport::config();$this->line('Authentication mode: '.$c['mode']);$this->line('Gmail saved configuration: '.(app(\App\Services\CcsGmailDelivery::class)->ready()?'READY':'MISSING'));$this->line('R57 tables: '.(\Illuminate\Support\Facades\Schema::hasTable('ccs_r57_access_challenges')&&\Illuminate\Support\Facades\Schema::hasTable('ccs_r57_message_events')?'READY':'MISSING'));$this->line('YCloud private key: '.(is_readable(storage_path('app/private/ycloud/api.key'))?'PRESENT':'MISSING'));$this->line('Last R57 scheduler run: '.(\App\Services\CcsNotificationAutomation::setting('ccs_r57:last_run',[])['at']??'NONE'));$this->info('No messages sent. No provider request.');return 0;
})->purpose('Read-only R57 readiness check');

require __DIR__.'/ccs_r59_console.php';
