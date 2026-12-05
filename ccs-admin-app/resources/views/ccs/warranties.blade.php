@extends('ccs.layout')
@section('title',__('Customer Warranties'))
@section('body-class','ccs-directory-page')
@section('content')
<!-- v101 stock warranty layout -->
<link rel="stylesheet" href="{{ asset('ccs-ui/admin-v102.css') }}?v=102"><script src="{{ asset('ccs-ui/admin-v101.js') }}?v=101" defer></script>

@include('ccs.partials.directory-styles')
@include('ccs.partials.editor-styles')
<style>
.warranty-toolbar>div{min-width:180px}.warranty-toolbar input,.warranty-toolbar select{width:100%;min-width:0}.warranty-cards{grid-template-columns:repeat(auto-fit,minmax(min(100%,330px),1fr))!important}.warranty-card{padding:17px!important}.warranty-card h2{line-height:1.4}.warranty-card .actions .btn{font-size:12px;padding:9px 11px}.warranty-card .actions{align-items:center}.warranty-card details{margin-top:12px}.warranty-facts{gap:12px!important}.warranty-dialog{box-sizing:border-box}.warranty-dialog .warranty-row>div{min-width:0}.warranty-dialog input,.warranty-dialog select,.warranty-dialog textarea{box-sizing:border-box;max-width:100%}.warranty-dialog .package details>form{padding-top:8px}@media(min-width:1500px){.warranty-cards{grid-template-columns:repeat(3,minmax(0,1fr))!important}}@media(max-width:600px){.warranty-toolbar>div{flex-basis:100%}.warranty-toolbar>button{width:100%}.page-head .actions{display:flex;flex-wrap:wrap}}

.warranty-card{background:var(--panel)!important;border-color:var(--line)!important}.warranty-dialog .package{background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:18px;margin:12px 0}.warranty-dialog .package>strong{font-size:17px;display:block;margin-bottom:7px}.warranty-dialog .package small{color:var(--muted)}.warranty-card .actions{display:flex;flex-wrap:wrap;gap:8px}.stock-panel input[type=checkbox]{width:auto}

.warranty-toolbar{display:flex;gap:10px;align-items:end;flex-wrap:wrap}.warranty-toolbar>div{flex:1;min-width:200px}.warranty-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,350px),1fr));gap:16px;margin-top:18px}.warranty-card{border:1px solid var(--line);border-radius:14px;background:var(--panel);padding:20px;min-width:0}.warranty-card h2{font-size:18px;margin:12px 0}.warranty-card p{overflow-wrap:anywhere}.warranty-card .badge{display:inline-block;background:var(--bg);border-radius:18px;padding:5px 10px;font-size:12px}.warranty-facts{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin:18px 0}.warranty-facts small{display:block;color:var(--muted)}.warranty-balance{border-top:1px solid var(--line);border-bottom:1px solid var(--line);padding:12px 0;margin:14px 0}.warranty-dialog{width:min(800px,94vw);max-height:90vh;overflow:auto;border:1px solid var(--line);border-radius:14px;padding:22px;background:var(--panel);color:var(--ink)}.warranty-dialog::backdrop{background:#0009}.warranty-dialog textarea{width:100%;min-height:90px;background:var(--bg);color:inherit}.warranty-dialog .dialog-head{display:flex;justify-content:space-between;align-items:center;gap:10px}.warranty-dialog .package{border-bottom:1px solid var(--line);padding:14px 0}.warranty-dialog form{margin:12px 0}.warranty-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}.warranty-card summary,.warranty-dialog summary{cursor:pointer}.warranty-card form button,.warranty-dialog form button{margin-top:12px}.warranty-dialog:not([open]){display:none}@media(max-width:500px){.warranty-facts,.warranty-row{grid-template-columns:1fr}}
</style>
@include('ccs.partials.warranty-layout-r11')
<div class="r11-warranty">
<header class="r11-head">
  <div><span class="r11-kicker">{{ __('Workshop / Warranty') }}</span><h1>{{ __('Customer Warranties') }}</h1><p class="r11-desc">{{ __('Stock part warranties are added automatically when a bill is finalized.') }}</p></div>
  <div class="r11-actions">
    <a class="btn secondary" href="{{ route('ccs.stock') }}">{{ __('Parts & Stock') }}</a>
    <a class="btn secondary" href="{{ route('ccs.customer-access.serial-preview',['customer_id'=>$selectedCustomer,'serial_number'=>$q]) }}">{{ __('Customer Serial Search') }}</a>
    <button type="button" class="secondary" id="openPackages">{{ __('Warranty Packages') }}</button>
    <button type="button" class="r11-primary" id="openManualWarranty">{{ __('+ Add Other Warranty') }}</button>
  </div>
</header>
@if($canApprove)
<section aria-labelledby="r11-types-heading">
  <div class="r11-section-head"><div><h2 id="r11-types-heading">{{ __('Warranty Types') }}</h2><p class="r11-section-note">{{ __('Choose the coverage type and set individual warranty durations.') }}</p></div><a class="btn secondary" href="{{ route('ccs.warranties.typed',['customer_id'=>$selectedCustomer?:null,'job_id'=>$selectedJob?:null]) }}#r10-reminders">{{ __('Expiry reminders') }} &rarr;</a></div>
  <div class="r11-type-grid">
  @foreach(\App\Services\CcsWarrantyType::LABELS as $kind=>$label)
    <a class="r11-type" href="{{ route('ccs.warranties.typed',['customer_id'=>$selectedCustomer?:null,'job_id'=>$selectedJob?:null]) }}#r10-{{ $kind }}">
      <div class="r11-type-top"><span class="r11-icon" aria-hidden="true"><svg class="r11-svg" viewBox="0 0 24 24">
      @if($kind==='service')<path d="M14.7 6.3a4 4 0 0 0-5 5L3 18l3 3 6.7-6.7a4 4 0 0 0 5-5L15 12l-3-3z"/>@elseif($kind==='item')<path d="m3 7 9-5 9 5v10l-9 5-9-5zM3 7l9 5 9-5M12 12v10M7.5 4.5l9 5"/>@else<path d="m12 2 8 3v6c0 5-3.5 8-8 11-4.5-3-8-6-8-11V5zM8 12l3 3 5-6"/>@endif
      </svg></span><span aria-hidden="true" class="r11-section-note">&nearr;</span></div>
      <strong>{{ __($label) }}</strong><p>{{ __(['service'=>'Workshop services and repairs.','item'=>'Spare parts and individual invoice items.','serial'=>'Battery modules and individually tracked serial numbers.'][$kind]) }}</p>
      <span class="r11-type-link">{{ __('Set warranty duration') }} &rarr;</span>
    </a>
  @endforeach
  </div>
</section>
@endif
<section class="r11-panel" aria-labelledby="r11-filter-heading">
  <div class="r11-section-head"><div><h2 id="r11-filter-heading">{{ __('Find warranty cards') }}</h2><p class="r11-section-note">{{ __('Choose a customer or search by vehicle, serial, job or package.') }}</p></div>
    @if($selectedCustomer)<a class="btn secondary" target="_blank" rel="noopener" href="{{ route('ccs.warranties.customer-preview',['customer_id'=>$selectedCustomer]) }}">{{ __('Preview Customer Warranty Page') }} &nearr;</a>@endif
  </div>
  <form method="GET" action="{{ route('ccs.warranties') }}">
    <div class="warranty-toolbar">
      <div class="r11-field"><label for="customerFilterText">{{ __('Find Customer') }}</label><input id="customerFilterText" maxlength="150" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="warrantyCustomerResults" placeholder="{{ __('Name, customer ID or phone') }}"><div id="warrantyCustomerResults" hidden></div><small class="r11-field-help" id="warrantyCustomerSearchStatus" role="status" aria-live="polite"></small></div>
      <div class="r11-field"><label for="warrantyCustomer">{{ __('Select Customer') }}</label><select name="customer_id" id="warrantyCustomer"><option value="">{{ __('All Customers') }}</option>
      @foreach($customers as $customer)<option value="{{ $customer->id }}" @selected($selectedCustomer===$customer->id)>{{ $customer->name }} · {{ $customer->customer_code }} · {{ $customer->phone }}</option>@endforeach
      </select></div>
      <div class="r11-field r11-filter-field"><label for="r11-card-query">{{ __('Filter Cards') }}</label><input id="r11-card-query" name="q" maxlength="150" value="{{ $q }}" placeholder="{{ __('Vehicle plate, serial, job or package') }}"></div>
    </div>
    <div class="r11-filter-actions"><a class="btn secondary" href="{{ route('ccs.warranties') }}">{{ __('Clear filters') }}</a><button type="submit" class="r11-primary">{{ __('View Warranty Cards') }}</button></div>
  </form>
</section>

@if($selectedCustomer && $partsWithoutCards->isNotEmpty())
<section class="directory-panel" style="margin-bottom:18px"><h2 class="directory-section-title">{{ __('Parts without a warranty card') }}</h2><p style="padding:0 18px">{{ __('A saved serial does not automatically include warranty. Check the package agreed for this sale.') }}</p><div class="directory-scroll"><table class="directory-table"><thead><tr><th>{{ __('Part / Serial') }}</th><th>{{ __('Job / Invoice') }}</th><th>{{ __('Warranty Status') }}</th><th>{{ __('Action') }}</th></tr></thead><tbody>
@foreach($partsWithoutCards as $part)
<tr><td>{{ $part->description }}<small>{{ $part->serial_number ?: '—' }}</small></td><td>{{ $part->registration_number }}<small>{{ $part->job_number }} · <a href="{{ route('ccs.invoices.show',$part->invoice_id) }}">{{ $part->invoice_number }}</a></small></td><td>{{ __($part->sale_warranty_snapshot ? 'Sale package saved, but no card recorded. Ask the owner to check.' : 'No warranty package was saved with this sale.') }}</td><td><button type="button" class="secondary" data-warranty-part="{{ $part->id }}" data-warranty-job="{{ $part->repair_job_id }}">{{ __('Review / Add Warranty') }}</button></td></tr>
@endforeach
</tbody></table></div><p class="muted" style="padding:0 18px">{{ __('Up to 50 recent parts are shown. Adding warranty requires the agreed package and owner approval; existing sales are not changed automatically.') }}</p></section>
@endif

<section class="r11-results" aria-labelledby="r11-results-heading"><div class="r11-section-head"><div><h2 id="r11-results-heading">{{ __('Warranty cards') }}</h2><p class="r11-section-note">{{ __('Saved coverage, expiry dates and service history.') }}</p></div><span class="r11-count">{{ $entries->total() }} {{ __('warranty cards') }}</span></div><div class="warranty-cards" data-v68-cards="warranties">
@forelse($entries as $entry)
@php
$snapshot=json_decode($entry->terms_snapshot,true)??[];
$approved=$entry->approved_by_owner && $entry->active && ($snapshot['provisional']??true)===false;
$card=$entry->card_status;
$labels=['pending'=>'Pending confirmation','no_warranty'=>'No Warranty','not_started'=>'Not started','time_elapsed'=>'Time limit elapsed','time_remaining'=>'Time remaining','no_time_limit'=>'Mileage / agreed conditions'];
$benefits=$entry->benefits;
@endphp
<article class="warranty-card"><div style="display:flex;gap:8px;justify-content:space-between;flex-wrap:wrap"><strong>{{ $card['card_number'] }}</strong><span class="badge">{{ __(($snapshot['revoked']??false)?'Revoked — invoice voided':($approved?($labels[$card['state']]??'Approved'):'Pending confirmation')) }}</span></div><h2>{{ $snapshot['name']??$entry->rule_name }}</h2><p class="muted">{{ \App\Services\CcsWarrantyType::label($snapshot,$entry->invoice_item_id) }}</p><p><strong>{{ $entry->customer_name }}</strong><br>{{ $entry->registration_number }} · {{ $entry->make }} {{ $entry->model }}</p><p>{{ $snapshot['covered_description']??__('Job / service warranty') }}<br><strong>{{ $snapshot['covered_serial']??'' }}</strong><small> · {{ $entry->job_number }}</small></p>
<div class="warranty-facts"><div><small>{{ __('Given / Start Date') }}</small><strong>{{ $entry->starts_on??'—' }}</strong></div><div><small>{{ __('Ends On') }}</small><strong>{{ $entry->expires_on??'—' }}</strong></div><div><small>{{ __('Warranty Range') }}</small><strong>{{ ($snapshot['coverage_kind']??'')==='no_warranty'?__('No Warranty'):((int)($snapshot['duration_months']??0)>0?$snapshot['duration_months'].' '.__('months'):'—').' / '.((int)($snapshot['distance_km']??0)>0?number_format($snapshot['distance_km']).' km':'—') }}</strong></div><div><small>{{ __('Time Left') }}</small><strong>{{ $approved && $card['remaining_days']!==null?$card['remaining_days'].' '.__('days'): '—' }}</strong></div></div>
@if($entry->mileage_limit_km!==null)
<p>{{ __('Mileage Limit') }}: {{ number_format($entry->mileage_limit_km) }} km<br>{{ __('Distance Left at Saved Mileage') }}: {{ $approved && $card['remaining_km']!==null?number_format($card['remaining_km']).' km':__('Current mileage not available') }}</p>
@endif
@if($benefits['included']>0)
<div class="warranty-balance"><strong>{{ __('Free Services Remaining') }}: {{ $benefits['remaining'] }} / {{ $benefits['included'] }}</strong><br><small>{{ __('Used') }}: {{ $benefits['used'] }}</small></div>
@endif
<details><summary>{{ __('Conditions & History') }}</summary><p style="white-space:pre-wrap">{{ $snapshot['terms']??'—' }}</p><small>{{ __('Warranty Limit Basis') }}: {{ __(['time_first'=>'Time based','distance_first'=>'Distance based','whichever_first'=>'Whichever comes first','custom'=>'Custom - explain in conditions'][$snapshot['limit_basis']??'']??'Needs owner confirmation') }}</small>
@foreach($benefits['visits'] as $visit)
<p>{{ $visit->service_date }} · {{ $visit->job_number }} · {{ $visit->mileage_km??'—' }} km</p>
@endforeach
</details>
@if(!$approved)
<p class="muted">{{ $snapshot['approval_pending_reason']??__('This card is not published to the customer yet.') }}</p>
@endif
@if($canApprove && ($snapshot['provisional']??true)!==false)
<details><summary>{{ __('Confirm This Card') }}</summary>@if(app(\App\Services\CcsAdministration::class)->can(auth()->user(),'ccs.warranties.approve','POST'))
<form method="POST" action="{{ route('ccs.warranties.approve',$entry->id) }}">
@csrf
@if((int)($snapshot['distance_km']??0)>0 && $entry->mileage_limit_km===null)
<label>{{ __('Starting Mileage (km)') }}</label><input name="starting_mileage_km" type="number" min="0" max="2000000" required>
@endif
<label><input type="checkbox" name="confirmation" value="1" required style="width:auto"> {{ __('Confirm saved terms and dates') }}</label><button type="submit">{{ __('Confirm Warranty') }}</button></form>
@endif
</details>
@endif
@if($approved && $benefits['remaining']>0)
<details style="margin-top:12px"><summary>{{ __('Record Free Service') }}</summary><form method="POST" action="{{ route('ccs.warranties.free-services',$entry->id) }}">
@csrf
<label>{{ __('Service Job (same vehicle)') }}</label><select name="repair_job_id" required><option value="">{{ __('Choose Job') }}</option>
@foreach($jobs->where('vehicle_id',$entry->vehicle_id) as $serviceJob)
<option value="{{ $serviceJob->id }}">{{ $serviceJob->job_number }}</option>
@endforeach
</select><label>{{ __('Service Date') }}</label><input name="service_date" type="date" required max="{{ today()->toDateString() }}" value="{{ today()->toDateString() }}"><label>{{ __('Mileage (km)') }}</label><input name="mileage_km" type="number" min="0" max="2000000"><label><input type="checkbox" name="confirmation" value="1" required style="width:auto"> {{ __('Service completed and eligibility checked against the agreed conditions.') }}</label><button type="submit">{{ __('Record Free Service') }}</button></form></details>
@endif
@if($approved)
@php
$phone=preg_replace('/\D/','',$entry->customer_whatsapp?:$entry->customer_phone);
if(strlen($phone)===10 && str_starts_with($phone,'0'))$phone='94'.substr($phone,1);
$message="CCS Warranty ".$card['card_number']."\nCustomer: ".$entry->customer_name."\nVehicle: ".$entry->registration_number."\nPart: ".($snapshot['covered_description']??'Job / service')."\nSerial: ".($snapshot['covered_serial']??'—')."\nPackage: ".($snapshot['name']??$entry->rule_name)."\nStart: ".$entry->starts_on."\nEnds: ".($entry->expires_on??'See mileage / conditions')."\nDuration: ".($snapshot['duration_months']??0)." months; distance: ".($snapshot['distance_km']??0)." km\nMileage limit: ".($entry->mileage_limit_km??'—')."\nFree services remaining: ".$benefits['remaining']." / ".$benefits['included']."\nConditions: ".($snapshot['terms']??'—');
@endphp
<div class="actions" style="margin-top:14px">
<!-- CCS_COUNTER_CHECKOUT_R3_CARD -->
@if(!empty($entry->is_system_walkin))
@if(!empty($entry->counter_invoice_id))<a class="btn secondary" href="{{ route('ccs.invoices.show',$entry->counter_invoice_id) }}">{{ __('View Sale Invoice') }} · {{ $entry->counter_invoice_number }}</a>@endif
<small>{{ __('Counter sale warranty: keep the invoice and serial number as proof of purchase.') }}</small>
@else
@if(strlen($phone)>=8 && strlen($phone)<=15)
<!-- CCS_CARE_V3_WARRANTY -->@include('ccs.partials.care-icon',['careKind'=>'serial','careId'=>$entry->id])
@else
<small>{{ __('Add a valid customer phone / WhatsApp number to share.') }}</small>
@endif
<a class="btn secondary" href="{{ route('ccs.customers.serial-records',['id'=>$entry->customer_id,'print'=>1]) }}">{{ __('Serial Records Job Card') }}</a> @if(!empty($snapshot['covered_serial']))<a href="{{ route('ccs.customers.serial-records',['id'=>$entry->customer_id,'serial'=>$snapshot['covered_serial']]) }}">{{ __('View This Serial') }}</a>@endif
@endif</div>
@endif
<p class="muted" style="font-size:11px">{{ __('Time and distance shown are recorded limits. Coverage depends on the agreed conditions.') }}</p></article>
@empty
<section class="r11-empty"><span class="r11-icon" aria-hidden="true"><svg class="r11-svg" viewBox="0 0 24 24"><path d="m12 2 8 3v6c0 5-3.5 8-8 11-4.5-3-8-6-8-11V5zM9 12h6"/></svg></span><h3>{{ __('No matching warranty cards') }}</h3><p>{{ __('Try another customer or clear your filters. Saved warranty cards will appear here.') }}</p>@if($selectedCustomer || $q)<a class="btn secondary" href="{{ route('ccs.warranties') }}">{{ __('Clear filters') }}</a>@endif</section>
@endforelse
</div><div class="r11-pagination">{{ $entries->links() }}</div></section>
<dialog class="warranty-dialog editor-window" id="packagesDialog"><div class="dialog-head"><h2>{{ __('Warranty Packages') }}</h2><button type="button" data-close="packagesDialog">{{ __('Close') }}</button></div><p class="muted">{{ __('Default packages are prepared. Review once, then choose an approved package in Parts & Stock. Add a new package whenever terms differ.') }}</p>
@if((request()->boolean('packages') || session('ccs_package_approval_id')) && session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
@if(old('ccs_package_approval_id') && $errors->any())
<div class="notice danger" role="alert"><strong>Package not approved. Review the following:</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul><p>Review the saved conditions, correct any missing details and confirm before retrying.</p></div>
@endif
<style>
@media screen {
#packagesDialog {padding:0 16px 16px}
#packagesDialog > .dialog-head {padding:9px 0!important;min-height:0!important}
#packagesDialog > .dialog-head h2 {font-size:17px;margin:0}
#packagesDialog .ccs-package-toolbar {display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin:8px 0 12px}
#packagesDialog .ccs-package-toolbar input {flex:1 1 195px;max-width:320px;width:100%;min-width:0;margin:0}
#packagesDialog .ccs-package-toolbar button {margin:0;padding:4px 10px!important;min-height:32px!important;border-radius:999px!important}
#packagesDialog .ccs-package-toolbar button[aria-pressed="true"] {background:var(--t-button,#a5d8ea)!important;color:var(--t-button-ink,#10212b)!important}
#packagesDialog .package-list {display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:10px!important;align-items:start}
#packagesDialog .package-list > .package {min-width:0;padding:12px!important;margin:0!important;min-height:0!important;height:auto!important;border-radius:10px!important;overflow-wrap:anywhere}
#packagesDialog .package-list > .package[hidden], #packagesDialog #ccsPackageEmpty[hidden] {display:none!important}
#packagesDialog .package > strong {font-size:15px;line-height:1.3;margin:0 0 5px}
#packagesDialog .package > p {margin:5px 0}
#packagesDialog .package > details {margin:4px 0}
#packagesDialog .package form {margin-top:7px;padding-top:7px}
#packagesDialog .package form label {display:flex;align-items:flex-start;gap:6px;margin:0 0 6px}
#packagesDialog .package button {min-height:32px!important;padding:4px 8px!important;margin:2px 0!important}
@media(max-width:1000px){#packagesDialog .package-list {grid-template-columns:repeat(3,minmax(0,1fr))!important}}
@media(max-width:750px){#packagesDialog .package-list {grid-template-columns:repeat(2,minmax(0,1fr))!important}}
@media(max-width:480px){#packagesDialog .package-list {grid-template-columns:minmax(0,1fr)!important}}
@media(pointer:coarse){#packagesDialog :is(.ccs-package-toolbar button,.package button) {min-height:44px!important}}
}
</style>
<div class="ccs-package-toolbar">
    <input type="search" id="ccsPackageSearch" placeholder="{{ __('Search packages…') }}" aria-label="{{ __('Search packages') }}" autocomplete="off">
    <button type="button" class="secondary" data-package-filter="all" aria-pressed="true">{{ __('All') }}</button>
    <button type="button" class="secondary" data-package-filter="approved" aria-pressed="false">{{ __('Approved') }}</button>
    <button type="button" class="secondary" data-package-filter="draft" aria-pressed="false">{{ __('Draft') }}</button>
    <button type="button" class="secondary" data-package-filter="default" aria-pressed="false">{{ __('Default packages') }}</button>
</div>
<p id="ccsPackageEmpty" role="status" hidden>{{ __('No matching warranty packages.') }}</p>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dialog = document.getElementById('packagesDialog');
    const search = document.getElementById('ccsPackageSearch');
    const filters = Array.from(dialog.querySelectorAll('[data-package-filter]'));
    const cards = Array.from(dialog.querySelectorAll('[data-package-status]'));
    let filter = 'all';
    function update() {
        const query = search.value.trim().toLocaleLowerCase();
        let visible = 0;
        cards.forEach(function (card) {
            const matchesFilter = filter === 'all' || card.dataset.packageStatus === filter
                || (filter === 'default' && card.dataset.packageDefault === '1');
            card.hidden = !matchesFilter || !card.textContent.toLocaleLowerCase().includes(query);
            if (!card.hidden) visible++;
        });
        document.getElementById('ccsPackageEmpty').hidden = visible > 0;
    }
    search.addEventListener('input', update);
    filters.forEach(function (button) {
        button.addEventListener('click', function () {
            filter = button.dataset.packageFilter;
            filters.forEach(function (option) {
                option.setAttribute('aria-pressed', String(option === button));
            });
            update();
        });
    });
    update();
});
</script>
<div class="package-list">
@foreach($rules as $rule)
<section class="package" data-package-status="{{ $rule->approved_by_owner && $rule->active ? 'approved' : 'draft' }}" data-package-default="{{ $rule->package_key ? '1' : '0' }}"><strong>{{ $rule->name }}</strong><small>{{ __($rule->package_key?'Default package':'Custom package') }}</small><small> · {{ __($rule->approved_by_owner&&$rule->active?'Approved':'Draft') }}</small><p>{{ $rule->duration_months??0 }} {{ __('months') }} · {{ $rule->distance_km??'—' }} km · {{ $rule->free_service_count }} {{ __('free services') }}</p><details><summary>{{ __('Conditions') }}</summary><p style="white-space:pre-wrap">{{ $rule->terms }}</p></details>
@if($canApprove)
<button type="button" class="secondary" data-package-edit="editPackage{{ $rule->id }}">{{ __('Edit Package Details') }}</button>
@if(!$rule->approved_by_owner)
@if(app(\App\Services\CcsAdministration::class)->can(auth()->user(),'ccs.warranties.rules.approve','POST'))
<form method="POST" action="{{ route('ccs.warranties.rules.approve',$rule->id) }}" data-ccs-native-submit data-ccs-package-approval>
@csrf
<input type="hidden" name="ccs_package_approval_id" value="{{ $rule->id }}">
<input type="hidden" name="limit_basis" value="{{ $rule->limit_basis }}">
<p class="ccs-package-approval-basis">{{ __('Warranty Limit Basis') }}: {{ __(['time_first'=>'Time based','distance_first'=>'Distance based','whichever_first'=>'Whichever comes first','custom'=>'Custom - explain in conditions'][$rule->limit_basis] ?? 'Not selected — edit package details') }}</p>
<label><input type="checkbox" name="confirmation" value="1" required style="width:auto"> {{ __('I confirm these warranty conditions are owner-approved.') }}</label>
<div class="ccs-package-approval-feedback" data-approval-feedback role="alert" hidden></div>
<p class="muted" data-approval-progress role="status" hidden></p>
<button type="submit">{{ __('Approve Package') }}</button></form>
@endif

@endif
@endif
</section>
@endforeach
</div>
<p><button type="button" id="openNewPackage">{{ __('+ Add New Package') }}</button></p>
@if(!$canApprove)
<p class="muted">{{ __('Package approval is available to the designated owner account.') }}</p>
@endif
</dialog>
@include('ccs.partials.r94-warranty-draft')
@if($canApprove)
@foreach($rules as $rule)
<dialog class="warranty-dialog editor-window" id="editPackage{{ $rule->id }}"><div class="dialog-head"><h2>{{ __('Edit Package Details') }} · {{ $rule->name }}</h2><button type="button" data-close="editPackage{{ $rule->id }}">{{ __('Close') }}</button></div><form method="POST" action="{{ route('ccs.warranties.rules.update',$rule->id) }}">
@csrf<input type="hidden" name="package_editor_id" value="{{ $rule->id }}">
<label>{{ __('Package Name') }}</label><input name="name" required maxlength="255" value="{{ $rule->name }}">
@if($rule->approved_by_owner)
<p class="muted">{{ __('Saving creates a new draft revision. Approve and select it in stock for future sales.') }}</p>
@endif
<div class="warranty-row"><div><label>{{ __('Duration (months)') }}</label><input name="duration_months" type="number" min="0" max="120" value="{{ $rule->duration_months }}"></div><div><label>{{ __('Distance (km)') }}</label><input name="distance_km" type="number" min="0" max="1000000" value="{{ $rule->distance_km }}"></div></div><label>{{ __('Included Free Services') }}</label><input name="free_service_count" type="number" min="0" max="20" value="{{ $rule->free_service_count }}"><label>{{ __('Warranty Limit Basis') }}</label><select name="limit_basis" required>
@foreach(['time_first'=>'Time based','distance_first'=>'Distance based','whichever_first'=>'Whichever comes first','custom'=>'Custom - explain in conditions'] as $value=>$label)
<option value="{{ $value }}" @selected($rule->limit_basis===$value)>{{ __($label) }}</option>
@endforeach
</select><label>{{ __('Conditions') }}</label><textarea name="terms" required maxlength="5000">{{ $rule->terms }}</textarea><div class="editor-footer"><button type="submit">{{ __('Save Package') }}</button></div></form></dialog>
@endforeach
@endif
<dialog class="warranty-dialog editor-window" id="manualWarrantyDialog"><div class="dialog-head"><h2>{{ __('Add Other Warranty') }}</h2><button type="button" data-close="manualWarrantyDialog">{{ __('Close') }}</button></div><p class="muted">{{ __('Use this for manual parts or services. Stock sales already create their cards automatically.') }}</p><form method="POST" action="{{ route('ccs.warranties.assign') }}">
@csrf
<label>{{ __('Select Customer') }}</label><select id="manualWarrantyCustomer" required><option value="">{{ __('Select Customer') }}</option>
@foreach($customers as $person)<option value="{{ $person->id }}" @selected($selectedCustomer===$person->id)>{{ $person->name }} · {{ $person->customer_code }} · {{ $person->phone }}</option>@endforeach
</select><p id="manualWarrantyStatus" class="muted" role="status"></p><label>{{ __('Repair Job') }}</label><select id="warrantyJob" name="repair_job_id" required><option value="">{{ __('Choose Job') }}</option>
@foreach($jobs as $job)
<option value="{{ $job->id }}" data-mileage="{{ $job->mileage_at_service_km }}" @selected((int)old('repair_job_id',$selectedJob)===$job->id)>{{ $job->job_number }} · {{ $job->registration_number }}</option>
@endforeach
</select><label>{{ __('Covered Battery / Part') }}</label><select id="warrantyPart" name="invoice_item_id"><option value="">{{ __('Whole job / saved battery module') }}</option></select><label>{{ __('Covered Serial (optional)') }}</label><input name="covered_serial" id="coveredSerial" maxlength="100" value="{{ old('covered_serial') }}"><label>{{ __('Warranty Package') }}</label><select name="warranty_rule_id" required><option value="">{{ __('Choose Rule') }}</option>
@foreach($rules as $rule)
<option value="{{ $rule->id }}">{{ $rule->name }} · {{ __($rule->approved_by_owner&&$rule->active?'Approved':'Draft') }}</option>
@endforeach
</select><div class="warranty-row"><div><label>{{ __('Start Date') }}</label><input name="starts_on" type="date" required value="{{ old('starts_on',today()->toDateString()) }}"></div><div><label>{{ __('Starting Mileage (km)') }}</label><input id="warrantyMileage" name="starting_mileage_km" type="number" min="0" max="2000000" value="{{ old('starting_mileage_km') }}"></div></div>
@if($canApprove)
<label><input style="width:auto" type="checkbox" name="issue_now" value="1"> {{ __('Issue approved warranty now') }}</label>
@endif
<div class="editor-footer"><button type="submit">{{ __('Save Warranty') }}</button></div></form></dialog>
<script>
(()=>{
const $=id=>document.getElementById(id),customer=$('warrantyCustomer'),allCustomers=[...customer.options].filter(option=>option.value).map(option=>({id:option.value,label:option.textContent}));
const search=$('customerFilterText'),results=$('warrantyCustomerResults'),searchStatus=$('warrantyCustomerSearchStatus'),t=value=>window.ccsText?window.ccsText(value):value;
let customerMatches=[];
function chooseCustomer(id){customer.value=String(id);customer.form.querySelector('[name=q]').value='';customer.form.requestSubmit();}
function findCustomers(){const q=search.value.trim().toLocaleLowerCase();results.replaceChildren();results.hidden=!q;search.setAttribute('aria-expanded',q?'true':'false');if(!q){searchStatus.textContent='';customerMatches=[];return;}
 const digits=q.replace(/[^0-9]/g,'');customerMatches=allCustomers.filter(option=>option.label.toLocaleLowerCase().includes(q)||(digits.length>=4&&/^[+0-9 ()-]+$/.test(q)&&option.label.split(' · ').at(-1).replace(/[^0-9]/g,'').includes(digits)));
 searchStatus.textContent=customerMatches.length?customerMatches.length+' '+t('matching customers. Choose the correct ID / phone.') : t('No matching customers.');
 for(const option of customerMatches){const button=document.createElement('button');button.type='button';button.className='secondary';button.textContent=option.label;button.style.cssText='display:block;width:100%;text-align:left;margin:4px 0';button.addEventListener('click',()=>chooseCustomer(option.id));results.append(button);}
}
search.addEventListener('input',findCustomers);search.addEventListener('keydown',event=>{if(event.key==='Enter'){event.preventDefault();if(customerMatches.length===1)chooseCustomer(customerMatches[0].id);else results.querySelector('button')?.focus();}if(event.key==='Escape'){results.hidden=true;search.setAttribute('aria-expanded','false');}});
customer.addEventListener('change',()=>chooseCustomer(customer.value));
$('openNewPackage').onclick=()=>{$('packagesDialog').close();$('newPackageDialog').showModal();};$('openPackages').onclick=()=>$('packagesDialog').showModal();$('openManualWarranty').onclick=()=>{$('manualWarrantyDialog').showModal();if(!$('manualWarrantyCustomer').value)$('manualWarrantyStatus').textContent=t('Select a customer to load their jobs and parts.');};document.querySelectorAll('[data-package-edit]').forEach(button=>button.addEventListener('click',()=>{$('packagesDialog').close();$(button.dataset.packageEdit).showModal();}));document.querySelectorAll('[data-close]').forEach(button=>button.onclick=()=>$(button.dataset.close).close());
let parts={{ Illuminate\Support\Js::from($partChoices) }},oldPart={{ Illuminate\Support\Js::from(old('invoice_item_id','')) }},jobs=$('warrantyJob'),partSelect=$('warrantyPart');
function fillParts(selected=''){partSelect.replaceChildren();const blank=document.createElement('option');blank.value='';blank.textContent='Whole job / saved battery module';partSelect.append(blank);for(const part of parts){if(String(part.repair_job_id)!==jobs.value)continue;const option=document.createElement('option');option.value=part.id;option.textContent=part.description+(part.serial_number?' · '+part.serial_number:'');option.dataset.serial=part.serial_number||'';partSelect.append(option);}partSelect.value=String(selected);if(partSelect.selectedIndex<0)partSelect.value='';}
jobs.onchange=()=>{$('warrantyMileage').value=jobs.selectedOptions[0]?.dataset.mileage||'';$('coveredSerial').value='';fillParts();};partSelect.onchange=()=>{$('coveredSerial').value=partSelect.selectedOptions[0]?.dataset.serial||'';};fillParts(oldPart);if(!$('warrantyMileage').value)$('warrantyMileage').value=jobs.selectedOptions[0]?.dataset.mileage||'';
let manualVersion=0;const manualSave=$('manualWarrantyDialog').querySelector('button[type=submit]');
$('manualWarrantyCustomer').addEventListener('change',async()=>{
 const version=++manualVersion,id=$('manualWarrantyCustomer').value;manualSave.disabled=false;jobs.disabled=false;jobs.replaceChildren();const blank=document.createElement('option');blank.value='';blank.textContent=t('Choose Job');jobs.append(blank);parts=[];fillParts();$('coveredSerial').value='';$('warrantyMileage').value='';
 if(!id){$('manualWarrantyStatus').textContent=t('Select a customer to load their jobs and parts.');return;}
 jobs.disabled=true;manualSave.disabled=true;$('manualWarrantyStatus').textContent=t('Loading jobs…');
 try{const response=await fetch({{ Illuminate\Support\Js::from(route('ccs.warranties.customer-jobs')) }}+'?'+new URLSearchParams({customer_id:id}),{credentials:'same-origin',headers:{Accept:'application/json'},cache:'no-store'});if(!response.ok)throw Error(t('Unable to load jobs. Please try again.'));const body=JSON.parse((await response.text()).trim().replace(/^\uFEFF/,''));if(version!==manualVersion)return;parts=body.parts;for(const job of body.jobs){const option=document.createElement('option');option.value=job.id;option.textContent=job.job_number+' · '+job.registration_number;option.dataset.mileage=job.mileage_at_service_km??'';jobs.append(option);}$('manualWarrantyStatus').textContent=body.jobs.length?'':t('This customer has no repair jobs yet. Add a job first.');}catch(error){if(version===manualVersion)$('manualWarrantyStatus').textContent=error.message;}finally{if(version===manualVersion){jobs.disabled=false;manualSave.disabled=false;}}
});
document.querySelectorAll('[data-warranty-part]').forEach(button=>button.addEventListener('click',()=>{jobs.value=button.dataset.warrantyJob;jobs.onchange();fillParts(button.dataset.warrantyPart);partSelect.onchange();$('manualWarrantyDialog').showModal();}));
const packageEditor={{ Illuminate\Support\Js::from((int)old('package_editor_id',0)) }};if(packageEditor&&$('editPackage'+packageEditor))$('editPackage'+packageEditor).showModal();
const r94DraftFailed={{ Illuminate\Support\Js::from((bool)old('r94_package_draft')) }};const openPackages={{ Illuminate\Support\Js::from(request()->boolean('packages') || (bool)old('name') || (bool)old('ccs_package_approval_id') || (bool)session('ccs_package_approval_id')) }}||r94DraftFailed;if(openPackages&&!packageEditor){if(r94DraftFailed){if(!$('newPackageDialog').open)$('newPackageDialog').showModal();}else if(!$('packagesDialog').open)$('packagesDialog').showModal();}
const openManual={{ Illuminate\Support\Js::from((bool)old('repair_job_id')) }};if(openManual&&!openPackages)$('manualWarrantyDialog').showModal();
})();
</script>
<style id="ccs-package-approval-r1-style">
#packagesDialog [data-ccs-package-approval] .ccs-package-approval-feedback{margin:9px 0;padding:9px 11px;border:1px solid #dc6660;border-radius:8px;color:var(--ink,inherit);overflow-wrap:anywhere}
#packagesDialog [data-ccs-package-approval] .ccs-package-approval-feedback[hidden],#packagesDialog [data-ccs-package-approval] [data-approval-progress][hidden]{display:none!important}
#packagesDialog [data-ccs-package-approval] [aria-invalid="true"]{outline:2px solid #dc6660;outline-offset:2px}
#packagesDialog .ccs-package-approval-basis{font-size:.85em;line-height:1.5;opacity:.85;margin:6px 0}
</style>
<script id="ccs-package-approval-r1-script">
(()=>{
 const dialog=document.getElementById('packagesDialog');
 if(!dialog||dialog.dataset.ccsPackageApprovalReady==='1')return;
 dialog.dataset.ccsPackageApprovalReady='1';
 const forms=[...dialog.querySelectorAll('form[data-ccs-package-approval]')];
 const basisValues=['time_first','distance_first','whichever_first','custom'];
 const t=(en,si)=>/^si(?:[-_]|$)/i.test(document.documentElement.lang)?si:en;
 for(const form of forms){
  const confirmation=form.elements.namedItem('confirmation');
  const basis=form.elements.namedItem('limit_basis');
  const feedback=form.querySelector('[data-approval-feedback]');
  const progress=form.querySelector('[data-approval-progress]');
  const button=form.querySelector('button[type="submit"]');
  if(!confirmation||!basis||!feedback||!progress||!button)continue;
  let busy=false;
  function clear(){feedback.hidden=true;feedback.textContent='';confirmation.removeAttribute('aria-invalid');}
  function show(msg,focus=false){feedback.textContent=msg;feedback.hidden=false;if(focus){confirmation.setAttribute('aria-invalid','true');confirmation.focus();}}
  function reset(){busy=false;progress.hidden=true;progress.textContent='';button.removeAttribute('aria-busy');}
  // Native constraint validation remains active, including when JS fails.
  form.addEventListener('invalid',event=>{
   if(event.target===confirmation)show(t('Tick the owner confirmation before approving this package.','Package එක approve කිරීමට පෙර Owner confirmation එක tick කරන්න.'));
  },true);
  confirmation.addEventListener('change',()=>{if(confirmation.checked)clear();});
  form.addEventListener('submit',event=>{
   if(event.defaultPrevented)return;
   if(busy){event.preventDefault();return;}
   clear();
   if(!confirmation.checked){event.preventDefault();show(t('Tick the owner confirmation before approving this package.','Package එක approve කිරීමට පෙර Owner confirmation එක tick කරන්න.'),true);return;}
   if(!basisValues.includes(basis.value)){event.preventDefault();show(t('Open Edit Package Details, choose a warranty limit basis, save, then approve.','Edit Package Details තුළ warranty limit basis එක තෝරා save කර නැවත approve කරන්න.'));return;}
   busy=true;progress.textContent=t('Submitting approval. Checking saved package conditions…','Approval එක submit කර saved conditions පරීක්ෂා කරනවා…');progress.hidden=false;button.setAttribute('aria-busy','true');
   // Leave native submit, CSRF, server-side owner/terms checks and redirects intact.
   queueMicrotask(()=>{if(event.defaultPrevented)reset();});
  });
  window.addEventListener('pageshow',reset);
 }
})();
</script>
</div>
@endsection
