<?php
use App\Services\CcsR59EmailEnrollment;
use Illuminate\Support\Facades\{Artisan,Http,Schema};

Artisan::command('ccs:r59-health',function(){
    $this->line('Automatic email enrollment: '.(CcsR59EmailEnrollment::secret()?'WEBHOOK SECRET READY':'WEBHOOK NOT CONNECTED'));
    $this->line('Gmail saved configuration: '.(app(\App\Services\CcsGmailDelivery::class)->ready()?'READY':'MISSING'));
    $this->line('R57 database: '.(Schema::hasTable('ccs_r57_access_challenges')&&Schema::hasTable('ccs_system_settings')?'READY':'MISSING'));
    $this->line('No provider requests or messages sent. Webhook delivery still needs an end-to-end test.');
    return 0;
})->purpose('Check automatic customer email enrollment readiness');

Artisan::command('ccs:r59-webhook-connect {--confirm : Create a dedicated YCloud inbound webhook if none exists}',function(){
    if(!$this->option('confirm')){$this->error('Use --confirm to authorize the dedicated webhook connection. No messages are sent.');return 1;}
    if(config('app.url')!=='https://admin.ccssolutions.lk'){$this->error('Production .lk only.');return 1;}
    if(!\Illuminate\Support\Facades\Route::has('customer.r59.webhook')){$this->error('R59 webhook route not found. Run php artisan route:clear.');return 1;}
    $p=storage_path('app/private/ycloud/api.key');
    if(!is_file($p)||is_link($p)||!is_readable($p)||(fileperms($p)&0077)!==0){$this->error('Private YCloud API key not ready.');return 1;}
    $key=trim((string)file_get_contents($p));
    if(!$key||strlen($key)>512||preg_match('/[\x00-\x20\x7f]/',$key)){$this->error('Private YCloud API key not ready.');return 1;}
    $lock=fopen(storage_path('app/private/ycloud/r59-webhook.lock'),'c');
    if(!$lock||!flock($lock,LOCK_EX|LOCK_NB)){if($lock)fclose($lock);$this->error('A webhook connection operation is already running.');return 1;}
    try {
        $http=Http::withHeaders(['X-API-Key'=>$key])->acceptJson()->asJson()->connectTimeout(5)->timeout(15)->withoutRedirecting();
        $base='https://api.ycloud.com/v2/webhookEndpoints';
        $res=$http->get($base,['limit'=>100]);
        if(!$res->successful()||!is_array($res->json('items')))throw new \RuntimeException('Webhook listing failed');
        $found=array_values(array_filter($res->json('items'),fn($r)=>is_array($r)&&($r['url']??null)===CcsR59EmailEnrollment::URL));
        if(count($found)>1){$this->error('Multiple matching endpoints found. Review YCloud dashboard; no changes made.');return 1;}
        if(!$found){
            $res=$http->post($base,['url'=>CcsR59EmailEnrollment::URL,'enabledEvents'=>[CcsR59EmailEnrollment::EVENT],'description'=>'CCS R59 customer email enrollment - inbound confirmation only']);
            if(!$res->successful()||!is_array($res->json()))throw new \RuntimeException('Webhook creation was not confirmed; check YCloud before retrying');
            $row=$res->json();
        }else{$row=$found[0];}
        $id=$row['id']??null;
        if(!is_string($id)||!preg_match('/^[A-Za-z0-9_-]{1,200}$/D',$id))throw new \RuntimeException('Webhook reference not confirmed');
        $res=$http->get($base.'/'.rawurlencode($id));
        $row=$res->json();
        if(!$res->successful()||!is_array($row)||($row['url']??null)!==CcsR59EmailEnrollment::URL||!in_array(CcsR59EmailEnrollment::EVENT,$row['enabledEvents']??[],true)||($row['status']??'')!=='active')throw new \RuntimeException('Webhook endpoint is not active with the required event');
        $secret=$row['secret']??null;
        if(!is_string($secret)||!preg_match('/^[A-Za-z0-9_-]{20,256}$/D',$secret))throw new \RuntimeException('Signing secret unavailable');
        $path=CcsR59EmailEnrollment::secretPath();if(is_link($path))throw new \RuntimeException('Unsafe secret location');
        $tmp=tempnam(dirname($path),'.r59-secret-');if(!$tmp)throw new \RuntimeException('Cannot write signing secret');
        try{if(!chmod($tmp,0600)||file_put_contents($tmp,$secret."\n")!==strlen($secret)+1||!rename($tmp,$path))throw new \RuntimeException('Cannot save signing secret');}
        finally{if(is_file($tmp))@unlink($tmp);}
        $this->info('R59 WEBHOOK CONNECTED. Signing secret stored privately. No messages sent.');
        $this->line('Test with a registered test customer. Provider event delivery is not confirmed until a real inbound message is received.');
        return 0;
    }catch(\Throwable $e){$this->error('Webhook connection could not be confirmed. Check Developers > Webhooks in YCloud. No secrets printed.');return 1;}
    finally{flock($lock,LOCK_UN);fclose($lock);}
})->purpose('Connect the dedicated YCloud signed inbound webhook for automatic email enrollment');
