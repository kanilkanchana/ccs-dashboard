@extends('ccs.layout')
@section('title', $customer ? ($selectedVehicle ? __('Vehicle Serial Records') : __('Customer Serial Records')) : __('All Customer Serials'))
@section('body-class','ccs-directory-page')
@section('content')
@include('ccs.partials.directory-styles')
@php
    $scope = $customer ? array_filter(['id'=>$customer->id,'vehicle_id'=>$selectedVehicle?->id],fn($value)=>$value!==null) : [];
    $recordsRoute = $customer ? 'ccs.customers.serial-records' : 'ccs.serial-records.index';
    $resetUrl = route($recordsRoute,$scope);
@endphp
@if($customer)
<style>
#ccs-r31-vehicle-serials{display:grid;gap:18px;min-width:0}
#ccs-r31-vehicle-serials .r31-head{display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:14px;margin:0}
#ccs-r31-vehicle-serials .r31-head h1{margin:0 0 6px;font-size:clamp(24px,2vw,30px);line-height:1.2}
#ccs-r31-vehicle-serials .r31-meta{display:flex;flex-wrap:wrap;gap:8px 18px;color:var(--muted);font-size:15px;line-height:1.5;overflow-wrap:anywhere}
#ccs-r31-vehicle-serials .r31-meta strong{color:var(--ink);font-weight:650}
#ccs-r31-vehicle-serials .r31-actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
#ccs-r31-vehicle-serials .r31-actions .btn{margin:0;min-height:40px;font-size:14px}
#ccs-r31-vehicle-serials .r31-panel{min-width:0;margin:0;padding:0;border:1px solid var(--line);border-radius:14px;background:var(--panel);overflow:hidden}
#ccs-r31-vehicle-serials .r31-panel-head{padding:17px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px;border-bottom:1px solid var(--line)}
#ccs-r31-vehicle-serials .r31-title{display:flex;align-items:center;gap:10px;min-width:0}
#ccs-r31-vehicle-serials .r31-title svg{width:23px;height:23px;flex:none;color:var(--accent);fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
#ccs-r31-vehicle-serials .r31-title h2{font-size:19px;line-height:1.35;margin:0;color:var(--ink)}
#ccs-r31-vehicle-serials .r31-count{font-size:14px;font-weight:650;white-space:nowrap;color:var(--muted);font-variant-numeric:tabular-nums}
#ccs-r31-vehicle-serials .r31-scroll{overflow-x:auto;max-width:100%}
#ccs-r31-vehicle-serials .r31-table{width:100%;border-collapse:collapse;min-width:890px;margin:0;table-layout:auto;color:var(--ink);font-size:15px}
#ccs-r31-vehicle-serials .r31-table th,#ccs-r31-vehicle-serials .r31-table td{padding:13px 16px;text-align:left;vertical-align:middle;border-bottom:1px solid var(--line);line-height:1.45;white-space:normal;overflow-wrap:anywhere}
#ccs-r31-vehicle-serials .r31-table th{background:var(--bg);font-size:13px;color:var(--muted);font-weight:700;letter-spacing:.015em;white-space:nowrap}
#ccs-r31-vehicle-serials .r31-table tbody tr:last-child td{border-bottom:0}
#ccs-r31-vehicle-serials .r31-table .r31-serial{font-weight:700;font-variant-numeric:tabular-nums;min-width:135px;max-width:260px;overflow-wrap:anywhere}
#ccs-r31-vehicle-serials .r31-part{font-weight:650;min-width:115px;max-width:280px}
#ccs-r31-vehicle-serials .r31-job{font-weight:600;color:var(--blue);overflow-wrap:anywhere}
#ccs-r31-vehicle-serials .r31-secondary{display:block;font-size:13px;color:var(--muted);margin-top:3px}
#ccs-r31-vehicle-serials .r31-nowrap{white-space:nowrap}
#ccs-r31-vehicle-serials .r31-empty{padding:29px 18px;text-align:center;color:var(--muted);font-size:15px;line-height:1.5}
#ccs-r31-vehicle-serials .r31-footer{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding:12px 18px;border-top:1px solid var(--line);font-size:14px;color:var(--muted)}
#ccs-r31-vehicle-serials .r31-pages{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
#ccs-r31-vehicle-serials .r31-pages .btn{margin:0;font-size:13px}
@media(max-width:700px){#ccs-r31-vehicle-serials{gap:14px}#ccs-r31-vehicle-serials .r31-panel-head{padding:13px}#ccs-r31-vehicle-serials .r31-title h2{font-size:17px}#ccs-r31-vehicle-serials .r31-meta{display:grid;gap:4px}#ccs-r31-vehicle-serials .r31-actions{width:100%}#ccs-r31-vehicle-serials .r31-table td,#ccs-r31-vehicle-serials .r31-table th{padding:11px 12px}}
</style>
<div id="ccs-r31-vehicle-serials">
    <div class="r31-head">
        <div>
            <h1>{{ $selectedVehicle ? __('Vehicle Serial Records') : __('Customer Serial Records') }}</h1>
            <div class="r31-meta">
                <span>{{ __('Customer') }}: <strong>{{ $customer->name }}</strong> · {{ $customer->customer_code }}</span>
                @if($selectedVehicle)<span>{{ __('Vehicle') }}: <strong>{{ $selectedVehicle->registration_number }}</strong> · {{ trim($selectedVehicle->make.' '.$selectedVehicle->model) }}</span>
                @else<span>{{ __('All registered vehicles for this customer') }}</span>@endif
            </div>
        </div>
        <div class="r31-actions">
            <a class="btn secondary" href="{{ route('ccs.customers.show',$scope) }}">{{ __('Customer Profile') }}</a>
            <a class="btn secondary" target="_blank" rel="noopener" href="{{ route('ccs.customers.serial-records',$scope+['print'=>1]) }}">{{ __('Print / Save as PDF') }}</a>
        </div>
    </div>
    @foreach([['parts',$partRecords],['battery',$batteryRecords]] as [$kind,$group])
    <section class="r31-panel" aria-labelledby="r31-title-{{ $kind }}">
        <div class="r31-panel-head">
            <div class="r31-title">
                @if($kind==='parts')
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7l9-5 9 5v10l-9 5-9-5z M3 7l9 5 9-5 M12 12v10 M7.5 4.5l9 5"/></svg>
                @else
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="6" width="18" height="12" rx="2"/><path d="M22 10v4 M6 12h4 M8 10v4 M14 12h3"/></svg>
                @endif
                <h2 id="r31-title-{{ $kind }}">{{ $kind==='parts' ? __('Parts Serial Records') : __('Battery Module Serial Records') }}</h2>
            </div>
            <span class="r31-count">{{ $group->total() }} {{ __('records') }}</span>
        </div>
        @if($group->count())
        <div class="r31-scroll" tabindex="0" role="region" aria-label="{{ $kind==='parts' ? __('Parts serial table') : __('Battery module serial table') }}">
            <table class="r31-table">
                <thead><tr>
                    <th scope="col">{{ __('No.') }}</th>
                    <th scope="col">{{ __('Part / Module') }}</th>
                    <th scope="col">{{ __('Serial Number') }}</th>
                    @if(!$selectedVehicle)<th scope="col">{{ __('Vehicle') }}</th>@endif
                    @if($kind==='battery')<th scope="col">{{ __('Position') }}</th><th scope="col">{{ __('Voltage') }}</th>@endif
                    <th scope="col">{{ __('Condition') }}</th><th scope="col">{{ __('Year') }}</th>
                    <th scope="col">{{ __('Job No.') }}</th><th scope="col">{{ __('Recorded Date') }}</th><th scope="col">{{ __('Record') }}</th>
                </tr></thead>
                <tbody>
                @foreach($group as $row)
                    <tr>
                        <td>{{ $group->firstItem()+$loop->index }}</td>
                        <td class="r31-part">{{ $row->part_name }}@if($kind==='battery')<span class="r31-secondary">{{ $row->source==='battery_module' ? __('Service reading') : __('Invoice module') }}</span>@endif</td>
                        <td class="r31-serial">{{ $row->serial_number }}</td>
                        @if(!$selectedVehicle)<td><strong>{{ $row->registration_number }}</strong><span class="r31-secondary">{{ trim($row->make.' '.$row->model) }}</span></td>@endif
                        @if($kind==='battery')<td>{{ $row->position ?? '—' }}</td><td class="r31-nowrap">{{ $row->voltage===null ? '—' : $row->voltage.' V' }}</td>@endif
                        <td>{{ $row->item_condition ?: '—' }}</td><td>{{ $row->item_year ?: '—' }}</td>
                        <td><a class="r31-job" href="{{ route('ccs.jobs.card',$row->job_id) }}">{{ $row->job_number }}</a></td>
                        <td>@if($row->recorded_at){{ substr((string)$row->recorded_at,0,10) }}@if(strlen((string)$row->recorded_at)>10)<span class="r31-secondary">{{ substr((string)$row->recorded_at,11,5) }}</span>@endif @else — @endif</td>
                        <td><a class="btn secondary small" href="{{ $row->source==='battery_module' ? route('ccs.jobs.battery',['id'=>$row->job_id,'record'=>$row->service_id]) : route('ccs.jobs.battery',$row->job_id) }}">{{ __('View') }}</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div class="r31-empty">{{ $kind==='parts' ? __('No parts serials recorded.') : __('No battery module serials recorded.') }}</div>
        @endif
        @if($group->hasPages() || $group->count())
            <div class="r31-footer">
                <span>{{ __('Showing') }} {{ $group->firstItem()??0 }}–{{ $group->lastItem()??0 }} {{ __('of') }} {{ $group->total() }}</span>
                @if($group->hasPages())
                    <div class="r31-pages">
                        @if($group->previousPageUrl())<a class="btn secondary small" href="{{ $group->previousPageUrl() }}#r31-title-{{ $kind }}">{{ __('Previous') }}</a>@else<button class="btn small" type="button" disabled>{{ __('Previous') }}</button>@endif
                        <strong>{{ $group->currentPage() }} / {{ $group->lastPage() }}</strong>
                        @if($group->nextPageUrl())<a class="btn secondary small" href="{{ $group->nextPageUrl() }}#r31-title-{{ $kind }}">{{ __('Next') }}</a>@else<button class="btn small" type="button" disabled>{{ __('Next') }}</button>@endif
                    </div>
                @endif
            </div>
        @endif
    </section>
    @endforeach
</div>

@else
<style>
#ccs-r30-serials{display:grid;gap:16px;min-width:0}
#ccs-r30-serials .r30-serial-head{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap;margin-bottom:0}
#ccs-r30-serials .r30-serial-head .actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
#ccs-r30-serials .r30-serial-head p{font-size:15px;line-height:1.6;margin:5px 0;color:var(--muted);overflow-wrap:anywhere}
#ccs-r30-serials .r30-serial-filter{margin:0;padding:16px;display:grid;gap:12px}
#ccs-r30-serials .r30-serial-search{display:grid;grid-template-columns:minmax(0,1fr) auto auto;align-items:end;gap:10px}
#ccs-r30-serials .r30-serial-search label{display:grid;gap:7px;margin:0;font-size:15px;font-weight:650;min-width:0}
#ccs-r30-serials .r30-serial-search input{width:100%;min-width:0;margin:0;font-size:16px}
#ccs-r30-serials .r30-serial-search button,#ccs-r30-serials .r30-serial-search a{margin:0;min-height:40px;display:inline-flex;align-items:center;justify-content:center}
#ccs-r30-serials .r30-serial-hint{margin:0;color:var(--muted);font-size:14px;line-height:1.5}
#ccs-r30-serials .r30-scope{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:10px 12px;border:1px solid var(--line);border-radius:9px;font-size:15px}
#ccs-r30-serials .r30-scope span{color:var(--muted)}
#ccs-r30-serials .directory-panel{margin:0;min-width:0}
#ccs-r30-serials .v68-record-card{min-width:0;overflow-wrap:anywhere}
#ccs-r30-serials .v68-record-card h2{font-size:17px}
#ccs-r30-serials .v68-record-card small{font-size:14px;color:var(--muted)}
#ccs-r30-serials .r30-customer{display:grid;gap:4px;border-bottom:1px solid var(--line);padding:0 0 12px;margin-bottom:12px}
#ccs-r30-serials .r30-customer a{font-size:15px;font-weight:650;overflow-wrap:anywhere}
#ccs-r30-serials .r30-card-links{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}
#ccs-r30-serials .r30-empty{text-align:center;padding:32px 16px;color:var(--muted);grid-column:1/-1}
#ccs-r30-serials .r30-empty strong{display:block;font-size:17px;color:var(--ink);margin-bottom:6px}
@media(max-width:640px){#ccs-r30-serials .r30-serial-search{grid-template-columns:1fr 1fr}#ccs-r30-serials .r30-serial-search label{grid-column:1/-1}#ccs-r30-serials .r30-serial-head .actions{width:100%}}
</style>
<div id="ccs-r30-serials">
<div class="directory-head r30-serial-head">
    <div>
        <h1>{{ $customer ? __('Customer Serial Records') : __('All Customer Serials') }}</h1>
        @if($customer)<p>{{ $customer->name }} · {{ $customer->customer_code }} @if($customer->phone) · {{ $customer->phone }} @endif</p>
        @else<p>{{ __('Search installed battery modules and finalized invoice parts across registered customers.') }}</p>@endif
    </div>
    <div class="actions">
        @if($customer)
        <a class="btn secondary" href="{{ route('ccs.customers.show',$scope) }}">{{ __('Customer Profile') }}</a>
        <a class="btn secondary" href="{{ route('ccs.serial-records.index') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-search"/></svg> {{ __('All Customer Serials') }}</a>
        <a class="btn secondary" href="{{ route('ccs.warranties',['customer_id'=>$customer->id]) }}">{{ __('Customer Warranties') }}</a>
        <a class="btn" target="_blank" rel="noopener" href="{{ route($recordsRoute,$scope+['serial'=>$serial,'print'=>1]) }}">{{ __('Print / Save as PDF') }}</a>
        @else
        <a class="btn secondary" href="{{ route('ccs.customers') }}">{{ __('Customers') }}</a>
        @endif
    </div>
</div>
<section class="card r30-serial-filter">
    @if($customer)
    <div class="r30-scope"><span>{{ __('Customer') }}:</span><strong>{{ $customer->name }}</strong><span>{{ __('Vehicle') }}:</span><strong>{{ $selectedVehicle ? trim($selectedVehicle->registration_number.' · '.$selectedVehicle->make.' '.$selectedVehicle->model) : __('All vehicles for this customer') }}</strong></div>
    @endif
    <form class="r30-serial-search" method="GET" action="{{ $resetUrl }}">
        @if($selectedVehicle)<input type="hidden" name="vehicle_id" value="{{ $selectedVehicle->id }}">@endif
        @if($customer)
        <label for="r30-serial-search">{{ __('Search Exact Serial') }}<input id="r30-serial-search" name="serial" type="search" maxlength="100" value="{{ $serial }}" autocomplete="off" placeholder="{{ __('Actual serial number') }}"></label>
        @else
        <label for="r30-serial-search">{{ __('Search all customer serials') }}<input id="r30-serial-search" name="q" type="search" maxlength="150" value="{{ $q }}" autocomplete="off" placeholder="{{ __('Customer name, ID, phone, plate or serial number') }}"></label>
        @endif
        <button type="submit" class="btn primary">{{ __('Search') }}</button><a class="btn secondary" href="{{ $resetUrl }}">{{ __('Reset') }}</a>
    </form>
    <p class="r30-serial-hint">{{ $customer ? ($selectedVehicle ? __('Only this customer and selected vehicle. Reset clears the serial search, not the vehicle selection.') : __('Only this customer and their registered vehicles.')) : __('Search by customer, vehicle, serial, part or job number. Repeated serials may represent different service visits.') }}</p>
</section>
<section class="directory-panel">
    <h2 class="directory-section-title">{{ __('Serial Records') }} · {{ $records->total() }}</h2>
    <div class="v68-serial-grid">
    @forelse($records as $row)
        <article class="v68-record-card">
            @if(!$customer)
            <div class="r30-customer"><small>{{ __('Customer') }}</small><a href="{{ route('ccs.customers.show',['id'=>$row->customer_id,'vehicle_id'=>$row->vehicle_id]) }}">{{ $row->customer_name }}</a><small>{{ $row->customer_code }} @if($row->customer_phone) · {{ $row->customer_phone }} @endif</small></div>
            @endif
            <div class="v68-card-head"><div class="v68-person"><span class="v68-avatar" aria-hidden="true">▣</span><div><h2>{{ $row->part_name }}</h2><small>{{ $row->serial_number }}</small></div></div></div>
            <div class="v68-card-facts"><div><small>{{ __('Vehicle') }}</small><strong>{{ $row->registration_number }}</strong><small>{{ $row->make }} {{ $row->model }}</small></div><div><small>{{ __('Job No:') }} / {{ __('Service Date:') }}</small><strong>{{ $row->job_number }}</strong><small>{{ $row->recorded_at ?: '—' }}</small></div></div>
            <div class="v68-serial-reading"><small>{{ __('Reading / Details') }}</small><br>
            @if($row->source==='battery_module')
                {{ __('Module Position') }} {{ $row->position }} · {{ $row->voltage === null ? __('Unmeasured') : $row->voltage.' V' }}<br><small>{{ __('Battery service reading') }}</small>
            @else
                @if($row->is_battery_module){{ __('Measured voltage not recorded') }} @endif @if($row->item_condition){{ __('Condition') }}: {{ $row->item_condition }} @endif @if($row->item_year) · {{ __('Year') }}: {{ $row->item_year }} @endif @if(!$row->is_battery_module && !$row->item_condition && !$row->item_year){{ __('Finalized invoice part') }}@endif
            @endif
            </div>
            <div class="r30-card-links">
                @if(!$customer)<a class="btn secondary" href="{{ route('ccs.customers.serial-records',['id'=>$row->customer_id,'vehicle_id'=>$row->vehicle_id]) }}">{{ __('View Vehicle Serials') }}</a>@endif
                <a class="btn secondary" href="{{ $row->source==='battery_module' ? route('ccs.jobs.battery',['id'=>$row->job_id,'record'=>$row->service_id]) : route('ccs.jobs.battery',$row->job_id) }}">{{ __('Service / Parts Record') }} →</a>
            </div>
        </article>
    @empty
        <div class="r30-empty"><strong>{{ __('No serial records found') }}</strong>{{ __('Try another search, or check whether serials have been recorded for this vehicle.') }}</div>
    @endforelse
    </div>
    <div class="directory-footer"><span>{{ $records->firstItem()??0 }}–{{ $records->lastItem()??0 }} / {{ $records->total() }}</span>{{ $records->links() }}</div>
</section>
</div>
@endif
@endsection
