<?php
namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\CcsAdminController;

final class CcsRegisteredPos
{
    // Retain the historic marker for existing invoices. No new counter-sale anchors are created.
    public const SERVICE = 'Registered POS sale';

    public static function direct(Request $r): bool
    {
        return $r->filled('pos_customer_id') || $r->filled('pos_vehicle_id');
    }

    public function selection(Request $r): object
    {
        throw ValidationException::withMessages(['repair_job_id'=>'Choose the actual registered customer, vehicle and Ready/Completed Job Card. Direct sales are disabled.']);
    }

    public function save(Request $r, CcsAdminController $controller)
    {
        return $this->selection($r);
    }

    public function unbilledQuery()
    {
        return DB::table('repair_jobs as j')
            ->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
            ->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')
            ->where('j.is_system_walkin',false)->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)
            ->whereNotIn('j.status',['closed','delivered'])
            ->where(fn($q)=>$q->whereNull('j.service_type')->orWhere('j.service_type','!=',self::SERVICE))
            ->whereNotExists(fn($q)=>$q->selectRaw('1')->from('invoices as i')->whereColumn('i.repair_job_id','j.id')->where('i.status','!=','void'));
    }

    public function jobs(string $term='', int $limit=50, ?int $jobId=null)
    {
        $q=$this->unbilledQuery();
        if($jobId!==null)$q->where('j.id',$jobId);
        $term=trim($term);
        if($term!==''){
            // Search the exact job/vehicle rows. Never filter a whole customer based on a different vehicle's invoice.
            $like='%'.strtr($term,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $q->where(function($x)use($term,$like){
                $x->whereRaw("c.name LIKE ? ESCAPE '!'",[$like]);
                foreach(['c.customer_code','c.nic','c.phone','v.registration_number','v.make','v.model','j.job_number'] as $field)$x->orWhereRaw("$field LIKE ? ESCAPE '!'",[$like]);
                $x->orWhereRaw("(COALESCE(v.make,'') || ' ' || COALESCE(v.model,'')) LIKE ? ESCAPE '!'",[$like]);
                $plate=strtoupper(preg_replace('/[\s-]+/','',$term));
                if($plate!==''&&preg_match('/^[A-Z0-9]+$/D',$plate))$x->orWhereRaw("UPPER(REPLACE(REPLACE(v.registration_number,' ',''),'-','')) LIKE ?",['%'.$plate.'%']);
                if(preg_match('/^[0-9]+$/D',$term))$x->orWhere('c.id',(int)$term)->orWhere('j.id',(int)$term);
                if(preg_match('/^\+?[0-9 ()-]+$/D',$term)){
                    $digits=preg_replace('/\D/','',$term);$forms=[$digits];
                    if(str_starts_with($digits,'0094'))$digits=substr($digits,2);
                    $forms[]=$digits;
                    if(str_starts_with($digits,'0'))$forms[]='94'.substr($digits,1);
                    if(str_starts_with($digits,'94'))$forms[]='0'.substr($digits,2);
                    $phone="REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(c.phone,' ',''),'-',''),'(',''),')',''),'+','')";
                    foreach(array_unique($forms) as $number)if($number!=='')$x->orWhereRaw("$phone LIKE ?",['%'.$number.'%']);
                }
            });
        }
        return $q->orderByRaw("CASE WHEN j.status IN ('ready','completed') THEN 0 ELSE 1 END")
            ->orderBy('c.name')->orderBy('v.registration_number')->orderByDesc('j.id')->limit(max(1,min(100,$limit)))
            ->get(['j.id','j.job_number','j.status','j.service_type','j.created_at','v.id as vehicle_id','v.registration_number','v.make','v.model','c.id as customer_id','c.customer_code','c.name as customer_name','c.phone','c.nic','c.email','c.address']);
    }
}
