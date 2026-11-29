<dialog class="directory-dialog r3-record-dialog r9-directory-dialog" id="vehicleDialog" @if(old('vehicle_form')) data-auto-open @endif><div class="modalhead"><h2>{{ __('Add Vehicle') }}</h2><button type="button" data-dialog-close="vehicleDialog">{{ __('Close') }}</button></div><form method="POST" action="{{ route('ccs.vehicles.save') }}" class="r9-directory-form" data-r9-directory="vehicle-create">
@include('ccs.partials.r9-form-meta',['r9Dialog'=>'vehicleDialog','r9CustomerId'=>null])
<div class="modalbody r9-body"><div class="r9-error-summary" role="alert" hidden></div>
<input type="hidden" name="vehicle_form" value="1">
@if(isset($customer))
<input type="hidden" name="customer_id" value="{{ $customer->id }}"><p>{{ $customer->name }} · {{ $customer->customer_code }}</p>
@else
<label>{{ __('Select Customer') }}</label><select name="customer_id" required><option value="">{{ __('Choose a customer') }}</option>
@foreach($customers as $owner)
<option value="{{ $owner->id }}" @selected((int)old('customer_id',$selectedCustomer)===$owner->id)>{{ $owner->name }} · {{ $owner->customer_code }} · {{ $owner->phone }}</option>
@endforeach
</select><p><a href="{{ route('ccs.customers') }}">{{ __('Register a new customer instead') }} →</a></p>
@endif
@include('ccs.partials.vehicle-fields')
@include('ccs.partials.r9-vehicle-rules')</div>
<div class="modalfoot"><button class="secondary" type="submit" name="next_action" value="profile">{{ __('Save Vehicle') }}</button><button type="submit" name="next_action" value="job">{{ __('Save & New Repair Job') }} →</button></div></form></dialog>
