@php
$r9Dialog=$r9EditDialog;
$r9CustomerId=$r9Customer->id;
$r9Failed=old('rules_dialog')===$r9Dialog || ((int)old('r3_edit_customer')===(int)$r9CustomerId && !old('rules_dialog')) || ($r9Dialog==='customerEditDialog' && !old('vehicle_form') && !old('rules_dialog') && $errors->customerEdit->any());
@endphp
<dialog class="directory-dialog r3-record-dialog r9-directory-dialog" id="{{ $r9Dialog }}" @if($r9Failed && ($errors->any() || $errors->customerEdit->any())) data-auto-open @endif>
<div class="modalhead"><div><h2>{{ __('Edit customer') }}</h2><p class="r9-subtitle">{{ $r9Customer->customer_code }}</p></div><button type="button" class="btn secondary" data-r3-close aria-label="{{ __('Close') }}">×</button></div>
<form method="POST" action="{{ route('ccs.customers.update',$r9CustomerId) }}" class="r9-directory-form" data-r9-directory="customer-edit">
@include('ccs.partials.r9-form-meta',['r9Dialog'=>$r9Dialog,'r9CustomerId'=>$r9CustomerId]) @method('PUT')
<input type="hidden" name="r3_edit_customer" value="{{ $r9CustomerId }}">
<div class="modalbody r9-body"><div class="r9-error-summary" role="alert" hidden></div><div class="formgrid">
@foreach(['name'=>'Customer name','phone'=>'Phone','whatsapp'=>'WhatsApp Number','email'=>'Email','nic'=>'NIC (optional)','address'=>'Location / Address','notes'=>'Additional Notes'] as $r9Field=>$r9Label)
<div class="field r9-field @if(in_array($r9Field,['address','notes'])) r9-wide @endif"><label for="{{ $r9Dialog }}-{{ $r9Field }}">{{ __($r9Label) }} @if($r9Field==='name'||($r9Field==='email'&&\App\Services\CcsFeaturesR87::on('require_email'))) * @endif</label>
@if(in_array($r9Field,['address','notes']))<textarea name="{{ $r9Field }}" id="{{ $r9Dialog }}-{{ $r9Field }}" rows="2" maxlength="{{ $r9Field==='notes'?2000:500 }}">{{ $r9Failed?old($r9Field,$r9Customer->$r9Field):$r9Customer->$r9Field }}</textarea>
@else<input id="{{ $r9Dialog }}-{{ $r9Field }}" name="{{ $r9Field }}" type="{{ $r9Field==='email'?'email':(in_array($r9Field,['phone','whatsapp'])?'tel':'text') }}" @if($r9Field==='name'||($r9Field==='email'&&\App\Services\CcsFeaturesR87::on('require_email'))) required @endif @if($r9Field!=='name') data-input-english @endif maxlength="{{ ['name'=>150,'phone'=>30,'whatsapp'=>30,'email'=>254,'nic'=>20][$r9Field] }}" data-r9-original="{{ $r9Customer->$r9Field }}" value="{{ $r9Failed?old($r9Field,$r9Customer->$r9Field):$r9Customer->$r9Field }}">@endif
@if($r9Field==='nic')<small>{{ __('9 digits + V/X or exactly 12 digits. Leave blank if not available.') }}</small>@elseif($r9Field==='phone')<small>{{ __('e.g. 0771234567 or +94771234567') }}</small>@elseif($r9Field==='whatsapp')<button type="button" class="r9-copy-phone" data-r9-copy-phone>{{ __('Use phone number') }}</button>@include('ccs.partials.r94-wa-consent',['r94Edit'=>true])@endif
</div>@endforeach
</div>
@include('ccs.partials.r9-customer-rules',['r9Dialog'=>$r9Dialog,'r9CustomerId'=>$r9CustomerId])
</div><div class="modalfoot"><button type="button" class="btn secondary" data-r3-close>{{ __('Cancel') }}</button><button type="submit" class="btn primary">{{ __('Save Customer') }}</button></div></form></dialog>
