@extends('ccs.layout')
@section('title', __('Vehicles'))
@section('body-class', 'ccs-directory-page r3-listing')
@section('content')
<div class="eyebrow">{{ __('CUSTOMERS') }}</div>
<div class="heading"><div><h1>{{ __('Vehicles') }}</h1><p>{{ __('Vehicle records, multiple vehicles per customer, installed serials and service history.') }}</p></div><div class="actions"><button type="button" class="btn primary" data-r3-open="vehicleDialog">+ {{ __('New vehicle') }}</button></div></div>
<section class="card r3-list-card"><form class="filters" method="GET" action="{{ route('ccs.vehicles.index') }}"><input type="search" name="q" maxlength="150" value="{{ $search ?? request()->query('q','') }}" placeholder="{{ __('Search vehicles...') }}">@if($selectedCustomer)<input type="hidden" name="customer_id" value="{{ $selectedCustomer }}">@endif<button type="submit" class="btn small">{{ __('Search') }}</button><a class="btn small" href="{{ route('ccs.vehicles.index') }}">{{ __('Reset') }}</a><span class="spacer"></span><button type="button" class="btn small" data-r3-csv="r3-list-table">{{ __('Export CSV (page)') }}</button></form><div class="tablewrap"><table class="tbl" id="r3-list-table"><thead><tr><th>{{ __('ID') }}</th><th>{{ __('Plate Number') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Model') }}</th><th>{{ __('Registered Year') }}</th><th>{{ __('Mileage (KM)') }}</th><th>{{ __('Actions') }}</th></tr></thead><tbody>
@forelse($vehicles as $vehicle)
<tr><td><a class="link" href="{{ route('ccs.customers.show',['id'=>$vehicle->customer_id,'vehicle_id'=>$vehicle->id]) }}">{{ $vehicle->vehicle_code }}</a></td><td><b>{{ $vehicle->registration_number }}</b></td><td><a class="link" href="{{ route('ccs.customers.show',$vehicle->customer_id) }}">{{ $vehicle->customer_name }}</a><span class="sub">{{ $vehicle->phone }}</span></td><td>{{ trim(($vehicle->make??'').' '.($vehicle->model??'')) }}</td><td>{{ $vehicle->manufacture_year ?? '—' }}</td><td>{{ $vehicle->current_mileage_km===null?'—':number_format($vehicle->current_mileage_km).' km' }}</td><td><div class="inline"><a class="btn small" href="{{ route('ccs.customers.show',['id'=>$vehicle->customer_id,'vehicle_id'=>$vehicle->id]) }}">{{ __('History') }}</a><a class="btn small" href="{{ route('ccs.customers.serial-records',['id'=>$vehicle->customer_id,'vehicle_id'=>$vehicle->id]) }}">{{ __('View Serial') }}</a></div></td></tr>
@empty<tr><td colspan="7"><div class="empty">{{ __('No matching records') }}</div></td></tr>@endforelse
</tbody></table></div><div class="pagination"><span>{{ __('Showing') }} {{ $vehicles->firstItem() ?? 0 }}&ndash;{{ $vehicles->lastItem() ?? 0 }} {{ __('of') }} {{ $vehicles->total() }} {{ __('records') }}</span><div class="inline">@if($vehicles->previousPageUrl())<a class="btn small" href="{{ $vehicles->previousPageUrl() }}">{{ __('Previous') }}</a>@else<button class="btn small" disabled type="button">{{ __('Previous') }}</button>@endif<b>{{ $vehicles->currentPage() }} / {{ $vehicles->lastPage() }}</b>@if($vehicles->nextPageUrl())<a class="btn small" href="{{ $vehicles->nextPageUrl() }}">{{ __('Next') }}</a>@else<button class="btn small" disabled type="button">{{ __('Next') }}</button>@endif</div></div></section>
<dialog class="directory-dialog r3-record-dialog r9-directory-dialog" id="vehicleDialog" @if(old('vehicle_form') || request()->boolean('new')) data-auto-open @endif>
  <div class="modalhead"><h2>{{ __('New vehicle') }}</h2><button type="button" class="btn secondary" onclick="this.closest('dialog').close()">✕</button></div>
  <form method="POST" action="{{ route('ccs.vehicles.save') }}" class="r9-directory-form" data-r9-directory="vehicle-create">
    @include('ccs.partials.r9-form-meta',['r9Dialog'=>'vehicleDialog','r9CustomerId'=>null])
    <input type="hidden" name="vehicle_form" value="1">
    <div class="modalbody r9-body"><div class="r9-error-summary" role="alert" hidden></div><div class="formgrid">
      <div class="field">
        <label for="r9Plate">{{ __('Plate Number') }} *</label>
        <input id="r9Plate" name="registration_number" data-input-english required maxlength="30" placeholder="e.g. CAB-4821" value="{{ old('registration_number') }}">
      </div>
      <div class="field">
        <label for="v2VehCustSearch">{{ __('Customer (Search by Name or Phone)') }} *</label>
        <div class="search-dropdown" id="v2VehCustDrop">
          <input type="hidden" name="customer_id" id="v2VehCustId" value="{{ old('customer_id', $selectedCustomer) }}" required>
          <input id="v2VehCustSearch" required autocomplete="off" placeholder="{{ __('Type customer name or phone...') }}" value="">
          <div class="search-dropdown-menu" id="v2VehCustMenu" hidden>
            @foreach($customers as $owner)
              <button type="button" class="search-dropdown-item" data-cid="{{ $owner->id }}" data-clabel="{{ $owner->name }} ({{ $owner->phone }})" data-csearch="{{ strtolower($owner->name . ' ' . $owner->phone . ' ' . $owner->customer_code) }}">
                <b>{{ $owner->name }}</b>
                <small>{{ $owner->phone }} · {{ $owner->customer_code }}</small>
              </button>
            @endforeach
          </div>
        </div>
      </div>
      <div class="field"><label for="r9Make">{{ __('Brand / Make') }} *</label><input id="r9Make" name="make" required maxlength="80" list="r9Makes" value="{{ old('make') }}" placeholder="Type brand (e.g. Nissan)"><datalist id="r9Makes">@foreach(['Toyota','Honda','Suzuki','Nissan','Mitsubishi','Mazda','Kia','Hyundai','BMW','Mercedes-Benz','BYD','MG','Lexus'] as $r9Make)<option value="{{ $r9Make }}"></option>@endforeach</datalist></div>
      <div class="field">
        <label for="v2VehModelInput">{{ __('Model / Model Number') }} *</label>
        <div class="search-dropdown" id="v2VehModelDrop">
          <input name="model" id="v2VehModelInput" maxlength="100" required autocomplete="off" placeholder="{{ __('Type model name or number') }}" value="{{ old('model') }}">
          
        </div>
      </div>
      <div class="field">
        <label>{{ __('Registered Year') }}</label>
        <input name="manufacture_year" type="number" min="1950" max="2100" value="{{ old('manufacture_year') }}">
      </div>
      <div class="field">
        <label>{{ __('Mileage (KM)') }}</label>
        <input name="current_mileage_km" type="number" min="0" max="2000000" value="{{ old('current_mileage_km') }}">
      </div>
    </div>@include('ccs.partials.r9-vehicle-rules')</div>
    <div class="modalfoot">
      <button type="button" class="btn secondary" onclick="this.closest('dialog').close()">{{ __('Cancel') }}</button>
      <button type="submit" name="next_action" value="profile" class="btn primary">{{ __('Save Vehicle') }}</button>
    </div>
  </form>
</dialog>

<script>
(() => {

  const custInp = document.getElementById('v2VehCustSearch');
  const custHid = document.getElementById('v2VehCustId');
  const custMenu = document.getElementById('v2VehCustMenu');
  if(custHid?.value && custMenu){const selected=[...custMenu.querySelectorAll('[data-cid]')].find(b=>b.dataset.cid===custHid.value);if(selected)custInp.value=selected.dataset.clabel;}
  if (custInp && custMenu) {
    const filterCust = () => {
      const q = custHid.value ? '' : custInp.value.trim().toLowerCase();
      custMenu.querySelectorAll('.search-dropdown-item').forEach(btn => {
        btn.hidden = q && !btn.dataset.csearch.includes(q);
      });
      custMenu.hidden = false;
    };
    custInp.addEventListener('focus', filterCust);
    custInp.addEventListener('input', () => { custHid.value = ''; filterCust(); });
    custMenu.addEventListener('click', e => {
      const btn = e.target.closest('[data-cid]');
      if (!btn) return;
      custHid.value = btn.dataset.cid;
      custInp.value = btn.dataset.clabel;
      custMenu.hidden = true;
    });
  }

  document.addEventListener('click', e => {
    if (custMenu && !e.target.closest('#v2VehCustDrop')) custMenu.hidden = true;
  });
})();
</script>

@endsection
