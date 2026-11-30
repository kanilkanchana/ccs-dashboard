<style>
.r21-delivery{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:12px 0}.r21-delivery .bill-card{margin:0;padding:14px 16px;min-width:0;display:flex;flex-direction:column;gap:8px}.r21-delivery-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px}.r21-delivery-status{font-size:11px;font-weight:700;padding:5px 9px;border-radius:6px;background:rgba(190,137,29,.14);color:inherit;border:1px solid rgba(190,137,29,.6)}.r21-delivery-status.good{background:#174636;color:#bbf7d0;border-color:#2f805f}.r21-delivery p{margin:0;overflow-wrap:anywhere}.r21-delivery form{margin:0;display:flex;gap:8px;flex-direction:column;align-items:flex-start}.r21-delivery form label,.r21-draft-contact label{display:flex;align-items:flex-start;gap:7px;font-size:12px;margin:0;line-height:1.5}.r21-delivery input[type=checkbox],.r21-draft-contact input[type=checkbox]{width:15px;min-width:15px;height:15px;min-height:15px;margin:2px 0 0;accent-color:#f97316}.r21-delivery .r21-action{font-size:13px;min-height:36px;border-radius:8px;padding:8px 13px;cursor:pointer}.r21-delivery .r21-action:disabled{opacity:.5;cursor:not-allowed}.r21-draft-contact{margin:14px 0;display:grid;gap:10px;padding:12px;border:1px solid rgba(150,150,150,.35);border-radius:8px}.r21-delivery .r21-msg{font-size:12px;padding:6px 0}.r21-muted-action{font-size:11px!important;text-decoration:underline;background:none!important;border:0!important;box-shadow:none!important;padding:0!important;color:inherit!important;min-height:0!important}.r21-delivery .r21-small{font-size:12px}@media(max-width:680px){.r21-delivery{grid-template-columns:1fr}}@media print{.r21-delivery,.r21-draft-contact{display:none!important}}
</style>
<section class="r21-delivery no-print" aria-label="Invoice delivery">
 @foreach(['email'=>'Email invoice','whatsapp'=>'WhatsApp invoice'] as $r21Channel=>$r21Title)
 @php
 $r21c=$r21['channels'][$r21Channel];
 $r21Message=session('r21_'.$r21Channel);
 if($r21Channel==='email'&&!$r21Message)$r21Message=session('r20_invoice_email');
 @endphp
 <article class="bill-card">
  <div class="r21-delivery-head"><strong>{{ $r21Title }}</strong><span class="r21-delivery-status {{ $r21c['good']?'good':'' }}">{{ $r21c['label'] }}</span></div>
  <p class="bill-note r21-small">{{ $r21c['contact']?:'No valid unique saved contact' }} · Auto {{ $r21c['automatic']?'ON':'OFF' }}</p>
  @if($r21Message)<p class="r21-msg" role="status">{{ $r21Message }}</p>@endif
  @if($r21c['state']==='submitted'&&$r21Channel==='email')<p class="bill-note r21-small">Accepted by Gmail; inbox delivery is not confirmed.</p>@endif
  @if($r21c['state']==='submitted'&&$r21Channel==='whatsapp')<p class="bill-note r21-small">Provider: {{ $r21c['provider']?:'ACCEPTED' }}. Check YCloud for final delivery.</p>@endif
  @if($r21c['pending_template']&&$r21Channel==='whatsapp'&&$r21c['state']==='none')<p class="bill-note r21-small">Waiting for an approved matching Utility template. No message sent.</p>@endif
  @if($r21c['state']==='review'||$r21c['state']==='reserved')<p class="bill-note r21-small">Review provider history before retrying. Duplicate sending is blocked.</p>@endif
  @if(!$r21c['ready'])<p class="bill-note r21-small">Ask the owner to check the API configuration.</p>@endif
  @if($r21['final']&&$r21c['contact']&&$r21c['state']==='none')
   <form method="POST" data-ccs-native-submit action="{{ route('ccs.invoices.delivery-send',$invoice->id) }}">@csrf
    <input type="hidden" name="channel" value="{{ $r21Channel }}">
    @if(!$r21c['allowed'])
     <input type="hidden" name="contact" value="{{ $r21c['contact'] }}">
     <label><input type="checkbox" name="confirmed" value="1" required> Customer confirms this {{ $r21Channel==='email'?'email address and agrees to receive invoices':'WhatsApp number and agrees to receive workshop notifications' }}.</label>
    @endif
    <button type="submit" class="bill-link bill-secondary r21-action" @disabled(!$r21c['ready'])>{{ $r21Channel==='email'?'Send invoice email':'Send WhatsApp invoice' }}</button>
   </form>
  @elseif($r21['final']&&$r21c['state']!=='none')
   <button type="button" class="bill-link bill-secondary r21-action" disabled>{{ $r21Channel==='email'?'Send invoice email':'Send WhatsApp invoice' }}</button>
  @elseif($r21['customer']&&!$r21c['contact'])
   <a class="bill-link bill-secondary r21-action" href="{{ route('ccs.customers.show',$r21['customer']->id) }}">Check customer contact</a>
  @elseif($r21['customer']&&!$r21['final'])
   <p class="bill-note r21-small">Confirm contact in Payment Finalization below. No OTP required for billing consent.</p>
  @endif
  @if($r21['final']&&$r21c['allowed'])
   <form method="POST" data-ccs-native-submit action="{{ route('ccs.invoices.delivery-send',$invoice->id) }}" onsubmit="return confirm('Stop future notifications for this contact?')">@csrf<input type="hidden" name="channel" value="{{ $r21Channel }}"><input type="hidden" name="action" value="revoke"><button type="submit" class="r21-muted-action">Withdraw consent</button></form>
  @endif
 </article>
 @endforeach
</section>
