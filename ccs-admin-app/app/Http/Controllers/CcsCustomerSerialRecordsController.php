<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CcsCustomerSerialRecordsController extends Controller
{
    // Retained for existing callers of the authenticated customer-search endpoint.
    public function searchCustomers(Request $request)
    {
        $data=$request->validate(['q'=>['required','string','max:100']]);
        $q=trim($data['q']);
        if(mb_strlen($q)<2)return response()->json(['data'=>[]])->header('Cache-Control','no-store, private');
        $customers=DB::table('customers as c')->whereNull('c.deleted_at')->where('c.is_system_walkin',false)->where(function($query)use($q){$query->where('c.name','like','%'.$q.'%')->orWhere('c.customer_code','like','%'.$q.'%')->orWhere('c.phone','like','%'.$q.'%')->orWhereExists(function($v)use($q){$v->selectRaw('1')->from('vehicles as v')->whereColumn('v.customer_id','c.id')->whereNull('v.deleted_at')->where('v.registration_number','like','%'.$q.'%');});})->orderBy('c.name')->limit(20)->get(['c.id','c.name','c.customer_code','c.phone']);
        return response()->json(['data'=>$customers])->header('Cache-Control','no-store, private');
    }

    public function all(Request $request)
    {
        return $this->records($request,null);
    }

    public function index(Request $request,int $id)
    {
        return $this->records($request,$id);
    }

    private function records(Request $request,?int $id)
    {
        $data=$request->validate([
            'serial'=>['nullable','string','max:100'],
            'q'=>['nullable','string','max:150'],
            'vehicle_id'=>['nullable','integer','min:1'],
        ]);
        $customer=null;
        $selectedVehicle=null;
        $vehicleId=(int)($data['vehicle_id']??0);
        // The scoped screen lists all records. Keep legacy exact filtering only for print and the global directory.
        $serial=($id===null || $request->query('print')==='1') ? trim((string)($data['serial']??'')) : '';
        $q=$id===null?trim((string)($data['q']??'')):'';
        if($id!==null){
            $customer=DB::table('customers')->where('id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->first(['id','name','customer_code','phone']);
            abort_unless($customer,404);
            if($vehicleId){
                $selectedVehicle=DB::table('vehicles')->where('id',$vehicleId)->where('customer_id',$id)->whereNull('deleted_at')->first(['id','registration_number','make','model']);
                abort_unless($selectedVehicle,404);
            }
        }else{
            // This is a separate all-customers directory, never an escape from a scoped page.
            abort_if($vehicleId || $request->query('print')==='1',404);
        }
        $base=function($query)use($id,$vehicleId){
            return $query->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
                ->whereNull('c.deleted_at')->whereNull('v.deleted_at')->whereNull('j.deleted_at')
                ->where('c.is_system_walkin',false)->where('j.is_system_walkin',false)
                ->when($id!==null,fn($query)=>$query->where('c.id',$id))
                ->when($vehicleId!==0,fn($query)=>$query->where('v.id',$vehicleId));
        };
        $battery=$base(DB::table('battery_module_readings as m')->join('battery_service_records as s','s.id','=','m.battery_service_record_id')->join('repair_jobs as j','j.id','=','s.repair_job_id'))
            ->whereColumn('s.vehicle_id','v.id')->whereNotNull('m.serial_number')->whereRaw("TRIM(m.serial_number) <> ''")
            ->when($serial!=='',fn($query)=>$query->whereRaw('LOWER(m.serial_number) = ?',[mb_strtolower($serial)]))
            ->selectRaw("'battery_module' AS source, m.id AS record_id, s.id AS service_id, j.id AS job_id, j.job_number, v.id AS vehicle_id, v.registration_number, v.make, v.model, s.service_date AS recorded_at, 'Battery Module' AS part_name, m.serial_number, m.position, m.voltage, NULL AS item_condition, NULL AS item_year, 1 AS is_battery_module, c.id AS customer_id, c.name AS customer_name, c.customer_code, c.phone AS customer_phone");
        $parts=$base(DB::table('invoice_items as item')->join('invoices as inv','inv.id','=','item.invoice_id')->join('repair_jobs as j','j.id','=','inv.repair_job_id'))
            ->whereIn('inv.status',['issued','partially_paid','paid'])->whereNotNull('item.serial_number')->whereRaw("TRIM(item.serial_number) <> ''")
            ->when($serial!=='',fn($query)=>$query->whereRaw('LOWER(item.serial_number) = ?',[mb_strtolower($serial)]))
            ->selectRaw("'invoice_part' AS source, item.id AS record_id, NULL AS service_id, j.id AS job_id, j.job_number, v.id AS vehicle_id, v.registration_number, v.make, v.model, inv.issued_at AS recorded_at, item.description AS part_name, item.serial_number, NULL AS position, NULL AS voltage, item.item_condition, item.item_year, item.is_battery_module, c.id AS customer_id, c.name AS customer_name, c.customer_code, c.phone AS customer_phone");
        $query=DB::query()->fromSub($battery->unionAll($parts),'records');
        if($q!==''){
            $needle='%'.str_replace(['!','%','_'],['!!','!%','!_'],mb_strtolower($q)).'%';
            $query->where(function($filter)use($needle){
                foreach(['customer_name','customer_code','customer_phone','registration_number','make','model','serial_number','part_name','job_number'] as $column){
                    // Column names are a fixed internal allowlist; the search value is bound.
                    $filter->orWhereRaw("LOWER($column) LIKE ? ESCAPE '!'",[$needle]);
                }
            });
        }
        $query->orderByDesc('recorded_at')->orderBy('source')->orderByDesc('record_id');
        if($id!==null && $request->query('print')==='1'){
            $records=$query->get();
            $jobs=DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->where('v.customer_id',$id)->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereIn('j.id',$records->pluck('job_id')->unique())->select('j.*','v.registration_number','v.make','v.model')->get()->keyBy('id');
            $services=DB::table('battery_service_records')->whereIn('repair_job_id',$jobs->keys())->orderBy('service_date')->orderBy('id')->get()->groupBy('repair_job_id');
            return response()->view('ccs.customer-serial-records-print',compact('customer','records','serial','jobs','services'))->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow');
        }
        if($customer!==null){
            // Classify finalized invoice battery-module entries with measured battery modules.
            // Separate paginators retain every record, including repeated serials from different visits.
            $scope=$vehicleId ? ['vehicle_id'=>$vehicleId] : [];
            $batteryRecords=(clone $query)->where(function($filter){
                $filter->where('source','battery_module')->orWhere('is_battery_module',true);
            })->paginate(20,['*'],'battery_page')->appends($scope+['parts_page'=>max(1,(int)$request->query('parts_page',1))]);
            $partRecords=(clone $query)->where('source','invoice_part')->where(function($filter){
                $filter->whereNull('is_battery_module')->orWhere('is_battery_module','!=',true);
            })->paginate(20,['*'],'parts_page')->appends($scope+['battery_page'=>max(1,(int)$request->query('battery_page',1))]);
            return response()->view('ccs.customer-serial-records',compact('customer','selectedVehicle','batteryRecords','partRecords','serial','q'))->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow');
        }
        $records=$query->paginate(20)->withQueryString();
        return response()->view('ccs.customer-serial-records',compact('customer','selectedVehicle','records','serial','q'))->header('Cache-Control','no-store, private')->header('X-Robots-Tag','noindex, nofollow');
    }
}
