<?php
use Illuminate\Support\Facades\{Artisan,Schedule};
Artisan::command('ccs:notification-automation {--send : Deliver enabled notifications} {--timing-watch : Bounded five-second WhatsApp timing checks}',function(){
    try{
        $auto=app(\App\Services\CcsNotificationAutomation::class);
        if($this->option('timing-watch')){
            if(!$this->option('send')){$this->error('Timing watch requires explicit --send. No messages sent.');return 1;}
            $result=$auto->r98Watch();
            $this->line(json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
            return !empty($result['errors'])?1:0;
        }
        $result=$auto->run((bool)$this->option('send'));
        $this->line(json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
        $this->info($this->option('send')?'Notification run complete. Review uncertain deliveries before any retry.':'DRY RUN - no messages sent, no database records changed.');
        return 0;
    }catch(\Throwable $e){$this->error('Automation stopped: '.get_class($e).'. Check maintenance mode, configuration and private server logs.');return 1;}
})->purpose('Process new customer notification events safely');
Schedule::command('ccs:notification-automation --send')->everyMinute()->withoutOverlapping(5);
Artisan::command('ccs:gmail-check',function(){
    try{$this->info(app(\App\Services\CcsNotificationGmail::class)->check());return 0;}
    catch(\Throwable $e){$this->error((get_class($e)===\RuntimeException::class?$e->getMessage():'Gmail OAuth check failed. Inspect Invoice email settings.').' No email sent.');return 1;}
})->purpose('Check Gmail OAuth sender without sending any email');

Artisan::command('ccs:notification-health',function(){
    $root=realpath(base_path());$home=realpath(getenv('HOME')?:'');
    if($root!==$home.'/domains/ccssolutions.lk/ccs-admin-app'||config('app.url')!=='https://admin.ccssolutions.lk'){$this->error('Production .lk only.');return 1;}
    $auto=app(\App\Services\CcsNotificationAutomation::class);
    $db=\Illuminate\Support\Facades\DB::class;
    $this->line('=== PRODUCTION NOTIFICATION HEALTH (read only) ===');
    $this->line('Gmail saved config: '.(app(\App\Services\CcsGmailDelivery::class)->ready()?'READY':'MISSING'));
    $this->line('Gmail redirect: '.(config('ccs_gmail.redirect_uri')==='https://admin.ccssolutions.lk/ccs/settings/gmail/callback'?'PRODUCTION OK':'CHECK CONFIGURATION'));
    $this->line('YCloud private key: '.(is_readable(storage_path('app/private/ycloud/api.key'))?'PRESENT':'MISSING'));
    $this->line('PDF component: '.(is_file(base_path('ccs-care-pdf/vendor/autoload.php'))?'PRESENT':'HTML ATTACHMENT FALLBACK'));
    $this->line('proc_open: '.(function_exists('proc_open')?'AVAILABLE':'DISABLED - use direct cron commands'));
    foreach(['email','whatsapp'] as $channel){$c=$auto->config($channel);$this->line(strtoupper($channel).' automation: '.(!empty($c['enabled'])?'ON':'OFF').' | events: '.implode(', ',$c['kinds']??[]));}
    $last=\App\Services\CcsNotificationAutomation::setting('ccs_auto_v1:last_run',[]);
    $this->line('Last scheduler run: '.($last['at']??'NONE RECORDED'));
    foreach(['email','whatsapp'] as $channel){$stats=$last[$channel]??[];foreach(['submitted','review','no_consent_or_contact','already_handled','skipped'] as $key)if(isset($stats[$key]))$this->line($channel.' '.$key.': '.(int)$stats[$key]);foreach($stats['deferred']??[] as $d)$this->line($channel.' deferred: '.$d);}
    $invoice=$db::table('invoices')->whereIn('status',['issued','partially_paid','paid'])->orderByDesc('id')->first(['id','status','invoice_number']);
    if($invoice){
      $this->line('Latest finalized invoice: #'.$invoice->id.' ('.$invoice->status.')');
      try{$d=app(\App\Services\CcsYCloudRecords::class)->details('ccs_invoice',$invoice->invoice_number,null,false);$c=$auto->customer($d['customer_code']);
      $this->line('Registered customer: '.($c?'YES':'NO'));
      $this->line('Unique verified email: '.($c&&\App\Services\CcsVerifiedEmail::address($c)?'YES':'NO'));
      $this->line('Invoice email consent/eligibility (no OTP required): '.($c&&\App\Services\CcsInvoiceContactR21::address($c)?'YES':'NO'));
      $this->line('WhatsApp opt-in: '.($c&&$auto->consentValid($c)?'YES':'NO'));
      $event='invoice:'.$invoice->id;
      foreach(['email'=>'ccs_auto_v1:email_send:','whatsapp'=>'ycloud_send_v1:'] as $ch=>$prefix){$v=json_decode($db::table('ccs_system_settings')->where('key',$prefix.hash('sha256',$event))->value('value')??'{}',true);$this->line($ch.' invoice attempt: '.($v['provider_status']??$v['state']??'NONE'));if(!empty($v['message_id']))$this->line($ch.' message reference recorded: YES');}
      $audit=(int)$db::table('audit_logs')->where('action','invoice_issued')->where('entity_id',$invoice->id)->max('id');
      foreach(['email','whatsapp'] as $ch){$cursor=$auto->config($ch)['cursor']['ccs_invoice']??null;$this->line($ch.' invoice event: '.(!$audit?'NO ISSUE EVENT':($cursor===null?'NOT CONFIGURED':($audit>(int)$cursor?'PENDING':'AT OR BEFORE CURSOR'))));}
      }catch(\RuntimeException $e){$this->line('Latest invoice not eligible (walk-in or removed record).');}
    }else $this->line('No finalized invoice.');
    $this->line('No emails, WhatsApp messages, OAuth requests or business writes performed.');return 0;
})->purpose('Inspect production notification configuration and last invoice eligibility safely');
