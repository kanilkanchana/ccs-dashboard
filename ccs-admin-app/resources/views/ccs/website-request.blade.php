@extends('ccs.layout')
@section('title', __('Review Website Request'))
@section('body-class','ccs-directory-page ccs-website-requests')
@section('content')
<style>.ccs-directory-page main{max-width:none;padding:16px;min-width:0}.web-review-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:14px}.web-review-grid p{white-space:pre-wrap;overflow-wrap:anywhere}.web-review-grid textarea{min-height:64px;height:64px}.web-review-grid input[type=checkbox]{width:auto}.web-review-grid .fields{grid-template-columns:repeat(2,minmax(0,1fr))}.web-review-grid input[type=checkbox]{width:auto!important}.web-review-grid h2{margin:0 0 10px}.web-review-grid p{margin:8px 0}.web-review-grid label{white-space:normal}.web-review-title{display:flex;gap:15px;align-items:center;justify-content:space-between;flex-wrap:wrap}@media(max-width:950px){.web-review-grid{grid-template-columns:1fr}}@media(max-width:500px){.web-review-grid .fields{grid-template-columns:1fr}}</style>
<div class="web-review-title"><div><h1>{{ $item->public_reference }}</h1><p>{{ __(ucfirst($item->kind)) }} · {{ __(ucfirst(str_replace('_',' ',$item->status))) }} · {{ $item->created_at }}</p></div><a class="btn secondary" href="{{ route('ccs.website.index') }}">{{ __('Website Requests') }}</a></div>
<div class="web-review-grid"><section class="card"><h2>{{ __('Customer submission') }}</h2><p><strong>{{ $item->name }}</strong><br>{{ __('Phone') }}: {{ $item->phone }}<br>{{ __('WhatsApp') }}: {{ $item->whatsapp?:__('Not supplied') }}</p><p>{{ __('Vehicle') }}: {{ $item->vehicle }}<br>{{ __('Plate') }}: {{ $item->registration_number?:__('Not supplied') }}<br>{{ __('Year/chassis') }}: {{ $item->chassis?:__('Not supplied') }}<br>{{ __('Service') }}: {{ $item->service?:__('Not supplied') }}<br>{{ __('Reference') }}: {{ $item->reference?:__('Not supplied') }}</p><p><strong>{{ __('Question / symptoms') }}</strong><br>{{ $item->message?:__('No additional details.') }}</p><p>{{ __('Preferred visit') }}: {{ $item->preferred_date?:__('Not selected') }} {{ $item->preferred_time }}<br>{{ __('Contact consent') }}: {{ $item->contact_consent?__('Yes'):__('No') }} · {{ __('Service reminders') }}: {{ $item->reminder_consent?__('Yes'):__('No') }}</p><small>{{ __('Source') }}: {{ $item->source_page }} · {{ $item->source_origin }}</small>
<div class="actions" style="margin-top:16px"><a class="btn secondary" href="tel:+{{ $item->phone }}">{{ __('Call customer') }}</a><a class="btn secondary" target="_blank" rel="noopener noreferrer" href="https://wa.me/{{ $item->whatsapp?:$item->phone }}?text={{ rawurlencode('CCS Solutions: following up on your request '.$item->public_reference.'.') }}">{{ __('WhatsApp follow-up') }}</a><a href="{{ route('ccs.claims.index',['q'=>$item->registration_number?:$item->reference]) }}">{{ __('Review warranty claims') }}</a></div><p><small>{{ __('A website warranty enquiry does not create or approve a claim. Verify the saved warranty card using the existing claims workflow.') }}</small></p></section>
<section class="card"><h2>{{ __('Staff review / booking confirmation') }}</h2><form data-ccs-native-submit method="POST" action="{{ route('ccs.website.update',$item->id) }}">@csrf<input type="hidden" name="version" value="{{ $item->version }}"><label>{{ __('Status') }}<select name="status">@foreach(\App\Http\Controllers\CcsWebsiteInboxController::STATES as $status)<option value="{{ $status }}" @selected($item->status===$status)>{{ __(ucfirst(str_replace("_", " ", $status))) }}</option>@endforeach</select></label><div class="fields"><label>{{ __('Agreed date') }}<input type="date" name="confirmed_date" value="{{ $item->confirmed_date }}"></label><label>{{ __('Agreed time (Sri Lanka)') }}<input type="time" name="confirmed_time" value="{{ $item->confirmed_time }}"></label></div>@include('ccs.partials.website-booking-contact')
<label>{{ __('Internal notes — staff only') }}<textarea name="internal_notes" maxlength="5000">{{ $item->internal_notes }}</textarea></label>@include('ccs.partials.website-booking-actions')
</form>
@include('ccs.partials.website-booking-result')<p><small>{{ __('Confirm date/time with the customer before marking confirmed. Select Save &amp; notify customer to send a receipt or booking confirmation.') }}</small></p>
@if($linkedJob)<h2>{{ __('Linked job') }}: {{ $linkedJob->job_number }}</h2><div class="actions"><a class="btn" href="{{ route('ccs.jobs',['job_id'=>$linkedJob->id]) }}">{{ __('Open Job Card') }}</a><a class="btn secondary" href="{{ route('ccs.pos',['job_id'=>$linkedJob->id]) }}">{{ __('Open POS') }}</a><a href="{{ route('ccs.customers.serial-records',$item->customer_id) }}">{{ __('Customer serials') }}</a><a href="{{ route('ccs.warranties',['customer_id'=>$item->customer_id]) }}">{{ __('Customer warranties') }}</a></div>@endif</section></div>
@if(!$item->repair_job_id)
<section class="card" style="margin-top:16px"><div class="web-review-title"><h2>{{ __('Customer & vehicle — matched automatically') }}</h2><form method="GET" class="actions"><input name="find" value="{{ $query }}" placeholder="{{ __('Name / phone / plate / customer ID') }}" maxlength="150"><button>{{ __('Search') }}</button><a href="{{ route('ccs.website.show',$item->id) }}">{{ __('Reset') }}</a></form></div>
<div class="web-review-grid">
<section><h3>{{ __('Existing customer / vehicle') }}</h3><p><small>{{ __('Matches use the submitted phone, name and plate. Check ownership before creating the job.') }}</small></p>
@forelse($customers as $c)<div style="padding:10px;border:1px solid #63817b;border-radius:8px;margin-bottom:8px"><strong>{{ $c->name }}</strong> · {{ $c->phone }} · {{ $c->customer_code }} <a target="_blank" rel="noopener" href="{{ route('ccs.customers.show',$c->id) }}">{{ __('View / Edit customer ↗') }}</a></div>@empty<p>{{ __('No matching customer. Use the new customer form alongside.') }}</p>@endforelse
<form data-ccs-native-submit method="POST" action="{{ route('ccs.website.convert',$item->id) }}">@csrf<input type="hidden" name="version" value="{{ $item->version }}">
<label>{{ __('Vehicle') }}<select id="web-registered-vehicle" name="vehicle_id" required><option value="">{{ __('Select the correct vehicle') }}</option>@foreach($vehicles as $v)<option value="{{ $v->id }}" @selected((string)old('vehicle_id',$item->vehicle_id)===(string)$v->id)>{{ $v->registration_number }} · {{ $v->make }} {{ $v->model }} · {{ $v->name }}</option>@endforeach</select></label>
<label><input type="checkbox" name="confirm" value="1" required> {{ __('Customer and vehicle verified') }}</label><button @disabled($vehicles->isEmpty())>{{ __('Save & Create Job Card') }}</button></form>
@if($customers->isNotEmpty() && $vehicles->isEmpty())<p>{{ __('This customer has no matching vehicle. Select the customer in the form alongside and add the new vehicle.') }}</p>@endif
</section>
<section><h3>{{ __('Add a new vehicle / customer') }}</h3><form data-ccs-native-submit method="POST" action="{{ route('ccs.website.convert',$item->id) }}">@csrf<input type="hidden" name="version" value="{{ $item->version }}">
<label>{{ __('Vehicle owner') }}<select name="customer_id" id="web-owner"><option value="">{{ __('New customer') }}</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected((string)old('customer_id',$customers->count()===1?$c->id:'')===(string)$c->id)>{{ $c->name }} · {{ $c->phone }}</option>@endforeach</select></label>
<div id="web-new-owner"><input type="hidden" name="create_customer" value="1"><div class="fields"><label>{{ __('Customer name') }}<input name="customer_name" value="{{ old('customer_name',$item->name) }}" maxlength="150"></label><label>{{ __('Phone') }}<input name="phone" value="{{ old('phone',$item->phone) }}" maxlength="30"></label>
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
    <button type="submit" class="secondary" name="website_action" value="customer" formaction="{{ route('ccs.website.save-customer', $item->id) }}" formnovalidate data-web-save-customer>{{ __('Save Customer') }}</button>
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
<section class="card" id="review-history" aria-labelledby="web-review-history-title" style="margin-top:16px">
    <h2 id="web-review-history-title">{{ __('Review History') }}</h2>
    @include('ccs.partials.website-review-history', ['compact' => false])
    <a href="{{ route('ccs.website.index', ['details' => $item->id]) }}">{{ __('Back to Website Requests') }}</a>
</section>
@include('ccs.partials.website-booking-vehicle-modal')
@include('ccs.partials.r16-website-style')
@endsection
