<?php
namespace App\Http\Controllers;

use App\Services\{CcsAdministration,CcsYCloud,CcsYCloudRecords,CcsNotificationAutomation,CcsGmailDelivery};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,RateLimiter};
use RuntimeException;

final class CcsYCloudController extends Controller
{
    private const PREFIX='ycloud_send_v1:';
    private const LABELS=['ccs_invoice'=>'Invoice issued','ccs_payment_received'=>'Payment received','ccs_job_update'=>'Job status update','ccs_warranty_issued'=>'Warranty issued','ccs_warranty_expiry'=>'Warranty expiry reminder'];
    private function owner(Request $r): void { abort_unless($r->user('web')&&app(CcsAdministration::class)->owner($r->user('web')),403); }
    private function validateData(Request $r,array $rules): array {
        try{return $r->validate($rules);}catch(\Illuminate\Validation\ValidationException $e){throw $e->redirectTo(route('ccs.settings.ycloud.index'));}
    }
    private function safeError(\Throwable $e): string {return $e instanceof RuntimeException && get_class($e)===RuntimeException::class?$e->getMessage():'Operation could not be completed. Inspect server logs privately; do not retry an uncertain send.';}
    private function snapshot(): array
    {
        $status=[];$balance=null;$connectionError=null;
        try{$api=app(CcsYCloud::class);$balance=$api->balance();$status=$api->templates();}catch(\Throwable $e){$connectionError=$this->safeError($e);}
        $history=[];
        foreach(DB::table('ccs_system_settings')->where('key','like',self::PREFIX.'%')->orderByDesc('created_at')->limit(25)->get(['key','value','created_at']) as $row){
            $v=json_decode($row->value,true);if(is_array($v))$history[]=array_merge($v,['key'=>$row->key,'created_at'=>$row->created_at]);
        }
        $auto=app(CcsNotificationAutomation::class);
        $automation=['whatsapp'=>$auto->config('whatsapp'),'email'=>$auto->config('email')];
        $lastRun=CcsNotificationAutomation::setting('ccs_auto_v1:last_run',[]);
        $emailExpiry=CcsNotificationAutomation::setting('warranty_expiry_reminders_enabled',false)===true;
        $legacyEmail=config('ccs_customer_email.enabled')&&!DB::table('ccs_system_settings')->where('key','ccs_auto_v1:email')->exists();
        $gmailReady=app(CcsGmailDelivery::class)->ready();$gmailSender=config('ccs_gmail.sender');
        $emailHistory=[];
        foreach(DB::table('ccs_system_settings')->where('key','like','ccs_auto_v1:email_send:%')->orderByDesc('created_at')->limit(25)->get(['value','created_at']) as $row){$v=json_decode($row->value,true);if(is_array($v))$emailHistory[]=array_merge($v,['created_at'=>$row->created_at]);}
        return compact('status','balance','connectionError','history','automation','lastRun','emailExpiry','legacyEmail','gmailReady','gmailSender','emailHistory')+['labels'=>self::LABELS,'sender'=>CcsYCloud::SENDER];
    }
    public function index(Request $r){
        $this->owner($r);$d=$r->validate(['customer_code'=>'nullable|string|max:100']);$auto=app(CcsNotificationAutomation::class);
        $lookup=trim((string)($d['customer_code']??''));$customer=$lookup!==''?$auto->customer($lookup):null;
        $consentValid=$customer?$auto->consentValid($customer):false;
        return view('ccs.ycloud',$this->snapshot()+compact('lookup','customer','consentValid'));
    }
    private function getPreview(array $data): array
    {
        $details=app(CcsYCloudRecords::class)->details($data['kind'],$data['reference'],isset($data['payment_id'])?(int)$data['payment_id']:null);
        if(!isset($details['values']))return $details;
        $templates=app(CcsYCloud::class)->templates();
        $template=$templates[$details['kind']]??[];
        $details['message']=CcsYCloud::render($template,$details['kind'],$details['values']);
        $details['template']=$template;
        return $details;
    }
    private function fingerprint(array $p): string {return hash('sha256',json_encode([$p['kind'],$p['reference'],$p['payment_id'],$p['customer_id'],$p['to'],$p['values'],$p['event'],$p['message']],JSON_THROW_ON_ERROR));}
    public function preview(Request $r)
    {
        $this->owner($r);$r->session()->forget('ccs_ycloud_preview');
        $d=$this->validateData($r,['kind'=>'required|in:'.implode(',',array_keys(self::LABELS)),'reference'=>'required|string|max:80','payment_id'=>'nullable|integer|min:1']);
        try{
            $preview=$this->getPreview($d);
            if(isset($preview['message'])){
                $token=bin2hex(random_bytes(24));
                $r->session()->put('ccs_ycloud_preview',['token'=>$token,'fingerprint'=>$this->fingerprint($preview),'kind'=>$preview['kind'],'reference'=>$preview['reference'],'payment_id'=>$preview['payment_id'],'until'=>time()+600,'user_id'=>(int)$r->user('web')->id]);
                $preview['token']=$token;
                $preview['already_attempted']=DB::table('ccs_system_settings')->where('key',self::PREFIX.hash('sha256',$preview['event']))->exists();
            }
            unset($preview['template']);
            return view('ccs.ycloud',$this->snapshot()+['preview'=>$preview]);
        }catch(\Throwable $e){return redirect()->route('ccs.settings.ycloud.index')->with('ycloud_error',$this->safeError($e));}
    }
    private function reserve(string $event,array $v): string
    {
        $key=self::PREFIX.hash('sha256',$event);
        $v['state']='reserved';
        if(!DB::table('ccs_system_settings')->insertOrIgnore(['key'=>$key,'value'=>json_encode($v,JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]))throw new RuntimeException('This event already has a message attempt. Check delivery history or the YCloud console; automatic retry is blocked.');
        return $key;
    }
    private function write(string $key,array $v): void {DB::table('ccs_system_settings')->where('key',$key)->update(['value'=>json_encode($v,JSON_THROW_ON_ERROR),'updated_at'=>now()]);}
    private function failedReceipt(array $receipt): bool
    {
        return in_array($receipt['status'],['FAILED','UNDELIVERED','CANCELED','CANCELLED'],true);
    }
    private function receiptMessage(array $receipt): string
    {
        $message='YCloud response: '.$receipt['status'].' | Message ID: '.$receipt['id'].'.';
        if(!empty($receipt['error_code'])){
            $message.=' Error: '.$receipt['error_code'].'.';
            if($hint=CcsYCloud::failureHint($receipt['error_code']))$message.=' '.$hint;
        }
        return $message.' Check delivery history before sending again.';
    }
    private function submit(string $event,array $v,callable $send): string
    {
        $key=$this->reserve($event,$v);
        try{
            $receipt=$send('ccs-'.substr(hash('sha256',$event),0,40));
            $v['state']='submitted';$v['message_id']=$receipt['id'];$v['provider_status']=$receipt['status'];$v['error_code']=$receipt['error_code']??null;
            CcsNotificationAutomation::r98StampReceipt($v,true);
            $this->write($key,$v);
        }catch(\Throwable $e){
            $v['state']='review';$v['error_summary']=$this->safeError($e);$this->write($key,$v);
            throw new RuntimeException($v['error_summary'].' Attempt reserved for manual review; no automatic retry.');
        }
        $message=$this->receiptMessage($receipt);
        if($this->failedReceipt($receipt))throw new RuntimeException($message);
        return $message;
    }
    public function send(Request $r)
    {
        $this->owner($r);$d=$this->validateData($r,['token'=>'required|string|size:48','consent'=>'required|accepted']);
        $s=$r->session()->pull('ccs_ycloud_preview');
        try{
            if(!is_array($s)||!hash_equals((string)$s['token'],$d['token'])||$s['until']<time()||$s['user_id']!==(int)$r->user('web')->id)throw new RuntimeException('Preview expired. Review the current record and recipient again.');
            $p=$this->getPreview($s);
            if(!isset($p['message'])||!hash_equals($s['fingerprint'],$this->fingerprint($p)))throw new RuntimeException('Record, recipient or template changed. Preview again before sending.');
            if(!RateLimiter::attempt('ccs-ycloud-send:'.$r->user('web')->id,5,static fn()=>true,60))throw new RuntimeException('Send limit reached. Try later after reviewing the previous attempts.');
            $v=['kind'=>$p['kind'],'reference'=>$p['reference'],'customer_id'=>$p['customer_id'],'user_id'=>(int)$r->user('web')->id,'recipient_last4'=>substr($p['to'],-4),'consent_confirmed'=>true];
            $auto=app(CcsNotificationAutomation::class);
            $msg=$auto->lock(function()use($p,$v,$auto){
                if($p['kind']==='ccs_invoice'){
                    $id=(int)DB::table('invoices')->where('invoice_number',$p['reference'])->value('id');
                    if(!$auto->r86InvoiceReady($id))throw new RuntimeException('Invoice waiting for the configured WhatsApp delay and any required confirmed Completed message. Preview again when ready.');
                }
                if($auto->r86CompletionAlreadyAttempted($p))throw new RuntimeException('Completed message already attempted. Review delivery history.');
                if($auditId=$auto->r86CompletionAuditId($p))$v['r86_completion_audit']=$auditId;
                return $this->submit($p['event'],$v,fn($externalId)=>app(CcsYCloud::class)->sendTemplate($p['kind'],$p['to'],$p['values'],$externalId,$p['template']));
            });
            return redirect()->route('ccs.settings.ycloud.index')->with('ycloud_success',$msg);
        }catch(\Throwable $e){return redirect()->route('ccs.settings.ycloud.index')->with('ycloud_error',$this->safeError($e));}
    }
    public function test(Request $r)
    {
        $this->owner($r);$d=$this->validateData($r,['recipient'=>'required|string|max:30','own_number'=>'required|accepted']);
        try{
            $to=CcsYCloud::phone($d['recipient']);
            if(!RateLimiter::attempt('ccs-ycloud-test:'.$r->user('web')->id,1,static fn()=>true,60))throw new RuntimeException('A test was attempted recently. Check WhatsApp before sending again.');
            $event='test:'.hash('sha256',$to).'|'.bin2hex(random_bytes(16));
            $msg=$this->submit($event,['kind'=>'Connection test','reference'=>'Test only','user_id'=>(int)$r->user('web')->id,'recipient_last4'=>substr($to,-4),'consent_confirmed'=>true],fn($externalId)=>app(CcsYCloud::class)->testText($to,$externalId));
            return redirect()->route('ccs.settings.ycloud.index')->with('ycloud_success',$msg);
        }catch(\Throwable $e){return redirect()->route('ccs.settings.ycloud.index')->with('ycloud_error',$this->safeError($e));}
    }
    public function refreshMessage(Request $r)
    {
        $this->owner($r);$d=$this->validateData($r,['key'=>'required|string|regex:/^ycloud_send_v1:[a-f0-9]{64}$/']);
        try{
            return app(CcsNotificationAutomation::class)->lock(function()use($d){
                $row=DB::table('ccs_system_settings')->where('key',$d['key'])->first(['value','updated_at']);$v=json_decode((string)($row->value??''),true);
                if(!is_array($v)||empty($v['message_id']))throw new RuntimeException('No provider message ID. Check YCloud console for this attempt.');
                $oldGood=CcsNotificationAutomation::r98GoodReceipt($v)?\Illuminate\Support\Carbon::parse($row->updated_at)->timestamp:null;
                $receipt=app(CcsYCloud::class)->messageStatus($v['message_id']);$v['provider_status']=$receipt['status'];$v['error_code']=$receipt['error_code']??null;
                CcsNotificationAutomation::r98StampReceipt($v,false,$oldGood);$this->write($d['key'],$v);
                return redirect()->route('ccs.settings.ycloud.index')->with($this->failedReceipt($receipt)?'ycloud_error':'ycloud_success',$this->receiptMessage($receipt));
            });
        }catch(\Throwable $e){return redirect()->route('ccs.settings.ycloud.index')->with('ycloud_error',$this->safeError($e));}
    }
}
