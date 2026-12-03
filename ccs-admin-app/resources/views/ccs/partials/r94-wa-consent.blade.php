@php
    $r95Edit = !empty($r94Edit);
    $r95Auto = app(\App\Services\CcsNotificationAutomation::class);
    $r95Consent = $r95Edit ? $r95Auto->consent($r9Customer) : [];
    $r95Valid = $r95Edit && $r95Auto->consentValid($r9Customer);
    $r95Restore = ($r95Edit ? $r9Failed : $r9New) && (string)old('r95_wa_present') === '1';
    $r95On = $r95Restore ? (string)old('r95_wa_enabled') === '1' : (($r95Consent['enabled'] ?? true) === true);
    $r95Phone = $r95Edit ? (string)($r9Customer->whatsapp ?? '') : '';
    $r95Id = ($r95Edit ? $r9Dialog : 'customerDialog').'-r95-wa';
@endphp
<div class="r95-wa-compact" data-r95-confirm-message="{{ __('Confirm that this customer has agreed to receive WhatsApp job, invoice, payment and warranty updates at this number:') }}" data-r95-original="{{ $r95Phone }}" data-r95-valid="{{ $r95Valid ? '1' : '0' }}" style="margin-top:6px">
    <input type="hidden" name="r95_wa_present" value="1">
    <input type="hidden" name="r95_wa_confirmed_phone" value="">
    <label for="{{ $r95Id }}" style="display:flex;align-items:center;gap:7px;font-size:12px;line-height:1.4;cursor:pointer;margin:0">
        <input id="{{ $r95Id }}" name="r95_wa_enabled" type="checkbox" value="1" @checked($r95On) style="width:15px!important;height:15px!important;min-height:0!important;flex:none;margin:0;accent-color:#22a06b">
        <span>{{ __('WhatsApp updates') }}</span>
    </label>
    <small data-r95-note style="display:block;font-size:11px;margin:3px 0 0 22px;line-height:1.4;color:var(--muted,#a1a1aa)" data-r95-ready="{{ __('Enabled') }}" data-r95-off="{{ __('Disabled') }}" data-r95-confirm="{{ __('Confirm customer permission when saving.') }}" data-r95-missing="{{ __('Enter a WhatsApp number first.') }}"></small>
    @if($r95Restore)
        @foreach($errors->getBag($r95Edit?'customerEdit':'default')->get('r95_wa_enabled') as $r95Error)
            <small class="r9-field-error" role="alert">{{ $r95Error }}</small>
        @endforeach
    @endif
</div>
<script>
(()=>{
 const box=document.currentScript.previousElementSibling,form=box.closest('form');
 if(!form)return;
 const phone=form.elements.namedItem('whatsapp'),toggle=box.querySelector('[name=r95_wa_enabled]'),confirmed=box.querySelector('[name=r95_wa_confirmed_phone]'),note=box.querySelector('[data-r95-note]');
 if(!phone||!toggle||!confirmed||!note)return;
 function canonical(value){
   let s=String(value||'').trim().replace(/[\s()-]/g,'');
   if(/^0[1-9]\d{8}$/.test(s))s='+94'+s.slice(1);
   else if(/^[1-9]\d{8}$/.test(s))s='+94'+s;
   else if(/^94[1-9]\d{8}$/.test(s))s='+'+s;
   else if(s.startsWith('00'))s='+'+s.slice(2);
   if(!/^\+[1-9]\d{7,14}$/.test(s)||(s.startsWith('+94')&&!/^\+94[1-9]\d{8}$/.test(s)))return '';
   return s;
 }
 const original=canonical(box.dataset.r95Original),existingValid=box.dataset.r95Valid==='1';
 const hasConsent=n=>Boolean(n&&existingValid&&n===original);
 function refresh(){
   const number=canonical(phone.value);
   toggle.disabled=!String(phone.value||'').trim();
   if(!toggle.checked||number!==confirmed.value)confirmed.value='';
   note.textContent=toggle.disabled?note.dataset.r95Missing:!toggle.checked?note.dataset.r95Off:hasConsent(number)?note.dataset.r95Ready:note.dataset.r95Confirm;
 }
 phone.addEventListener('input',refresh);phone.addEventListener('change',refresh);toggle.addEventListener('change',refresh);refresh();
 form.addEventListener('submit',event=>{
   refresh();
   if(toggle.disabled||!toggle.checked)return;
   const number=canonical(phone.value);
   if(!number||hasConsent(number)||confirmed.value===number)return;
   if(!form.checkValidity())return;
   if(!window.confirm(box.dataset.r95ConfirmMessage+' '+number)){
     event.preventDefault();event.stopImmediatePropagation();toggle.focus();return;
   }
   confirmed.value=number;
 },true);
 window.addEventListener('pageshow',()=>{confirmed.value='';refresh();});
})();
</script>
