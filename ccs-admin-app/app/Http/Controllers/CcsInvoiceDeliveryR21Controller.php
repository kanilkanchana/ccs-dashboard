<?php
namespace App\Http\Controllers;

use App\Services\{CcsAdministration,CcsInvoiceContactR21,CcsInvoiceEmailR19,CcsNotificationAutomation};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

final class CcsInvoiceDeliveryR21Controller extends Controller
{
    public function send(Request $request,int $id)
    {
        abort_unless(app(CcsAdministration::class)->can($request->user(),'ccs.invoices.delivery-send','POST'),403);
        $d=$request->validate(['channel'=>'required|in:email,whatsapp','confirmed'=>'nullable|accepted','contact'=>'nullable|string|max:254','action'=>'nullable|in:send,revoke']);
        $ch=$d['channel'];$service=app(CcsInvoiceContactR21::class);
        try{
            $state=$service->state($id);abort_unless($state['customer'],404);
            if(($d['action']??'send')==='revoke'){
                $service->revoke($id,$ch,(int)$request->user()->id);
                return back()->with('r21_'.$ch,'Future consent withdrawn. Previously sent invoices remain in the history.');
            }
            abort_unless($state['final'],409);
            if($request->boolean('confirmed'))$service->approve($id,$ch,(string)($d['contact']??''),(int)$request->user()->id);
            $state=$service->state($id);
            if(!$state['channels'][$ch]['allowed'])return back()->with('r21_'.$ch,'Check the saved contact and confirm customer consent first.');
            $result=$ch==='email'?app(CcsInvoiceEmailR19::class)->send($id,'manual_checkout'):app(CcsNotificationAutomation::class)->invoiceWhatsApp($id);
            return back()->with('r21_'.$ch,CcsInvoiceContactR21::message($result,$ch));
        }catch(\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e){throw $e;}
        catch(\RuntimeException $e){return back()->with('r21_'.$ch,'Contact confirmation or delivery unavailable. Check the saved contact, consent and API settings.');}
        catch(\Throwable $e){Log::warning('CCS invoice delivery R21 unavailable.',['invoice_id'=>$id,'channel'=>$ch,'type'=>get_class($e)]);return back()->with('r21_'.$ch,'Delivery status needs review. Check provider history before retrying.');}
    }
}
