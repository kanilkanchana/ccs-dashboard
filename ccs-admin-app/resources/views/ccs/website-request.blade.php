@extends('ccs.layout')
@section('title', __('Review Website Request'))
@section('body-class','ccs-directory-page ccs-website-requests')
@section('content')
{{-- R47 settings navigation context --}}
@include('ccs.partials.r16-website-style')
@php
    $r47Context = request()->query('ccs_settings') === '1' ? ['ccs_settings'=>'1'] : [];
    $vehicleMode = !$item->repair_job_id && (request()->query('manage') === 'vehicle' || request()->has('find') || ($errors->any() && session()->hasOldInput('registration_number')));
    $historyMode = request()->query('manage') === 'history' || request()->has('review_page');
    $reviewUrl = route('ccs.website.show', ['id'=>$item->id]+$r47Context);
    $vehicleUrl = route('ccs.website.show', ['id'=>$item->id,'manage'=>'vehicle']+$r47Context);
    $historyUrl = route('ccs.website.show', ['id'=>$item->id,'manage'=>'history']+$r47Context);
    $selectedStatus = old('status', $item->status === 'new' ? 'reviewing' : $item->status);
    $bookingWhatsApp = app(\App\Services\CcsWebsiteBookingConfirmation::class)->recipient($item);
@endphp
<style id="ccs-r24-request-review">
.ccs-website-requests .web-review-title{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}
.ccs-website-requests .web-review-title h1{overflow-wrap:anywhere}
.ccs-website-requests .web-review-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;align-items:start}
.ccs-website-requests .web-review-grid>section{min-width:0}
.ccs-website-requests .web-review-grid .fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 16px}
.ccs-website-requests .web-review-grid p{overflow-wrap:anywhere}
.ccs-website-requests #ccsPageContent .r24-card{padding:clamp(16px,2vw,24px)!important;border:1px solid var(--cms-border);border-radius:14px;background:var(--cms-panel)}
.ccs-website-requests .r24-card h2{margin:0 0 18px;font-size:19px;line-height:1.35;letter-spacing:-.015em}
.ccs-website-requests .r24-card h3{margin:0 0 10px;font-size:14px}
.ccs-website-requests .r24-muted{color:var(--cms-muted);font-size:12px;font-weight:500;line-height:1.5}
.ccs-website-requests .r24-header-meta{display:flex;align-items:center;gap:9px;flex-wrap:wrap;font-size:13px;color:var(--cms-muted)}
.ccs-website-requests .r24-status{display:inline-flex;padding:4px 9px;border-radius:6px;border:1px solid var(--cms-border);background:var(--cms-panel);color:var(--cms-text);font-weight:650;font-size:12px}
.ccs-website-requests .r24-status[data-state=confirmed],.ccs-website-requests .r24-status[data-state=converted]{border-color:#29966b66;color:#20b981;background:#22996613}
.ccs-website-requests .r24-status[data-state=cancelled]{border-color:#e66b7366;color:#e66b73;background:#e66b7311}
.ccs-website-requests .r24-submission{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 16px;margin:0;min-width:0}
.ccs-website-requests .r24-submission>div{padding:12px 0;min-width:0;border-bottom:1px solid var(--cms-border)}
.ccs-website-requests .r24-submission>div.r24-full{grid-column:1/-1;padding-left:0}
.ccs-website-requests .r24-submission dt{font-size:11px;line-height:1.4;font-weight:650;color:var(--cms-muted);margin:0 0 6px}
.ccs-website-requests .r24-submission dd{font-size:14px;font-weight:600;line-height:1.45;overflow-wrap:anywhere;margin:0;color:var(--cms-text)}
.ccs-website-requests .r24-submission .r24-name dd{font-size:17px;font-weight:750}
.ccs-website-requests .r24-submission .r24-missing{color:var(--cms-muted);font-weight:400}
.ccs-website-requests .r24-note{margin:16px 0;padding:12px 14px;border:1px solid var(--cms-border);border-radius:9px;background:var(--cms-bg);overflow-wrap:anywhere}
.ccs-website-requests .r24-note p{white-space:pre-wrap;line-height:1.55;margin:0;font-size:14px}
.ccs-website-requests .r24-consents{display:flex;flex-wrap:wrap;gap:8px 18px;align-items:center;font-size:12px;color:var(--cms-muted);margin:0 0 16px}
.ccs-website-requests .r24-consents strong{color:var(--cms-text)}
.ccs-website-requests .r24-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.ccs-website-requests .r24-actions :is(button,.btn){display:inline-flex;align-items:center;justify-content:center;min-height:39px;min-width:0;padding:9px 13px;border-radius:8px;font-size:13px;line-height:1.35;text-align:center;white-space:normal}
.ccs-website-requests .r24-source{display:block;color:var(--cms-muted);font-size:11px;overflow-wrap:anywhere;margin:14px 0 0}
.ccs-website-requests #ccsPageContent .r24-review textarea{min-height:76px;resize:vertical}
.ccs-website-requests .r24-review .r24-notify{display:flex!important;align-items:flex-start;gap:7px;font-weight:500!important;font-size:12px!important;margin:2px 0!important}
.ccs-website-requests .r24-review .r24-notify input{flex:0 0 17px;margin-top:2px!important}
.ccs-website-requests .r24-review .r24-notify small{display:block;color:var(--cms-muted);font-weight:400}
.ccs-website-requests .r24-review .r24-divider{border-top:1px solid var(--cms-border);padding-top:16px;margin-top:16px}
.ccs-website-requests .r24-review .r24-danger{color:#e66b73;border-color:#b84c5366;background:transparent}
.ccs-website-requests .r24-review .r24-danger:hover{background:#e66b7314}
.ccs-website-requests .r24-review label{min-width:0}
@media(max-width:1000px){.ccs-website-requests .web-review-grid{grid-template-columns:minmax(0,1fr)}}
@media(max-width:480px){.ccs-website-requests .web-review-grid .fields,.ccs-website-requests .r24-submission{grid-template-columns:minmax(0,1fr)}.ccs-website-requests .r24-actions :is(.btn,button){flex:1 1 auto}}
</style>
<header class="web-review-title">
    <div>
        <h1>{{ $item->public_reference }}</h1>
        <div class="r24-header-meta"><span>{{ __(ucfirst($item->kind)) }}</span><span class="r24-status" data-state="{{ $item->status }}">{{ __(ucfirst(str_replace('_',' ',$item->status))) }}</span><time>{{ $item->created_at }}</time></div>
    </div>
    <div class="r24-actions">
        @if($vehicleMode || $historyMode)
            <a class="btn secondary" href="{{ $reviewUrl }}">{{ __('Back to review') }}</a>
        @else
            <a class="btn secondary" href="{{ $historyUrl }}">{{ __('Review History') }}</a>
        @endif
        <a class="btn secondary" href="{{ route('ccs.website.index',$r47Context) }}">{{ __('Website Requests') }}</a>
    </div>
</header>
@if(!$vehicleMode && !$historyMode)
<div class="web-review-grid">
    <section class="card r24-card" aria-labelledby="r24-customer-title">
        <h2 id="r24-customer-title">{{ __('Customer submission') }}</h2>
        <dl class="r24-submission">
            <div class="r24-full r24-name"><dt>{{ __('Customer name') }}</dt><dd>{{ $item->name ?: __('Not supplied') }}</dd></div>
            <div><dt>{{ __('Phone') }}</dt><dd class="{{ !$item->phone ? 'r24-missing' : '' }}">{{ $item->phone ?: __('Not supplied') }}</dd></div>
            <div><dt>{{ __('WhatsApp') }}</dt><dd class="{{ !$item->whatsapp ? 'r24-missing' : '' }}">{{ $item->whatsapp ?: __('Not supplied') }}</dd></div>
            <div><dt>{{ __('Vehicle') }}</dt><dd>{{ $item->vehicle ?: __('Not supplied') }}</dd></div>
            <div><dt>{{ __('Plate number') }}</dt><dd class="{{ !$item->registration_number ? 'r24-missing' : '' }}">{{ $item->registration_number ?: __('Not supplied') }}</dd></div>
            <div><dt>{{ __('Year / chassis') }}</dt><dd class="{{ !$item->chassis ? 'r24-missing' : '' }}">{{ $item->chassis ?: __('Not supplied') }}</dd></div>
            <div><dt>{{ __('Service') }}</dt><dd>{{ $item->service ?: __('Not supplied') }}</dd></div>
            <div><dt>{{ __('Preferred visit') }}</dt><dd>{{ $item->preferred_date ?: __('Not selected') }} {{ $item->preferred_time }}</dd></div>
            <div><dt>{{ __('Reference') }}</dt><dd class="{{ !$item->reference ? 'r24-missing' : '' }}">{{ $item->reference ?: __('Not supplied') }}</dd></div>
        </dl>
        <div class="r24-note"><h3>{{ __('Question / symptoms') }}</h3><p>{{ $item->message ?: __('No additional details.') }}</p></div>
        <div class="r24-consents"><span>{{ __('Contact consent') }}: <strong>{{ $item->contact_consent ? __('Yes') : __('No') }}</strong></span><span>{{ __('Service reminders') }}: <strong>{{ $item->reminder_consent ? __('Yes') : __('No') }}</strong></span></div>
        <div class="r24-actions">
            @if($item->phone && $item->contact_consent)
                <a class="btn secondary" href="tel:+{{ $item->phone }}">{{ __('Call customer') }}</a>
            @endif
            @if($bookingWhatsApp && $item->contact_consent)
                <a class="btn secondary" target="_blank" rel="noopener noreferrer" href="https://wa.me/{{ $bookingWhatsApp }}?text={{ rawurlencode('CCS Solutions: following up on your request '.$item->public_reference.'.') }}">{{ __('WhatsApp follow-up') }}</a>
            @endif
            @if($item->kind === 'warranty')
                <a class="btn secondary" href="{{ route('ccs.claims.index',['q'=>$item->registration_number ?: $item->reference]) }}">{{ __('Review warranty claims') }}</a>
            @endif
        </div>
        @if($item->kind === 'warranty')<p class="r24-muted">{{ __('A website warranty enquiry does not create or approve a claim. Verify the saved warranty card using the existing claims workflow.') }}</p>@endif
        <small class="r24-source">{{ __('Source') }}: {{ $item->source_page }} · {{ $item->source_origin }}</small>
    </section>
    <section class="card r24-card r24-review" aria-labelledby="r24-review-title">
        <h2 id="r24-review-title">{{ __('Staff review / booking confirmation') }}</h2>
        @if($item->customer_id)
            <div class="r24-note" style="margin:0 0 14px"><strong>{{ __('Customer saved') }}</strong><p class="r24-muted">{{ __('This request is linked to a customer record.') }} <a href="{{ route('ccs.customers.show',$item->customer_id) }}">{{ __('Open customer') }}</a></p></div>
        @else
            <p class="r24-muted">{{ __('Saving a review adds or links the customer automatically. A vehicle or Job Card is created separately.') }}</p>
        @endif
        <form id="r24-review-form" data-ccs-native-submit method="POST" action="{{ route('ccs.website.update',['id'=>$item->id]+$r47Context) }}">
            @csrf
            <input type="hidden" name="version" value="{{ $item->version }}">
            @if($errors->has('review_customer') && !$item->customer_id && !empty($reviewCandidates) && $reviewCandidates->isNotEmpty())
                <label>{{ __('Choose the verified existing customer') }}<select name="review_customer_id"><option value="">{{ __('Choose a customer') }}</option>@foreach($reviewCandidates as $candidate)<option value="{{ $candidate->id }}" @selected((string)old('review_customer_id')===(string)$candidate->id)>{{ $candidate->name }} · {{ $candidate->customer_code }} · {{ $candidate->phone }}</option>@endforeach</select></label>
                <label class="r24-notify"><input type="checkbox" name="review_customer_verified" value="1" @checked(old('review_customer_verified'))><span>{{ __('I have verified that this is the same customer.') }}</span></label>
            @endif
            <label>{{ __('Status') }}<select id="r24-status-select" name="status">@foreach(\App\Http\Controllers\CcsWebsiteInboxController::STATES as $status)
                <option value="{{ $status }}" @selected($selectedStatus === $status) @disabled($status === 'converted' && !$item->repair_job_id)>{{ __(ucfirst(str_replace('_',' ',$status))) }}</option>
            @endforeach</select></label>
            <div class="fields">
                <label>{{ __('Agreed date') }}<input type="date" name="confirmed_date" value="{{ old('confirmed_date',$item->confirmed_date) }}"></label>
                <label>{{ __('Agreed time (Sri Lanka)') }}<input type="time" name="confirmed_time" value="{{ substr((string)old('confirmed_time',$item->confirmed_time),0,5) }}"></label>
            </div>
            <div class="fields">
                <label>{{ __('Customer WhatsApp') }}<input type="tel" readonly value="{{ $bookingWhatsApp ? '+'.$bookingWhatsApp : '' }}" placeholder="{{ __('Not supplied') }}"></label>
                <label>{{ __('Customer email (optional)') }}<input type="email" name="booking_email" autocomplete="email" maxlength="254" value="{{ old('booking_email',$item->email ?? '') }}" placeholder="customer@example.com"></label>
            </div>
            <label>{{ __('Internal notes — staff only') }}<textarea name="internal_notes" maxlength="5000" placeholder="{{ __('Add a short note...') }}">{{ old('internal_notes',$item->internal_notes) }}</textarea></label>
            <label class="r24-notify"><input type="checkbox" name="booking_notify" value="1" id="r24-notify" @checked(old('booking_notify')) @disabled(!$item->contact_consent)><span>{{ __('Notify customer when saving') }}<small>{{ $item->contact_consent ? __('Optional booking update, subject to available delivery channels.') : __('Customer has not given contact consent.') }}</small></span></label>
            <div class="r24-actions">
                <button type="submit" id="r24-save-review">{{ __('Save review') }}</button>
                @if(!$item->repair_job_id && $item->status !== 'cancelled')<button type="button" id="r24-cancel" class="secondary r24-danger">{{ __('Cancel — no customer response') }}</button>@endif
            </div>
            <small class="r24-muted">{{ __('Agree on the date and time before selecting Confirmed.') }}</small>
        </form>
        @include('ccs.partials.website-booking-result')
        @if($linkedJob)
            <div class="r24-divider"><h3>{{ __('Linked job') }}: {{ $linkedJob->job_number }}</h3><div class="r24-actions"><a class="btn" href="{{ route('ccs.jobs',['job_id'=>$linkedJob->id]) }}">{{ __('Open Job Card') }}</a><a class="btn secondary" href="{{ route('ccs.pos',['job_id'=>$linkedJob->id]) }}">{{ __('Open POS') }}</a><a class="btn secondary" href="{{ route('ccs.customers.serial-records',$item->customer_id) }}">{{ __('Customer serials') }}</a><a class="btn secondary" href="{{ route('ccs.warranties',['customer_id'=>$item->customer_id]) }}">{{ __('Customer warranties') }}</a></div></div>
        @elseif(!$item->repair_job_id)
            <div class="r24-divider r24-actions"><a class="btn secondary" href="{{ $vehicleUrl }}">{{ __('Customer & vehicle / Job Card') }}</a></div>
        @endif
    </section>
</div>
<script>
(()=>{
 const form=document.getElementById('r24-review-form'),status=document.getElementById('r24-status-select'),notify=document.getElementById('r24-notify'),cancel=document.getElementById('r24-cancel');
 if(!form||!status||!notify)return;
 const canContact={{ \Illuminate\Support\Js::from((bool)$item->contact_consent) }};
 const sync=()=>{const supported=['new','reviewing','confirmed','cancelled'].includes(status.value);notify.disabled=!canContact||!supported;if(notify.disabled)notify.checked=false;form.elements.confirmed_date.required=status.value==='confirmed';form.elements.confirmed_time.required=status.value==='confirmed';};
 status.addEventListener('change',sync);sync();
 cancel?.addEventListener('click',()=>{
    if(!window.confirm({{ \Illuminate\Support\Js::from(__('Cancel this request because the customer did not respond? A notice is requested only if Notify customer is selected.')) }}))return;
    status.value='cancelled';sync();
    const notes=form.elements.internal_notes;
    const reason='Cancellation reason: Customer did not respond to follow-ups.';
    if(!notes.value.includes(reason)){
        const next=[notes.value.trim(),reason].filter(Boolean).join('\n');
        if(next.length>5000){window.alert({{ \Illuminate\Support\Js::from(__('Shorten the internal notes before cancelling.')) }});return;}
        notes.value=next;
    }
    form.requestSubmit(document.getElementById('r24-save-review'));
 });
})();
</script>
@elseif($vehicleMode)
@if(!$item->repair_job_id)
<section class="card r24-card"><div class="web-review-title"><h2>{{ __('Customer & vehicle') }}</h2><form method="GET" class="actions">@if(request()->query('ccs_settings') === '1')<input type="hidden" name="ccs_settings" value="1">@endif<input type="hidden" name="manage" value="vehicle"><input name="find" value="{{ $query }}" placeholder="{{ __('Name / phone / plate / customer ID') }}" maxlength="150"><button>{{ __('Search') }}</button><a href="{{ $vehicleUrl }}">{{ __('Reset') }}</a></form></div>
<div class="web-review-grid">
<section><h3>{{ __('Existing customer / vehicle') }}</h3><p><small>{{ __('Matches use the submitted phone, name and plate. Check ownership before creating the job.') }}</small></p>
@forelse($customers as $c)<div style="padding:10px;border:1px solid #63817b;border-radius:8px;margin-bottom:8px"><strong>{{ $c->name }}</strong> · {{ $c->phone }} · {{ $c->customer_code }} <a target="_blank" rel="noopener" href="{{ route('ccs.customers.show',$c->id) }}">{{ __('View / Edit customer ↗') }}</a></div>@empty<p>{{ __('No matching customer. Use the new customer form alongside.') }}</p>@endforelse
<form data-ccs-native-submit method="POST" action="{{ route('ccs.website.convert',['id'=>$item->id]+$r47Context) }}">@csrf<input type="hidden" name="version" value="{{ $item->version }}">
<label>{{ __('Vehicle') }}<select id="web-registered-vehicle" name="vehicle_id" required><option value="">{{ __('Select the correct vehicle') }}</option>@foreach($vehicles as $v)<option value="{{ $v->id }}" @selected((string)old('vehicle_id',$item->vehicle_id)===(string)$v->id)>{{ $v->registration_number }} · {{ $v->make }} {{ $v->model }} · {{ $v->name }}</option>@endforeach</select></label>
<label><input type="checkbox" name="confirm" value="1" required> {{ __('Customer and vehicle verified') }}</label><button @disabled($vehicles->isEmpty())>{{ __('Save & Create Job Card') }}</button></form>
@if($customers->isNotEmpty() && $vehicles->isEmpty())<p>{{ __('This customer has no matching vehicle. Select the customer in the form alongside and add the new vehicle.') }}</p>@endif
</section>
<section><h3>{{ __('Add a new vehicle / customer') }}</h3><form data-ccs-native-submit method="POST" action="{{ route('ccs.website.convert',['id'=>$item->id]+$r47Context) }}">@csrf<input type="hidden" name="version" value="{{ $item->version }}">
<label>{{ __('Vehicle owner') }}<select name="customer_id" id="web-owner"><option value="">{{ __('New customer') }}</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected((string)old('customer_id',$item->customer_id ?: ($customers->count()===1?$c->id:''))===(string)$c->id)>{{ $c->name }} · {{ $c->phone }}</option>@endforeach</select></label>
<div id="web-new-owner"><input type="hidden" name="create_customer" value="1"><div class="fields"><label>{{ __('Customer name') }}<input name="customer_name" value="{{ old('customer_name',$item->name) }}" maxlength="150"></label><label>{{ __('Phone') }}<input name="phone" value="{{ old('phone',$item->phone) }}" maxlength="30"></label><label>{{ __('Customer email') }} {{ \App\Services\CcsFeaturesR87::on('require_email') ? '*' : __('(optional)') }}<input type="email" name="customer_email" value="{{ old('customer_email',$item->email??'') }}" autocomplete="email" maxlength="254"></label>
<div class="web-whatsapp-fields" data-web-whatsapp-fields>
    <label for="web-whatsapp">{{ preg_match('/^si(?:[-_]|$)/i', app()->getLocale()) ? 'WhatsApp අංකය (අත්‍යවශ්‍ය නැත)' : 'WhatsApp (optional)' }}</label>
    <input id="web-whatsapp" name="whatsapp" type="tel" inputmode="tel" autocomplete="off"
        maxlength="30" value="{{ old('whatsapp', $item->whatsapp ?? '') }}">
    <label class="web-whatsapp-same">
        <input id="web-whatsapp-same" type="checkbox" name="phone_is_whatsapp" value="1" @checked(old('phone_is_whatsapp'))>
        {{ preg_match('/^si(?:[-_]|$)/i', app()->getLocale()) ? 'Phone number එක WhatsApp සඳහාත් භාවිත කරනවාද?' : 'Use the phone number for WhatsApp too?' }}
    </label>
</div></div></div>
<div class="fields"><label>{{ __('Plate') }}<input name="registration_number" required value="{{ old('registration_number',$item->registration_number) }}" maxlength="30"></label><label>{{ __('Make') }}<input name="make" required value="{{ old('make') }}" placeholder="Enter vehicle make" maxlength="80"></label><label>{{ __('Model') }}<input name="model" required value="{{ old('model') }}" placeholder="Enter vehicle model" maxlength="100"></label><label>{{ __('Year') }}<input name="manufacture_year" value="{{ old('manufacture_year',preg_match('/^(19|20)\d{2}$/',(string)$item->chassis)?$item->chassis:'') }}" type="number" min="1950" max="2100"></label></div>
<label><input type="checkbox" name="confirm" value="1" required> {{ __('Owner and new vehicle details verified') }}</label><div class="actions web-request-actions"><input type="hidden" name="request_workflow_action" value="vehicle" data-ccs-request-action>
    @if(!$item->customer_id)<button type="submit" class="secondary" name="website_action" value="customer" formaction="{{ route('ccs.website.save-customer', ['id'=>$item->id]+$r47Context) }}" formnovalidate data-web-save-customer>{{ __('Save Customer') }}</button>@endif
    @if(!$item->vehicle_id)
    <button type="submit" class="secondary" name="website_action" value="vehicle">{{ __('Save Vehicle & Customer') }}</button>
    <button type="submit" name="website_action" value="job">{{ __('Save & Create Job Card') }}</button>
@else
    <a href="#web-registered-vehicle">{{ __('Use the saved vehicle to create a Job Card') }}</a>
@endif
</div>
@if($errors->any())
    <div class="notice danger" role="alert">
        @foreach($errors->all() as $message)
            <div>{{ $message }}</div>
        @endforeach
    </div>
@endif</form><p><small>{{ __('Existing customer details stay unchanged. After editing a customer in a new tab, refresh this page.') }}</small></p></section>
</div></section>
<script>const owner=document.getElementById('web-owner'),fresh=document.getElementById('web-new-owner');function toggleOwner(){fresh.hidden=!!owner.value;fresh.querySelectorAll('input').forEach(el=>el.disabled=!!owner.value)}owner.addEventListener('change',toggleOwner);toggleOwner();</script>
@endif
@include('ccs.partials.website-booking-vehicle-modal')
@else
<section class="card r24-card" id="review-history" aria-labelledby="web-review-history-title">
    <h2 id="web-review-history-title">{{ __('Review History') }}</h2>
    @include('ccs.partials.website-review-history', ['compact' => false])
    <a class="btn secondary" href="{{ $reviewUrl }}">{{ __('Back to review') }}</a>
</section>
@endif
<style id="ccs-r26-requests-readability">
/* Supports the original inbox and the R24/R25 review and inbox layouts. */
body.ccs-v2-live.ccs-website-requests #ccsPageContent { font-size: 16px; line-height: 1.55; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 h1,.web-intake-head h1,.web-review-title h1) { font-size: clamp(25px,2.5vw,32px); line-height: 1.25; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 h2,.web-request-panel h2,.r24-card h2,.web-review-grid h2) { font-size: 21px; line-height: 1.4; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 h3,.web-request-panel h3,.r24-card h3,.web-review-grid h3) { font-size: 17px; line-height: 1.4; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-sub,.web-intake-head p,.web-review-title p,.r24-header-meta) { font-size: 16px; line-height: 1.55; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 label,.web-intake-filters label,.web-review-grid label,#booking-vehicle-dialog label) { font-size: 15px; line-height: 1.5; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25,.web-intake-filters,.web-review-grid,#booking-vehicle-dialog) :is(input,select,textarea):not([type=checkbox]):not([type=radio]):not([type=hidden]) { font-size: 16px; min-height: 44px; line-height: 1.45; min-width: 0; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 .wr25-btn,.wr25-row-actions .wr25-btn,.web-review-grid .btn,.web-review-grid button,.r24-actions .btn,.r24-actions button,.web-intake-head .btn,.web-intake-filters button,.web-status-actions .btn) { font-size: 15px; min-height: 42px; line-height: 1.35; white-space: normal; max-width: 100%; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-tabs a,.web-intake-stats a,.wr25-stat span) { font-size: 15px; line-height: 1.4; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-tabs strong { font-size: 14px; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-stat strong { font-size: 28px; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 td,.web-intake-table td) { font-size: 15px; line-height: 1.5; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 th,.web-intake-table th) { font-size: 14px; line-height: 1.4; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 td strong,.wr25 .wr25-ref,.wr25 .wr25-tag,.web-status-actions>span) { font-size: 14px; line-height: 1.45; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 small,.web-review-grid small,.web-request-panel small,.r24-muted,.r24-source,#review-history small) { font-size: 14px; line-height: 1.55; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-dl dt,.web-request-panel dt,.r24-submission dt,.r24-consents,.r24-status) { font-size: 14px; line-height: 1.5; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-dl dd,.web-request-panel dd,.r24-submission dd,.r24-note p,.wr25-note p,.wr25-empty p,.wr25-history li,.web-review-grid p) { font-size: 16px; line-height: 1.55; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-detail-name,.r24-submission .r24-name dd) { font-size: 20px; line-height: 1.4; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent .r24-review .r24-notify { font-size: 15px!important; line-height: 1.5; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-stat { min-height: 98px; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25 table { min-width: 720px; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-detail,.wr25-dl>div,.web-review-grid>section,.r24-submission>div) { min-width: 0; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-row-actions,.r24-actions,.wr25-actions,.web-status-actions) { flex-wrap: wrap; }
@container (max-width:1180px){
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-split { grid-template-columns: minmax(0,1fr); }
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-stats { grid-template-columns: repeat(4,minmax(0,1fr)); }
}
@container (max-width:820px){
 body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-filter,.wr25-filter.reviewed) { grid-template-columns: repeat(2,minmax(0,1fr)); }
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-stats { grid-template-columns: repeat(3,minmax(0,1fr)); }
}
@container (max-width:580px){
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25 table { min-width: 0!important; }
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25 td::before { font-size: 14px; line-height: 1.4; }
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-stats { grid-template-columns: repeat(2,minmax(0,1fr)); }
}
@container (max-width:400px){
 body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-filter,.wr25-filter.reviewed) { grid-template-columns: minmax(0,1fr); }
}
@media(max-width:650px){
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .web-request-split { grid-template-columns: minmax(0,1fr); }
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .web-intake-filters { grid-template-columns: minmax(0,1fr); }
}
</style>
@endsection
