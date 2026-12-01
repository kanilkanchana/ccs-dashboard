<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CcsPaymentService
{
    // Caller must hold an invoice row lock inside a transaction.
    public function record(object $invoice, float $tendered, string $method, ?string $reference, string $token, int $userId, bool $allowCashChange = true): array
    {
        $given = CcsInvoiceCorrectionMath::cents($tendered);
        $prior = $this->replay((int)$invoice->id, $given, $method, $reference, $token);
        if ($prior !== null) return $prior;
        $finalizedInvoice = DB::table('invoices')->where('finalization_request_token', $token)->value('id');
        if ($finalizedInvoice && (!$allowCashChange || (int)$finalizedInvoice !== (int)$invoice->id)) {
            throw ValidationException::withMessages(['amount_lkr' => 'This payment token belongs to another invoice. Refresh and try again.']);
        }
        if(!in_array($invoice->status,['issued','partially_paid','paid'],true))throw ValidationException::withMessages(['amount_lkr'=>'Finalize this invoice before receiving a payment.']);
        $total=(int)round((float)$invoice->total_lkr*100);
        $already=DB::table('payments')->where('invoice_id',$invoice->id)->pluck('amount_lkr')->reduce(fn(int $sum,$value)=>$sum+(int)round((float)$value*100),0);
        $remaining=max(0,$total-$already);
        if($given<=0||$remaining<=0)throw ValidationException::withMessages(['amount_lkr'=>'Enter a positive payment for an invoice with a remaining balance.']);
        if((!$allowCashChange || $method!=='cash')&&$given>$remaining)throw ValidationException::withMessages(['amount_lkr'=>'This payment exceeds the remaining balance.']);
        $amount=min($given,$remaining);$newPaid=$already+$amount;
        DB::table('payments')->insert([
            'invoice_id'=>$invoice->id,'amount_lkr'=>number_format($amount/100,2,'.',''),
            'tendered_lkr'=>CcsInvoiceCorrectionMath::decimal($given),
            'method'=>$method,'reference'=>$reference,'request_token'=>$token,'received_by_user_id'=>$userId,
            'paid_at'=>now(),'created_at'=>now(),'updated_at'=>now(),
        ]);
        DB::table('invoices')->where('id',$invoice->id)->update([
            'status'=>$newPaid>=$total?'paid':'partially_paid',
            'is_credit_sale'=>(bool)($invoice->is_credit_sale??true)||$newPaid<$total,'updated_at'=>now(),
        ]);
        DB::table('audit_logs')->insert([
            'user_id'=>$userId,'action'=>'payment_received','entity_type'=>'invoice','entity_id'=>$invoice->id,
            'metadata'=>json_encode(['payment_lkr'=>$amount/100,'tendered_lkr'=>$given/100,'change_lkr'=>($given-$amount)/100,'method'=>$method]),
            'created_at'=>now(),'updated_at'=>now(),
        ]);
        return ['duplicate'=>false,'change_cents'=>$given-$amount];
    }

    public function replay(int $invoiceId, int $given, string $method, ?string $reference, string $token): ?array
    {
        $prior = DB::table('payments')->where('request_token', $token)->first();
        if (!$prior) return null;

        $amount = CcsInvoiceCorrectionMath::cents($prior->amount_lkr);
        $originalTender = CcsInvoiceCorrectionMath::cents($prior->tendered_lkr ?? $prior->amount_lkr);
        if ((int)$prior->invoice_id !== $invoiceId || $amount <= 0 || $given !== $originalTender
            || $prior->method !== $method || (string)$prior->reference !== (string)$reference) {
            throw ValidationException::withMessages(['amount_lkr' => 'Payment details differ from the original request. Refresh and review the receipt.']);
        }
        return ['duplicate' => true, 'change_cents' => $originalTender - $amount];
    }
}
