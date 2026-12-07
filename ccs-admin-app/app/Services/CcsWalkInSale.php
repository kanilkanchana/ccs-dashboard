<?php
namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\CcsAdminController;

/** CCS walk-in R1: counter parts sales, with invoice-local credit identity. */
class CcsWalkInSale
{
    // CCS_COUNTER_REGISTERED_R2: no fake registered vehicle; a stable customer ID in the existing counter-sale snapshot.
    // The application's customer archive feature uses SQLite. CASE protects old non-JSON job notes.
    public static function registeredCustomerSql():string
    {
        return "CASE WHEN j.is_system_walkin = 1 AND json_valid(j.approved_work) THEN CASE WHEN json_extract(j.approved_work, '$.ccs_walkin_credit_v1') = 1 AND json_type(j.approved_work, '$.registered_customer_id') = 'integer' THEN json_extract(j.approved_work, '$.registered_customer_id') ELSE NULL END ELSE NULL END";
    }
    public static function registeredCounterQuery(int $customerId)
    {
        return DB::table('invoices as i')->join('repair_jobs as j','j.id','=','i.repair_job_id')->whereRaw('('.self::registeredCustomerSql().') = ?',[$customerId]);
    }
    public static function registeredCustomer(int $id,bool $lock=false):object
    {
        $q=DB::table('customers')->where('id',$id)->where('is_system_walkin',false)->whereNull('deleted_at');
        if($lock)$q->lockForUpdate();
        $customer=$q->first(['id','name','customer_code','phone','nic','address','email']);
        if(!$customer)self::fail('walkin_registered_customer_id','Registered customer is no longer available. Select another customer.');
        return $customer;
    }
    public static function searchRegistered(string $q):array
    {
        $q=trim($q);if(mb_strlen($q)<2)return [];
        $like='%'.strtr($q,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
        $digits=preg_replace('/\D/','',$q);
        $forms=[$digits];if(str_starts_with($digits,'0094'))$forms[]=substr($digits,2);elseif(str_starts_with($digits,'0'))$forms[]='94'.substr($digits,1);if(str_starts_with($digits,'94'))$forms[]='0'.substr($digits,2);
        return DB::table('customers')->where('is_system_walkin',false)->whereNull('deleted_at')->where(function($x)use($like,$forms,$q){
            $x->whereRaw("name LIKE ? ESCAPE '!'",[$like]);foreach(['customer_code','phone','nic'] as $col)$x->orWhereRaw("$col LIKE ? ESCAPE '!'",[$like]);
            if(preg_match('/^\+?[0-9 ()-]+$/D',$q))foreach(array_unique($forms) as $n)if(strlen($n)>=3)$x->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone,' ',''),'-',''),'(',''),')',''),'+','') LIKE ?",['%'.$n.'%']);
        })->orderBy('name')->orderBy('id')->limit(20)->get(['id','name as customer_name','customer_code','phone','nic','address','email'])->all();
    }
    // CCS_COUNTER_CHECKOUT_R3_SERVICE / CCS_COUNTER_IDENTITY_R5_SERVICE
    public const CONTEXT = 'ccs_walkin_r1_server_job';
    private static function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
    public static function creditNeeded(int $given, int $total, bool $credit): bool
    {
        return $credit || $given < $total;
    }
    public static function details($raw): array
    {
        $data = json_decode((string)$raw, true);
        return is_array($data) ? $data : [];
    }
    public static function creditReady($raw): bool
    {
        $d = self::details($raw);
        return ($d['ccs_walkin_credit_v1'] ?? false) === true
            && ($d['credit_confirmed'] ?? false) === true
            && trim((string)($d['walkin_customer_name'] ?? '')) !== ''
            && preg_match('/^\+[1-9][0-9]{7,14}$/D', (string)($d['walkin_customer_phone'] ?? '')) === 1

            && (empty($d['credit_nic']) || preg_match('/^(?:[0-9]{12}|[0-9]{9}[VX])$/D', (string)$d['credit_nic']) === 1)
            && (!CcsFeaturesR87::on('require_email') || !empty($d['credit_email']))
            && (empty($d['credit_email']) || filter_var($d['credit_email'], FILTER_VALIDATE_EMAIL) !== false);
    }
    public static function applyDisplay(object $invoice): void
    {
        if (empty($invoice->is_system_walkin)) return;
        $d = self::details($invoice->walkin_details ?? null);
        $invoice->customer_name = trim((string)($d['walkin_customer_name'] ?? '')) ?: 'Walk-in customer';
        $invoice->phone = $d['walkin_customer_phone'] ?? null;
        $invoice->nic = $d['credit_nic'] ?? null;
        $invoice->address = $d['credit_address'] ?? null;
        $invoice->customer_location = $invoice->address;
        $invoice->customer_code = $d['registered_customer_code'] ?? 'Walk-in';
        if(!empty($d['registered_customer_id']))$invoice->registered_customer_id=(int)$d['registered_customer_id'];
    }
    public static function assertPreparedLines(iterable $lines): void
    {
        foreach ($lines as $raw) {
            $line = (array)$raw;
            if (!in_array($line['item_origin'] ?? '', ['manual_part','stock'], true)
                || !empty($line['is_battery_module'])
                || ($line['module_voltage'] ?? null) !== null || ($line['module_position'] ?? null) !== null) {
                self::fail('stock','Vehicle services and battery module installation/readings require Registered / Job. Counter sales accept ordinary parts including serials.');
            }
            $serial=trim((string)($line['serial_number']??''));
            if((!empty($line['requires_serial'])||!empty($line['stock_unit_id'])) && $serial==='')self::fail('stock','Select or enter the actual serial number.');
            if($serial!=='' && (float)($line['quantity']??0)!==1.0)self::fail('stock','Add each serialized part as a separate quantity-1 line.');
            if(!empty($line['sale_warranty_rule_id'])||!empty($line['sale_warranty_snapshot'])){
                $terms=json_decode((string)($line['sale_warranty_snapshot']??''),true);
                if(!is_array($terms)||empty($line['sale_warranty_rule_id']))self::fail('stock','Saved part warranty terms are invalid.');
                if((int)($terms['free_service_count']??0)>0)self::fail('stock','A package with vehicle free services requires Registered / Job.');
                // Existing stock warranty issuance keeps mileage-based cards provisional until mileage is confirmed.
            }
        }
    }
    public function hash(Request $r): string
    {
        $keys = ['description','quantity','unit_price','inventory_item_id','stock_unit_id','expected_warranty_rule_id','manual_serial',
            'item_origin','item_year','item_condition','item_supplier','requires_serial','is_battery_module','module_voltage','module_position',
            'discount','displayed_tax_rate_bps','is_credit_sale','invoice_locale','initial_received','initial_method','initial_reference',
            'walkin_customer_name','walkin_customer_phone','credit_nic','credit_address','credit_email','walkin_credit_confirmed'];
        if($r->filled('walkin_registered_customer_id'))$keys[]='walkin_registered_customer_id';
        $input = $r->only($keys);
        ksort($input);
        return hash('sha256', json_encode([(int)$r->user()->id,$input], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }
    // New unknown sales need an invoice-local identity regardless of payment amount.
    // Existing invoices are not rewritten; registered customer flows are unchanged.
    public static function assertGuestIdentity(string $name,string $phone,?string $nic,bool $confirmed):void
    {
        if(trim($name)==='' || preg_match('/^.{1,150}$/us',$name)!==1)self::fail('walkin_customer_name','Enter the walk-in customer name.');
        if(!preg_match('/^\+[1-9][0-9]{7,14}$/D',$phone))self::fail('walkin_customer_phone','Enter a valid phone / WhatsApp number.');
        if(trim((string)$nic)!=='' && !preg_match('/^(?:[0-9]{12}|[0-9]{9}[VX])$/D',(string)$nic))self::fail('credit_nic','Enter a valid NIC / ID number or leave it empty.');
        if(!$confirmed)self::fail('walkin_credit_confirmed','Confirm the customer details before checkout.');
    }
    private function validateSale(Request $r): array
    {
        $r->validate([
            'repair_job_id'=>'prohibited','pos_customer_id'=>'prohibited','pos_vehicle_id'=>'prohibited',
            'initial_request_token'=>'required|uuid','initial_received'=>'required|numeric|min:0|decimal:0,2|max:9999999999.99',
            'initial_method'=>'required|in:cash,card,bank_transfer,other','initial_reference'=>'nullable|string|max:100',
            'description'=>'required|array|min:1|max:20','description.*'=>'required|string|max:200',
            'quantity'=>'required|array|max:20','quantity.*'=>'required|numeric|gt:0|lte:10000|decimal:0,2',
            'unit_price'=>'required|array|max:20','unit_price.*'=>'required|numeric|min:0|lte:99999999|decimal:0,2',
            'discount'=>'nullable|numeric|min:0|decimal:0,2|max:9999999999.99','displayed_tax_rate_bps'=>'required|integer|min:0|max:10000',
            'is_credit_sale'=>'nullable|boolean','walkin_credit_confirmed'=>'nullable|boolean',
            'walkin_registered_customer_id'=>'nullable|integer|min:1',
            'walkin_customer_name'=>'nullable|string|max:150','walkin_customer_phone'=>'nullable|string|max:30',
            'credit_nic'=>'nullable|string|max:20','credit_address'=>'nullable|string|max:500','credit_email'=>'nullable|email:rfc|max:254',
            'inventory_item_id'=>'nullable|array|max:20','inventory_item_id.*'=>'nullable|integer|min:1',
            'stock_unit_id'=>'nullable|array|max:20','expected_warranty_rule_id'=>'nullable|array|max:20',
            'requires_serial'=>'nullable|array|max:20','is_battery_module'=>'nullable|array|max:20',
            'manual_serial'=>'nullable|array|max:20','module_voltage'=>'nullable|array|max:20','module_position'=>'nullable|array|max:20',
            'item_origin'=>'nullable|array|max:20','item_origin.*'=>'nullable|in:service,manual_part,customer_supplied',
        ]);
        $qty=$r->input('quantity');$prices=$r->input('unit_price');$descs=$r->input('description');
        if (array_keys($qty)!==array_keys($descs)||array_keys($prices)!==array_keys($descs)) self::fail('description','Line item arrays do not match.');
        try {
            $subtotal=0;
            foreach ($descs as $i=>$desc) {
                if(trim($desc)==='') self::fail('description','An invoice item description cannot be empty.');
                $subtotal+=CcsInvoiceCorrectionMath::lineTotal(CcsInvoiceCorrectionMath::cents($qty[$i]),CcsInvoiceCorrectionMath::cents($prices[$i]));
            }
            $discount=CcsInvoiceCorrectionMath::cents($r->input('discount')??0);
            if ($subtotal>CcsInvoiceCorrectionMath::MAX_CENTS||$discount>$subtotal) self::fail('discount','Invalid invoice subtotal or discount.');
            $rate=(int)config('ccs_finance.pos_tax_rate_bps',0);
            if ($rate!==(int)$r->input('displayed_tax_rate_bps')) self::fail('discount','Tax configuration changed. Reload POS.');
            $total=$subtotal-$discount+CcsInvoiceCorrectionMath::tax($subtotal-$discount,$rate);
            $given=CcsInvoiceCorrectionMath::cents($r->input('initial_received'));
            if($total>CcsInvoiceCorrectionMath::MAX_CENTS||($total===0&&$given>0)||($r->input('initial_method')!=='cash'&&$given>$total)) self::fail('initial_received','Invalid invoice total or payment amount.');
        }catch(\InvalidArgumentException $e){self::fail('initial_received',$e->getMessage());}
        $credit=self::creditNeeded($given,$total,$r->boolean('is_credit_sale'));
        $rules=app(CcsHumanRules::class);
        $registered=$r->filled('walkin_registered_customer_id')?self::registeredCustomer((int)$r->input('walkin_registered_customer_id')):null;
        // The selected registered name comes from the server, never from a posted display label.
        $name=trim((string)($registered->name??$r->input('walkin_customer_name')));
        $phone=trim((string)($r->input('walkin_customer_phone')??$registered?->phone));
        $address=trim((string)($r->input('credit_address')??$registered?->address));
        $rawNic=($registered&&$credit&&$r->has('credit_nic'))?$r->input('credit_nic'):($r->input('credit_nic')??$registered?->nic);
        $rawEmail=($registered&&$credit&&$r->has('credit_email'))?$r->input('credit_email'):($r->input('credit_email')??$registered?->email);
        // Legacy profile contact fields need not block an otherwise paid sale.
        $nic=($registered&&!$credit)?trim((string)$rawNic):$rules->nic($rawNic);
        $email=CcsVerifiedEmail::normalize($rawEmail);
        if($phone!==''&&(!$registered||$credit)) $phone=$rules->phone($phone);
        if(!$registered)self::assertGuestIdentity($name,$phone,$nic===null?null:(string)$nic,$r->boolean('walkin_credit_confirmed'));
        if($credit){
            Validator::make(['walkin_customer_name'=>$name,'walkin_customer_phone'=>$phone,'credit_address'=>$address,'credit_email'=>$email?:null,'walkin_credit_confirmed'=>$r->input('walkin_credit_confirmed')],
                ['walkin_customer_name'=>'required|string|max:150','walkin_customer_phone'=>'required|string|max:30','credit_address'=>'nullable|string|max:500','credit_email'=>CcsFeaturesR87::emailRule(),'walkin_credit_confirmed'=>'required|accepted'])->validate();
        }
        // A credit customer's details are attached to this sale only, not to the shared placeholder account.
        $confirmed=$credit || ($r->boolean('walkin_credit_confirmed') && $name!=='' && preg_match('/^\+[1-9][0-9]{7,14}$/D',(string)$phone)===1);
        $r->merge(['walkin_customer_name'=>$name?:null,'walkin_customer_phone'=>$phone?:null,'credit_nic'=>$nic,'credit_address'=>$address?:null,'credit_email'=>$email?:null,'is_credit_sale'=>$credit?1:0,'walkin_credit_confirmed'=>$confirmed?1:0]);
        $snapshot=['ccs_walkin_credit_v1'=>true,'credit_confirmed'=>$confirmed,'walkin_customer_name'=>$name?:null,'walkin_customer_phone'=>$phone?:null,'walkin_customer_whatsapp'=>$phone?:null,'credit_nic'=>$nic?:null,'credit_address'=>$address?:null,'credit_email'=>$email?:null];
        if($registered){$snapshot['registered_customer_id']=(int)$registered->id;$snapshot['registered_customer_code']=$registered->customer_code;}
        return $snapshot;
    }
    public function save(Request $r)
    {
        $rules=app(CcsHumanRules::class);$admin=app(CcsAdministration::class);
        abort_unless($admin->loginAllowed($r->user())&&$admin->can($r->user(),'ccs.pos.save','POST'),403);
        $snapshot=$this->validateSale($r);
        $token=$r->input('initial_request_token');$hash=$this->hash($r);
        $existing=DB::table('invoices')->where('rules_request_token',$token)->first();
        if($existing){if(!hash_equals((string)$existing->rules_payload_hash,$hash))self::fail('rules','Walk-in request token was already used with different details. Reload POS.');return redirect()->route('ccs.invoices.show',$existing->id);}
        $approval=null;
        if((float)$r->input('discount',0)>0)$approval=$rules->approve($r,'walk_in_discount',['description'=>$r->input('description'),'quantity'=>$r->input('quantity'),'unit_price'=>$r->input('unit_price'),'parts'=>$r->input('inventory_item_id',[]),'discount'=>number_format((float)$r->input('discount'),2,'.','')]);
        return DB::transaction(function()use($r,$rules,$admin,$approval,$token,$hash,$snapshot){
            $rules->lock();
            $prior=DB::table('invoices')->where('rules_request_token',$token)->first();
            if($prior){if(!hash_equals((string)$prior->rules_payload_hash,$hash))self::fail('rules','Request token was reused with different details.');return redirect()->route('ccs.invoices.show',$prior->id);}
            if(!empty($snapshot['registered_customer_id'])){
                $registered=self::registeredCustomer((int)$snapshot['registered_customer_id'],true);
                if($registered->customer_code!==$snapshot['registered_customer_code']||trim($registered->name)!==$snapshot['walkin_customer_name'])self::fail('walkin_registered_customer_id','Customer details changed. Select the customer again.');
            }
            // Reject ineligible stock under lock before any synthetic record is made.
            foreach($r->input('description') as $i=>$desc){
                $partId=$r->input('inventory_item_id',[])[$i]??null;
                if(!empty($r->input('is_battery_module',[])[$i])||($r->input('module_voltage',[])[$i]??null)!==null||($r->input('module_position',[])[$i]??null)!==null)self::fail('stock','Battery module installation/readings require Registered / Job.');
                if(!$partId&&($r->input('item_origin',[])[$i]??null)!=='manual_part')self::fail('stock','Walk-in accepts part lines only.');
                if($partId){$part=DB::table('inventory_items')->where('id',$partId)->lockForUpdate()->first();if(!$part||!$part->active||$part->is_battery_module)self::fail('stock','Part is unavailable or requires a vehicle-linked battery module record.');}
            }
            $customer=DB::table('customers')->where('customer_code','CCS-WALKIN')->lockForUpdate()->first();
            if(!$customer){$cid=DB::table('customers')->insertGetId(['customer_code'=>'CCS-WALKIN','name'=>'Walk-in counter sales (system)','is_system_walkin'=>true,'created_at'=>now(),'updated_at'=>now()]);}
            else{if(!$customer->is_system_walkin||$customer->deleted_at)self::fail('rules','Reserved walk-in customer is not available.');$cid=$customer->id;}
            $vehicle=DB::table('vehicles')->where('vehicle_code','CCS-WALKIN')->lockForUpdate()->first();
            if(!$vehicle){$vid=DB::table('vehicles')->insertGetId(['customer_id'=>$cid,'vehicle_code'=>'CCS-WALKIN','registration_number'=>'WALK-IN','make'=>'Counter sale','model'=>'No vehicle required','is_system_walkin'=>true,'plate_kind'=>'system','created_at'=>now(),'updated_at'=>now()]);}
            else{if(!$vehicle->is_system_walkin||$vehicle->deleted_at||(int)$vehicle->customer_id!==(int)$cid)self::fail('rules','Reserved walk-in vehicle is not available.');$vid=$vehicle->id;}
            $job=DB::table('repair_jobs')->insertGetId(['vehicle_id'=>$vid,'job_number'=>'PENDING-'.Str::uuid(),'status'=>'completed','complaint'=>'Walk-in counter sale','diagnosis'=>'No vehicle service','approved_work'=>json_encode($snapshot,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),'job_category'=>'parts_other','service_type'=>'Walk-in sale','is_system_walkin'=>true,'received_at'=>now(),'completed_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
            DB::table('repair_jobs')->where('id',$job)->update(['job_number'=>sprintf('CCS-WALK-%06d',$job)]);
            // Counter credit identity was validated and saved on the job snapshot. Never write it to the shared customer.
            $r->merge(['repair_job_id'=>$job,'pos_complete_full_payment'=>0,'credit_nic'=>null,'credit_address'=>null,'credit_email'=>null]);
            $r->attributes->set(self::CONTEXT,(int)$job);
            $r->attributes->set('rules_walkin_hash',$hash);
            $r->attributes->set('rules_discount_authorized_by',$approval?DB::table('ccs_rule_approvals')->where('id',$approval)->value('decided_by'):($rules->owner($r->user())?$r->user()->id:null));
            try{$response=app(CcsAdminController::class)->createInvoice($r);}finally{$r->attributes->remove(self::CONTEXT);}
            $invoice=DB::table('invoices')->where('repair_job_id',$job)->where('rules_request_token',$token)->first();
            if(!$invoice)self::fail('rules','Walk-in invoice could not be created.');
            $rules->consume($approval,$r->user()->id);
            $admin->audit($r->user()->id,'walk_in_sale_draft_saved','invoice',$invoice->id,['credit_details_confirmed'=>$snapshot['credit_confirmed']]);
            return $response;
        },3);
    }
}
