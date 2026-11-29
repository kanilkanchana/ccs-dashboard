<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/** Resolve message data exclusively from current registered-customer records. */
final class CcsYCloudRecords
{
    private function jobs()
    {
        return DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
            ->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')
            ->where('j.is_system_walkin',false)->where('v.is_system_walkin',false)->where('c.is_system_walkin',false);
    }
    private function invoices()
    {
        return $this->jobs()->join('invoices as i','i.repair_job_id','=','j.id')->whereIn('i.status',['issued','partially_paid','paid']);
    }
    private function requireRow($r): object { if(!$r)throw new RuntimeException('No eligible record found. Use the exact reference from the dashboard.');return $r; }
    public function details(string $kind,string $reference,?int $paymentId=null,bool $requireWhatsApp=true): array
    {
        $reference=trim($reference);
        $base=['c.id as customer_id','c.customer_code','c.name','c.whatsapp','j.id as job_id','j.job_number','v.registration_number'];
        $choices=[];
        if(in_array($kind,['ccs_invoice','ccs_payment_received'],true)){
            $r=$this->requireRow($this->invoices()->where('i.invoice_number',$reference)->first(array_merge($base,['i.id as invoice_id','i.invoice_number','i.total_lkr'])));
            $reference=$r->invoice_number;
            if($kind==='ccs_invoice'){$values=[$r->name,$reference,$this->money($r->total_lkr)];$event='invoice:'.$r->invoice_id;}
            else{
                $payments=DB::table('payments as p')->where('p.invoice_id',$r->invoice_id)->where('p.amount_lkr','>',0)
                    ->whereNotExists(fn($q)=>$q->selectRaw('1')->from('ccs_payment_reversals as rev')->whereColumn('rev.payment_id','p.id'))
                    ->orderByDesc('p.id')->get(['p.id','p.amount_lkr','p.paid_at']);
                if($payments->isEmpty())throw new RuntimeException('No unreversed positive payment is available for this invoice.');
                foreach($payments as $p)$choices[]=['id'=>(int)$p->id,'label'=>$p->paid_at.' | LKR '.$this->money($p->amount_lkr).' | Payment #'.$p->id];
                // Require explicit payment choice if several payments are available.
                if($paymentId===null&&count($choices)>1)return ['choices'=>$choices,'reference'=>$reference,'kind'=>$kind];
                $paymentId=$paymentId??$choices[0]['id'];
                $p=$this->requireRow($payments->firstWhere('id',$paymentId));
                $paid=(float)DB::table('payments')->where('invoice_id',$r->invoice_id)->sum('amount_lkr');
                $values=[$r->name,$reference,$this->money($p->amount_lkr),$this->money(max(0,(float)$r->total_lkr-$paid))];
                $event='payment:'.$paymentId;
            }
        }elseif($kind==='ccs_job_update'){
            $r=$this->requireRow($this->jobs()->where('j.job_number',$reference)->first(array_merge($base,['j.status','j.updated_at'])));
            $reference=$r->job_number;
            $values=[$r->name,$reference,$r->registration_number,ucwords(str_replace('_',' ',$r->status))];
            $event='job:'.$r->job_id.':'.$r->status.':'.$r->updated_at;
        }elseif(in_array($kind,['ccs_warranty_issued','ccs_warranty_expiry'],true)){
            if(!preg_match('/^(?:CCS-W)?0*([1-9][0-9]{0,14})$/iD',$reference,$m))throw new RuntimeException('Use the Warranty Card number, for example CCS-W000001.');
            $r=$this->requireRow($this->jobs()->join('warranties as w','w.repair_job_id','=','j.id')->join('warranty_rules as wr','wr.id','=','w.warranty_rule_id')
                ->where('w.id',(int)$m[1])->where('wr.active',true)->where('wr.approved_by_owner',true)
                ->first(array_merge($base,['w.id as warranty_id','w.starts_on','w.expires_on','w.terms_snapshot','w.invoice_item_id'])));
            $s=json_decode((string)$r->terms_snapshot,true);
            $today=now('Asia/Colombo')->toDateString();
            if(!is_array($s)||($s['provisional']??true)!==false||($s['revoked']??false)||($s['coverage_kind']??'')==='no_warranty'||(int)($s['duration_months']??0)<=0||!$r->starts_on||!$r->expires_on||$r->starts_on>$today||$r->expires_on<=$today)throw new RuntimeException('Warranty must be approved, active and unexpired with a date-based duration.');
            if($r->invoice_item_id&&!DB::table('invoice_items as it')->join('invoices as i','i.id','=','it.invoice_id')->where('it.id',$r->invoice_item_id)->whereIn('i.status',['issued','partially_paid','paid'])->exists())throw new RuntimeException('Related invoice has not been finalized or is void.');
            $reference=sprintf('CCS-W%06d',$r->warranty_id);
            $description=trim((string)($s['covered_description']??$s['name']??'Warranty coverage'));
            if(!empty($s['covered_serial']))$description.=' / Serial '.$s['covered_serial'];
            $values=[$r->name,$reference,$description,date('d/m/Y',strtotime($r->expires_on))];
            $event='warranty-issued:'.$r->warranty_id.':'.$r->expires_on;
            if($kind==='ccs_warranty_expiry'){
                if(!in_array($s['limit_basis']??'',['time_first','whichever_first'],true))throw new RuntimeException('This warranty does not have an eligible date-based expiry.');
                $stage=CcsWarrantyReminderDates::stage((string)$r->starts_on,(string)$r->expires_on,$today);
                if(!$stage)throw new RuntimeException('The warranty has not reached the month, week or day reminder window.');
                $days=(new \DateTimeImmutable($today))->diff(new \DateTimeImmutable($r->expires_on))->days;
                $values[]=$days.' '.($days===1?'day':'days');$event='warranty-expiry:'.$r->warranty_id.':'.$r->expires_on.':'.$stage;
            }
        }else throw new RuntimeException('Unsupported notification type.');
        if($requireWhatsApp && trim((string)$r->whatsapp)==='')throw new RuntimeException('Customer has no saved WhatsApp number. Update the customer record first.');
        $to=$requireWhatsApp?CcsYCloud::phone((string)$r->whatsapp):null;
        $values=array_map(fn($v)=>CcsYCloud::clean((string)$v),$values);
        return ['kind'=>$kind,'reference'=>$reference,'payment_id'=>$paymentId,'choices'=>$choices,'customer_id'=>(int)$r->customer_id,'customer_code'=>$r->customer_code,'to'=>$to,'values'=>$values,'event'=>$event];
    }
    private function money($value): string {return number_format((float)$value,2,'.','');}
}
