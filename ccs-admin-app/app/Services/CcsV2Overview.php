<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

class CcsV2Overview
{
    public function data($user, int $period): array
    {
        $admin=app(CcsAdministration::class);
        abort_unless($admin->can($user,'ccs.jobs') && $admin->can($user,'ccs.payments.index'),403);
        $period=in_array($period,[7,30,90],true)?$period:30;
        $today=CcsBusinessDate::today();
        $start=$today->copy()->subDays($period-1);
        $end=$today->copy()->addDay();
        $jobs=DB::table('repair_jobs')->where('repair_jobs.is_system_walkin',false)->whereNull('repair_jobs.deleted_at');
        $statuses=(clone $jobs)->select('status',DB::raw('COUNT(*) AS total'))->groupBy('status')->pluck('total','status');
        $groups=['New'=>['new_enquiry','vehicle_received'],'Inspection'=>['vehicle_for_assessment','inspection_booked'],'Waiting approval'=>['awaiting_approval'],'Waiting parts'=>['awaiting_parts'],'In progress'=>['repair_in_progress'],'Quality check'=>['testing'],'Ready'=>['ready','completed'],'Delivered'=>['delivered','closed']];
        $stages=[];
        foreach($groups as $label=>$keys)$stages[$label]=array_sum(array_map(fn($key)=>(int)($statuses[$key]??0),$keys));
        $total=(int)$statuses->sum();$other=$total-array_sum($stages);if($other>0)$stages['Other']=$other;
        $active=(clone $jobs)->whereNotIn('status',['delivered','closed','completed']);
        $recent=(clone $jobs)->join('vehicles as v','v.id','=','repair_jobs.vehicle_id')->join('customers as c','c.id','=','v.customer_id')->whereNull('v.deleted_at')->whereNull('c.deleted_at')->orderByDesc('repair_jobs.id')->limit(8)->get(['repair_jobs.id','repair_jobs.job_number','repair_jobs.status','v.registration_number','c.name as customer_name']);
        $paid = DB::table('payments as p');
        $periodPaid = (clone $paid)->where('p.paid_at', '>=', CcsBusinessDate::utc($start))
            ->where('p.paid_at', '<', CcsBusinessDate::utc($end));
        $periodSales = DB::table('invoices')->whereIn('status', ['issued', 'partially_paid', 'paid'])
            ->where('issued_at', '>=', CcsBusinessDate::utc($start))->where('issued_at', '<', CcsBusinessDate::utc($end));
        $methods = (clone $periodPaid)->select('p.method', DB::raw('SUM(p.amount_lkr) AS total'))
            ->groupBy('p.method')->pluck('total', 'method');
        $paymentTotals=DB::table('payments')->select('invoice_id',DB::raw('SUM(amount_lkr) AS collected'))->groupBy('invoice_id');
        $open=DB::table('invoices as i')->leftJoinSub($paymentTotals,'p','p.invoice_id','=','i.id')->whereIn('i.status',['issued','partially_paid','paid']);
        $outstanding=(float)(clone $open)->selectRaw('COALESCE(SUM(CASE WHEN i.total_lkr > COALESCE(p.collected,0) THEN i.total_lkr-COALESCE(p.collected,0) ELSE 0 END),0) AS total')->first()->total;
        $trend=[];$span=$period===7?1:(int)($period/6);
        for($offset=0;$offset<$period;$offset+=$span){$from=$start->copy()->addDays($offset);$to=$from->copy()->addDays($span);$trend[]=['label'=>$to->copy()->subDay()->format('m-d'),'amount'=>(float)(clone $paid)->where('p.paid_at','>=',CcsBusinessDate::utc($from))->where('p.paid_at','<',CcsBusinessDate::utc($to))->sum('p.amount_lkr')];}
        $stock=[];$stockCount=0;
        if($admin->can($user,'ccs.stock')){$q=DB::table('inventory_items')->where('active',true)->whereColumn('quantity_on_hand','<=','reorder_level');$stockCount=(clone $q)->count();$stock=$q->orderBy('quantity_on_hand')->orderBy('name')->limit(12)->get(['id','sku','name','quantity_on_hand','reorder_level','supplier']);}
        $reservations=[];$bookingCounts=[];
        if($admin->can($user,'ccs.website.index')){$q=DB::table('ccs_website_requests')->where('kind','inspection');$bookingCounts=(clone $q)->select('status',DB::raw('COUNT(*) AS total'))->groupBy('status')->pluck('total','status')->all();$reservations=$q->whereNotIn('status',['converted','cancelled','resolved'])->where(fn($x)=>$x->where('confirmed_date','>=',$today->toDateString())->orWhere(fn($y)=>$y->whereNull('confirmed_date')->where('preferred_date','>=',$today->toDateString())))->orderByRaw('COALESCE(confirmed_date,preferred_date)')->limit(8)->get(['id','public_reference','name','service','status','preferred_date','confirmed_date']);}
        $workload=DB::table('users as u')->leftJoin('repair_jobs as j',function($join){$join->on('j.assigned_user_id','=','u.id')->whereNull('j.deleted_at')->where('j.is_system_walkin',false)->whereNotIn('j.status',['delivered','closed','completed']);})->where('u.ccs_role','technician')->where('u.ccs_active',true)->whereNull('u.ccs_archived_at')->groupBy('u.id','u.name')->orderBy('u.name')->get(['u.name',DB::raw('COUNT(j.id) AS jobs')]);
        $notifications=collect(app(CcsStaffNotifications::class)->items($user))->where('read',false)->values()->take(8);
        return ['period'=>$period,'timezone'=>CcsBusinessDate::TIMEZONE,'total'=>$total,'active'=>(clone $active)->count(),'stages'=>$stages,'recent'=>$recent,'stock'=>$stock,'stock_count'=>$stockCount,'reservations'=>$reservations,'booking_counts'=>$bookingCounts,'workload'=>$workload,'notifications'=>$notifications,'revenue'=>(float)$periodSales->sum('total_lkr'),'period_collected'=>(float)$periodPaid->sum('p.amount_lkr'),'collected'=>(float)(clone $paid)->sum('p.amount_lkr'),'outstanding'=>$outstanding,'drafts'=>DB::table('invoices')->where('status','draft')->count(),'methods'=>$methods,'trend'=>$trend];
    }
}
