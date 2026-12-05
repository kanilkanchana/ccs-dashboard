<?php
namespace App\Services;
use Illuminate\Support\Facades\{DB,Schema};
use Illuminate\Validation\ValidationException;

/** Customer-scoped dependency traversal. Shared inventory, active finance and unknown links fail closed. */
final class CcsCustomerDeleteR87 {
    private const OWNED=['customers','vehicles','repair_jobs','battery_service_records','battery_module_readings','invoices','invoice_items','payments','ccs_invoice_cancellations','ccs_payment_reversals','warranties','warranty_claims','warranty_service_visits','customer_portal_accounts','ccs_customer_email_otps','ccs_r57_access_challenges','ccs_website_requests','ccs_booking_whatsapp_outbox','ccs_care_outbox','ccs_care_challenges','ccs_care_manual_requests','ccs_care_auto_serial_keys','ccs_r57_message_events','ccs_system_settings'];
    private const LINKS=['customer_id'=>'customers','vehicle_id'=>'vehicles','repair_job_id'=>'repair_jobs','invoice_id'=>'invoices','invoice_item_id'=>'invoice_items','payment_id'=>'payments','warranty_id'=>'warranties','warranty_claim_id'=>'warranty_claims','battery_service_record_id'=>'battery_service_records','account_id'=>'customer_portal_accounts','request_id'=>'ccs_website_requests','outbox_id'=>'ccs_care_outbox'];
    private function fail(string $message): never {throw ValidationException::withMessages(['data'=>$message]);}
    private function identifiers(): array {
        $out=[];foreach(Schema::getTables() as $t){$n=$t['name'];if(!str_starts_with($n,'sqlite_')&&preg_match('/\A[A-Za-z_][A-Za-z0-9_]*\z/D',$n))$out[$n]=Schema::getColumnListing($n);}
        return $out;
    }
    private function verified(): void {
        if(DB::connection()->getDriverName()!=='sqlite'||!(int)DB::selectOne('PRAGMA foreign_keys')->foreign_keys)$this->fail('SQLite with foreign keys enabled is required.');
        if(DB::selectOne("SELECT name FROM sqlite_master WHERE type='trigger' LIMIT 1")||DB::selectOne("SELECT name FROM sqlite_temp_master WHERE type='trigger' LIMIT 1"))$this->fail('Database triggers require a manual dependency review.');
        if(DB::selectOne('PRAGMA foreign_key_check'))$this->fail('Existing database relationship errors must be repaired first.');
    }
    /** Use concrete row IDs, not a broad category delete. */
    public function plan(int $customerId): array {
        $this->verified();$columns=$this->identifiers();
        $customer=DB::table('customers')->where('id',$customerId)->first();abort_unless($customer,404);
        if(!empty($customer->is_system_walkin))$this->fail('The system walk-in account is protected.');
        $rows=[];$protected=[];$blockers=[];$edges=[];$total=0;$archiveBlockers=[];
        $collect=function(string $table,$query)use(&$rows,&$protected,&$total,&$blockers,$columns): bool {
            if(!in_array($table,self::OWNED,true)){
                $n=(clone $query)->count();if($n){
                    $blockers[$table]="$table: linked records are protected and will be retained.";
                    // Never follow shared inventory outward. Record safe row identities for inspection only.
                    $safe=array_values(array_filter($columns[$table],fn($c)=>!\App\Http\Controllers\CcsDatabaseViewerController::sensitive($c)));
                    foreach($safe?(clone $query)->select($safe)->limit(100)->get():[] as $row){$data=(array)$row;$protected[$table][hash('sha256',serialize($data))]=$data;}
                }return false;
            }
            if(in_array('rowid',$columns[$table],true)||in_array('__r87_rowid',$columns[$table],true))$this->fail('Unsupported row identity in '.$table.'.');
            $new=false;foreach($query->selectRaw('rowid AS __r87_rowid, *')->limit(5001)->get() as $row){
                $data=(array)$row;$rid=(string)$data['__r87_rowid'];if(isset($rows[$table][$rid]))continue;
                if(++$total>5000)$this->fail('This customer exceeds the 5,000-row safe preview limit. Use a reviewed maintenance procedure.');
                if(!empty($data['is_system_walkin']))$blockers[$table.'-walkin']='System walk-in rows cannot be removed.';
                $rows[$table][$rid]=$data;$new=true;
            }return $new;
        };
        $collect('customers',DB::table('customers')->where('id',$customerId));
        foreach($columns as $child=>$fields){
            if(in_array($child,['sqlite_sequence','ccs_system_settings'],true))continue;
            foreach(Schema::getForeignKeys($child) as $fk){
                $parent=$fk['foreign_table'];if(!in_array($parent,self::OWNED,true)||$parent==='ccs_system_settings')continue;
                $pc=$fk['foreign_columns'];if(in_array(null,$pc,true))$pc=collect(Schema::getIndexes($parent))->firstWhere('primary',true)['columns']??[];
                if(count($pc)!==count($fk['columns'])||count($pc)!==1){$blockers['fk-'.$child.'-'.$parent]='Composite or unresolved foreign key: '.$child.' -> '.$parent.'. Review manually.';continue;}
                $edges[$child.'|'.$fk['columns'][0].'|'.$parent]=[$child,$fk['columns'][0],$parent,$pc[0]];
            }
            foreach(self::LINKS as $col=>$parent){if($child!==$parent&&isset($columns[$parent])&&in_array('id',$columns[$parent],true)&&in_array($col,$fields,true)&&!isset($edges[$child.'|'.$col.'|'.$parent]))$edges[$child.'|'.$col.'|'.$parent]=[$child,$col,$parent,'id'];}
        }
        // Iterate the actual dependency closure. Avoid inferring ownership from phone or name.
        do {
            $changed=false;
            foreach($edges as [$child,$column,$parent,$pk]){
                if(empty($rows[$parent]))continue;
                $ids=array_values(array_unique(array_filter(array_column($rows[$parent],$pk),fn($v)=>$v!==null)));
                foreach(array_chunk($ids,400) as $chunk)$changed=$collect($child,DB::table($child)->whereIn($column,$chunk))||$changed;
            }
            if(isset($columns['ccs_r57_message_events'])){
                $changed=$collect('ccs_r57_message_events',DB::table('ccs_r57_message_events')->whereIn('kind',['ccs_account_request','ccs_account_activated','ccs_password_changed'])->where('subject_id',$customerId))||$changed;
                foreach(array_chunk(array_column($rows['ccs_website_requests']??[],'id'),400) as $chunk)$changed=$collect('ccs_r57_message_events',DB::table('ccs_r57_message_events')->whereIn('kind',['ccs_website_request_received','ccs_website_reviewed','ccs_website_cancelled','ccs_booking_confirmed'])->whereIn('subject_id',$chunk))||$changed;
            }
        }while($changed);
        // Only explicitly scoped keys. Preserve the historical notification attempt ledger and audit logs.
        if(isset($columns['ccs_system_settings'])){
            $keys=['ccs_auto_v1:wa_consent:'.$customerId];foreach($rows['vehicles']??[] as $v)$keys[]='ccs_r78:vehicle-share:'.$v['id'];
            foreach(array_chunk($keys,400) as $chunk)$collect('ccs_system_settings',DB::table('ccs_system_settings')->whereIn('key',$chunk));
        }
        foreach($rows['invoices']??[] as $invoice){
            if(!in_array($invoice['status'],['paid','void'],true))$archiveBlockers['finance']='Unsettled invoice or draft exists. Finalize, settle or cancel it through the normal billing workflow before archiving this customer.';
        }
        // CCS_COUNTER_REGISTERED_R2_ARCHIVE: outstanding counter invoices also prevent customer archiving.
        $linkedCounterInvoices=CcsWalkInSale::registeredCounterQuery($customerId)->orderBy('i.id')->get(['i.id','i.status','i.total_lkr','i.updated_at'])->all();
        foreach($linkedCounterInvoices as $counterInvoice)if(!in_array($counterInvoice->status,['paid','void'],true))$archiveBlockers['counter-finance']='Unsettled registered counter-sale invoice or draft exists. Settle or cancel it before archiving.';
        if(!empty($customer->deleted_at))$archiveBlockers['archived']='This customer is already archived.';
        foreach($rows['invoice_items']??[] as $line)if(!empty($line['stock_managed'])||!empty($line['stock_unit_id']))$blockers['stock']='Stock-managed invoice items will be retained unchanged.';
        // A multi-owner or inconsistent record may not be deleted from this customer alone.
        foreach($edges as [$child,$column,$parent,$pk])if(isset($rows[$child])&&in_array($parent,['customers','vehicles','repair_jobs','invoices','warranties'],true)){
            $allowed=array_map('strval',array_column($rows[$parent]??[],$pk));
            foreach($rows[$child] as $r){$value=$r[$column]??null;if($value!==null&&!in_array((string)$value,$allowed,true))$blockers['ownership-'.$child]='A linked '.$child.' record also references data outside this customer. Review ownership first.';}
        }
        ksort($rows);$counts=[];$examples=[];$digest=hash_init('sha256');$ids=[];
        foreach($rows as $table=>$records){ksort($records,SORT_STRING);$counts[$table]=count($records);$ids[$table]=array_keys($records);hash_update($digest,serialize([$table,$records]));
            $fields=match($table){'customers'=>['customer_code','name'],'vehicles'=>['registration_number','make','model'],'repair_jobs'=>['job_number','status'],'invoices'=>['invoice_number','status'],'warranties'=>['id','expires_on'],default=>[]};
            if($fields)foreach(array_slice($records,0,20) as $r)$examples[$table][]=implode(' | ',array_map(fn($k)=>(string)($r[$k]??''),$fields));
        }
        $order=[];$pending=array_keys($counts);
        while($pending){$ready=array_values(array_filter($pending,fn($parent)=>!array_filter($edges,fn($e)=>$e[2]===$parent&&$e[0]!==$parent&&in_array($e[0],$pending,true))));
            if(!$ready){$blockers['cycle']='Linked tables contain a dependency cycle. Manual schema review is required.';break;}
            foreach($ready as $table)$order[]=$table;$pending=array_values(array_diff($pending,$ready));
        }
        hash_update($digest,serialize($linkedCounterInvoices));
        // Include dependency schema in the fingerprint and refuse stale previews.
        hash_update($digest,serialize(DB::select("SELECT type,name,tbl_name,sql FROM sqlite_master ORDER BY type,name")));
        ksort($blockers);
        // Construct links from non-sensitive actual identifiers. No raw credentials or payloads in URLs.
        $targets=[];$protectedCounts=[];$all=$rows;
        foreach($protected as $table=>$records){$protectedCounts[$table]=count($records);$all[$table]=$records;hash_update($digest,serialize([$table,$records]));}
        foreach($all as $table=>$records){
            $seen=[];
            foreach($records as $record){
                $field=null;
                foreach(['id','customer_id','vehicle_id','repair_job_id','invoice_id','invoice_item_id','payment_id','warranty_id','warranty_claim_id','battery_service_record_id','account_id','request_id','subject_id','outbox_id'] as $candidate){
                    if(isset($record[$candidate])&&preg_match('/\A[0-9]{1,18}\z/D',(string)$record[$candidate])){$field=$candidate;break;}
                }
                if($table==='ccs_system_settings'&&isset($record['key'])&&preg_match('/\Accs_(?:auto_v1:wa_consent|r78:vehicle-share):[0-9]+\z/D',(string)$record['key']))$field='key';
                if(!$field)continue;
                $value=(string)$record[$field];$focus=$field;
                foreach(['customer_id','vehicle_id','repair_job_id','invoice_id','warranty_id'] as $candidate)if(isset($record[$candidate])&&in_array($candidate,$columns[$table],true)){$focus=$candidate;break;}
                if(isset($seen[$field.':'.$value]))continue;$seen[$field.':'.$value]=true;
                $targets[$table][]=['column'=>$field,'value'=>$value,'focus'=>$focus,'label'=>$field.' = '.$value];
            }
        }
        // Only the customer row is modified. Retain all financial, stock, vehicle, service and audit history.
        return ['customer_id'=>$customerId,'label'=>$customer->customer_code.' | '.$customer->name,'counts'=>$counts,'examples'=>$examples,'blockers'=>array_values($blockers),'archive_blockers'=>array_values($archiveBlockers),'protected_counts'=>$protectedCounts,'targets'=>$targets,'archived'=>!empty($customer->deleted_at),'digest'=>hash_final($digest),'ids'=>$ids,'order'=>$order];
    }
    public function delete(array $plan): void {
        if(!empty($plan['archive_blockers']))$this->fail('Resolve archive blockers before continuing.');
        app(CcsHumanRules::class)->lock();
        if(CcsWalkInSale::registeredCounterQuery((int)$plan['customer_id'])->whereNotIn('i.status',['paid','void'])->exists())$this->fail('Settle registered counter-sale invoices before archiving.');
        $this->verified();
        if(!Schema::hasColumn('customers','deleted_at'))$this->fail('Customer archive field is unavailable.');
        $before=(int)DB::selectOne('SELECT total_changes() AS n')->n;
        $n=DB::table('customers')->where('id',(int)$plan['customer_id'])->whereNull('deleted_at')->where('is_system_walkin',false)->update(['deleted_at'=>now(),'updated_at'=>now()]);
        $after=(int)DB::selectOne('SELECT total_changes() AS n')->n;
        if($n!==1||$after-$before!==1)$this->fail('Unexpected customer archive changes. Transaction rolled back.');
        if(DB::selectOne('PRAGMA foreign_key_check'))$this->fail('Relationship validation failed. Transaction rolled back.');
    }
}
