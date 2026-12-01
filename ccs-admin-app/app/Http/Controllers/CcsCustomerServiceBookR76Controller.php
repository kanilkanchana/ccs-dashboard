<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use App\Services\CcsSerialLookupService;
use App\Services\CcsRegisteredPos;

/** Read-only customer service book. Identity is supplied exclusively by CustomerPortalAccess. */
final class CcsCustomerServiceBookR76Controller extends Controller
{
    private int $customerId;
    private int $vehicleId = 0;
    private ?int $loginVehicleId = null;
    private array $filters = [];
    private ?array $approved = null;

    private function vehicles()
    {
        return DB::table('vehicles as v')->join('customers as c','c.id','=','v.customer_id')
            ->where('v.customer_id',$this->customerId)->whereNull('v.deleted_at')->whereNull('c.deleted_at')
            ->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)
            ->when($this->loginVehicleId,fn($q)=>$q->where('v.id',$this->loginVehicleId));
    }

    private function jobs()
    {
        return $this->vehicles()->join('repair_jobs as j','j.vehicle_id','=','v.id')
            ->whereNull('j.deleted_at')->where('j.is_system_walkin',false)
            ->when($this->vehicleId,fn($q)=>$q->where('v.id',$this->vehicleId));
    }

    private function posScope($q,bool $pos)
    {
        if($pos)return $q->where(fn($x)=>$x->where('j.job_number','like','CCS-POS-%')->orWhere('j.service_type',CcsRegisteredPos::SERVICE));
        return $q->where('j.job_number','not like','CCS-POS-%')
            ->where(fn($x)=>$x->whereNull('j.service_type')->orWhere('j.service_type','!=',CcsRegisteredPos::SERVICE));
    }

    private function services()
    {
        return $this->posScope($this->jobs(),false)->join('battery_service_records as s',function($join){
            $join->on('s.repair_job_id','=','j.id')->on('s.vehicle_id','=','v.id');
        });
    }

    private function parts(?bool $pos=null)
    {
        $q=$this->jobs()->join('invoices as inv','inv.repair_job_id','=','j.id')
            ->join('invoice_items as item','item.invoice_id','=','inv.id')
            ->leftJoin('inventory_items as i','i.id','=','item.inventory_item_id')
            ->whereIn('inv.status',['issued','partially_paid','paid'])
            ->where(fn($x)=>$x->where('item.stock_managed',true)->orWhereIn('item.item_origin',['manual_part','customer_supplied']));
        return $pos===null?$q:$this->posScope($q,$pos);
    }

    private function approved(): array
    {
        if($this->approved!==null)return $this->approved;
        $vehicles=$this->vehicles()->when($this->vehicleId,fn($q)=>$q->where('v.id',$this->vehicleId))
            ->get(['v.id','v.registration_number','v.make','v.model'])->keyBy('id');
        $out=[];
        foreach($vehicles as $v){
            foreach(app(CcsSerialLookupService::class)->warranties($this->customerId,(int)$v->id) as $w){
                // Existing service owns approval/visibility/status rules. Do not derive new eligibility.
                $state=(string)($w['card_status']['state']??'unknown');
                $id=(int)($w['id']??0);
                if($id<1 || (int)($w['vehicle_id']??0)!==(int)$v->id)continue;
                $out[$id]=[
                    'id'=>$id,'vehicle_id'=>(int)$v->id,'plate'=>(string)$v->registration_number,
                    'vehicle_model'=>trim($v->make.' '.$v->model),'item'=>(string)($w['covered_description']??$w['name']??'Warranty'),
                    'name'=>(string)($w['name']??'Warranty'),'model'=>null,'serial'=>$w['covered_serial']??null,
                    'job_number'=>$w['job_number']??null,'invoice_item_id'=>$w['invoice_item_id']??null,
                    'starts_on'=>$w['starts_on']??null,'expires_on'=>$w['expires_on']??null,
                    'card_number'=>$w['card_status']['card_number']??null,'state'=>$state,
                    'remaining_days'=>$w['card_status']['remaining_days']??null,'remaining_km'=>$w['card_status']['remaining_km']??null,
                    'view_url'=>route('customer.warranty-page',array_filter(['vehicle_id'=>$v->id,'serial'=>$w['covered_serial']??null],fn($x)=>$x!==null && $x!=='')),
                ];
            }
        }
        return $this->approved=array_values($out);
    }

    private function itemWarrantyMap(): array
    {
        $out=[];
        foreach($this->approved() as $w){
            $id=(int)($w['invoice_item_id']??0);
            if($id>0)$out[$id][]=$w['state'];
        }
        return $out;
    }

    private function like(string $text): string {return '%'.strtr($text,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';}
    private function common($q,$date,bool $includeInvoice=false): void
    {
        $f=$this->filters;
        if(($f['job']??'')!==''){$like=$this->like($f['job']);$q->where(function($x)use($like,$includeInvoice){$x->whereRaw("j.job_number LIKE ? ESCAPE '!'",[$like]);if($includeInvoice)$x->orWhereRaw("inv.invoice_number LIKE ? ESCAPE '!'",[$like]);});}
        if(($f['vehicle_model']??'')!=='')$q->where(fn($x)=>$x->whereRaw("v.model LIKE ? ESCAPE '!'",[$this->like($f['vehicle_model'])])->orWhereRaw("v.make LIKE ? ESCAPE '!'",[$this->like($f['vehicle_model'])]));
        if(!empty($f['from']))$q->whereDate($date,'>=',$f['from']);
        if(!empty($f['to']))$q->whereDate($date,'<=',$f['to']);
    }

    private function page($q,array $columns,array $extra=[]): array
    {
        $per=(int)($this->filters['per_page']??10);$total=(clone $q)->count();
        $last=max(1,(int)ceil($total/$per));$page=min($last,(int)($this->filters['page']??1));
        return $extra+['data'=>$q->forPage($page,$per)->get($columns),'meta'=>['total'=>$total,'page'=>$page,'per_page'=>$per,'last_page'=>$last]];
    }

    private function overview(): array
    {
        $v=$this->vehicles()->orderBy('v.registration_number')->get(['v.id','v.registration_number','v.make','v.model','v.manufacture_year']);
        $customer=DB::table('customers')->where('id',$this->customerId)->whereNull('deleted_at')->first(['name','customer_code']);
        abort_unless($customer,404);
        if(\App\Services\CcsCustomerLoginScopeR77::guest(request()))$customer=(object)['name'=>'Shared vehicle access','customer_code'=>''];
        $w=$this->approved();
        $active=count(array_filter($w,fn($x)=>$x['state']==='time_remaining'));
        $expired=count(array_filter($w,fn($x)=>$x['state']==='time_elapsed'));
        // Each invoice item ID is one part line, never multiplied by warranties or module observations.
        $parts=$this->parts();$partCount=(clone $parts)->count('item.id');
        $categories=[];
        if(Schema::hasColumn('inventory_items','category')){
            $categories=(clone $parts)->selectRaw("COALESCE(NULLIF(i.category,''),'Uncategorized') as label, COUNT(item.id) as total")
                ->groupByRaw("COALESCE(NULLIF(i.category,''),'Uncategorized')")->orderByDesc('total')->get()->map(fn($r)=>['label'=>$r->label,'total'=>(int)$r->total])->all();
        }elseif($partCount)$categories=[['label'=>'Uncategorized','total'=>$partCount]];
        $first=new \DateTimeImmutable('first day of this month',new \DateTimeZone(config('app.timezone')?:'Asia/Colombo'));
        $start=$first->modify('-5 months');$end=$first->modify('+1 month');
        $buckets=$this->services()->where('s.service_date','>=',$start->format('Y-m-d'))->where('s.service_date','<',$end->format('Y-m-d'))
            ->selectRaw('SUBSTR(s.service_date,1,7) as bucket, COUNT(s.id) as total')->groupByRaw('SUBSTR(s.service_date,1,7)')->get()->pluck('total','bucket');
        $months=[];for($i=0;$i<6;$i++){$m=$start->modify('+'.$i.' months');$months[]=['label'=>$m->format('M Y'),'total'=>(int)($buckets[$m->format('Y-m')]??0)];}
        return ['customer'=>$customer,'vehicles'=>$v,'selected_vehicle_id'=>$this->vehicleId,'login_scope'=>$this->loginVehicleId===null?'phone':'plate',
            'counts'=>['vehicles'=>$v->count(),'services'=>$this->services()->count('s.id'),'jobs'=>$this->posScope($this->jobs(),false)->count('j.id'),
                'parts'=>$partCount,'installed'=>$this->parts(false)->count('item.id'),'pos'=>$this->parts(true)->count('item.id'),
                'active'=>$active,'expired'=>$expired,'other_warranties'=>count($w)-$active-$expired],
            'charts'=>['months'=>$months,'categories'=>$categories]];
    }

    private function serviceRows(): array
    {
        $q=$this->services();$this->common($q,'s.service_date');
        if(($this->filters['serial']??'')!==''){$serial=mb_strtolower($this->filters['serial']);$q->whereExists(fn($x)=>$x->selectRaw('1')->from('battery_module_readings as m')->whereColumn('m.battery_service_record_id','s.id')->whereRaw('LOWER(m.serial_number) = ?',[$serial]));}
        return $this->page($q->orderBy('s.service_date',($this->filters['sort']??'')==='date_asc'?'asc':'desc')->orderByDesc('s.id'),['s.id','s.service_date','s.mileage_km','s.module_count','j.id as job_id','j.job_number','j.service_type','v.registration_number as plate','v.make','v.model']);
    }

    private function jobRows(): array
    {
        $q=$this->posScope($this->jobs(),false);$this->common($q,DB::raw('COALESCE(j.received_at,j.created_at)'));
        if(($this->filters['serial']??'')!==''){
            $serial=mb_strtolower($this->filters['serial']);
            $q->where(function($x)use($serial){
                $x->whereExists(fn($m)=>$m->selectRaw('1')->from('battery_service_records as sr')->join('battery_module_readings as bm','bm.battery_service_record_id','=','sr.id')->whereColumn('sr.repair_job_id','j.id')->whereColumn('sr.vehicle_id','v.id')->whereRaw('LOWER(bm.serial_number) = ?',[$serial]));
                $x->orWhereExists(fn($p)=>$p->selectRaw('1')->from('invoices as ii')->join('invoice_items as it','it.invoice_id','=','ii.id')->whereColumn('ii.repair_job_id','j.id')->whereIn('ii.status',['issued','partially_paid','paid'])->where(fn($f)=>$f->where('it.stock_managed',true)->orWhereIn('it.item_origin',['manual_part','customer_supplied']))->whereRaw('LOWER(it.serial_number) = ?',[$serial]));
            });
        }
        $res=$this->page($q->orderByRaw('COALESCE(j.received_at,j.created_at) '.(($this->filters['sort']??'')==='date_asc'?'ASC':'DESC'))->orderByDesc('j.id'),['j.id','j.job_number','j.service_type','j.received_at','j.created_at','j.mileage_at_service_km','v.registration_number as plate','v.make','v.model']);
        $res['data']=$res['data']->map(function($j){$a=(array)$j;$a['view_url']=route('customer.jobs.document',$j->id);$a['download_url']=route('customer.jobs.document',['id'=>$j->id,'download'=>1]);return $a;});return $res;
    }

    private function partRows(bool $pos): array
    {
        $q=$this->parts($pos);$this->common($q,'inv.issued_at',true);$f=$this->filters;
        if(($f['serial']??'')!=='')$q->whereRaw('LOWER(item.serial_number) = ?',[mb_strtolower($f['serial'])]);
        if(($f['item']??'')!=='')$q->whereRaw("item.description LIKE ? ESCAPE '!'",[$this->like($f['item'])]);
        $map=$this->itemWarrantyMap();$state=$f['warranty_state']??'';
        if($state==='unlinked'){$ids=array_keys($map);if($ids)$q->whereIntegerNotInRaw('item.id',$ids);}
        elseif($state!==''){$ids=[];foreach($map as $id=>$states)if($state==='other'?count(array_diff($states,['time_remaining','time_elapsed']))>0:in_array($state,$states,true))$ids[]=$id;$q->whereIntegerInRaw('item.id',$ids);}
        // Use the actual description snapshot. A separate part model is not present in the verified schema.
        $cols=['item.id','item.description as item','item.serial_number as serial','item.quantity','item.item_origin','j.job_number','inv.invoice_number','inv.issued_at as recorded_at','v.id as vehicle_id','v.registration_number as plate','v.make','v.model as vehicle_model'];
        if(Schema::hasColumn('inventory_items','category'))$cols[]='i.category';
        $sort=$f['sort']??'date_desc';if($sort==='item_asc')$q->orderBy('item.description');else $q->orderBy('inv.issued_at',$sort==='date_asc'?'asc':'desc');
        $res=$this->page($q->orderByDesc('item.id'),$cols);
        $res['data']=$res['data']->map(function($r)use($map){$a=(array)$r;$a['model']=null;$a['warranty_states']=array_values(array_unique($map[$r->id]??[]));return $a;});return $res;
    }

    private function warrantyRows(): array
    {
        $f=$this->filters;$rows=array_filter($this->approved(),function($w)use($f){
            if(($f['serial']??'')!==''&&mb_strtolower((string)$w['serial'])!==mb_strtolower($f['serial']))return false;
            if(($f['job']??'')!==''&&mb_stripos((string)$w['job_number'],$f['job'])===false)return false;
            if(($f['item']??'')!==''&&mb_stripos($w['item'].' '.$w['name'],$f['item'])===false)return false;
            if(($f['vehicle_model']??'')!==''&&mb_stripos($w['vehicle_model'],$f['vehicle_model'])===false)return false;
            if(!empty($f['from'])&&(!$w['starts_on']||substr($w['starts_on'],0,10)<$f['from']))return false;
            if(!empty($f['to'])&&(!$w['starts_on']||substr($w['starts_on'],0,10)>$f['to']))return false;
            $state=$f['warranty_state']??'';
            if($state==='other')return !in_array($w['state'],['time_remaining','time_elapsed'],true);
            return $state===''||$state===$w['state'];
        });
        $sort=$f['sort']??'date_desc';usort($rows,fn($a,$b)=>($sort==='item_asc'?strcasecmp($a['item'],$b['item']):($sort==='date_asc'?strcmp((string)$a['starts_on'],(string)$b['starts_on']):strcmp((string)$b['starts_on'],(string)$a['starts_on'])))?:($b['id']<=>$a['id']));
        $total=count($rows);$per=(int)($f['per_page']??10);$last=max(1,(int)ceil($total/$per));$page=min($last,(int)($f['page']??1));
        return ['data'=>array_slice($rows,($page-1)*$per,$per),'meta'=>['total'=>$total,'page'=>$page,'per_page'=>$per,'last_page'=>$last]];
    }

    private function modules(int $id): array
    {
        $record=$this->services()->where('s.id',$id)->first(['s.id','s.service_date','s.mileage_km','s.module_count','j.id as job_id','j.job_number','j.service_type','v.id as vehicle_id','v.registration_number as plate','v.make','v.model']);
        abort_unless($record,404);
        $modules=DB::table('battery_module_readings')->where('battery_service_record_id',$record->id)->orderBy('position')->get(['position','serial_number','voltage']);
        $serialStates=[];foreach($this->approved() as $w){if($w['vehicle_id']===(int)$record->vehicle_id&&$w['job_number']===$record->job_number&&$w['serial']!==null)$serialStates[mb_strtolower((string)$w['serial'])][]=$w['state'];}
        $data=$modules->map(fn($m)=>(array)$m+['warranty_states'=>array_values(array_unique($serialStates[mb_strtolower((string)$m->serial_number)]??[]))]);
        return ['record'=>$record,'data'=>$data,'view_url'=>route('customer.jobs.document',['id'=>$record->job_id,'record'=>$record->id]),'download_url'=>route('customer.jobs.document',['id'=>$record->job_id,'record'=>$record->id,'download'=>1])];
    }

    public function index(Request $request)
    {
        // Never accept a customer ID from the query string or use a staff session as fallback.
        $this->customerId=(int)($request->attributes->get('portal_account')->customer_id??0);abort_unless($this->customerId>0,403);
        $f=$request->validate(['section'=>['required',Rule::in(['overview','services','jobs','parts','pos','warranty','modules'])],
            'vehicle_id'=>['nullable','integer','min:1'],'service_id'=>['required_if:section,modules','nullable','integer','min:1'],
            'serial'=>['nullable','string','max:100'],'item'=>['nullable','string','max:150'],'job'=>['nullable','string','max:80'],'vehicle_model'=>['nullable','string','max:100'],
            'from'=>['nullable','date_format:Y-m-d'],'to'=>['nullable','date_format:Y-m-d'],
            'sort'=>['nullable',Rule::in(['date_desc','date_asc','item_asc'])],
            'warranty_state'=>['nullable',Rule::in(['time_remaining','time_elapsed','not_started','no_time_limit','no_warranty','revoked','pending','other','unlinked'])],
            'page'=>['nullable','integer','min:1','max:100000'],'per_page'=>['nullable','integer',Rule::in([10,25,50])]]);
        foreach(['serial','item','job','vehicle_model'] as $key)if(isset($f[$key]))$f[$key]=trim($f[$key]);
        if(!empty($f['from'])&&!empty($f['to'])&&$f['from']>$f['to'])throw \Illuminate\Validation\ValidationException::withMessages(['to'=>'End date must not precede start date.']);
        $this->filters=$f;$this->vehicleId=(int)($f['vehicle_id']??0);
        $this->loginVehicleId=\App\Services\CcsCustomerLoginScopeR77::vehicle($request);
        if($this->loginVehicleId!==null){abort_if($this->vehicleId&&$this->vehicleId!==$this->loginVehicleId,404);$this->vehicleId=$this->loginVehicleId;}
        if($this->vehicleId)abort_unless($this->vehicles()->where('v.id',$this->vehicleId)->exists(),404);
        $data=match($f['section']){'overview'=>$this->overview(),'services'=>$this->serviceRows(),'jobs'=>$this->jobRows(),'parts'=>$this->partRows(false),'pos'=>$this->partRows(true),'warranty'=>$this->warrantyRows(),'modules'=>$this->modules((int)$f['service_id'])};
        return response()->json($data)->header('Cache-Control','private, no-store')->header('X-Robots-Tag','noindex, nofollow');
    }
}
