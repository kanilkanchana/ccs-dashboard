<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

/** R36: approved single-line revision. Existing approval records are the durable revision journal. */
final class CcsInvoiceCorrection
{
    public const KIND = 'invoice_line_correction';
    public const FINAL = ['issued','partially_paid','paid'];
    private function fail(string $message): never { throw ValidationException::withMessages(['correction'=>$message]); }
    public static function journal(int $invoiceId) {
        return DB::table('ccs_rule_approvals')->where('kind',self::KIND)->where('details','like','{"invoice_id":'.$invoiceId.',%');
    }
    public static function appliedCount(int $invoiceId): int { return self::journal($invoiceId)->where('status','used')->count(); }
    public static function encode(array $data): string {return json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);}
    public static function fingerprint(array $plan): string {return hash('sha256',self::encode($plan));}
    public static function stateHash(object $invoice, array $lines, array $payments): string {
        return self::fingerprint(['invoice'=>(array)$invoice,'items'=>$lines,'payments'=>$payments]);
    }
    public function currentState(int $invoiceId): array {
        $invoice=DB::table('invoices')->where('id',$invoiceId)->lockForUpdate()->first();abort_unless($invoice,404);
        $lines=DB::table('invoice_items')->where('invoice_id',$invoiceId)->orderBy('id')->lockForUpdate()->get()->map(fn($x)=>(array)$x)->all();
        $payments=DB::table('payments')->where('invoice_id',$invoiceId)->orderBy('id')->lockForUpdate()->get()->map(fn($x)=>(array)$x)->all();
        return [$invoice,$lines,$payments];
    }
    /** Must run inside a transaction holding the existing Human Rules write mutex. */
    public function plan(int $invoiceId,array $intent): array {
        [$invoice,$lines,$payments]=$this->currentState($invoiceId);
        if(!in_array($invoice->status,self::FINAL,true))$this->fail('Only finalized, non-void invoices can be corrected here.');
        $job=DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')->where('j.id',$invoice->repair_job_id)->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->first(['j.id','j.vehicle_id','j.is_system_walkin','j.mileage_at_service_km','c.id as customer_id','v.registration_number']);
        if(!$job)$this->fail('The original customer or vehicle is unavailable.');
        $old=null;
        foreach($lines as $line)if((int)$line['id']===(int)$intent['line_id'])$old=$line;
        if(!$old)$this->fail('Choose an item belonging to this invoice.');
        $kind=$intent['type'];$warranties=[];$stock=[];$after=[];
        try {
            $qty=CcsInvoiceCorrectionMath::cents($old['quantity']);
            $oldPrice=CcsInvoiceCorrectionMath::cents($old['unit_price_lkr']);
            $oldTotal=CcsInvoiceCorrectionMath::cents($old['line_total_lkr']);
            if($oldTotal!==CcsInvoiceCorrectionMath::lineTotal($qty,$oldPrice))$this->fail('The selected line has inconsistent stored amounts.');
            if($kind==='price'){
                $price=CcsInvoiceCorrectionMath::cents($intent['unit_price']);
                if($price===$oldPrice)$this->fail('Enter a different unit price.');
                $after=['unit_price_lkr'=>CcsInvoiceCorrectionMath::decimal($price),'line_total_lkr'=>CcsInvoiceCorrectionMath::decimal(CcsInvoiceCorrectionMath::lineTotal($qty,$price))];
            }elseif($kind==='replace'){
                if(!$old['stock_managed']||!$old['inventory_item_id']||!empty($old['is_battery_module'])||$qty%100!==0)$this->fail('Only ordinary stock-managed whole-quantity lines can be exchanged here. Battery modules and manual parts require separate review.');
                if(empty($intent['stock_verified']))$this->fail('Confirm the incorrect stock is physically present and saleable and the replacement is verified.');
                if(!app(CcsStockService::class)->enabled())$this->fail('Stock POS is disabled.');
                $partIds=array_values(array_unique([(int)$old['inventory_item_id'],(int)$intent['part_id']]));sort($partIds);
                $parts=DB::table('inventory_items')->whereIn('id',$partIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $oldPart=$parts->get($old['inventory_item_id']);$newPart=$parts->get($intent['part_id']);
                if(!$oldPart||!$newPart||!$newPart->active||$newPart->selling_price_lkr===null||$oldPart->is_battery_module||$newPart->is_battery_module)$this->fail('Select an active ordinary stock part with a saved selling price.');
                $oldSerial=trim((string)($old['serial_number']??''));$newUnitId=(int)($intent['unit_id']??0);$oldUnit=null;$newUnit=null;
                if((bool)$oldPart->has_serial!==!empty($old['stock_unit_id'])||($oldSerial!=='')!==!empty($old['stock_unit_id']))$this->fail('The original stock serial linkage is inconsistent. Review it manually.');
                if($old['stock_unit_id']){
                    $oldUnit=DB::table('stock_units')->where('id',$old['stock_unit_id'])->lockForUpdate()->first();
                    if(!$oldUnit||$oldUnit->status!=='sold'||(int)$oldUnit->invoice_id!==$invoiceId||(int)$oldUnit->inventory_item_id!==(int)$oldPart->id||$oldUnit->serial_number!==$oldSerial||$qty!==100)$this->fail('The original sold serial no longer matches this invoice.');
                    if(DB::table('invoice_items')->where('stock_unit_id',$oldUnit->id)->where('id','!=',$old['id'])->exists())$this->fail('The original stock unit appears on another invoice line. Manual review required.');
                }
                if($newPart->has_serial){
                    if(!$newUnitId||$qty!==100)$this->fail('Choose one already-registered available serial for this serialized unit.');
                    $newUnit=DB::table('stock_units')->where('id',$newUnitId)->lockForUpdate()->first();
                    if(!$newUnit||$newUnit->status!=='available'||$newUnit->invoice_id!==null||(int)$newUnit->inventory_item_id!==(int)$newPart->id)$this->fail('The replacement serial is not available for this part.');
                    if(DB::table('invoice_items as ii')->join('invoices as i','i.id','=','ii.invoice_id')->where('i.status','!=','void')->where('ii.id','!=',$old['id'])->whereRaw('UPPER(ii.serial_number) = ?',[mb_strtoupper($newUnit->serial_number)])->exists())$this->fail('The replacement serial is already on another non-void invoice.');
                }elseif($newUnitId)$this->fail('The selected part does not use serial numbers.');
                if((int)$oldPart->id===(int)$newPart->id&&(!$newUnit||$newUnitId===(int)$old['stock_unit_id']))$this->fail('Choose a different part or a different available serial.');
                $newSerial=$newUnit?->serial_number;
                foreach(array_filter([$oldSerial,$newSerial]) as $serial){
                    if(DB::table('battery_module_readings')->whereRaw('UPPER(serial_number) = ?',[mb_strtoupper($serial)])->exists())$this->fail('A serial is linked to a battery reading. Use a separate verified battery correction.');
                }
                if((int)$newPart->quantity_on_hand < intdiv($qty,100))$this->fail('Not enough replacement stock is available.');
                $price=CcsInvoiceCorrectionMath::cents($newPart->selling_price_lkr);
                $prepared=app(CcsStockService::class)->prepareLines([['quantity'=>$qty/100,'unit_price_lkr'=>$price/100,'description'=>$newPart->name]],['inventory_item_id'=>[$newPart->id],'stock_unit_id'=>[$newUnit?->id],'expected_warranty_rule_id'=>[$newPart->default_warranty_rule_id??null]])[0];
                // Only change columns managed by the existing stock service; preserve line identity and quantity.
                foreach(['inventory_item_id','stock_unit_id','serial_number','stock_managed','item_origin','description','unit_price_lkr','line_total_lkr','unit_cost_lkr','item_year','item_condition','item_supplier','requires_serial','is_battery_module','sale_warranty_rule_id','sale_warranty_snapshot'] as $key)$after[$key]=$prepared[$key]??null;
                $after['unit_price_lkr']=CcsInvoiceCorrectionMath::decimal($price);$after['line_total_lkr']=CcsInvoiceCorrectionMath::decimal(CcsInvoiceCorrectionMath::lineTotal($qty,$price));
                // Snapshot only warranties on this job; block ambiguous unlinked serial coverage.
                foreach(DB::table('warranties')->where('repair_job_id',$job->id)->orderBy('id')->lockForUpdate()->get() as $w){
                    $terms=json_decode((string)$w->terms_snapshot,true);
                    $direct=(int)$w->invoice_item_id===(int)$old['id']||(int)$w->stock_sale_item_id===(int)$old['id'];
                    if(!is_array($terms)){if($direct)$this->fail('An original warranty snapshot is unreadable.');continue;}
                    if(!empty($terms['revoked']))continue;
                    $covered=trim((string)($terms['covered_serial']??''));
                    if(!$direct&&$covered!==''&&in_array(mb_strtoupper($covered),array_map('mb_strtoupper',array_filter([$oldSerial,$newSerial])),true))$this->fail('A serial has independent warranty coverage. Review that warranty separately.');
                    if(!$direct)continue;
                    if(DB::table('warranty_claims')->where('warranty_id',$w->id)->exists()||DB::table('warranty_service_visits')->where('warranty_id',$w->id)->exists())$this->fail('The affected warranty has a claim or service visit. Exchange requires manual review.');
                    $warranties[]=(array)$w;
                }
                // Old revoked stock-sale links also occupy the unique slot. Preserve them in the journal.
                $oldStockLink=DB::table('warranties')->where('stock_sale_item_id',$old['id'])->first();
                if($oldStockLink&&!in_array((int)$oldStockLink->id,array_map(fn($w)=>(int)$w['id'],$warranties),true))$this->fail('A prior stock warranty occupies the original line. Manual review required.');
                $stock=['old_part'=>(array)$oldPart,'new_part'=>(array)$newPart,'old_unit'=>$oldUnit?(array)$oldUnit:null,'new_unit'=>$newUnit?(array)$newUnit:null];
            }else $this->fail('Unsupported correction type.');
            $subtotal=CcsInvoiceCorrectionMath::cents($invoice->subtotal_lkr);$sum=0;foreach($lines as $line)$sum+=CcsInvoiceCorrectionMath::cents($line['line_total_lkr']);
            if($sum!==$subtotal)$this->fail('Saved line totals do not match the invoice subtotal.');
            $paid=0;foreach($payments as $payment)$paid+=CcsInvoiceCorrectionMath::cents($payment['amount_lkr']);
            $math=CcsInvoiceCorrectionMath::totals($subtotal,$oldTotal,CcsInvoiceCorrectionMath::cents($after['line_total_lkr']),CcsInvoiceCorrectionMath::cents($invoice->discount_lkr),CcsInvoiceCorrectionMath::cents($invoice->tax_lkr),CcsInvoiceCorrectionMath::cents($invoice->total_lkr),$paid,$invoice->tax_rate_bps === null ? null : (int)$invoice->tax_rate_bps);
            if($job->is_system_walkin&&$math['due']>0)$this->fail('Walk-in sales cannot become credit invoices.');
        }catch(InvalidArgumentException $e){$this->fail($e->getMessage());}
        return ['invoice_id'=>$invoiceId,'intent'=>$intent,'before'=>['invoice'=>(array)$invoice,'items'=>$lines,'payments'=>$payments,'selected_line'=>$old],'job'=>(array)$job,'changes'=>$after,'stock'=>$stock,'warranties'=>$warranties,'amounts'=>$math,'state_hash'=>self::stateHash($invoice,$lines,$payments)];
    }
    public function apply(array $plan,int $correctionId,int $ownerId,array $settlement): array {
        $id=$plan['invoice_id'];$old=$plan['before']['selected_line'];$invoice=(object)$plan['before']['invoice'];$changes=$plan['changes'];$money=$plan['amounts'];$at=now();
        if($plan['intent']['type']==='replace'){
            $qty=(int)$old['quantity'];
            if($old['stock_unit_id']){
                $n=DB::table('stock_units')->where('id',$old['stock_unit_id'])->where('invoice_id',$id)->where('status','sold')->update(['status'=>'available','invoice_id'=>null,'updated_at'=>$at]);
                if($n!==1)$this->fail('Original sold serial changed.');
            }
            DB::table('inventory_items')->where('id',$old['inventory_item_id'])->increment('quantity_on_hand',$qty,['updated_at'=>$at]);
            DB::table('stock_movements')->insert(['inventory_item_id'=>$old['inventory_item_id'],'repair_job_id'=>$invoice->repair_job_id,'recorded_by'=>$ownerId,'quantity_change'=>$qty,'reason'=>'invoice_correction_return','notes'=>'Correction #'.$correctionId.' / '.$invoice->invoice_number,'created_at'=>$at,'updated_at'=>$at]);
            app(CcsStockService::class)->reserve($invoice,[array_merge($changes,['quantity'=>$old['quantity']])],$ownerId);
            foreach($plan['warranties'] as $w){
                $terms=json_decode($w['terms_snapshot'],true,512,JSON_THROW_ON_ERROR);
                $terms['revoked']=true;$terms['provisional']=true;$terms['approval_pending_reason']='Replaced through invoice correction #'.$correctionId;$terms['correction_id']=$correctionId;$terms['revoked_by']=$ownerId;
                DB::table('warranties')->where('id',$w['id'])->update(['terms_snapshot'=>self::encode($terms),'stock_sale_item_id'=>null,'updated_at'=>$at]);
            }
        }
        DB::table('invoice_items')->where('invoice_id',$id)->where('id',$old['id'])->update($changes+['updated_at'=>$at]);
        if($money['refund']>0){
            DB::table('payments')->insert(['invoice_id'=>$id,'amount_lkr'=>CcsInvoiceCorrectionMath::decimal(-$money['refund']),'method'=>$settlement['method'],'reference'=>'Correction #'.$correctionId.($settlement['reference']?' / '.$settlement['reference']:''),'request_token'=>(string)\Illuminate\Support\Str::uuid(),'received_by_user_id'=>$ownerId,'paid_at'=>$at,'created_at'=>$at,'updated_at'=>$at]);
        }
        DB::table('invoices')->where('id',$id)->update(['subtotal_lkr'=>CcsInvoiceCorrectionMath::decimal($money['subtotal']),'tax_lkr'=>CcsInvoiceCorrectionMath::decimal($money['tax']),'total_lkr'=>CcsInvoiceCorrectionMath::decimal($money['total']),'status'=>$money['status'],'is_credit_sale'=>(bool)$invoice->is_credit_sale||$money['due']>0,'updated_at'=>$at]);
        if($plan['intent']['type']==='replace'&&!empty($changes['sale_warranty_snapshot']))app(CcsStockWarrantyService::class)->issueInvoice($id,$ownerId,(int)$old['id']);
        [$current,$items,$payments]=$this->currentState($id);
        return ['invoice'=>(array)$current,'items'=>$items,'payments'=>$payments,'affected_warranties'=>DB::table('warranties')->where('repair_job_id',$invoice->repair_job_id)->where(function($q)use($old,$plan){$q->where('invoice_item_id',$old['id'])->orWhere('stock_sale_item_id',$old['id'])->orWhereIn('id',array_column($plan['warranties'],'id'));})->orderBy('id')->get()->map(fn($x)=>(array)$x)->all()];
    }
}
