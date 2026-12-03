@extends('ccs.layout')
@section('title',__('Edit Job Card'))
@section('body-class','r4-job-edit-page')
@section('content')
<div class="job-card-page"><div class="wizard r4-edit-wizard job-card-screen" id="r4EditWizard">
<header class="wizardhead"><div class="wizardtitle"><div><div class="eyebrow">{{ __('WORKSHOP INTAKE') }}</div><h1>{{ __('Edit Job Card') }}</h1></div><div class="wizardmeta"><div><small>JOB #</small><b>{{ $job->job_number }}</b></div><div><small>{{ __('CUSTOMER') }}</small><b>{{ $job->customer_name }}</b></div><div><small>{{ __('VEHICLE') }}</small><b>{{ $job->registration_number }}</b></div><a class="iconbtn" href="{{ route('ccs.jobs') }}" aria-label="{{ __('Close job card') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-x"/></svg></a></div></div>
<div class="jc-top-status-bar"><div class="jc-top-status-control"><label>{{ __('Workshop Status') }}</label><b>{{ __($statusLabels[$job->status]??$job->status) }}</b>@if($job->status==='completed')<span class="badge green">{{ __('Status locked') }}</span>@else<a class="btn small" href="{{ route('ccs.jobs',['job_id'=>$job->id]) }}#jobWorkspaceDetail">{{ __('Change stage') }}</a>@endif</div></div>
<div class="wizardsteps">@foreach(['Vehicle & Diagnosis','Service Details','Summary'] as $label)<button type="button" class="wizard-step" data-r4-edit-step="{{ $loop->index }}"><span>0{{ $loop->iteration }}</span>{{ __($label) }}</button>@endforeach</div></header>
<form id="jobform" method="POST" action="{{ route('ccs.jobs.card.update',$job->id) }}" data-ccs-repair-save="details" data-ccs-job-version="{{ app(\App\Services\CcsRuleGuard::class)->version(['repair_jobs',$job->id]) }}" novalidate>@csrf
<div class="wizardbody"><div class="notice danger" data-ccs-job-errors role="alert" tabindex="-1" hidden></div>
<div class="wizard-pane" data-r4-edit-panel><div class="grid equal">
<section class="card wizard-card"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-car"/></svg>{{ __('Vehicle & customer details') }}</h3><div class="info-grid vehicle-info"><div><small>{{ __('Plate Number') }}</small><b>{{ $job->registration_number }}</b></div><div><small>{{ __('Model') }}</small><b>{{ $job->make }} {{ $job->model }}</b></div><div><small>{{ __('Customer name') }}</small><b>{{ $job->customer_name }}</b></div><div><small>{{ __('Phone') }}</small><b>{{ $job->phone ?: '—' }}</b></div></div></section>
<section class="card wizard-card"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-jobs"/></svg>{{ __('Diagnosis & assignment') }}</h3><div class="field"><label>{{ __('Lead technician') }}</label>@include('ccs.partials.employee-select',['employeeName'=>$job->technician_name])</div><div class="field"><label>{{ __('Mileage (km)') }}</label><input name="mileage_at_service_km" type="number" min="0" max="2000000" value="{{ old('mileage_at_service_km',$job->mileage_at_service_km) }}"></div><div class="field"><label>{{ __('Customer Complaint / Symptoms *') }}</label><textarea name="complaint" required maxlength="5000">{{ old('complaint',$job->complaint) }}</textarea></div><div class="field"><label>{{ __('Diagnosis / Findings') }}</label><textarea name="diagnosis" maxlength="5000">{{ old('diagnosis',$job->diagnosis) }}</textarea></div></section></div></div>
<div class="wizard-pane" data-r4-edit-panel hidden><section class="card wizard-card"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-jobs"/></svg>{{ __('Service information') }}</h3><div class="formgrid"><div class="field"><label>{{ __('Check-in date') }}</label><input readonly value="{{ $job->received_at }}"></div><div class="field"><label>{{ __('Checkout date') }}</label><input readonly value="{{ $job->completed_at ?: '—' }}"></div><div class="field"><label>{{ __('Category') }}</label><select name="job_category">@foreach(['hybrid_battery'=>'Hybrid Battery','abs_brakes'=>'ABS / Brakes','diagnostics'=>'Vehicle Diagnostics / ECU','parts_other'=>'Parts / Other Work'] as $value=>$label)<option value="{{ $value }}" @selected(old('job_category',$job->job_category??'parts_other')===$value)>{{ __($label) }}</option>@endforeach</select></div><div class="field"><label>{{ __('Service Type') }}</label><input name="service_type" maxlength="120" value="{{ old('service_type',$job->service_type) }}"></div>
@foreach(['fault_codes'=>['Fault / Warning Codes',1000],'recommended_work'=>['Recommended Repair',5000],'approved_work'=>['Customer Approved Work',5000],'parts_notes'=>['Parts Installed / Notes',3000],'warranty_notes'=>['Warranty Notes (not official warranty)',3000]] as $field=>[$label,$max])<div class="field"><label>{{ __($label) }}</label><textarea name="{{ $field }}" maxlength="{{ $max }}">{{ old($field,$job->$field) }}</textarea></div>@endforeach
<div class="field"><label>{{ __('Estimated Time (minutes)') }}</label><input name="estimated_minutes" type="number" min="0" max="100000" value="{{ old('estimated_minutes',$job->estimated_minutes) }}"></div><div class="field"><label>{{ __('Next Service Date') }}</label><input name="next_service_date" type="date" value="{{ old('next_service_date',$job->next_service_date) }}"></div><div class="field"><label>{{ __('Next Service Mileage (km)') }}</label><input name="next_service_km" type="number" min="0" max="2000000" value="{{ old('next_service_km',$job->next_service_km) }}"></div></div></section></div>
<div class="wizard-pane" data-r4-edit-panel hidden><section class="card wizard-card"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-jobs"/></svg>{{ __('Job Card Summary') }}</h3><dl id="r4EditSummary" class="r4-summary"></dl><h3>{{ __('Linked Parts / Serials') }}</h3><div class="tablewrap"><table class="tbl"><thead><tr><th>{{ __('Item') }}</th><th>{{ __('Qty') }}</th><th>{{ __('Serial Number') }}</th><th>{{ __('Invoice') }}</th></tr></thead><tbody>@forelse($parts as $part)<tr><td>{{ $part->description }}</td><td>{{ $part->quantity }}</td><td>{{ $part->serial_number?:'—' }}</td><td>{{ $part->invoice_number }} · {{ __($part->status==='draft'?'Draft / Reserved':'Finalized') }}</td></tr>@empty<tr><td colspan="4">{{ __('No billed parts yet.') }}</td></tr>@endforelse</tbody></table></div><div class="actions">@if(!str_starts_with($job->job_number,'CCS-POS-'))<a class="btn secondary" target="_blank" rel="noopener" href="{{ route('ccs.jobs.document',$job->id) }}">View A4 Job Card</a><a class="btn secondary" href="{{ route('ccs.jobs.document',['id'=>$job->id,'download'=>1]) }}">Download Job Card PDF</a>@endif<button type="button" class="btn" onclick="window.print()">{{ __('Print job card') }}</button><a class="btn" href="{{ route('ccs.jobs.battery',$job->id) }}">{{ __('Service / Parts Record') }}</a><a class="btn" href="{{ route('ccs.warranties',['job_id'=>$job->id]) }}">{{ __('Customer Warranties') }}</a></div></section></div>
</div><footer class="wizardfoot"><div><a class="btn" href="{{ route('ccs.jobs') }}">{{ __('Cancel') }}</a><button class="btn" id="r4EditBack" type="button">{{ __('Back') }}</button></div><div><button class="btn primary" id="r4EditNext" type="button">{{ __('Next') }} →</button><button class="btn primary" id="r4EditSave" type="submit" hidden>{{ __('Save Job Details') }}</button></div></footer></form></div>
<section class="job-card-print"><h2>CCS SOLUTIONS · {{ $job->job_number }}</h2><p>{{ $job->customer_name }} · {{ $job->phone }}<br>{{ $job->registration_number }} · {{ $job->make }} {{ $job->model }}<br>{{ __('Received') }}: {{ $job->received_at }} · {{ __('Mileage (km)') }}: {{ $job->mileage_at_service_km??'—' }}<br>{{ __('Technician') }}: {{ $job->technician_name??'—' }} · {{ __('Repair Status') }}: {{ __($statusLabels[$job->status]??$job->status) }}</p>
@foreach(['complaint'=>'Customer Complaint / Symptoms','fault_codes'=>'Fault / Warning Codes','diagnosis'=>'Diagnosis / Findings','recommended_work'=>'Recommended Repair','approved_work'=>'Customer Approved Work','parts_notes'=>'Parts Installed / Notes'] as $field=>$label)
<h3>{{ __($label) }}</h3><p>{{ $job->$field?:'—' }}</p>
@endforeach
<h3>{{ __('Linked Parts / Serials') }}</h3><table><thead><tr><th>{{ __('Item') }}</th><th>{{ __('Qty') }}</th><th>{{ __('Serial Number') }}</th><th>{{ __('Status') }}</th></tr></thead><tbody>
@foreach($parts as $part)
<tr><td>{{ $part->description }}</td><td>{{ $part->quantity }}</td><td>{{ $part->serial_number??'—' }}</td><td>{{ __($part->status==='draft'?'Draft / Reserved':'Finalized') }}</td></tr>
@endforeach
</tbody></table></section></div>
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
            const field = form.elements.namedItem(key);
            const control = key === 'vehicle_id' && field?.hidden
                ? form.querySelector('#rj_vehicle_query') : field;
            if (control instanceof HTMLElement) {
                control.closest('details')?.setAttribute('open', '');
                control.closest('[data-r4-edit-panel]')?.dispatchEvent(new Event('r4:reveal')); 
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
            form.dataset.ccsJobToken ||= crypto.randomUUID();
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
@endsection
