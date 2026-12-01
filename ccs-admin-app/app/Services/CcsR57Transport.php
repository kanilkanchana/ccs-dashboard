<?php
namespace App\Services;
use Illuminate\Support\Facades\{DB,Http};
use RuntimeException;

final class CcsR57Transport {
 public static function config(): array {
  $v=CcsNotificationAutomation::setting('ccs_r57:auth',[]);
  return array_replace(['mode'=>'email_link','name'=>'ccs_verification_code','language'=>'en','revision'=>'initial','wa_updates'=>true,'email_updates'=>true],is_array($v)?$v:[]);
 }
 public static function digest(string $v): string {return hash_hmac('sha256','ccs-r57:'.$v,(string)config('app.key'));}
 private function api(string $method,string $path,array $data=[]): array {
  $p=storage_path('app/private/ycloud/api.key');
  if(!is_file($p)||is_link($p)||!is_readable($p)||(fileperms($p)&0077)!==0)throw new RuntimeException('YCloud key is not ready');
  $key=trim((string)file_get_contents($p));if(!$key||strlen($key)>512||preg_match('/[\x00-\x20\x7f]/',$key))throw new RuntimeException('YCloud key is not ready');
  try{$h=Http::withHeaders(['X-API-Key'=>$key])->acceptJson()->asJson()->connectTimeout(4)->timeout(10)->withoutRedirecting();
   $r=$method==='GET'?$h->get('https://api.ycloud.com/v2/'.$path,$data):$h->post('https://api.ycloud.com/v2/'.$path,$data);
  }catch(\Throwable $e){throw new RuntimeException('YCloud network unavailable');}
  if(!$r->successful()||!is_array($r->json()))throw new RuntimeException('YCloud API unavailable or template not found');
  return $r->json();
 }
 public function template(string $name,string $lang): array {
  if(!preg_match('/^[a-z0-9_]{1,100}$/D',$name)||!in_array($lang,['en','en_US','en_GB'],true))throw new RuntimeException('Invalid template name or language');
  $t=$this->api('GET','whatsapp/templates/'.CcsYCloud::WABA.'/'.rawurlencode($name).'/'.rawurlencode($lang));
  if(($t['name']??null)!==$name||($t['language']??null)!==$lang||($t['wabaId']??null)!==CcsYCloud::WABA)throw new RuntimeException('Template does not match this WhatsApp account');
  return $t;
 }
 public function utilityStatuses(array $names): array {
  $r=$this->api('GET','whatsapp/templates',['filter.wabaId'=>CcsYCloud::WABA,'limit'=>100]);
  if(!is_array($r['items']??null))throw new RuntimeException('Template list unavailable');
  $result=array_fill_keys($names,'Not found in first 100 templates');
  foreach($r['items'] as $t){$n=$t['name']??'';if(!isset($result[$n])||($t['wabaId']??'')!==CcsYCloud::WABA||($t['language']??'')!=='en')continue;
   $result[$n]=($t['status']??'')==='APPROVED'&&($t['category']??'')==='UTILITY'?'Approved Utility (mapping checked on send)':'Not approved Utility';}
  return $result;
 }
 public static function otpMinutes(array $t): int {
  if(($t['status']??'')!=='APPROVED'||($t['category']??'')!=='AUTHENTICATION')throw new RuntimeException('An approved Authentication template is required');
  $body=0;$buttons=0;$minutes=5;
  foreach($t['components']??[] as $c){
   if(($c['type']??'')==='BODY'){preg_match_all('/\{\{\s*(\d+)\s*\}\}/',(string)($c['text']??''),$m);if(++$body!==1||$m[1]!==['1'])throw new RuntimeException('Authentication body is unsupported');}
   elseif(($c['type']??'')==='FOOTER'){$minutes=(int)($c['code_expiration_minutes']??5);if(!isset($c['code_expiration_minutes'])&&preg_match('/expires in (\d+) minute/i',(string)($c['text']??''),$m))$minutes=(int)$m[1];}
   elseif(($c['type']??'')==='BUTTONS'){
    $b=$c['buttons']??[];if(++$buttons!==1||count($b)!==1)throw new RuntimeException('Use one Copy Code button');
    $x=$b[0];if(!(($x['type']??'')==='OTP'&&($x['otp_type']??'')==='COPY_CODE')&&!(($x['type']??'')==='URL'&&str_starts_with((string)($x['url']??''),'https://www.whatsapp.com/otp/')&&str_contains(strtoupper((string)($x['url']??'')),'OTP_TYPE=COPY_CODE')))throw new RuntimeException('Use an Authentication Copy Code button');
   }else throw new RuntimeException('Unsupported Authentication component');
  }
  if($body!==1||$buttons!==1||$minutes<1||$minutes>10)throw new RuntimeException('Use Copy Code and expiry of 1 to 10 minutes');
  return $minutes;
 }
 private function reserve(string $event): string {
  $key='ycloud_send_v1:'.hash('sha256','r57:'.$event);
  return app(CcsNotificationAutomation::class)->lock(function()use($key){
   $start=now('Asia/Colombo')->startOfDay()->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s');
   if(DB::table('ccs_system_settings')->where('key','like','ycloud_send_v1:%')->where('created_at','>=',$start)->count()>=50)throw new RuntimeException('Daily WhatsApp safety cap reached');
   if(!DB::table('ccs_system_settings')->insertOrIgnore(['key'=>$key,'value'=>json_encode(['state'=>'reserved','source'=>'r57']),'created_at'=>now(),'updated_at'=>now()]))throw new RuntimeException('Message already attempted');
   return $key;
  });
 }
 private function send(array $t,string $to,array $components,string $event): string {
  $to=CcsYCloud::phone($to);$balance=app(CcsYCloud::class)->balance();if(!is_numeric($balance['amount']??null)||(float)$balance['amount']<=0)throw new RuntimeException('YCloud wallet unavailable');
  $key=$this->reserve($event);
  try{$r=$this->api('POST','whatsapp/messages/sendDirectly',['from'=>CcsYCloud::SENDER,'to'=>$to,'type'=>'template','template'=>['name'=>$t['name'],'language'=>['code'=>$t['language'],'policy'=>'deterministic'],'components'=>$components],'externalId'=>'ccs-r57-'.substr(hash('sha256',$event),0,32),'filterBlocked'=>true,'filterUnsubscribed'=>true]);
   $id=(string)($r['id']??'');$status=strtoupper((string)($r['status']??''));
   if(!preg_match('/^[A-Za-z0-9_.:-]{1,250}$/D',$id)||!empty($r['errorCode'])||in_array($status,['FAILED','REJECTED','UNDELIVERABLE','FILTERED','CANCELLED','CANCELED','ERROR'],true))throw new RuntimeException('YCloud send not accepted');
   DB::table('ccs_system_settings')->where('key',$key)->update(['value'=>json_encode(['state'=>'submitted','source'=>'r57','message_id'=>$id]),'updated_at'=>now()]);return $id;
  }catch(\Throwable $e){DB::table('ccs_system_settings')->where('key',$key)->update(['value'=>json_encode(['state'=>'review','source'=>'r57']),'updated_at'=>now()]);throw new RuntimeException('WhatsApp delivery requires review');}
 }
 public function otp(array $t,string $to,string $code,string $event): string {
  self::otpMinutes($t);if(!preg_match('/^[0-9]{6}$/D',$code))throw new RuntimeException('Invalid authentication code');
  return $this->send($t,$to,[['type'=>'body','parameters'=>[['type'=>'text','text'=>$code]]],['type'=>'button','sub_type'=>'url','index'=>'0','parameters'=>[['type'=>'text','text'=>$code]]]],$event);
 }
 // Map by the approved body labels, not by guessing parameter positions.
 public static function utilityComponents(array $t,array $fields): array {
  if(($t['status']??'')!=='APPROVED'||($t['category']??'')!=='UTILITY')throw new RuntimeException('Template not approved as Utility');
  $body=null;$out=[];
  foreach($t['components']??[] as $c){
   $type=$c['type']??'';$text=(string)($c['text']??'');
   if($type==='BODY'&&$body===null)$body=$text;
   elseif($type==='HEADER'&&($c['format']??'')==='IMAGE')$out[]=['type'=>'header','parameters'=>[['type'=>'image','image'=>['link'=>'https://ccssolutions.lk/assets/ccs-logo.png']]]];
   elseif($type==='HEADER'&&($c['format']??'')==='TEXT'&&!str_contains($text,'{{')){}
   elseif($type==='FOOTER'&&!str_contains($text,'{{')){}
   elseif($type==='BUTTONS'){
    foreach($c['buttons']??[] as $b){$url=(string)($b['url']??'');if(($b['type']??'')==='URL'&&!str_contains($url,'{{')&&preg_match('~^https://(?:www\.|admin\.)?ccssolutions\.lk(?:/|$)~D',$url))continue;if(($b['type']??'')==='PHONE_NUMBER')continue;throw new RuntimeException('Unsupported Utility button');}
   }else throw new RuntimeException('Unsupported Utility component');
  }
  if(!$body)throw new RuntimeException('Missing template body');
  preg_match_all('/\{\{\s*(\d+)\s*\}\}/',$body,$m);$n=array_map('intval',$m[1]);
  if(!$n||$n!==range(1,count($n)))throw new RuntimeException('Unsupported body variables');
  $values=[];
  foreach(preg_split('/\R/',$body) as $line){if(!preg_match('/\{\{\s*(\d+)\s*\}\}/',$line,$m))continue;
   $label=strtolower(trim(preg_replace('/[^a-zA-Z0-9 ]/','',preg_replace('/\{\{.*$/','',trim($line)))));$label=preg_replace('/\s+/',' ',$label);
   $aliases=['dear'=>'name','hi'=>'name','hello'=>'name','customer name'=>'name','customer id'=>'customer_id','vehicle number'=>'plate','vehicle no'=>'plate','vehicle registration'=>'plate','vehicle registration number'=>'plate','vehicle'=>'plate','request id'=>'reference','request reference'=>'reference','reference number'=>'reference','booking id'=>'reference','booking reference'=>'reference','requested service'=>'service','service'=>'service','submitted date'=>'date','appointment date'=>'date','appointment time'=>'time','review status'=>'status','review details'=>'details','cancellation reason'=>'reason','reason'=>'reason','request type'=>'request_type','date and time'=>'changed_at','changed on'=>'changed_at','date time'=>'changed_at'];
   $field=$aliases[$label]??null;if(!$field||!isset($fields[$field])||trim((string)$fields[$field])==='')throw new RuntimeException('Approved template field mapping needs review');
   $values[(int)$m[1]]=CcsYCloud::clean((string)$fields[$field]);
  }
  if(array_keys($values)!==range(1,count($n)))throw new RuntimeException('Template mapping incomplete');
  $out[]=['type'=>'body','parameters'=>array_map(fn($v)=>['type'=>'text','text'=>$v],array_values($values))];return $out;
 }
 public function utility(string $name,string $to,array $fields,string $event): string {
  $t=$this->template($name,'en');return $this->send($t,$to,self::utilityComponents($t,$fields),$event);
 }
}
