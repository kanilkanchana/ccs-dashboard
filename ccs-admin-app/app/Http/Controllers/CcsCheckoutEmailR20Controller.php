<?php
namespace App\Http\Controllers;

use App\Services\{CcsAdministration,CcsGmailDelivery,CcsInvoiceEmailR19,CcsPosCheckoutR20,CcsVerifiedEmail};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash,Log,RateLimiter};

final class CcsCheckoutEmailR20Controller extends Controller
{
    private function staff(Request $request,string $route):void
    {
        abort_unless(app(CcsAdministration::class)->can($request->user(),$route,'POST'),403);
    }
    public function issue(Request $request,int $id)
    {
        $this->staff($request,'ccs.invoices.email-verify-start');
        $request->validate(['customer_confirmed'=>'required|accepted']);
        $state=app(CcsPosCheckoutR20::class)->state($id);$customer=$state['customer'];
        $request->session()->forget('r20_checkout_email');
        if(!$customer||!$state['unique'])return back()->with('r20_invoice_email','Save a valid, unique customer email address first.');
        if($state['verified'])return back()->with('r20_invoice_email','Customer email already verified. You can send the finalized invoice.');
        if(!$state['ready'])return back()->with('r20_invoice_email','Gmail is not connected. Ask the owner to check Invoice Email Settings.');
        // Bound across staff accounts as well as per route; no repeated unsolicited codes.
        $key='ccs-r20-email-otp:'.$customer->id;
        if(RateLimiter::tooManyAttempts($key,3))return back()->with('r20_invoice_email','Verification limit reached. Try again later.');
        RateLimiter::hit($key,600);
        $code=(string)random_int(100000,999999);
        try{
            app(CcsGmailDelivery::class)->send($state['email'],'CCS Solutions - Confirm your invoice email',"Your CCS Solutions email verification code is: {$code}\nIt expires in 10 minutes. Share this code with the staff member helping you at checkout.");
        }catch(\Throwable $e){Log::warning('CCS checkout OTP unavailable.',['invoice_id'=>$id,'type'=>get_class($e)]);return back()->with('r20_invoice_email','Verification email could not be submitted. Check Gmail settings.');}
        $request->session()->put('r20_checkout_email',['invoice'=>$id,'customer'=>(int)$customer->id,'email'=>$state['email'],'code'=>Hash::make($code),'expires'=>time()+600,'staff'=>(int)$request->user()->id]);
        return back()->with('r20_invoice_email','Verification code submitted. Ask the customer for the 6-digit code.');
    }
    public function confirm(Request $request,int $id)
    {
        $this->staff($request,'ccs.invoices.email-verify-confirm');
        $data=$request->validate(['code'=>'required|digits:6']);
        $challenge=$request->session()->pull('r20_checkout_email');
        if(!$challenge||$challenge['expires']<time()||(int)$challenge['invoice']!==$id||(int)$challenge['staff']!==(int)$request->user()->id||!Hash::check((string)$data['code'],$challenge['code']))return back()->with('r20_invoice_email','Invalid or expired verification code. Request a new code.');
        $verified=DB::transaction(function()use($challenge,$id,$request){
            $customer=app(CcsPosCheckoutR20::class)->customer($id);
            if(!$customer||(int)$customer->id!==(int)$challenge['customer'])return false;
            $current=DB::table('customers')->where('id',$customer->id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
            if(!$current||CcsVerifiedEmail::normalize($current->email)!==$challenge['email']||DB::table('customers')->whereNull('deleted_at')->whereRaw('LOWER(TRIM(email)) = ?',[$challenge['email']])->count()!==1)return false;
            DB::table('customers')->where('id',$current->id)->update(['ccs_verified_email_hash'=>CcsVerifiedEmail::fingerprint($challenge['email'])]);
            app(CcsAdministration::class)->audit($request->user()->id,'customer_email_verified_at_checkout','customer',$current->id,['invoice_id'=>$id]);
            return true;
        },3);
        if(!$verified)return back()->with('r20_invoice_email','Customer or email changed. Request a fresh verification code.');
        $message='Customer email verified. Future invoices can use the same verified email.';
        if($request->boolean('send_invoice')){
            try{$message.=' '.CcsPosCheckoutR20::message(app(CcsInvoiceEmailR19::class)->send($id,'checkout_verified'));}
            catch(\Throwable $e){$message.=' Invoice email status needs review.';Log::warning('CCS verified checkout invoice email unavailable.',['invoice_id'=>$id,'type'=>get_class($e)]);}
        }
        return back()->with('r20_invoice_email',$message);
    }
}
