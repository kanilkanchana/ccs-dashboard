@extends('ccs.layout')
@section('title',__('Job Cards'))
@section('body-class','ccs-jobs-page r4-jobs-page')
@section('content')


@include('ccs.partials.jobs-board')
<style id="ccs-r93-job-review-style">
/* R93: one responsive drawer, using existing light/dark theme tokens. */
.r4-jobs-page .ccs-job-review:not([hidden]){overflow:hidden;overscroll-behavior:contain;}
html:has(.ccs-job-review:not([hidden]) .r93-job-side),body:has(.ccs-job-review:not([hidden]) .r93-job-side){overflow:hidden!important;}
body.ccs-v2-live #ccsPageContent .ccs-job-review .r93-job-side,.r4-jobs-page .ccs-job-review .r93-job-side{
    box-sizing:border-box;position:relative;display:block;width:min(1000px,100%)!important;max-width:100%!important;height:100%;max-height:100dvh!important;min-width:0;min-height:0;overflow-x:hidden!important;overflow-y:auto!important;overscroll-behavior:contain;scrollbar-gutter:stable;padding:clamp(14px,2vw,25px)!important;border-radius:16px 0 0 16px;}
.r93-job-side,.r93-job-side *{box-sizing:border-box;}
.r93-job-side{--r93-border:var(--v2-line,var(--line,#414145));--r93-text:var(--v2-ink,var(--ink,#eee));--r93-muted:var(--v2-muted,var(--muted,#9ca3af));--r93-panel:var(--v2-panel,var(--panel,#18181b));--r93-bg:var(--v2-bg,var(--bg,#111114));}
.r93-review-top,.r93-section-head,.r93-part-top,.r93-part-bottom{display:flex;justify-content:space-between;align-items:center;gap:10px;}
.r93-review-top{margin-bottom:13px;}.r93-review-top .r93-back{display:inline-flex;gap:8px;align-items:center;white-space:nowrap;}.r93-kicker{color:var(--r93-muted);font-size:11px;font-weight:750;letter-spacing:.07em;text-transform:uppercase;}
.r93-overview{padding:16px;border:1px solid var(--r93-border);border-radius:12px;background:var(--r93-bg);margin-bottom:16px;min-width:0;}
.r93-overview .job-side-top{margin-bottom:9px;}.r93-overview h2{font-size:clamp(20px,2.2vw,26px)!important;line-height:1.25;margin:4px 0 6px!important;overflow-wrap:anywhere;}.r93-overview .job-customer-box{display:flex;align-items:baseline;justify-content:space-between;gap:6px 16px;flex-wrap:wrap;margin:12px 0 0!important;padding:10px 12px!important;}.r93-overview .job-customer-box strong{color:var(--r93-text);overflow-wrap:anywhere;}.r93-overview .job-customer-box small{white-space:normal;overflow-wrap:anywhere;}.r93-diagnosis{padding-top:12px;}.r93-diagnosis p{margin:5px 0 0!important;white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.5;}
.r93-workspace-grid{display:grid;grid-template-columns:minmax(255px,.86fr) minmax(0,1.2fr);grid-template-areas:"support main";gap:16px;align-items:start;min-width:0;}.r93-main{grid-area:main;}.r93-support{grid-area:support;}.r93-main,.r93-support{display:grid;gap:14px;min-width:0;align-content:start;}
.r93-section{padding:15px;border:1px solid var(--r93-border);border-radius:12px;background:var(--r93-panel);min-width:0;}.r93-section h3{color:var(--r93-text);font-size:16px;line-height:1.35;margin:0 0 8px;font-weight:750;}.r93-section-head h3{margin:0;}.r93-help{color:var(--r93-muted);font-size:12px;line-height:1.5;margin:4px 0 12px;}.r93-section form{margin:0;}.r93-status-section form>label:first-of-type{margin-top:6px;}.r93-status-section form select,.r93-status-section form textarea,.r93-status-section form input:not([type=checkbox]):not([type=hidden]){max-width:100%;min-width:0;}.r93-status-section details{margin-top:12px;padding:9px 0;border-top:1px solid var(--r93-border);}.r93-status-section summary{cursor:pointer;line-height:1.45;}.r93-status-section form button[type=submit]{min-height:42px;white-space:normal;}
.r93-job-side .r93-document-actions{display:grid!important;grid-template-columns:minmax(0,1fr);gap:8px;margin:10px 0 0!important;}.r93-job-side .r93-document-actions a{display:flex!important;align-items:center;justify-content:flex-start;gap:9px;width:100%;min-height:41px;padding:9px 12px!important;white-space:normal!important;text-align:left;line-height:1.35;border-radius:8px!important;overflow-wrap:anywhere;font-size:13px!important;}.r93-document-actions a::before{content:"";display:inline-block;flex:0 0 15px;height:17px;border:1.5px solid currentColor;border-radius:2px;background:linear-gradient(currentColor,currentColor) center 6px/7px 1px no-repeat,linear-gradient(currentColor,currentColor) center 10px/7px 1px no-repeat;opacity:.8;}.r93-count{flex-shrink:0;border-radius:6px;padding:3px 7px;background:var(--r93-bg);border:1px solid var(--r93-border);color:var(--r93-muted);font-size:11px;white-space:nowrap;}.r93-part-list{display:grid;gap:9px;min-width:0;}.r93-part{border:1px solid var(--r93-border);background:var(--r93-bg);border-radius:9px;padding:10px;min-width:0;font-size:13px;}.r93-part-top{align-items:start;}.r93-part-top strong,.r93-part-serial b{overflow-wrap:anywhere;min-width:0;}.r93-part-serial{display:grid;gap:3px;padding:9px 0;}.r93-part-serial b{font-family:ui-monospace,monospace;font-size:13px;}.r93-part-bottom{border-top:1px solid var(--r93-border);padding-top:8px;flex-wrap:wrap;font-size:12px;}.r93-part-state{color:var(--r93-muted);}.r93-empty{border:1px dashed var(--r93-border);border-radius:8px;text-align:center;margin:0;padding:17px 9px;color:var(--r93-muted);font-size:13px;}
.r93-job-side .r93-payment-summary{border:0!important;margin:0!important;padding:0!important;}.r93-payment-summary .r93-payment-heading{margin:0 0 6px!important;flex-wrap:wrap;}.r93-payment-heading h3{margin:0;}.r93-pay-status{display:inline-flex;border:1px solid var(--r93-border);border-radius:6px;padding:4px 8px;font-size:12px;}.r93-pay-paid{color:#198754;border-color:#198754;background:#19875419;}.r93-pay-partial{color:#b7791f;border-color:#b7791f;background:#b7791f1c;}.r93-pay-due{color:#dc5353;border-color:#dc5353;background:#dc53531c;}.r93-pay-draft{color:var(--r93-muted);}.r93-job-side .r93-payment-summary .job-primary{display:flex;justify-content:center;align-items:center;text-align:center;min-height:42px;margin-top:12px;white-space:normal;}
@media(max-width:760px){.r93-workspace-grid{grid-template-columns:minmax(0,1fr);grid-template-areas:"main" "support";gap:12px;}.r93-main,.r93-support{gap:12px;}.r93-section{padding:12px;}.r93-overview{padding:12px;}.r93-job-side{border-radius:0!important;}.r93-kicker{display:none;}}
@media print{#ccs-r93-job-review-style{display:none;}}
</style>
<div class="ccs-job-review" @if(!request()->filled('job_id')) hidden @endif>
<aside class="job-side r93-job-side" id="jobWorkspaceDetail" tabindex="-1">

@if($selectedJob)
<div class="r93-review-top"><a class="btn secondary r93-back" href="{{ route('ccs.jobs', request()->except(['job_id','move_to'])) }}"><span aria-hidden="true">&#8592;</span> {{ __('Back to board') }}</a><span class="r93-kicker">{{ __('Job overview') }}</span></div>
@php($selectedInvoice=$invoiceSummaries->get($selectedJob->id))
<!-- CCS_CARE_V3_JOB_LIST -->@include('ccs.partials.care-icon',['careKind'=>'status','careId'=>$selectedJob->id])
<div class="r93-overview"><div class="job-side-top"><strong style="color:#edd06a">{{ $selectedJob->job_number }}</strong><span class="job-state job-state-{{ $selectedJob->status }}">{{ __($statusLabels[$selectedJob->status]??$selectedJob->status) }}</span></div><h2>{{ $selectedJob->make }} {{ $selectedJob->model }}</h2><small>{{ $selectedJob->registration_number }} · {{ $selectedJob->mileage_at_service_km===null?'—':number_format($selectedJob->mileage_at_service_km) }} km</small><div class="job-customer-box"><strong>{{ $selectedJob->customer_name }}</strong><small>{{ $selectedJob->phone }}</small></div><div class="r93-diagnosis"><small>{{ __('Diagnosis / complaint') }}</small><p>{{ $selectedJob->complaint ?: __('Not recorded') }}</p></div></div>

<div class="r93-workspace-grid">
<div class="r93-main">
<section class="r93-section r93-status-section" aria-label="Repair status and technician">
<h3>{{ __('Repair & Technician') }}</h3>
<form method="POST" action="{{ route('ccs.jobs.status',$selectedJob->id) }}" data-ccs-repair-save="status" data-ccs-initial-status="{{ $selectedJob->status }}" data-ccs-job-version="{{ app(\App\Services\CcsRuleGuard::class)->version(['repair_jobs',$selectedJob->id]) }}">
@csrf
<div class="notice danger" data-ccs-job-errors role="alert" tabindex="-1" hidden></div>
@if($selectedJob->status==='completed')
<label>{{ __('Repair Status') }}</label><input value="{{ __('Completed') }}" readonly><input type="hidden" name="status" value="completed"><small class="sub">{{ __('Completed status is locked.') }}</small>
@else
<label for="r24-repair-status">{{ __('Repair Status') }}</label><select id="r24-repair-status" name="status" required>
@if(!isset($manualStatusLabels[$selectedJob->status]))
<option value="{{ $selectedJob->status }}" selected>{{ __('Keep current status') }}</option>
@endif
@foreach($manualStatusLabels as $value=>$label)
<option value="{{ $value }}" @selected($selectedJob->status===$value)>{{ __($label) }}</option>
@endforeach
</select><small class="sub">{{ __('Choose Ready before billing. Delivered and Closed are for the end of the workshop visit.') }}</small>@endif<label>{{ __('Technician') }}</label>@include('ccs.partials.employee-select', ['employeeName'=>$selectedJob->technician_name])<details data-ccs-completion>
    <summary>{{ __('Diagnosis / Findings') }} · {{ __('Completion checks') }}</summary>
    <label>{{ __('Diagnosis / Findings') }}<textarea name="diagnosis" maxlength="5000">{{ old('diagnosis',$selectedJob->diagnosis) }}</textarea></label>
    <label><input type="checkbox" name="rules_completion_check" value="1" style="width:auto" @checked(old('rules_completion_check'))> {{ __('Confirm that work and test results have been reviewed') }}</label>
@if($selectedJob->status!=='completed')<label>Reason for reopening<input name="rules_reason" minlength="5" maxlength="500"></label>@endif</details><button type="submit" style="margin-top:12px;width:100%">{{ __('Save Status & Technician') }}</button></form>
</section>
<section class="r93-section r93-payment">
<div class="job-payment-summary r93-payment-summary"><div class="r93-payment-heading"><h3>{{ __('Payment Summary') }}</h3><small>{{ __('Payment Status') }}</small></div>
@if($selectedInvoice)
<strong class="r93-pay-status r93-pay-{{ $selectedInvoice->status==='draft'?'draft':($selectedInvoice->due_lkr<=0?'paid':($selectedInvoice->paid_lkr>0?'partial':'due')) }}">{{ __($selectedInvoice->status==='draft'?'Draft':($selectedInvoice->due_lkr<=0?'Paid':($selectedInvoice->paid_lkr>0?'Partially Paid':'Due'))) }}</strong><div><span>{{ __('Total') }}</span><strong>Rs. {{ number_format($selectedInvoice->total_lkr,2) }}</strong></div><div><span>{{ __('Paid') }}</span><span>Rs. {{ number_format($selectedInvoice->paid_lkr,2) }}</span></div><div><span>{{ __('Balance Due') }}</span><strong>Rs. {{ number_format($selectedInvoice->due_lkr,2) }}</strong></div><a class="job-primary" href="{{ route('ccs.invoices.show',$selectedInvoice->id) }}">{{ __('Open Invoice / Payment') }} →</a>
@else
<p>{{ __('Not billed') }}</p>
@endif
</div>
</section>
</div>
<div class="r93-support">
<section class="r93-section r93-documents">
<h3>{{ __('Job Card & Documents') }}</h3>
<p class="r93-help">{{ __('Open the record, view or download the job card, and manage service records.') }}</p>
<div class="job-side-actions r93-document-actions"><a class="btn secondary" href="{{ route('ccs.jobs.card',$selectedJob->id) }}">{{ __('Open Job Card') }} →</a>
@if(!str_starts_with($selectedJob->job_number,'CCS-POS-'))<a class="btn secondary" target="_blank" rel="noopener" href="{{ route('ccs.jobs.document',$selectedJob->id) }}">View A4 Job Card</a><a class="btn secondary" href="{{ route('ccs.jobs.document',['id'=>$selectedJob->id,'download'=>1]) }}">Download Job Card PDF</a>@endif
<a class="btn secondary" href="{{ route('ccs.jobs.battery',$selectedJob->id) }}">Battery Module &amp; Service Records</a>
</div>
</section>
<section class="r93-section r93-linked" aria-labelledby="r93-linked-title">
    <div class="r93-section-head"><h3 id="r93-linked-title">{{ __('Linked Parts / Serials') }}</h3><span class="r93-count">{{ $linkedParts->get($selectedJob->id,collect())->count() }}</span></div>
    <p class="r93-help">{{ __('Parts and serial numbers recorded for this job.') }}</p>
    <div class="r93-part-list">
    @forelse($linkedParts->get($selectedJob->id,collect()) as $part)
        <article class="r93-part">
            <div class="r93-part-top"><strong>{{ $part->description }}</strong><span class="r93-count">{{ __('Qty') }} {{ $part->quantity }}</span></div>
            <div class="r93-part-serial"><small>{{ __('Serial number') }}</small><b>{{ $part->serial_number ?: '—' }}</b></div>
            <div class="r93-part-bottom"><a href="{{ route('ccs.invoices.show',$part->invoice_id) }}">{{ $part->invoice_number }}</a><span class="r93-part-state">{{ __($part->status==='draft'?'Draft / Reserved':'Finalized') }}</span></div>
        </article>
    @empty
        <p class="r93-empty">{{ __('No billed parts yet.') }}</p>
    @endforelse
    </div>
</section>
</div>
</div>
@else
<p>{{ __('Create or select a job to view its details.') }}</p>
@endif
</aside></div>
<dialog id="newJobDialog" class="job-detail-dialog ccs-intake wizard r4-intake" aria-labelledby="ccsIntakeTitle"><form id="ccsIntakeForm" class="rj-form" data-ccs-repair-save="new" method="POST" action="{{ route('ccs.jobs.save') }}" novalidate>
@csrf
<header class="wizardhead">
    <div class="wizardtitle"><div><div class="eyebrow">{{ __('WORKSHOP INTAKE') }}</div><h1 id="ccsIntakeTitle">{{ __('Create Job Card') }}</h1></div><div class="wizardmeta"><div><small>{{ __('JOB #') }}</small><b>{{ __('New') }}</b></div><div><small>{{ __('CUSTOMER / VEHICLE') }}</small><b id="r4IntakeMeta">—</b></div><button type="button" id="closeNewJob" class="iconbtn" aria-label="{{ __('Close job editor') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-x"/></svg></button></div></div>
    <div class="jc-top-status-bar"><div class="jc-top-status-control"><label>{{ __('Workshop Status') }}</label><b>{{ __('Pending') }}</b></div></div>
    <nav class="wizardsteps" aria-label="{{ __('Job card steps') }}">
    @foreach(['Vehicle & Diagnosis','Service Details','Summary'] as $step)<button class="wizard-step" type="button" data-intake-step="{{ $loop->index }}"><span>0{{ $loop->iteration }}</span>{{ __($step) }}</button>@endforeach
    </nav>
</header>
<div class="ccs-intake-body wizardbody">
    <div class="notice danger" data-ccs-job-errors role="alert" tabindex="-1" hidden></div>
    <section class="wizard-pane" data-intake-panel>
        @if($repeatJob)
            <div class="card wizard-card" style="margin-bottom:12px">
                <strong>{{ __('Previous job') }}: <a class="link" href="{{ route('ccs.jobs.card',$repeatJob->id) }}" target="_blank" rel="noopener">{{ $repeatJob->job_number }}</a></strong>
                <p class="sub">{{ __('Review the copied details for this new visit. Previous approvals, payments and repair records are not copied.') }}</p>
            </div>
        @endif
        <div class="ccs-intake-columns grid equal">
            <section class="ccs-intake-box card wizard-card"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-car"/></svg> {{ __('Vehicle & customer details') }}</h3>
<div class="wide"><label for="rj_vehicle_query">{{ __('Customer / Vehicle *') }}</label><div class="rj-vehicle-search"><input id="rj_vehicle_query" maxlength="150" autocomplete="off" placeholder="{{ __('Enter customer ID, phone, number plate or car model') }}"><button id="rj_vehicle_search" type="button">{{ __('Search') }}</button></div><p id="rj_vehicle_selected" class="rj-help" aria-live="polite"></p><select id="rj_vehicle" name="vehicle_id" hidden aria-hidden="true"><option value=""></option>
@foreach($vehicles as $v)
<option value="{{ $v->id }}" data-plate="{{ $v->registration_number }}" data-customer-code="{{ $v->customer_code }}" data-phone="{{ $v->phone }}" data-mileage="{{ $v->current_mileage_km }}" data-r32-customer="{{ $v->customer_name }}" data-r32-model="{{ trim($v->make.' '.$v->model) }}" @selected($intakeVehicleId==$v->id)>{{ $v->registration_number }} · {{ $v->customer_name }} · {{ $v->make }} {{ $v->model }}</option>
@endforeach
</select><small><a href="{{ route('ccs.customers',['register'=>1]) }}" target="_blank" rel="noopener">{{ __('+ Register Customer / Vehicle') }}</a></small></div><div class="info-grid" id="ccsIntakeVehicle">{{ __('Select a customer vehicle to begin.') }}</div></section>
<section class="ccs-intake-box card wizard-card"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-jobs"/></svg> {{ __('Diagnosis & assignment') }}</h3><div><label>{{ __('Mileage (km)') }}</label><input name="mileage_at_service_km" type="number" min="0" max="2000000" id="rj_mileage" value="{{ old('mileage_at_service_km') }}" placeholder="{{ __('Enter current odometer reading') }}"><small id="rj_mileage_reference" class="rj-help"></small></div>
<div><label>{{ __('Technician') }}</label>@include('ccs.partials.employee-select', ['employeeName'=>null])</div><div class="wide"><label>{{ __('Customer Complaint / Symptoms *') }}</label><textarea name="complaint" required maxlength="5000">{{ old('complaint',$repeatJob?->complaint) }}</textarea></div><details class="rules104-options">
    <summary>{{ __('Validation confirmations / Rules') }}</summary>
    <label for="ccsIntakeOdometerReason">{{ __('Odometer correction reason (optional)') }}</label>
    <input id="ccsIntakeOdometerReason" name="rules_reason" maxlength="500" value="{{ old('rules_reason') }}" placeholder="{{ __('Leave blank unless correcting mileage') }}" aria-describedby="ccsIntakeOdometerHelp">
    <small id="ccsIntakeOdometerHelp" class="sub">{{ __('Only required when the entered mileage is lower than the previous recorded mileage.') }}</small>
    <label><input type="checkbox" name="rules_active_job" value="1" style="width:auto" @checked(old('rules_active_job'))> {{ __('Create another active job: I checked the existing open job.') }}</label>
</details><input type="hidden" name="create_job" value="1">
</section></div></section>
    <section data-intake-panel hidden class="wizard-pane"><div class="card wizard-card ccs-intake-box"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-jobs"/></svg> {{ __('Service information') }}</h3><div class="job-field-grid">
<div><label>{{ __('Category') }}</label><select name="job_category"><option value="parts_other" @selected(old('job_category',$repeatJob?->job_category ?? 'parts_other')==='parts_other')>{{ __('Parts / Other Work') }}</option><option value="hybrid_battery" @selected(old('job_category',$repeatJob?->job_category)==='hybrid_battery')>{{ __('Hybrid Battery') }}</option><option value="abs_brakes" @selected(old('job_category',$repeatJob?->job_category)==='abs_brakes')>{{ __('ABS / Brakes') }}</option><option value="diagnostics" @selected(old('job_category',$repeatJob?->job_category)==='diagnostics')>{{ __('Vehicle Diagnostics / ECU') }}</option></select></div><div><label>{{ __('Service Type') }}</label><input name="service_type" maxlength="120" value="{{ old('service_type',$repeatJob?->service_type) }}" placeholder="{{ __('Can be completed later') }}"></div><div class="wide" style="grid-column:1/-1;min-width:0"><label for="ccsIntakeDiagnosis">{{ __('Fault / Warning Codes & Diagnosis / Findings') }}</label><textarea id="ccsIntakeDiagnosis" name="diagnosis" maxlength="5000" rows="4" placeholder="{{ __('Enter fault codes, symptoms and diagnostic findings together') }}">{{ trim((string) old('diagnosis','').(old('fault_codes') ? "\n\nFault / warning codes: ".old('fault_codes') : '')) }}</textarea><small class="sub">{{ __('Optional at intake. Diagnosis is required when completing a job.') }}</small></div><div><label>{{ __('Recommended Repair') }}</label><textarea name="recommended_work" maxlength="5000">{{ old('recommended_work',$repeatJob?->recommended_work) }}</textarea></div><div><label for="ccsIntakeApprovedWork">{{ __('Customer Approved Work') }}</label><select name="approved_work" id="ccsIntakeApprovedWork" aria-describedby="ccsIntakeApprovalHelp"><option value="" @selected(!in_array(strtolower(trim((string)old('approved_work',''))),['yes','no'],true))>{{ __('Select Yes or No') }}</option><option value="Yes" @selected(strtolower(trim((string)old('approved_work','')))==='yes')>{{ __('Yes') }}</option><option value="No" @selected(strtolower(trim((string)old('approved_work','')))==='no')>{{ __('No') }}</option></select><small id="ccsIntakeApprovalHelp" class="sub">{{ __('Leave unselected if approval has not been recorded yet.') }}</small><p class="sub" data-ccs-intake-legacy-approval @if(!old('approved_work') || in_array(strtolower(trim((string)old('approved_work',''))),['yes','no'],true)) hidden @endif style="white-space:pre-wrap;overflow-wrap:anywhere"><span>{{ __('Previous draft note (not an approval decision):') }} </span><span data-ccs-intake-legacy-note>{{ !in_array(strtolower(trim((string)old('approved_work',''))),['yes','no'],true) ? old('approved_work','') : '' }}</span><br>{{ __('Review this note and choose Yes or No if known. Copy any details you need to keep into Recommended Repair or Parts Notes.') }}</p></div><div><label>{{ __('Next Service Date') }}</label><input name="next_service_date" type="date" value="{{ old('next_service_date') }}"></div><div><label>{{ __('Next Service Mileage (km)') }}</label><input name="next_service_km" type="number" min="0" max="2000000" value="{{ old('next_service_km') }}"></div>
    </div>
<div class="r32-entry">
<style>
.r32-entry{min-width:0;margin:18px 0;padding:16px;border:1px solid var(--line,#3a3a40);border-radius:12px;background:var(--panel,#18181b)}
.r32-entry [hidden]{display:none!important}.r32-entry .r32-start{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}.r32-entry .r32-start h4{font-size:16px;margin:0 0 5px}.r32-entry .r32-desc{font-size:14px;color:var(--muted,#aaa);line-height:1.5;margin:0}.r32-entry .r32-start button{min-height:40px}.r32-sheet{margin-top:16px;padding:clamp(10px,2vw,22px);border:1px solid var(--line,#3a3a40);border-radius:10px;background:var(--bg,#101012);color:var(--ink,#eee);min-width:0}.r32-sheet-head{text-align:center;margin-bottom:18px}.r32-sheet-head strong{display:block;font-size:clamp(20px,3vw,29px);line-height:1.2}.r32-sheet-head span{display:block;margin-top:4px;font-size:18px;font-weight:700}.r32-info,.r32-columns{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;align-items:start}.r32-info{margin-bottom:20px}.r32-info dl{margin:0;min-width:0}.r32-info dl>div{display:flex;align-items:center;gap:8px;min-height:35px;border-bottom:1px dotted var(--line,#555);padding:5px 0}.r32-info dt{flex:0 0 105px;font-size:13px;font-weight:700}.r32-info dd{margin:0;min-width:0;flex:1;font-size:14px;overflow-wrap:anywhere}.r32-info input{max-width:100%;width:100%;margin:0!important}.r32-entry .r32-grid-wrap{min-width:0;overflow:auto}.r32-entry table.r32-modules{border-collapse:collapse;table-layout:fixed;width:100%;min-width:260px;font-size:14px;background:var(--panel,#18181b)}.r32-entry .r32-modules th,.r32-entry .r32-modules td{border:1px solid var(--line,#555);padding:4px;text-align:left;vertical-align:middle}.r32-entry .r32-modules th{font-size:13px;color:var(--ink,#eee);font-weight:700;background:var(--bg,#101012)}.r32-entry .r32-modules th:first-child{width:12%}.r32-entry .r32-modules th:nth-child(2){width:25%}.r32-entry .r32-modules td:first-child{text-align:center;font-variant-numeric:tabular-nums}.r32-entry .r32-modules input,.r32-entry .r32-services input{box-sizing:border-box;width:100%;min-width:0;height:34px;padding:5px 7px;margin:0;border:1px solid transparent;border-radius:4px;background:var(--panel,#18181b);color:var(--ink,#eee);font-size:14px;box-shadow:none}.r32-entry .r32-modules input:focus,.r32-entry .r32-services input:focus{border-color:var(--accent,#f97316);outline:1px solid var(--accent,#f97316)}.r32-entry .r32-services{margin-top:10px}.r32-entry .r32-services label{display:grid;grid-template-columns:76px minmax(0,1fr);align-items:center;gap:6px;border-bottom:1px dotted var(--line,#555);margin:0;padding:4px 0;font-size:13px}.r32-entry .r32-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:16px}.r32-entry .r32-warning{margin-top:10px;color:var(--v2-red,#e44);font-weight:600;font-size:14px;overflow-wrap:anywhere}.r32-entry .r32-note{font-size:13px;color:var(--muted,#aaa);margin:12px 0 0;line-height:1.5}@media(max-width:720px){.r32-columns,.r32-info{grid-template-columns:1fr}.r32-entry{padding:10px}.r32-info dt{flex-basis:100px}.r32-entry .r32-start button{width:100%}}
</style>
<div class="r32-start"><div><h4>Battery Module &amp; Service Records</h4><p class="r32-desc" data-r32-status>No module or service details entered.</p></div><button type="button" class="btn secondary" data-r32-open aria-expanded="false" aria-controls="r32JobSheet">Battery Module &amp; Service Records</button></div>
<input type="hidden" name="r32_battery[vehicle_id]" value="{{ old('r32_battery.vehicle_id','') }}">
<section id="r32JobSheet" class="r32-sheet" hidden aria-label="Battery module and service record editor">
<div class="r32-sheet-head"><strong>C.C.S. Solutions</strong><span>Job Card</span></div>
<div class="r32-info"><dl>
<div><dt>Job No:</dt><dd>Assigned on save</dd></div>
<div><dt>Vehicle:</dt><dd data-r32-value="model">-</dd></div>
<div><dt>Vehicle No:</dt><dd data-r32-value="plate">-</dd></div>
<div><dt>Mileage:</dt><dd><input type="number" min="0" max="2000000" inputmode="numeric" data-r32-copy="mileage_at_service_km" aria-label="Mileage (km)" placeholder="km"></dd></div>
<div><dt>Customer Name:</dt><dd data-r32-value="customer">-</dd></div>
</dl><dl>
<div><dt>Date:</dt><dd data-r32-value="date">-</dd></div>
<div><dt>Time:</dt><dd data-r32-value="time">-</dd></div>
<div><dt>Nature of Job:</dt><dd><input type="text" maxlength="120" data-r32-copy="service_type" aria-label="Nature of job" placeholder="Repair / service"></dd></div>
<div><dt>Phone No:</dt><dd data-r32-value="phone">-</dd></div>
</dl></div>
<div class="r32-columns">
@foreach([[1,20],[21,34]] as [$first,$last])
<div class="r32-column"><div class="r32-grid-wrap"><table class="r32-modules"><thead><tr><th>No.</th><th>Voltage</th><th>Serial Number</th></tr></thead><tbody>
@for($position=$first;$position<=$last;$position++)
<tr data-r32-row="{{ $position }}"><td>{{ $position }}</td><td><input type="text" inputmode="decimal" maxlength="9" name="r32_battery[modules][{{ $position }}][voltage]" aria-label="Module {{ $position }} voltage" data-input-english autocomplete="off" value="{{ old('r32_battery.modules.'.$position.'.voltage','') }}"></td><td><input type="text" maxlength="100" name="r32_battery[modules][{{ $position }}][serial_number]" aria-label="Module {{ $position }} serial number" data-input-english autocomplete="off" value="{{ old('r32_battery.modules.'.$position.'.serial_number','') }}"></td></tr>
@endfor
</tbody></table></div>
@if($loop->last)<div class="r32-services">@for($service=1;$service<=6;$service++)<label>Service {{ $service }}:<input type="text" maxlength="120" name="r32_battery[services][{{ $service }}]" aria-label="Service {{ $service }}" value="{{ old('r32_battery.services.'.$service,'') }}"></label>@endfor</div>@endif
</div>
@endforeach
</div>
<p class="r32-note">Blank rows are allowed. A voltage reading needs a serial number. Serial numbers must be unique within this record. This sheet is saved only when you create the job. Customer and vehicle details are taken from the selected registered vehicle; job number and date/time are assigned on save.</p>
<div class="r32-foot"><span class="r32-desc" data-r32-count></span><button type="button" class="btn primary" data-r32-done>Done - keep in Job Card</button></div>
</section>
<div class="r32-warning" data-r32-warning role="alert" hidden></div>
</div>
<h3>{{ __('Parts notes') }}</h3>
<div class="wide"><label>{{ __('Parts Installed / Notes') }}</label><textarea name="parts_notes" maxlength="3000">{{ old('parts_notes') }}</textarea></div>
    <h3>{{ __('Labour details') }}</h3>
        <label for="ccsEstimatedMinutes">{{ __('Estimated time (minutes) — optional') }}</label>
        <input id="ccsEstimatedMinutes" name="estimated_minutes" type="number" inputmode="numeric" min="0" max="100000" value="{{ old('estimated_minutes') }}" placeholder="{{ __('Leave blank if unknown') }}">
    </div></section>
    <section data-intake-panel hidden class="wizard-pane"><div class="card wizard-card ccs-intake-box"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-jobs"/></svg> {{ __('Job Card Summary') }}</h3>
        <dl id="ccsIntakeSummary"></dl><p>The job number is assigned when you create the job.</p></div>
    </section>
</div>
<footer class="ccs-intake-actions wizardfoot">
    <div><button type="button" class="btn" id="ccsIntakeBack">Back</button></div>
    <div><button type="button" class="btn" id="ccsDraftSave">Save draft</button><small id="ccsDraftStatus" role="status"></small></div>
    <div><button type="button" class="btn primary" id="ccsIntakeNext">Next &rarr;</button>
    <button type="submit" class="btn primary" id="ccsIntakeSubmit" hidden>Create job</button></div>
</footer>
</form></dialog>
<dialog id="rjVehicleDialog" class="rj-vehicle-dialog" aria-labelledby="rjVehicleTitle">
    <div class="rj-vehicle-dialog-head">
        <h2 id="rjVehicleTitle">{{ __('Customer / Vehicle') }}</h2>
        <button type="button" id="rjVehicleClose">{{ __('Close') }}</button>
    </div>
    <div id="rjVehicleResults">
        <div id="rjVehicleMatches" class="rj-vehicle-matches"></div>
        <small id="rjVehicleMore"></small>
    </div>
    <form id="rjAddVehicle" method="POST" action="{{ route('ccs.vehicles.save') }}" hidden>
        @csrf
        <input type="hidden" name="customer_id">
        <input type="hidden" name="rules_submission">
        <input type="hidden" name="next_action" value="job">
        <p><strong id="rjVehicleOwner"></strong></p>
        <p>{{ __('This customer has no registered vehicle. Add a vehicle to continue with the job card.') }}</p>
        <label for="rjPlateKind">{{ __('Number plate type') }}</label>
        <select id="rjPlateKind" name="plate_kind">
            <option value="modern">{{ __('Modern') }}</option>
            <option value="old">{{ __('Old plate') }}</option>
            <option value="special">{{ __('Special plate') }}</option>
        </select>
        @include('ccs.partials.vehicle-fields')
        <div id="rjOldPlateFields" hidden>
            <label for="rjPlateReason">{{ __('Reason for old / special plate') }}</label>
            <input id="rjPlateReason" name="rules_reason" minlength="5" maxlength="500" disabled>
            <label><input name="rules_confirm" type="checkbox" value="1" disabled> {{ __('I verified the plate against the registration document') }}</label>
        </div>
        <ul id="rjVehicleErrors" role="alert" style="color:var(--danger, #ff8585)" hidden></ul>
        <div class="job-dialog-actions">
            <button id="rjVehicleBack" class="secondary" type="button">{{ __('Back to results') }}</button>
            <button id="rjVehicleSave" type="button">{{ __('Save Vehicle') }}</button>
        </div>
    </form>
</dialog>

<script>
(()=>{const dialog=document.getElementById('newJobDialog');document.getElementById('closeNewJob').onclick=()=>dialog.close();if({{ Illuminate\Support\Js::from((bool)old('create_job') || request()->boolean('new')) }})dialog.showModal();document.querySelector('.rj-form').addEventListener('submit',event=>{for(const input of event.currentTarget.querySelectorAll('input,select,textarea')){if(!input.checkValidity()){event.preventDefault();input.closest("[data-intake-panel]")?.dispatchEvent(new Event("ccs:intake-reveal"));const more=input.closest('details');if(more)more.open=true;input.reportValidity();break;}}});document.querySelectorAll('[data-job-url]').forEach(row=>{row.addEventListener('click',event=>{if(!event.target.closest('a,button,input,select'))location.href=row.dataset.jobUrl;});row.addEventListener('keydown',event=>{if((event.key==='Enter'||event.key===' ')&&event.target===row){event.preventDefault();location.href=row.dataset.jobUrl;}});});})();
</script>
<script>
(()=>{
 const $=id=>document.getElementById(id),query=$('rj_vehicle_query'),selected=$('rj_vehicle'),info=$('rj_vehicle_selected'),dialog=$('rjVehicleDialog'),button=$('rj_vehicle_search');
 const url={{ Illuminate\Support\Js::from(route('ccs.vehicles.search')) }};
 const addForm=$('rjAddVehicle'),results=$('rjVehicleResults'),matches=$('rjVehicleMatches');
 const errors=$('rjVehicleErrors'),saveVehicle=$('rjVehicleSave'),back=$('rjVehicleBack'),close=$('rjVehicleClose');
 const t=value=>window.ccsText?window.ccsText(value):value;
 const noVehicleMessage={{ Illuminate\Support\Js::from(match (app()->getLocale()) {
     'si', 'si_LK' => 'මෙම පාරිභෝගිකයාට වාහනයක් ලියාපදිංචි කර නැත.',
     'ta', 'ta_LK' => 'இந்த வாடிக்கையாளருக்கு வாகனம் பதிவு செய்யப்படவில்லை.',
     default => 'No vehicle is registered for this customer.',
 }) }};
 let version=0;
 const node=(tag,text)=>{const element=document.createElement(tag);element.textContent=text;return element;};
 const notice=node('div','');
 notice.className='rj-no-vehicle';
 notice.hidden=true;
 info.after(notice);
 function showNoVehicle(customer){
     const details=node('div',''),description=node('div',''),action=node('button',t('+ Add Vehicle'));
     description.setAttribute('role','status');
     description.append(node('strong',customer.customer_name),node('p',noVehicleMessage));
     details.append(description);
     action.type='button';
     action.addEventListener('click',()=>addVehicle(customer,true));
     notice.replaceChildren(details,action);
     notice.hidden=false;
     info.textContent='';
 }
 function choose(vehicle){const changed=selected.value!==String(vehicle.id);if(changed)$('rj_mileage').value='';let option=[...selected.options].find(option=>option.value===String(vehicle.id));if(!option){option=node('option','');option.value=vehicle.id;selected.append(option);}option.textContent=vehicle.registration_number+' · '+vehicle.customer_name+' · '+vehicle.make+' '+vehicle.model;option.dataset.plate=vehicle.registration_number||'';option.dataset.phone=vehicle.phone||'';option.dataset.r32Customer=vehicle.customer_name||'';option.dataset.r32Model=[vehicle.make,vehicle.model].filter(Boolean).join(' ');selected.value=String(vehicle.id);info.textContent=option.textContent+' · '+vehicle.customer_code+' · '+(vehicle.phone||'');$('rj_mileage_reference').textContent=vehicle.current_mileage_km===null||vehicle.current_mileage_km===undefined?'':t('Last recorded mileage')+': '+vehicle.current_mileage_km+' km';query.value=vehicle.registration_number;if(dialog.open)dialog.close();}
 function showResults(){
     addForm.hidden=true;
     results.hidden=false;
     $('rjVehicleTitle').textContent=t('Customer / Vehicle');
 }
 function syncPlateFields(){
     const needsReason=$('rjPlateKind').value!=='modern';
     $('rjOldPlateFields').hidden=!needsReason;
     addForm.elements.rules_reason.disabled=!needsReason;
     addForm.elements.rules_reason.required=needsReason;
     addForm.elements.rules_confirm.disabled=!needsReason;
 }
 $('rjPlateKind').addEventListener('change',syncPlateFields);
 function addVehicle(customer,fromInline=false){
     addForm.reset();
     back.hidden=fromInline;
     syncPlateFields();
     addForm.elements.rules_submission.value=crypto.randomUUID();
     addForm.elements.customer_id.value=customer.id;
     $('rjVehicleOwner').textContent=[customer.customer_name,customer.customer_code,customer.phone].filter(Boolean).join(' · ');
     errors.hidden=true;
     results.hidden=true;
     addForm.hidden=false;
     $('rjVehicleTitle').textContent=t('+ Add Vehicle');
     if(!dialog.open)dialog.showModal();
     addForm.elements.registration_number.focus();
 }
 function renderMatch(details,buttonText,onSelect){
     const row=node('div',''),select=node('button',t(buttonText));
     row.className='rj-vehicle-match';
     select.type='button';
     select.addEventListener('click',onSelect);
     row.append(details,select);
     matches.append(row);
 }
 async function search(){
     const value=query.value.trim();
     if(!value){info.textContent=t('Enter a customer name, ID, phone, plate or model first.');query.focus();return;}
     const current=++version;
     button.disabled=true;
     notice.hidden=true;
     info.textContent=t('Searching…');
     try{
         const params=new URLSearchParams({q:value,include_customers_without_vehicles:'1'});
         const response=await fetch(url+'?'+params,{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}});
         if(!response.ok)throw Error(t('Unable to search. Please try again.'));
         const body=await response.json();
         if(current!==version)return;
         const customers=body.customers_without_vehicles||[];
         if(!body.data.length&&!customers.length){selected.value='';info.textContent=t('No matching customer or registered vehicle found.');return;}
         if(body.auto_select&&!customers.length){choose(body.data[0]);return;}
         if(!body.data.length&&customers.length===1&&!body.has_more){
             showNoVehicle(customers[0]);
             return;
         }
         matches.replaceChildren();
         for(const vehicle of body.data){
             const details=node('div','');
             details.append(node('strong',vehicle.registration_number+' · '+vehicle.make+' '+vehicle.model),
                 node('div',vehicle.customer_name),node('small',[vehicle.customer_code,vehicle.phone,vehicle.manufacture_year].filter(Boolean).join(' · ')));
             renderMatch(details,'Select',()=>choose(vehicle));
         }
         for(const customer of customers){
             const details=node('div','');
             const state=node('div',noVehicleMessage);
             state.className='rj-no-vehicle-text';
             details.append(node('strong',customer.customer_name),
                 node('small',[customer.customer_code,customer.phone].filter(Boolean).join(' · ')),state);
             renderMatch(details,'+ Add Vehicle',()=>addVehicle(customer));
         }
         $('rjVehicleMore').textContent=body.has_more?t('More results are available. Narrow the search.'):'';
         info.textContent=t('Choose a customer or vehicle from the results.');
         showResults();
         if(!dialog.open)dialog.showModal();
     }catch(error){
         if(current===version)info.textContent=error.message;
     }finally{
         if(current===version)button.disabled=false;
     }
 }
 back.addEventListener('click',()=>{showResults();matches.querySelector('button')?.focus();});
 dialog.addEventListener('cancel',event=>{if(saveVehicle.disabled)event.preventDefault();});
 async function submitVehicle(){
     if(saveVehicle.disabled)return;
     errors.hidden=true;
     if(!addForm.reportValidity()){
         errors.replaceChildren(node('li',t('Check the highlighted vehicle fields.')));
         errors.hidden=false;
         return;
     }
     saveVehicle.disabled=back.disabled=close.disabled=true;
     saveVehicle.setAttribute('aria-busy','true');
     try{
         const response=await fetch(addForm.action,{method:'POST',body:new FormData(addForm),
             credentials:'same-origin',headers:{Accept:'application/json','X-CCS-Job-Vehicle':'1'}});
         if(response.status===422){
             const body=await response.json();
             const messages=Object.values(body.errors||{}).flat();
             errors.replaceChildren(...(messages.length?messages:[body.message||t('Check the vehicle details.')]).map(message=>node('li',message)));
             errors.hidden=false;
             return;
         }
         if(response.status===401||response.status===419){
             throw Error(t('Your session expired. Sign in again and retry.'));
         }
         if(!response.ok||!response.headers.get('Content-Type')?.includes('application/json')){
             throw Error(t('Unable to save the vehicle. Please try again.')+' ('+response.status+')');
         }
         const body=await response.json();
         if(!body.data?.id)throw Error(t('The server did not return the saved vehicle.'));
         choose(body.data);
         notice.hidden=true;
         const job=$('newJobDialog');
         if(!job.open)job.showModal();
         job.querySelector('[name="complaint"]')?.focus();
     }catch(error){
         errors.replaceChildren(node('li',error instanceof TypeError
             ?t('Unable to reach the server. Check your connection and retry.')
             :error.message));
         errors.hidden=false;
     }finally{
         saveVehicle.removeAttribute('aria-busy');
         saveVehicle.disabled=back.disabled=close.disabled=false;
     }
 }
 // This dialog handles its own validation and saves without leaving the job form.
 window.addEventListener('click',event=>{
     if(!saveVehicle.contains(event.target))return;
     event.preventDefault();
     event.stopImmediatePropagation();
     void submitVehicle();
 },true);
 window.addEventListener('submit',event=>{
     if(event.target!==addForm)return;
     event.preventDefault();
     event.stopImmediatePropagation();
     void submitVehicle();
 },true);
 addForm.addEventListener('keydown',event=>{
     if(event.key!=='Enter'||event.isComposing||!event.target.matches('input:not([type="checkbox"])'))return;
     event.preventDefault();
     void submitVehicle();
 });
 button.addEventListener('click',search);query.addEventListener('keydown',event=>{if(event.key==='Enter'){event.preventDefault();search();}});query.addEventListener('input',()=>{version++;button.disabled=false;notice.hidden=true;selected.value='';info.textContent='';$('rj_mileage_reference').textContent='';$('rj_mileage').value='';});$('rjVehicleClose').addEventListener('click',()=>dialog.close());
 if(selected.value){const option=selected.selectedOptions[0];info.textContent=option.textContent+' · '+option.dataset.customerCode+' · '+(option.dataset.phone||'');query.value=option.dataset.plate;$('rj_mileage_reference').textContent=option.dataset.mileage?t('Last recorded mileage')+': '+option.dataset.mileage+' km':'';}
 document.querySelector('.rj-form').addEventListener('submit',event=>{if(!selected.value){event.preventDefault();event.stopImmediatePropagation();info.textContent=t('Search and select the customer vehicle first.');query.focus();}},true);
})();
</script>
<script id="ccs-repair-job-async-save">
(() => {
    let saved = false;
    window.addEventListener('beforeunload', event => {
        if (saved) event.stopImmediatePropagation();
    }, true);

    function readyJob(form) {
        const target = form.elements.namedItem('status')?.value;
        return ['ready', 'completed', 'delivered', 'closed'].includes(target)
            && target !== form.dataset.ccsInitialStatus;
    }

    function showIssues(form, messages, keys = []) {
        const status = form.querySelector('[data-ccs-job-errors]');
        const list = document.createElement('ul');
        for (const message of messages) {
            const entry = document.createElement('li');
            entry.textContent = message;
            list.append(entry);
        }
        status.replaceChildren(list);
        status.hidden = false;
        let focus = null;
        for (const key of keys) {
            if(key==='r32_battery'||key.startsWith('r32_battery.')){
                const editor=form.querySelector('.r32-entry');
                editor?.closest('[data-intake-panel]')?.dispatchEvent(new Event('ccs:intake-reveal'));
                focus ||= editor?.querySelector('[data-r32-open]');
            }
            const field = form.elements.namedItem(key);
            const control = key === 'vehicle_id' && field?.hidden
                ? form.querySelector('#rj_vehicle_query') : field;
            if (control instanceof HTMLElement) {
                const panel = control.closest('[data-intake-panel]');
                if (panel) panel.dispatchEvent(new Event('ccs:intake-reveal'));
                control.closest('details')?.setAttribute('open', '');
                focus ||= control;
            }
        }
        if (focus) focus.focus();
        else status.focus();
    }

    window.addEventListener('submit', async event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('[data-ccs-repair-save]')) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        if (form.dataset.ccsSaving === 'yes') return;
        const errors = form.querySelector('[data-ccs-job-errors]');
        errors.hidden = true;
        const button = event.submitter;
        const invalid = [...form.elements].find(field => field.willValidate && !field.validity.valid);
        if (invalid) {
            invalid.closest('[data-intake-panel]')?.dispatchEvent(new Event('ccs:intake-reveal'));
            invalid.closest('details')?.setAttribute('open','');
            invalid.reportValidity();
            return;
        }
        const payload = new FormData(form);
        if (button?.name) payload.set(button.name, button.value);
        if (form.dataset.ccsRepairSave === 'new') {
            if (!payload.get('vehicle_id')) {
                showIssues(form, ['Search for and select the customer vehicle first.'], ['vehicle_id']);
                return;
            }
            if (!String(payload.get('complaint') || '').trim()) {
                showIssues(form, ['Enter the customer complaint or symptoms.'], ['complaint']);
                return;
            }
        }
        if (readyJob(form) && (!payload.get('rules_completion_check') || !String(payload.get('diagnosis') || '').trim())) {
            showIssues(form, ['Enter the diagnosis and confirm the completion checks for this status.'], ['diagnosis','rules_completion_check']);
            return;
        }

        if (!payload.get('rules_submission')) {
            form.dataset.ccsJobToken ||= globalThis.crypto?.randomUUID?.() || {{ Illuminate\Support\Js::from((string) Illuminate\Support\Str::uuid()) }};
            payload.set('rules_submission', form.dataset.ccsJobToken);
        }
        if (form.dataset.ccsJobVersion) {
            if (!confirm('Save the changes to this repair job?')) return;
            payload.set('rules_version', form.dataset.ccsJobVersion);
            payload.set('rules_confirm', '1');
        }
        form.dataset.ccsSaving = 'yes';
        const buttons = Array.from(form.querySelectorAll('button[type=submit]')).filter(control => !control.disabled);
        buttons.forEach(control => control.disabled = true);
        try {
            const response = await fetch(form.action, {
                method:'POST', body:payload, credentials:'same-origin', headers:{Accept:'application/json'}
            });
            const target = new URL(response.url || form.action, location.href);
            if (response.ok && response.redirected && target.origin === location.origin
                && /\/(?:jobs(?:\/\d+(?:\/card)?)?|pos)\/?$/.test(target.pathname)) {
                if (form.id === "ccsIntakeForm") form.dispatchEvent(new Event("ccs:intake-saved"));
                // CCS_JOB_STATUS_CLOSE_R1: return to the board after a successful status change.
                const initialStatus = form.dataset.ccsInitialStatus;
                const submittedStatus = String(payload.get('status') || '');
                if (form.dataset.ccsRepairSave === 'status' && initialStatus && submittedStatus
                    && submittedStatus !== initialStatus && /\/jobs\/?$/.test(target.pathname)) {
                    target.searchParams.delete('job_id');
                    target.searchParams.delete('move_to');
                    target.searchParams.delete('new');
                    target.hash = '';
                }
                saved = true;
                location.assign(target.href);
                return;
            }
            const problem = (response.headers.get('Content-Type') || '').includes('application/json') ? await response.json() : null;
            const fields = Object.keys(problem?.errors || {});
            const messages = Object.values(problem?.errors || {}).flat();
            showIssues(form, messages.length ? messages : [problem?.message || 'Could not save the repair job (HTTP '+response.status+').'], fields);
        } catch (error) {
            showIssues(form, [error.message || 'Could not connect to save the repair job.']);
        } finally {
            if (!saved) {
                delete form.dataset.ccsSaving;
                buttons.forEach(control => control.disabled = false);
            }
        }
    }, true);

    for (const form of document.querySelectorAll('[data-ccs-repair-save="status"]')) {
        form.elements.namedItem('status')?.addEventListener('change', () => {
            if (readyJob(form)) form.querySelector('[data-ccs-completion]').open = true;
        });
    }
})();
</script>
<script id="ccs-r32-intake-editor">
(()=>{
 const form=document.getElementById('ccsIntakeForm');
 if(!form)return;
 const root=form.querySelector('.r32-entry'), vehicle=form.elements.namedItem('vehicle_id');
 if(!root||!vehicle)return;
 const sheet=root.querySelector('#r32JobSheet'),open=root.querySelector('[data-r32-open]'),done=root.querySelector('[data-r32-done]'),bound=form.elements.namedItem('r32_battery[vehicle_id]'),warning=root.querySelector('[data-r32-warning]'),status=root.querySelector('[data-r32-status]'),counter=root.querySelector('[data-r32-count]');
 const rows=[...sheet.querySelectorAll('[data-r32-row]')].map(row=>({position:row.dataset.r32Row,serial:row.querySelector('input[name$="[serial_number]"]'),voltage:row.querySelector('input[name$="[voltage]"]')}));
 const services=[...sheet.querySelectorAll('input[name^="r32_battery[services]"]')];
 const mirrors=[...sheet.querySelectorAll('[data-r32-copy]')];
 const has=(field)=>field.value.trim()!=='';
 const hasData=()=>rows.some(row=>has(row.serial)||has(row.voltage))||services.some(has);
 const say=(message='')=>{warning.textContent=message;warning.hidden=!message;};
 function refresh(){const n=rows.filter(row=>has(row.serial)||has(row.voltage)).length,s=services.filter(has).length;const text=n+' module row(s), '+s+' service line(s)';counter.textContent=text;status.textContent=(n||s)?text+' ready to save with the job.':'No module or service details entered.';if(hasData()&&bound.value!==vehicle.value)say('The selected vehicle changed. Reopen the record editor and review before creating the job.');else if(!hasData())say();}
 const put=(key,value)=>{const element=sheet.querySelector('[data-r32-value="'+key+'"]');if(element)element.textContent=value||'-';};
 function showDate(){try{const now=new Date();put('date',new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Colombo',day:'2-digit',month:'short',year:'numeric'}).format(now));put('time',new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Colombo',hour:'2-digit',minute:'2-digit',hour12:true}).format(now));}catch{put('date','Assigned on save');put('time','Assigned on save');}}
 const searchUrl={{ Illuminate\Support\Js::from(route('ccs.vehicles.search')) }};
 function loadHeader(){const option=vehicle.selectedOptions[0];const id=vehicle.value;const pieces=(option?.textContent||'').split(' \u00b7 ');const plate=option?.dataset.plate||pieces[0]||'';put('plate',plate);put('model',option?.dataset.r32Model||pieces.slice(2).join(' \u00b7 '));put('customer',option?.dataset.r32Customer||pieces[1]);put('phone',option?.dataset.phone||'Loading');showDate();
 if(!option?.dataset.phone&&plate&&id){fetch(searchUrl+'?'+new URLSearchParams({q:plate}),{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}}).then(res=>res.ok?res.json():null).then(body=>{if(vehicle.value!==id)return;const v=body?.data?.find(item=>String(item.id)===id);if(!v){put('phone','From saved profile');return;}put('plate',v.registration_number);put('model',[v.make,v.model].filter(Boolean).join(' '));put('customer',v.customer_name);put('phone',v.phone||'Not supplied');}).catch(()=>{if(vehicle.value===id)put('phone','From saved profile');});}}
 function toggle(value){sheet.hidden=!value;open.setAttribute('aria-expanded',String(value));open.textContent=value?'Hide record editor':'Battery Module & Service Records';}
 function show(){if(!vehicle.value){say('Select a registered customer vehicle in step 1 first.');return;}if(hasData()&&bound.value!==vehicle.value){if(!confirm('These draft readings belong to a different vehicle. Clear them and start a new record for the selected vehicle?'))return;rows.forEach(row=>{row.serial.value='';row.voltage.value='';});services.forEach(field=>field.value='');}
 bound.value=vehicle.value;for(const mirror of mirrors){mirror.value=form.elements.namedItem(mirror.dataset.r32Copy)?.value||'';}loadHeader();toggle(true);say();refresh();sheet.scrollIntoView({block:'nearest',behavior:'smooth'});}
 function validate(){if(!vehicle.value||bound.value!==vehicle.value){say('Select the correct customer vehicle and reopen the editor.');return false;}const seen=new Set();for(const row of rows){const serial=row.serial.value.trim(),voltage=row.voltage.value.trim();if(!serial&&voltage){say('Module '+row.position+': enter the serial number for this reading.');row.serial.focus();return false;}if(voltage&&(!/^\d+(?:\.\d{1,3})?$/.test(voltage)||Number(voltage)>99999.999)){say('Module '+row.position+': enter a voltage from 0 to 99999.999 with up to three decimal places.');row.voltage.focus();return false;}if(serial){const key=serial.toUpperCase();if(seen.has(key)){say('Module '+row.position+': this serial number is already entered.');row.serial.focus();return false;}seen.add(key);}}for(const mirror of mirrors){if(!mirror.checkValidity()){mirror.reportValidity();return false;}}say();return true;}
 open.addEventListener('click',()=>{if(sheet.hidden)show();else if(validate()){toggle(false);refresh();}});
 done.addEventListener('click',()=>{if(validate()){toggle(false);refresh();open.focus();}});
 for(const mirror of mirrors)mirror.addEventListener('input',()=>{const target=form.elements.namedItem(mirror.dataset.r32Copy);if(target){target.value=mirror.value;target.dispatchEvent(new Event('input',{bubbles:true}));}});
 // The main wizard already serializes every named input when saving its tab-local draft.
 root.addEventListener('input',event=>{if(event.target.name?.startsWith('r32_battery[')){say();refresh();}});
 const vehicleChanged=()=>{if(!sheet.hidden&&bound.value!==vehicle.value)toggle(false);refresh();};
 vehicle.addEventListener('change',vehicleChanged);
 const selectedInfo=document.getElementById('rj_vehicle_selected');if(selectedInfo)new MutationObserver(vehicleChanged).observe(selectedInfo,{childList:true,subtree:true});
 window.setTimeout(refresh,0);
})();
</script>
@include('ccs.partials.jobs-interaction')
@endsection
