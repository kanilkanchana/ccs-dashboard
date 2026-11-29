<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

final class CcsPaymentDisplayR22
{
    public static function cents($amount): int
    {
        return (int) round((float) $amount * 100);
    }

    // Audit metadata is written by CcsPaymentService in the same transaction as the receipt.
    // Require a complete amount/method match; never infer historic cash tender from the invoice total.
    public static function summarize(iterable $payments, iterable $audit): array
    {
        $expected=[];$paid=0;$count=0;
        foreach($payments as $payment){
            $amount=self::cents($payment->amount_lkr);$paid+=$amount;$count++;
            $key=(string)$payment->method.':'.$amount;$expected[$key]=($expected[$key]??0)+1;
        }
        $given=0;$change=0;$found=0;$valid=true;
        foreach($audit as $row){
            $m=json_decode((string)$row->metadata,true);
            if(!is_array($m)||!isset($m['payment_lkr'],$m['tendered_lkr'],$m['change_lkr'],$m['method'])||!is_numeric($m['payment_lkr'])||!is_numeric($m['tendered_lkr'])||!is_numeric($m['change_lkr'])){$valid=false;continue;}
            $a=self::cents($m['payment_lkr']);$t=self::cents($m['tendered_lkr']);$c=self::cents($m['change_lkr']);
            $key=(string)$m['method'].':'.$a;
            if($a<=0||$c<0||$t!==$a+$c||($m['method']!=='cash'&&$c!==0)||empty($expected[$key])){$valid=false;continue;}
            $expected[$key]--;$found++;$given+=$t;$change+=$c;
        }
        $valid=$valid&&$found===$count&&$given===$paid+$change&&array_sum($expected)===0;
        return ['paid'=>$paid,'given'=>$valid?$given:null,'change'=>$valid?$change:null];
    }

    public static function forInvoice(int $id, iterable $payments): array
    {
        $audit=DB::table('audit_logs')->where('entity_type','invoice')->where('entity_id',$id)->where('action','payment_received')->orderBy('id')->get(['metadata']);
        return self::summarize($payments,$audit);
    }
}
