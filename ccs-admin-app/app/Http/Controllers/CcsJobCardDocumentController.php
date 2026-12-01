<?php
// CCS_R78_LOGIN_SHARE
// CCS_R77_SCOPED_PORTAL
namespace App\Http\Controllers;
use App\Services\CcsJobCardPaper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

final class CcsJobCardDocumentController extends Controller
{
    private function jobs(?int $customerId=null)
    {
        return DB::table('repair_jobs as j')->join('vehicles as v','v.id','=','j.vehicle_id')->join('customers as c','c.id','=','v.customer_id')
            ->whereNull('j.deleted_at')->whereNull('v.deleted_at')->whereNull('c.deleted_at')
            ->where('j.is_system_walkin',false)->where('v.is_system_walkin',false)->where('c.is_system_walkin',false)
            ->where('j.job_number','not like','CCS-POS-%')
            ->when($customerId!==null,fn($q)=>$q->where('c.id',$customerId))
            ->select('j.id','j.vehicle_id','j.job_number','j.received_at','j.created_at','j.service_type','j.job_category','j.mileage_at_service_km','v.make','v.model','v.registration_number','c.name as customer_name','c.phone');
    }
    private function account(Request $request): int
    {
        $id=(int)($request->attributes->get('portal_account')->customer_id??0);
        abort_unless($id>0,403);
        return $id;
    }
    public function index(Request $request)
    {
        $data=$request->validate(['vehicle_id'=>'nullable|integer|min:1']);
        $id=$this->account($request);
        $loginVehicle=\App\Services\CcsCustomerLoginScopeR77::vehicle($request);
        $vehicles=DB::table('vehicles')->where('customer_id',$id)->when($loginVehicle,fn($q,$v)=>$q->where('id',$v))->whereNull('deleted_at')->where('is_system_walkin',false)->orderBy('registration_number')->get(['id','registration_number','make','model']);
        $vehicleId=(int)($data['vehicle_id']??0);
        if($loginVehicle!==null){abort_if($vehicleId&&$vehicleId!==$loginVehicle,404);$vehicleId=$loginVehicle;}
        abort_if($vehicleId&&!$vehicles->contains('id',$vehicleId),404);
        $jobs=$this->jobs($id)->when($vehicleId,fn($q)=>$q->where('v.id',$vehicleId))->orderByDesc('j.id')->paginate(15)->withQueryString();
        return response()->view('customer.job-cards',compact('jobs','vehicles','vehicleId'))->header('Cache-Control','private, no-store')->header('X-Robots-Tag','noindex, nofollow');
    }
    public function staff(Request $request,int $id){return $this->document($request,$id,null);}
    public function customer(Request $request,int $id){return $this->document($request,$id,$this->account($request));}
    private function document(Request $request,int $id,?int $customerId)
    {
        $input=$request->validate(['record'=>'nullable|integer|min:1','download'=>'nullable|boolean']);
        $loginVehicle=$customerId===null?null:\App\Services\CcsCustomerLoginScopeR77::vehicle($request);
        $job=$this->jobs($customerId)->when($loginVehicle,fn($q,$v)=>$q->where('v.id',$v))->where('j.id',$id)->first();abort_unless($job,404);
        $records=DB::table('battery_service_records')->where('repair_job_id',$job->id)->where('vehicle_id',$job->vehicle_id);
        $record=isset($input['record'])?(clone $records)->where('id',$input['record'])->first():(clone $records)->orderByDesc('id')->first();
        abort_if(isset($input['record'])&&!$record,404);
        $readings=[];
        if($record)foreach(DB::table('battery_module_readings')->where('battery_service_record_id',$record->id)->orderBy('position')->get(['position','serial_number','voltage']) as $row){$readings[(int)$row->position]=['serial'=>$row->serial_number,'voltage'=>$row->voltage===null?'':rtrim(rtrim(number_format((float)$row->voltage,3,'.',''),'0'),'.')];}
        $services=(clone $records)->when($record,fn($q)=>$q->where('id','<=',$record->id))->orderByDesc('id')->limit(6)->get(['service_date','mileage_km'])->reverse()->map(fn($r)=>$r->service_date.($r->mileage_km!==null?' / '.$r->mileage_km.' km':''))->values()->all();
        if($record&&($serviceLines=CcsBatteryController::intakeServiceLines($record->notes))!==null)$services=$serviceLines;
        $received=Carbon::parse($job->received_at??$job->created_at)->timezone('Asia/Colombo');
        $paper=['job_number'=>$job->job_number,'vehicle'=>trim($job->make.' '.$job->model),'plate'=>$job->registration_number,'customer'=>$job->customer_name,'phone'=>$job->phone,'date'=>$received->format('Y-m-d'),'time'=>$received->format('h:i A'),'nature'=>$job->service_type?:str_replace('_',' ',$job->job_category??'Repair / service'),'mileage'=>$record->mileage_km??$job->mileage_at_service_km,'service_date'=>$record->service_date??null,'module_count'=>$record->module_count??34,'readings'=>$readings,'services'=>$services];
        if($customerId!==null&&\App\Services\CcsCustomerLoginScopeR77::guest($request)){$paper['customer']='Shared vehicle access';$paper['phone']='';}
        $headers=['Cache-Control'=>'private, no-store','X-Robots-Tag'=>'noindex, nofollow','X-Content-Type-Options'=>'nosniff'];
        if($request->boolean('download')){
            try{$pdf=app(CcsJobCardPaper::class)->pdf($paper);}catch(\Throwable $e){\Illuminate\Support\Facades\Log::warning('CCS job card PDF unavailable',['type'=>get_class($e)]);abort(503,'PDF is unavailable. Use Print / Save as PDF from the job card preview.');}
            $name=preg_replace('/[^A-Za-z0-9_-]/','-',$job->job_number).($record?'-service-'.$record->id:'').'.pdf';
            return response($pdf,200,$headers+['Content-Type'=>'application/pdf','Content-Disposition'=>'attachment; filename="'.$name.'"']);
        }
        $route=$customerId===null?'ccs.jobs.document':'customer.jobs.document';
        $params=['id'=>$id,'download'=>1];if($record)$params['record']=$record->id;
        return response(CcsJobCardPaper::html($paper,true,route($route,$params)),200,$headers+['Content-Type'=>'text/html; charset=UTF-8']);
    }
}
