<style>
#booking-vehicle-dialog {
    box-sizing: border-box;
    width: 100%;
    max-width: 780px;
    padding: clamp(16px, 3vw, 24px);
    scroll-margin-top: 100px;
}
#booking-vehicle-dialog[hidden],
#booking-vehicle-dialog [hidden],
#open-booking-vehicle[hidden] { display: none !important; }
#booking-vehicle-dialog .fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px 16px;
}
#booking-vehicle-dialog label { min-width: 0; }
#booking-vehicle-dialog .actions { display: flex; flex-wrap: wrap; gap: 10px; }
@media (max-width: 600px) {
    #booking-vehicle-dialog .fields { grid-template-columns: minmax(0, 1fr); }
}
</style>
@if(!$item->vehicle_id)
<button type="button" class="btn secondary" id="open-booking-vehicle">Add vehicle details</button>
<section id="booking-vehicle-dialog" class="card" hidden>
    <div class="web-review-title"><div><h3>Add a new vehicle / customer</h3><p>Contact the customer to confirm these details. Add the verified vehicle below.</p></div><button type="button" class="secondary" id="close-booking-vehicle" aria-label="Close">Close</button></div>
    @if(($bookingResult = session('website_booking_result')) && (int)$bookingResult['request_id'] === (int)$item->id)
        @foreach($bookingResult['messages'] as $message)<p role="status">{{ $message }}</p>@endforeach
        @if($bookingResult['whatsapp_url'])<p><a class="btn" target="_blank" rel="noopener noreferrer" href="{{ $bookingResult['whatsapp_url'] }}">Open reviewed WhatsApp message</a> <small>WhatsApp opens the draft; press Send there.</small></p>@endif
    @elseif(session('booking_contact_notice'))
        <p role="status">{{ session('booking_contact_notice') }}</p>
    @endif
    <form data-ccs-native-submit method="POST" action="{{ route('ccs.website.vehicle',$item->id) }}">@csrf
        <input type="hidden" name="version" value="{{ $item->version }}">
        <label>Vehicle owner
            <select name="customer_id" id="booking-vehicle-owner"><option value="">Create a new customer</option>
                @foreach($customers as $customer)<option value="{{ $customer->id }}" @selected((string)old('customer_id',$item->customer_id ?: ($customers->count()===1 ? $customers->first()->id : ''))===(string)$customer->id)>{{ $customer->name }} · {{ $customer->phone }} · {{ $customer->customer_code }}</option>@endforeach
            </select>
        </label>
        <div id="booking-new-customer" class="fields">
            <label>Customer name<input name="customer_name" value="{{ old('customer_name',$item->name) }}" maxlength="150"></label>
            <label>Phone<input name="phone" value="{{ old('phone',$item->phone) }}" maxlength="30"></label>
        </div>
        <div class="fields">
            <label>Registration / plate<input name="registration_number" required value="{{ old('registration_number',$item->registration_number) }}" maxlength="30"></label>
            <label>Make<input name="make" required value="{{ old('make') }}" maxlength="80" placeholder="Toyota"></label>
            <label>Model<input name="model" required value="{{ old('model') }}" maxlength="100" placeholder="Aqua"></label>
            <label>Year<input name="manufacture_year" type="number" min="1950" max="2100" value="{{ old('manufacture_year',preg_match('/^(19|20)\d{2}$/',(string)$item->chassis)?$item->chassis:'') }}"></label>
            <label>Chassis / frame number (optional)<input name="chassis_number" maxlength="80" value="{{ old('chassis_number',$item->chassis && !preg_match('/^(19|20)\d{2}$/',(string)$item->chassis)?$item->chassis:'') }}"></label>
            <label>Colour (optional)<input name="colour" maxlength="40" value="{{ old('colour') }}"></label>
        </div>
        <label><input type="checkbox" name="create_customer" value="1" checked id="booking-create-customer" style="width:auto"> Create a customer record if no existing owner is selected</label>
        <label><input type="checkbox" name="vehicle_verified" value="1" required style="width:auto"> I verified the customer and vehicle details</label>
        @foreach(['customer_id','customer_name','phone','registration_number','make','model','manufacture_year','chassis_number','colour','vehicle_verified'] as $field)
            @error($field)<p role="alert">{{ $message }}</p>@enderror
        @endforeach
        <div class="actions"><button type="submit">Save vehicle</button><button type="button" class="secondary" id="cancel-booking-vehicle">Close without saving</button></div>
    </form>
</section>
<script>
(()=>{const dialog=document.getElementById('booking-vehicle-dialog'),open=document.getElementById('open-booking-vehicle'),close=[document.getElementById('close-booking-vehicle'),document.getElementById('cancel-booking-vehicle')],owner=document.getElementById('booking-vehicle-owner'),fresh=document.getElementById('booking-new-customer'),create=document.getElementById('booking-create-customer');
const toggle=()=>{const existing=!!owner.value;fresh.hidden=existing;fresh.querySelectorAll('input').forEach(el=>el.disabled=existing);create.disabled=existing;create.checked=!existing};
const legacyForm = Array.from(document.forms).find(form =>
    !dialog.contains(form) &&
    /\/job\/?$/.test(new URL(form.action, document.baseURI).pathname) &&
    form.elements.namedItem('make') &&
    form.elements.namedItem('model') &&
    !form.elements.namedItem('vehicle_id')
);
const legacySection = legacyForm?.closest('section');
if (legacySection &&
    legacySection.querySelectorAll('form').length === 1 &&
    !legacySection.contains(dialog)) {
    open.hidden = true;

    const contacts = document.createElement('p');
    contacts.style.margin = '8px 0 16px';
    const customerPhone = {{ \Illuminate\Support\Js::from($item->phone ?? '') }};
    const whatsapp = {{ \Illuminate\Support\Js::from($item->whatsapp ?? '') }};
    contacts.append(
        'Phone: ' + (customerPhone || 'Not supplied'),
        document.createElement('br'),
        'WhatsApp: ' + (whatsapp || 'Not supplied')
    );

    const heading = legacySection.querySelector('h3');
    if (heading) {
        heading.after(contacts);
    } else {
        legacySection.prepend(contacts);
    }
}
const revealVehicle = () => {
    if (open.hidden && legacySection?.isConnected) {
        legacySection.style.scrollMarginTop = '100px';
        requestAnimationFrame(() => legacySection.scrollIntoView({block: 'start'}));
        return;
    }
    dialog.hidden = false;
    open.hidden = true;
    requestAnimationFrame(() => dialog.scrollIntoView({block: 'start'}));
};
const hideVehicle = () => {
    dialog.hidden = true;
    open.hidden = false;
    open.focus();
};
open.addEventListener('click',()=>revealVehicle());close.forEach(button=>button.addEventListener('click',()=>hideVehicle()));owner.addEventListener('change',toggle);toggle();
@if(session('show_booking_vehicle_modal') || $errors->hasAny(['customer_id','customer_name','phone','registration_number','make','model','manufacture_year','chassis_number','colour','vehicle_verified']))revealVehicle();@endif
})();
</script>
@endif
@if($item->vehicle_id)
<script>
document.querySelectorAll('form[action*="/job"]').forEach(form=>{
    if(form.querySelector('[name="make"]') && !form.querySelector('[name="vehicle_id"]')){
        const section=form.closest('section');
        if(section) section.hidden=true;
    }
});
</script>
@endif
