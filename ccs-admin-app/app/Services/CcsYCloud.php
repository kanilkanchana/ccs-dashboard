<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Production transport. Never logs credentials or raw API responses. */
final class CcsYCloud
{
    public const SENDER = '+94754937011';
    public const WABA = '2317105945805108';
    public const LANGUAGE = 'en';
    public const TEMPLATES = [
        'ccs_invoice' => 3,
        'ccs_payment_received' => 4,
        'ccs_job_update' => 4,
        'ccs_warranty_issued' => 4,
        'ccs_warranty_expiry' => 5,
    ];
    public static function phone(string $value): string
    {
        $p=preg_replace('/[\s()-]/','',trim($value));
        if (preg_match('/^0[0-9]{9}$/D',$p)) $p='+94'.substr($p,1);
        elseif (preg_match('/^94[0-9]{9}$/D',$p)) $p='+'.$p;
        elseif (str_starts_with($p,'00')) $p='+'.substr($p,2);
        if (!preg_match('/^\+[1-9][0-9]{7,14}$/D',$p) || (str_starts_with($p,'+94')&&!preg_match('/^\+94[1-9][0-9]{8}$/D',$p)) || $p===self::SENDER) throw new RuntimeException('Enter a valid WhatsApp recipient number (not the business sender).');
        return $p;
    }
    private function key(): string
    {
        $path=storage_path('app/private/ycloud/api.key');
        if (!is_file($path)||is_link($path)||!is_readable($path)||((fileperms($path)&0077)!==0)) throw new RuntimeException('Private YCloud API key is missing, unreadable or not protected (0600).');
        $key=trim((string)file_get_contents($path));
        if ($key===''||strlen($key)>512||preg_match('/[\x00-\x20\x7f]/',$key)) throw new RuntimeException('Private YCloud API key is invalid.');
        return $key;
    }
    private function request(string $method,string $path,array $data=[]): array
    {
        $key=$this->key();
        try {
            $client=Http::withHeaders(['X-API-Key'=>$key])->acceptJson()->asJson()->connectTimeout(5)->timeout(15)->withoutRedirecting();
            $res=$method==='GET'?$client->get('https://api.ycloud.com/v2/'.$path,$data):$client->post('https://api.ycloud.com/v2/'.$path,$data);
        } catch (\Throwable $e) { throw new RuntimeException('YCloud connection failed or timed out. For sending, check YCloud before retrying.'); }
        if (!$res->successful()) {
            throw new RuntimeException(self::apiErrorMessage($res->status(),(array)$res->json(),$res->header('YCloud-Request-ID')));
        }
        $json=$res->json();
        if(!is_array($json))throw new RuntimeException('Unexpected YCloud response. Check YCloud before retrying.');
        return $json;
    }
    /** Only allowlisted identifiers and fixed guidance; never return raw provider error text. */
    private static function apiErrorMessage(int $status,array $data,?string $headerRequestId=null): string
    {
        $error=is_array($data['error']??null)?$data['error']:[];
        $meta=is_array($error['whatsappApiError']??null)?$error['whatsappApiError']:[];
        $code=self::safeIdentifier($error['code']??null,'/^[A-Z0-9_]{1,64}$/D')??'API_ERROR';
        $metaCode=self::safeIdentifier($meta['code']??null,'/^[0-9]{1,12}$/D');
        $subcode=self::safeIdentifier($meta['error_subcode']??null,'/^[0-9]{1,12}$/D');
        $requestId=self::safeIdentifier($error['requestId']??null,'/^req_[A-Za-z0-9_-]{1,100}$/D')
            ??self::safeIdentifier($headerRequestId,'/^req_[A-Za-z0-9_-]{1,100}$/D');
        $message='YCloud HTTP '.$status.' ('.$code.').';
        if($metaCode!==null)$message.=' Meta code: '.$metaCode.'.';
        if($subcode!==null)$message.=' Meta subcode: '.$subcode.'.';
        if($requestId!==null)$message.=' Request ID: '.$requestId.'.';
        return $message.' '.(self::failureHint($metaCode)??self::failureHint($code)??'Check the YCloud console before retrying.');
    }
    private static function safeIdentifier($value,string $pattern): ?string
    {
        if(!is_string($value)&&!is_int($value))return null;
        $value=(string)$value;
        return preg_match($pattern,$value)===1?$value:null;
    }
    public static function failureHint(?string $code): ?string
    {
        return match($code){
            '131047'=>'The 24-hour customer-service window has expired. Send a new inbound WhatsApp message before attempting a text reply.',
            '131042'=>'Meta reports a billing or payment eligibility issue. Check the WhatsApp payment settings.',
            '131026'=>'Meta could not deliver the message. Check the recipient and provider details.',
            'ACCOUNT_LIMITED'=>'Check YCloud account restrictions and test recipient eligibility.',
            'BALANCE_INSUFFICIENT'=>'Check the YCloud wallet balance.',
            'WHATSAPP_PHONE_NUMBER_UNAVAILABLE','WHATSAPP_WABA_UNAVAILABLE'=>'Check the sender and WhatsApp account status in YCloud.',
            'WHATSAPP_TEMPLATE_UNAVAILABLE'=>'Check the template name, language and approval status.',
            'UNAUTHORIZED','FORBIDDEN'=>'Check the API key or account permissions privately.',
            'RECIPIENT_IN_BLOCK_LIST','RECIPIENT_UNSUBSCRIBED'=>'The recipient is blocked or has opted out. Do not bypass the restriction.',
            default=>null,
        };
    }
    public function balance(): array { return $this->request('GET','balance'); }
    public function templates(): array
    {
        $result=$this->request('GET','whatsapp/templates',['filter.wabaId'=>self::WABA,'limit'=>100]);
        if(!isset($result['items'])||!is_array($result['items']))throw new RuntimeException('Template list response is not valid.');
        $out=[];
        foreach($result['items'] as $row){
            if(($row['wabaId']??'')!==self::WABA||($row['language']??'')!==self::LANGUAGE)continue;
            $name=$row['name']??'';
            if(isset(self::TEMPLATES[$name])||$name==='ccs_otp')$out[$name]=$row;
        }
        return $out;
    }
    public static function clean(string $value): string
    {
        $value=trim(preg_replace('/[\x00-\x1f\x7f]+/u',' ',$value)??'');
        $value=preg_replace('/\s{2,}/u',' ',$value)??'';
        if($value==='')throw new RuntimeException('A required message value is missing.');
        return function_exists('mb_substr')?mb_substr($value,0,180):substr($value,0,180);
    }
    /** Inspect the actual approved template, not a stale local copy. */
    public static function render(array $template,string $name,array $values): string
    {
        if(!isset(self::TEMPLATES[$name])||($template['name']??null)!==$name||($template['wabaId']??null)!==self::WABA||($template['language']??null)!==self::LANGUAGE||($template['status']??'')!=='APPROVED'||($template['category']??'')!=='UTILITY')throw new RuntimeException('Template is not approved as English Utility. No message sent.');
        if(count($values)!==self::TEMPLATES[$name])throw new RuntimeException('Template variable count mismatch.');
        $body=null;$footer='';
        foreach($template['components']??[] as $component){
            if(($component['type']??'')==='BODY'&&$body===null)$body=(string)($component['text']??'');
            elseif(($component['type']??'')==='FOOTER'&&!str_contains((string)($component['text']??''),'{{'))$footer=(string)($component['text']??'');
            else throw new RuntimeException('Template has unsupported header, button or extra components. Review integration first.');
        }
        if(!$body)throw new RuntimeException('Template body unavailable.');
        preg_match_all('/\{\{\s*(\d+)\s*\}\}/u',$body,$matches);
        $actual=array_values(array_unique(array_map('intval',$matches[1])));
        if($actual!==range(1,count($values)))throw new RuntimeException('Template variable ordering has changed. Review integration first.');
        $text=preg_replace_callback('/\{\{\s*(\d+)\s*\}\}/u',fn($m)=>self::clean((string)$values[(int)$m[1]-1]),$body);
        if(str_contains($text,'{{'))throw new RuntimeException('Template has unsupported variables.');
        return $text.($footer!==''?"\n\n".$footer:'');
    }
    public function sendTemplate(string $name,string $to,array $values,string $externalId,array $template): array
    {
        self::render($template,$name,$values);
        $data=['from'=>self::SENDER,'to'=>self::phone($to),'type'=>'template','template'=>['name'=>$name,'language'=>['code'=>self::LANGUAGE,'policy'=>'deterministic'],'components'=>[['type'=>'body','parameters'=>array_map(fn($v)=>['type'=>'text','text'=>self::clean((string)$v)],$values)]]],'externalId'=>$externalId,'filterUnsubscribed'=>true,'filterBlocked'=>true];
        // Queue normal approved-template messages through YCloud. No automatic retries.
        return $this->receipt($this->request('POST','whatsapp/messages',$data));
    }
    public function testText(string $to,string $externalId): array
    {
        return $this->receipt($this->request('POST','whatsapp/messages/sendDirectly',['from'=>self::SENDER,'to'=>self::phone($to),'type'=>'text','text'=>['body'=>'CCS Solutions WhatsApp connection test. No action is required.','preview_url'=>false],'externalId'=>$externalId]));
    }
    public function messageStatus(string $id): array
    {
        if(!preg_match('/^[A-Za-z0-9_.:-]{1,250}$/D',$id))throw new RuntimeException('Invalid message ID.');
        $row=$this->request('GET','whatsapp/messages/'.rawurlencode($id));
        if(($row['wabaId']??null)!==self::WABA||($row['from']??null)!==self::SENDER)throw new RuntimeException('Message does not belong to this CCS sender.');
        return $this->receipt($row);
    }
    private function receipt(array $data): array
    {
        $id=(string)($data['id']??'');
        if(!preg_match('/^[A-Za-z0-9_.:-]{1,250}$/D',$id))throw new RuntimeException('No usable YCloud message ID. Delivery is unknown; check YCloud before retrying.');
        $status=is_string($data['status']??null)?strtoupper($data['status']):'UNKNOWN';
        $error=self::safeIdentifier($data['errorCode']??$data['error']['code']??null,'/^[A-Za-z0-9_]{1,64}$/D');
        return ['id'=>$id,'status'=>preg_match('/^[A-Z_]{1,32}$/D',$status)?$status:'UNKNOWN','error_code'=>$error];
    }
}
