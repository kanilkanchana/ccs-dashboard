@php
$lanes = [
    'vehicle_received'=>['pending','Pending','#f97316',['new_enquiry','vehicle_received','vehicle_for_assessment','inspection_booked','awaiting_approval','awaiting_parts']],
    'repair_in_progress'=>['in_progress','In Progress','#3789ff',['repair_in_progress','testing']],
    'ready'=>['ready','Ready','#16a34a',['ready']],
    'completed'=>['completed','Completed','#0d9488',['completed']],
    'delivered'=>['delivered','Delivered','#22c55e',['delivered','closed']],
    'cancelled'=>['cancelled','Cancelled','#ef4444',[]],
];
$boardMode = request()->query('view') === 'list' ? 'list' : 'board';
$hideEmpty = request()->boolean('hide_empty');
$filterArgs = request()->except(['page','job_id','new','move_to','view','hide_empty','repeat_job_id']);
@endphp
{{-- CCS_JOBS_COMPLETED_R1: responsive six-lane board; locked Completed is display-only. --}}
<style id="ccs-completed-lane-r1">
.r4-jobs-board .kanban {display:grid!important;grid-template-columns:none!important;grid-auto-flow:column;grid-auto-columns:minmax(210px,1fr);align-items:start;max-width:100%;min-width:0;overflow-x:auto;overscroll-behavior-x:contain;}
.r4-jobs-board .kanban > .lane {min-width:0;}
.r4-jobs-board .kanban > [data-ccs-completed-lane] {border-top-color:var(--stage,#0d9488);}
.r4-jobs-board .kanban > [data-ccs-completed-lane] .jobtile {cursor:pointer;}
@media(max-width:700px){.r4-jobs-board .kanban{grid-auto-columns:minmax(230px,78vw);}}
</style>
<section class="ccs-pipeline r4-jobs-board ccs-completed-board-r1">
<style id="ccs-ready-priority-r2">
.r4-jobs-board .ccs-r2-ready-hint {font-size:11px;color:var(--v2-muted,var(--muted,#85858d));line-height:1.4;padding:0 2px 8px;}
.r4-jobs-board .ccs-r2-ready-payment {display:flex!important;flex-direction:column;align-items:flex-start!important;gap:4px;padding:9px 0;white-space:normal;overflow-wrap:anywhere;}
.r4-jobs-board .ccs-r2-pay-label {display:inline-flex;max-width:100%;font-weight:750;font-size:12px;padding:3px 7px;border:1px solid currentColor;border-radius:6px;background:transparent;}
.r4-jobs-board .ccs-r2-ready-payment[data-payment=draft] .ccs-r2-pay-label {color:var(--accent,#d97706);}
.r4-jobs-board .ccs-r2-ready-payment[data-payment=unpaid] .ccs-r2-pay-label {color:#dc5353;}
.r4-jobs-board .ccs-r2-ready-payment[data-payment=partial] .ccs-r2-pay-label {color:#d18a21;}
.r4-jobs-board .ccs-r2-ready-payment[data-payment=paid] .ccs-r2-pay-label {color:var(--green,#169865);}
.r4-jobs-board .ccs-r2-ready-payment[data-payment=unbilled] .ccs-r2-pay-label,.r4-jobs-board .ccs-r2-ready-payment .ccs-r2-pay-amount {color:var(--v2-muted,var(--muted,#85858d));font-size:12px;}
</style>
    <div class="eyebrow">{{ __('OPERATIONS') }}</div>
    <div class="heading"><div><h1>{{ __('Job cards') }}</h1><p>{{ __('Move jobs through your workshop — from vehicle intake to delivery.') }}</p></div><div class="actions"><a class="btn primary" id="newRepairJob" href="{{ route('ccs.jobs',array_merge(request()->except(['job_id','move_to','repeat_job_id']),['new'=>1])) }}">+ {{ __('New job') }}</a></div></div>
    <div class="boardfilters">
        <form class="filters" method="GET" action="{{ route('ccs.jobs') }}">
            <input type="hidden" name="view" value="{{ $boardMode }}"><input type="hidden" name="hide_empty" value="{{ $hideEmpty?1:0 }}">
            <input id="list-search" type="search" name="q" maxlength="150" value="{{ $search }}" placeholder="{{ __('Search job number, customer or vehicle…') }}" aria-label="{{ __('Search jobs') }}">
            <select id="status-filter" name="workshop_status" aria-label="{{ __('Workshop Status') }}"><option value="">{{ __('All statuses') }}</option>@foreach($lanes as [$key,$label,$color,$members])<option value="{{ $key }}" @selected(request('workshop_status')===$key)>{{ __($label) }}</option>@endforeach</select>
            <button type="submit" class="btn small">{{ __('Search') }}</button>
            <details class="r4-extra-filters" @if($jobStatus || $selectedCustomerId || request()->filled('technician') || request()->filled('received_date')) open @endif><summary>{{ __('More filters') }}</summary><div class="formgrid">
            <label>{{ __('Repair Status') }}<select name="job_status"><option value="">{{ __('All statuses') }}</option>@foreach($statusLabels as $value=>$label)<option value="{{ $value }}" @selected($jobStatus===$value)>{{ __($label) }}</option>@endforeach</select></label>
            <label>{{ __('Customer') }}<select name="customer_id"><option value="">{{ __('All customers') }}</option>@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected($selectedCustomerId===$customer->id)>{{ $customer->name }} · {{ $customer->customer_code }}</option>@endforeach</select></label>
            <label>{{ __('Technician') }}<input name="technician" maxlength="150" value="{{ request('technician') }}"></label>
            <label>{{ __('Received date') }}<input type="date" name="received_date" value="{{ request('received_date') }}"></label>
            <a class="btn small" href="{{ route('ccs.jobs',['view'=>$boardMode]) }}">{{ __('Reset') }}</a></div></details>
        </form>
        <div class="actions"><a class="btn" href="{{ route('ccs.jobs',array_merge($filterArgs,['view'=>$boardMode==='board'?'list':'board','hide_empty'=>$hideEmpty?1:0])) }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-jobs"/></svg> {{ __($boardMode==='board'?'List view':'Board view') }}</a>@if($boardMode==='board')<a class="btn" href="{{ route('ccs.jobs',array_merge($filterArgs,['view'=>'board','hide_empty'=>$hideEmpty?0:1])) }}">{{ __($hideEmpty?'Show empty stages':'Hide empty stages') }}</a>@endif</div>
    </div>
    @if($boardMode==='list')
    <div class="card"><div class="tablewrap"><table class="tbl"><thead><tr>@foreach(['Job card','Customer','Vehicle','Diagnosis','Technician','Status','Actions'] as $label)<th>{{ __($label) }}</th>@endforeach</tr></thead><tbody>
    @forelse($jobs as $job)
    @php($group=collect($lanes)->first(fn($lane)=>in_array($job->status,$lane[3],true)))
    <tr><td><a class="link" href="{{ route('ccs.jobs.card',$job->id) }}">{{ $job->job_number }}</a><span class="sub">{{ substr($job->received_at??'',0,10) }}</span></td><td>{{ $job->customer_name }}</td><td>{{ $job->registration_number }}<span class="sub">{{ $job->make }} {{ $job->model }}</span></td><td>{{ \Illuminate\Support\Str::limit($job->diagnosis?:$job->complaint,100) }}</td><td>{{ $job->technician_name?:__('Unassigned') }}</td><td><span class="badge {{ match($group[0]??'pending'){'ready','completed','delivered'=>'green','in_progress'=>'blue',default=>'orange'} }}">{{ __($group[1]??($statusLabels[$job->status]??$job->status)) }}</span><span class="sub">{{ __($statusLabels[$job->status]??$job->status) }}</span><span class="sub">{{ __(!$invoiceSummaries->has($job->id)?'Not billed':($invoiceSummaries->get($job->id)->status==='draft'?'Draft / awaiting finalization':'Billed')) }}</span></td><td><a class="btn small" href="{{ route('ccs.jobs.card',$job->id) }}">{{ __('View') }}</a> @if($job->status==='completed')<span class="sub">{{ __('Status locked') }}</span>@else<a class="btn small" href="{{ route('ccs.jobs',array_merge(request()->except(['new','move_to','repeat_job_id']),['job_id'=>$job->id])) }}#jobWorkspaceDetail">{{ __('Change stage') }}</a>@endif @if(in_array($job->status,['delivered','closed'],true))<a class="btn small primary" href="{{ route('ccs.jobs',['new'=>1,'repeat_job_id'=>$job->id]) }}">+ {{ __('Create New Job') }}</a>@endif</td></tr>
    @empty<tr><td colspan="7"><div class="empty">{{ __('No matching records') }}</div></td></tr>@endforelse
    </tbody></table></div></div>
    @else
    <div class="kanban" aria-label="{{ __('Workshop stages') }}">
        @foreach($lanes as $status=>[$key,$label,$color,$members])
            @php($laneJobs=$jobs->getCollection()->whereIn('status',$members))
            @if(!$hideEmpty || $laneJobs->isNotEmpty())
            <section class="lane" @if($members && $status!=='completed') data-lane="{{ $status }}" @elseif($status==='completed') data-ccs-completed-lane @endif style="--stage:{{ $color }}">
                <div class="lanehead">{{ __($label) }}<b>{{ $laneJobs->count() }}</b></div>
                @if($status==='ready')<div class="ccs-r2-ready-hint">{{ __('Draft and unpaid jobs first') }}</div>@endif
                @forelse($laneJobs as $job)
                    @php($invoice=$invoiceSummaries->get($job->id))
                    <article class="jobtile" draggable="{{ $job->status==='completed'?'false':'true' }}" data-review-url="{{ route('ccs.jobs',array_merge(request()->except(['new','move_to','repeat_job_id']),['job_id'=>$job->id])) }}" tabindex="0" data-r4-job-link="{{ route('ccs.jobs.card',$job->id) }}">
                        <div class="jobtile-top"><b><a href="{{ route('ccs.jobs.card',$job->id) }}">{{ $job->registration_number ?: __('Unassigned') }}</a></b>@if($job->status!=='completed')<span aria-hidden="true" class="ccs-r1-job-drag-handle">⠿</span>@endif</div>
                        <div>{{ $job->customer_name }}</div><small>{{ $job->job_number }} · {{ $job->technician_name ?: __('Unassigned') }}</small>
                        @if($job->status==='ready')
                        <?php
                            $readyPayState = !$invoice ? 'unbilled' : ($invoice->status==='draft' ? 'draft' : ((float)$invoice->due_lkr<=0 ? 'paid' : ((float)$invoice->paid_lkr<=0 ? 'unpaid' : 'partial')));
                            $readyPayLabels = ['draft'=>'Draft / awaiting finalization','unpaid'=>'Not Paid','partial'=>'Partially Paid','unbilled'=>'Not billed','paid'=>'Paid'];
                        ?>
                        <div class="jobtile-bottom ccs-r2-ready-payment" data-payment="{{ $readyPayState }}">
                            <span class="ccs-r2-pay-label">{{ __($readyPayLabels[$readyPayState]) }}</span>
                            @if($invoice)<span class="ccs-r2-pay-amount">{{ __('Total') }} · Rs. {{ number_format($invoice->total_lkr,2) }}</span>@endif
                            @if(in_array($readyPayState,['unpaid','partial'],true))<span class="ccs-r2-pay-amount">{{ __('Balance') }} · Rs. {{ number_format($invoice->due_lkr,2) }}</span>@endif
                        </div>
                        @else
                        <div class="jobtile-bottom">@if($invoice)<span>{{ __($invoice->status==='draft'?'Draft / awaiting finalization':'Billed') }} · Rs. {{ number_format($invoice->total_lkr,2) }}</span>@else<span class="muted">{{ __('Not billed') }}</span>@endif</div>
                        @endif
                        <div class="r4-jobtile-stage"><span class="sub">{{ __($statusLabels[$job->status]??$job->status) }}</span>@if($job->status==='completed')<span class="sub">{{ __('Status locked') }}</span>@else<a class="btn small" href="{{ route('ccs.jobs',array_merge(request()->except(['new','move_to','repeat_job_id']),['job_id'=>$job->id])) }}#jobWorkspaceDetail">{{ __('Change stage') }}</a>@endif</div>
                        @if(in_array($job->status,['delivered','closed'],true))<div style="margin-top:8px"><a class="btn small primary" style="width:100%;justify-content:center" href="{{ route('ccs.jobs',['new'=>1,'repeat_job_id'=>$job->id]) }}">+ {{ __('Create New Job') }}</a></div>@endif
                    </article>
                @empty<div class="dropempty">{{ __($status==='completed'?'No completed jobs':($members?'Drop jobs here':'Cancellation not supported')) }}</div>@endforelse
            </section>
            @endif
        @endforeach
    </div>
    @endif
    <div class="pagination"><span>{{ $jobs->firstItem()??0 }}–{{ $jobs->lastItem()??0 }} / {{ $jobs->total() }} {{ __('records') }}</span>{{ $jobs->links('ccs.partials.compact-pagination') }}</div>
</section>
