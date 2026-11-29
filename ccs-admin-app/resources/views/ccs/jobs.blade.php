@extends('ccs.layout')
@section('title',__('Job Cards'))
@section('body-class','ccs-jobs-page r4-jobs-page')
@section('content')


@include('ccs.partials.jobs-board')
<div class="ccs-job-review" @if(!request()->filled('job_id')) hidden @endif>
<aside class="job-side" id="jobWorkspaceDetail" tabindex="-1">

@if($selectedJob)
<a class="btn secondary" href="{{ route('ccs.jobs', request()->except(['job_id','move_to'])) }}">Back to board</a>
@php($selectedInvoice=$invoiceSummaries->get($selectedJob->id))
<!-- CCS_CARE_V3_JOB_LIST -->@include('ccs.partials.care-icon',['careKind'=>'status','careId'=>$selectedJob->id])
<div class="job-side-top"><strong style="color:#edd06a">{{ $selectedJob->job_number }}</strong><span class="job-state job-state-{{ $selectedJob->status }}">{{ __($statusLabels[$selectedJob->status]??$selectedJob->status) }}</span></div><h2>{{ $selectedJob->make }} {{ $selectedJob->model }}</h2><small>{{ $selectedJob->registration_number }} · {{ $selectedJob->mileage_at_service_km===null?'—':number_format($selectedJob->mileage_at_service_km) }} km</small><div class="job-customer-box"><strong>{{ $selectedJob->customer_name }}</strong><small>{{ $selectedJob->phone }}</small></div><small>{{ __('Diagnosis') }}</small><p>{{ $selectedJob->complaint }}</p>
<form method="POST" action="{{ route('ccs.jobs.status',$selectedJob->id) }}" data-ccs-repair-save="status" data-ccs-initial-status="{{ $selectedJob->status }}" data-ccs-job-version="{{ app(\App\Services\CcsRuleGuard::class)->version(['repair_jobs',$selectedJob->id]) }}">
@csrf
<div class="notice danger" data-ccs-job-errors role="alert" tabindex="-1" hidden></div>
<label for="r24-repair-status">{{ __('Repair Status') }}</label><select id="r24-repair-status" name="status" required>
@if(!isset($manualStatusLabels[$selectedJob->status]))
<option value="{{ $selectedJob->status }}" selected>{{ __('Keep current status') }}</option>
@endif
@foreach($manualStatusLabels as $value=>$label)
<option value="{{ $value }}" @selected($selectedJob->status===$value)>{{ __($label) }}</option>
@endforeach
</select><small class="sub">{{ __('Choose Ready before billing. Delivered and Closed are for the end of the workshop visit.') }}</small><label>{{ __('Technician') }}</label>@include('ccs.partials.employee-select', ['employeeName'=>$selectedJob->technician_name])<details data-ccs-completion>
    <summary>{{ __('Diagnosis / Findings') }} · {{ __('Completion checks') }}</summary>
    <label>{{ __('Diagnosis / Findings') }}<textarea name="diagnosis" maxlength="5000">{{ old('diagnosis',$selectedJob->diagnosis) }}</textarea></label>
    <label><input type="checkbox" name="rules_completion_check" value="1" style="width:auto" @checked(old('rules_completion_check'))> {{ __('Confirm that work and test results have been reviewed') }}</label>
<label>Reason for reopening (required when moving a completed job back)<input name="rules_reason" minlength="5" maxlength="500"></label></details><button type="submit" style="margin-top:12px;width:100%">{{ __('Save Status & Technician') }}</button></form>
<div class="job-side-actions"><a class="btn secondary" href="{{ route('ccs.jobs.card',$selectedJob->id) }}">{{ __('Open Job Card') }} →</a>
@if(!str_starts_with($selectedJob->job_number,'CCS-POS-'))<a class="btn secondary" target="_blank" rel="noopener" href="{{ route('ccs.jobs.document',$selectedJob->id) }}">View A4 Job Card</a><a class="btn secondary" href="{{ route('ccs.jobs.document',['id'=>$selectedJob->id,'download'=>1]) }}">Download Job Card PDF</a>@endif
<a class="btn secondary" href="{{ route('ccs.jobs.battery',$selectedJob->id) }}">{{ __('Service / Parts Record →') }}</a>
</div>
<details><summary>{{ __('Linked Parts / Serials') }}</summary>
@forelse($linkedParts->get($selectedJob->id,collect()) as $part)
<p>{{ $part->description }} · {{ $part->quantity }}<br><strong>{{ $part->serial_number }}</strong><br><a href="{{ route('ccs.invoices.show',$part->invoice_id) }}">{{ $part->invoice_number }}</a> · {{ __($part->status==='draft'?'Draft / Reserved':'Finalized') }}</p>
@empty
<p>{{ __('No billed parts yet.') }}</p>
@endforelse
</details>
<div class="job-payment-summary"><small>{{ __('Payment Status') }}</small>
@if($selectedInvoice)
<strong>{{ __($selectedInvoice->status==='draft'?'Draft':($selectedInvoice->due_lkr<=0?'Paid':($selectedInvoice->paid_lkr>0?'Partially Paid':'Due'))) }}</strong><div><span>{{ __('Total') }}</span><strong>Rs. {{ number_format($selectedInvoice->total_lkr,2) }}</strong></div><div><span>{{ __('Paid') }}</span><span>Rs. {{ number_format($selectedInvoice->paid_lkr,2) }}</span></div><div><span>{{ __('Balance Due') }}</span><strong>Rs. {{ number_format($selectedInvoice->due_lkr,2) }}</strong></div><a class="job-primary" href="{{ route('ccs.invoices.show',$selectedInvoice->id) }}">{{ __('Open Invoice / Payment') }} →</a>
@else
<p>{{ __('Not billed') }}</p>
@endif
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
        <div class="ccs-intake-columns grid equal">
            <section class="ccs-intake-box card wizard-card"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-car"/></svg> {{ __('Vehicle & customer details') }}</h3>
<div class="wide"><label for="rj_vehicle_query">{{ __('Customer / Vehicle *') }}</label><div class="rj-vehicle-search"><input id="rj_vehicle_query" maxlength="150" autocomplete="off" placeholder="{{ __('Enter customer ID, phone, number plate or car model') }}"><button id="rj_vehicle_search" type="button">{{ __('Search') }}</button></div><p id="rj_vehicle_selected" class="rj-help" aria-live="polite"></p><select id="rj_vehicle" name="vehicle_id" hidden aria-hidden="true"><option value=""></option>
@foreach($vehicles as $v)
<option value="{{ $v->id }}" data-plate="{{ $v->registration_number }}" data-customer-code="{{ $v->customer_code }}" data-phone="{{ $v->phone }}" data-mileage="{{ $v->current_mileage_km }}" @selected(old('vehicle_id',request()->query('vehicle_id'))==$v->id)>{{ $v->registration_number }} · {{ $v->customer_name }} · {{ $v->make }} {{ $v->model }}</option>
@endforeach
</select><small><a href="{{ route('ccs.customers',['register'=>1]) }}" target="_blank" rel="noopener">{{ __('+ Register Customer / Vehicle') }}</a></small></div><div class="info-grid" id="ccsIntakeVehicle">{{ __('Select a customer vehicle to begin.') }}</div></section>
<section class="ccs-intake-box card wizard-card"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-jobs"/></svg> {{ __('Diagnosis & assignment') }}</h3><div><label>{{ __('Mileage (km)') }}</label><input name="mileage_at_service_km" type="number" min="0" max="2000000" id="rj_mileage" value="{{ old('mileage_at_service_km') }}" placeholder="{{ __('Enter current odometer reading') }}"><small id="rj_mileage_reference" class="rj-help"></small></div>
<div><label>{{ __('Technician') }}</label>@include('ccs.partials.employee-select', ['employeeName'=>null])</div><div class="wide"><label>{{ __('Customer Complaint / Symptoms *') }}</label><textarea name="complaint" required maxlength="5000">{{ old('complaint') }}</textarea></div><details class="rules104-options">
    <summary>{{ __('Validation confirmations / Rules') }}</summary>
    <label>Odometer correction reason<input name="rules_reason" maxlength="500"></label>
    <label><input type="checkbox" name="rules_active_job" value="1" style="width:auto" @checked(old('rules_active_job'))> {{ __('Create another active job: I checked the existing open job.') }}</label>
</details><input type="hidden" name="create_job" value="1">
</section></div></section>
    <section data-intake-panel hidden class="wizard-pane"><div class="card wizard-card ccs-intake-box"><h3><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-jobs"/></svg> {{ __('Service information') }}</h3><div class="job-field-grid">
<div><label>{{ __('Category') }}</label><select name="job_category"><option value="parts_other" @selected(old('job_category','parts_other')==='parts_other')>{{ __('Parts / Other Work') }}</option><option value="hybrid_battery" @selected(old('job_category')==='hybrid_battery')>{{ __('Hybrid Battery') }}</option><option value="abs_brakes" @selected(old('job_category')==='abs_brakes')>{{ __('ABS / Brakes') }}</option><option value="diagnostics" @selected(old('job_category')==='diagnostics')>{{ __('Vehicle Diagnostics / ECU') }}</option></select></div><div><label>{{ __('Service Type') }}</label><input name="service_type" maxlength="120" value="{{ old('service_type') }}" placeholder="{{ __('Can be completed later') }}"></div><div><label>{{ __('Fault / Warning Codes') }}</label><textarea name="fault_codes" maxlength="1000">{{ old('fault_codes') }}</textarea></div><div><label>{{ __('Diagnosis / Findings') }}</label><textarea name="diagnosis" maxlength="5000">{{ old('diagnosis') }}</textarea></div><div><label>{{ __('Recommended Repair') }}</label><textarea name="recommended_work" maxlength="5000">{{ old('recommended_work') }}</textarea></div><div><label>{{ __('Customer Approved Work') }}</label><textarea name="approved_work" maxlength="5000">{{ old('approved_work') }}</textarea></div><div><label>{{ __('Next Service Date') }}</label><input name="next_service_date" type="date" value="{{ old('next_service_date') }}"></div><div><label>{{ __('Next Service Mileage (km)') }}</label><input name="next_service_km" type="number" min="0" max="2000000" value="{{ old('next_service_km') }}"></div>
    </div><h3>{{ __('Parts notes') }}</h3>
<div class="wide"><label>{{ __('Parts Installed / Notes') }}</label><textarea name="parts_notes" maxlength="3000">{{ old('parts_notes') }}</textarea></div>
    <h3>{{ __('Labour details') }}</h3>
        <label for="ccsEstimatedMinutes">Estimated time (minutes)</label>
        <input id="ccsEstimatedMinutes" name="estimated_minutes" type="number" min="0" max="100000" value="{{ old('estimated_minutes') }}">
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
 function choose(vehicle){const changed=selected.value!==String(vehicle.id);if(changed)$('rj_mileage').value='';let option=[...selected.options].find(option=>option.value===String(vehicle.id));if(!option){option=node('option','');option.value=vehicle.id;selected.append(option);}option.textContent=vehicle.registration_number+' · '+vehicle.customer_name+' · '+vehicle.make+' '+vehicle.model;selected.value=String(vehicle.id);info.textContent=option.textContent+' · '+vehicle.customer_code+' · '+(vehicle.phone||'');$('rj_mileage_reference').textContent=vehicle.current_mileage_km===null||vehicle.current_mileage_km===undefined?'':t('Last recorded mileage')+': '+vehicle.current_mileage_km+' km';query.value=vehicle.registration_number;if(dialog.open)dialog.close();}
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
@include('ccs.partials.jobs-interaction')
@endsection
