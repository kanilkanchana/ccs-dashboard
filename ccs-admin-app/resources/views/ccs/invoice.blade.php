@extends('ccs.layout')  
@section('title', 'Invoice & Payments')  
@section('body-class','ccs-invoice-page')
@section('content')
<span id="ccs-pos-paid-invoice-state" data-status="{{ $invoice->status }}" data-number="{{ $invoice->invoice_number }}" hidden></span>
<!-- CCS_CARE_V3_INVOICE -->@if(in_array($invoice->status,['issued','partially_paid','paid'],true))<div class="no-print" style="margin-bottom:12px">@include('ccs.partials.care-icon',['careKind'=>'invoice','careId'=>$invoice->id])</div>@endif
@php
$printPreferences=app(\App\Services\CcsAdministration::class)->preferences(auth()->id());
@endphp
<details class="v71-invoice-tools no-print" @if($errors->any()) open @endif><summary>{{ __('Invoice Print Settings') }} / {{ __('Battery Modules / Serial Requirements') }}</summary><section class="card no-print" id="invoicePrintSettings"><h2>{{ __('Invoice Print Settings') }}</h2><p class="muted">{{ __('This language applies only to this invoice. System language stays unchanged.') }}</p><form method="POST" action="{{ route('ccs.invoices.print-settings',$invoice->id) }}" class="actions">@csrf<label>{{ __('Invoice Language') }}<select name="print_locale">
@foreach(config('ccs_admin.locales') as $code=>$label)
<option value="{{ $code }}" @selected(($invoice->print_locale?:$printPreferences['invoice_locale'])===$code)>{{ $label }}</option>
@endforeach
</select></label><label>{{ __('Paper Size') }}<select name="print_paper">
@foreach(['a4'=>'A4','80mm'=>'80 mm','58mm'=>'58 mm'] as $code=>$label)
<option value="{{ $code }}" @selected(($invoice->print_paper?:$printPreferences['paper'])===$code)>{{ $label }}</option>
@endforeach
</select></label><button>{{ __('Save Print Preferences') }}</button><a class="btn secondary" target="_blank" rel="noopener" href="{{ route('ccs.invoices.print',$invoice->id) }}">{{ __('Print / Save as PDF') }}</a></form></section>

<section class="card no-print"><strong>{{ __('Battery Modules / Serial Requirements') }}</strong><p>{{ __('Battery module readings entered in POS are saved in the Job Card. If readings are missing, complete them here before finalizing. Draft printing is a preview only.') }}</p><a class="btn secondary" href="{{ route('ccs.jobs.battery',$invoice->repair_job_id) }}">{{ __('Open Service / Parts Record') }}</a></section>
@if($invoice->status==='draft')
@php
$serialLines=\Illuminate\Support\Facades\DB::table('invoice_items')->where('invoice_id',$invoice->id)->where('stock_managed',false)->where(function($q){$q->where('requires_serial',true)->orWhere('is_battery_module',true);})->get();
@endphp
@if($serialLines->isNotEmpty())
<section class="card no-print"><h2>{{ __('Complete Actual Serials') }}</h2><form method="POST" action="{{ route('ccs.invoices.complete-serials',$invoice->id) }}">
@csrf
@foreach($serialLines as $serialLine)
<label>{{ $serialLine->description }}<input name="serials[{{ $serialLine->id }}]" value="{{ $serialLine->serial_number }}" maxlength="100" required></label>
@endforeach
<button type="submit">{{ __('Save Draft Serials') }}</button></form></section>
@endif
@endif


</details>
@include('ccs.partials.finance-nav')  
@php  
 $payments = \Illuminate\Support\Facades\DB::table('payments')->where('invoice_id',$invoice->id)->orderBy('paid_at')->orderBy('id')->get();  
 $paid = $payments->sum(fn($p) => (int) round((float)$p->amount_lkr * 100)) / 100;  
 $balance = max(0, round((float)$invoice->total_lkr - $paid, 2));  
 $isDraft = $invoice->status === 'draft';  
 $isIssued = in_array($invoice->status, ['issued', 'partially_paid', 'paid'], true);  
 // Delivery state belongs to the parent view; includes have isolated PHP scope.
 $r21 = app(\App\Services\CcsInvoiceContactR21::class)->state((int)$invoice->id);
 $r22 = \App\Services\CcsPaymentDisplayR22::forInvoice((int)$invoice->id,$payments);
@endphp  
<style>  
.ccs-billing{--paper:#10292a;--edge:#315451;--ink:#effbf4;--muted:#a6c4b9;color:var(--ink); font-family: system-ui, sans-serif;}  
.ccs-billing *{box-sizing:border-box}.ccs-billing .bill-head{display:flex;gap:14px;justify-content:space-between;align-items:center;margin-bottom:12px}.ccs-billing h1{font-size:24px;margin:0}.ccs-billing h2{font-size:16px;margin:0 0 12px}.ccs-billing .bill-head small{color:var(--muted)}  
.ccs-billing .bill-grid{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(310px,.95fr);gap:14px}.ccs-billing .bill-card{border:1px solid var(--edge);border-radius:12px;padding:16px;background:var(--paper);min-width:0}.ccs-billing .bill-kv{display:grid;grid-template-columns:1fr 1fr;gap:9px;margin:14px 0}.ccs-billing .bill-kv div{font-size:13px}.ccs-billing .bill-kv span{display:block;color:var(--muted);font-size:11px;margin-bottom:3px}  
.ccs-billing .bill-table-wrap{overflow:auto;max-height:32vh}.ccs-billing table{border-collapse:collapse;width:100%;font-size:12px}.ccs-billing th,.ccs-billing td{padding:10px 8px;border-bottom:1px dashed var(--edge);text-align:left}.ccs-billing th:last-child,.ccs-billing td:last-child{text-align:right}.ccs-billing .bill-amount{display:flex;justify-content:space-between;gap:8px;margin:10px 0;font-size:13px}.ccs-billing .bill-due{border:1px solid #528c74;background:#184636;padding:13px;border-radius:10px}.ccs-billing .bill-due strong{font-size:22px;color:#b5f5c9}.ccs-billing .bill-status{font-size:12px;padding:5px 10px;border-radius:18px;background:#264943;white-space:nowrap; text-transform: uppercase; font-weight: bold;}  
.ccs-billing input,.ccs-billing select{width:100%;min-height:39px;padding:9px 10px;background:#091c1d;color:#effbf4;border:1px solid #4b7770;border-radius:7px}.ccs-billing label{display:block;font-size:12px;margin:10px 0 5px;color:var(--muted)}.ccs-billing .bill-cols{display:grid;grid-template-columns:1fr 1fr;gap:10px}.ccs-billing button,.ccs-billing .bill-link{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:10px 15px;border-radius:8px;background:#b7f1c6;color:#0c3022;border:0;font-weight:700;text-decoration:none;cursor:pointer}.ccs-billing .bill-secondary{background:#27504b;color:white;border:1px solid #55847c}.ccs-billing .bill-actions{display:flex;gap:8px;flex-wrap:wrap}.ccs-billing .bill-note{color:var(--muted);font-size:12px}.ccs-billing .bill-alert{border:1px solid #b88b46;border-radius:8px;padding:10px;font-size:13px;margin-bottom:12px}  

 .r22-bill-tender{padding:10px 12px;margin:12px 0;border:1px solid var(--edge);border-radius:9px}.r22-bill-tender .bill-amount{margin:6px 0}.r22-bill-tender b,.r22-outstanding strong{font-variant-numeric:tabular-nums}.r22-outstanding[data-has-due="yes"]{background:rgba(239,68,68,.09)!important;border:1px solid rgba(239,68,68,.5)!important}.r22-outstanding[data-has-due="yes"] strong{color:#f87171!important}
/* R38: scoped invoice toolbar, no changes to shared JS or other pages. */
.ccs-invoice-page a.rules104-link[href*="invoice_id="]{display:none!important}
#ccsPageContent .ccs-billing .bill-head .bill-actions{justify-content:flex-end;align-items:center}
#ccsPageContent .ccs-billing .r38-correct{gap:8px;background:#c2410c!important;border:1px solid #c2410c!important;color:#fff!important;font-weight:750}
html[data-ccs-theme="dark"] #ccsPageContent .ccs-billing .r38-correct{background:#fb923c!important;border-color:#fb923c!important;color:#18100a!important}
#ccsPageContent .ccs-billing .r38-correct:focus-visible{outline:2px solid #fb923c;outline-offset:3px}
#ccsPageContent .ccs-billing .r38-side-action{display:flex;gap:8px;flex-wrap:wrap;align-items:center;justify-content:space-between;margin:0 0 14px}
#ccsPageContent .ccs-billing .r38-side-action .bill-link{flex:1;white-space:normal;text-align:center}
@media(max-width:900px){#ccsPageContent .ccs-billing .bill-head{flex-wrap:wrap}#ccsPageContent .ccs-billing .bill-head .bill-actions{justify-content:flex-start}}


/* R84: only the draft invoice's approval and finalization controls. */
#ccs-r84-finalize-actions{margin-top:18px;padding:14px;border:1px solid var(--edge,#777);border-radius:12px;background:transparent}
#ccs-r84-finalize-actions .r84-approval{display:flex!important;align-items:flex-start!important;gap:10px!important;margin:0 0 14px!important;cursor:pointer;font-size:13px!important;line-height:1.5!important;color:inherit!important}
#ccs-r84-finalize-actions .r84-approval input{appearance:auto!important;-webkit-appearance:checkbox!important;width:19px!important;height:19px!important;min-height:19px!important;flex:0 0 19px!important;margin:1px 0 0!important;padding:0!important;accent-color:#dcae25!important;cursor:pointer}
html #ccsPageContent .ccs-billing #ccs-r84-finalize-actions #ccs-r84-finalize-button,html .ccs-billing #ccs-r84-finalize-actions #ccs-r84-finalize-button{display:flex!important;align-items:center!important;justify-content:center!important;gap:11px!important;box-sizing:border-box!important;width:100%!important;min-height:52px!important;height:auto!important;padding:13px 15px!important;border:1px solid #e2b42b!important;border-radius:11px!important;background:#f5c43b!important;background-image:linear-gradient(110deg,#ffe483,#f2bf29)!important;color:#201800!important;font-size:15px!important;font-weight:750!important;line-height:1.35!important;text-align:center!important;white-space:normal!important;box-shadow:0 3px 12px #d4a31e36!important;cursor:pointer!important;opacity:1!important;transition:background-color .15s,box-shadow .15s!important}
#ccs-r84-finalize-actions #ccs-r84-finalize-button svg{width:20px!important;height:20px!important;flex:0 0 20px!important;color:inherit!important;stroke:currentColor!important}
#ccs-r84-finalize-actions #ccs-r84-finalize-button span{color:inherit!important}
html #ccsPageContent .ccs-billing #ccs-r84-finalize-actions #ccs-r84-finalize-button:not(:disabled):hover,html .ccs-billing #ccs-r84-finalize-actions #ccs-r84-finalize-button:not(:disabled):hover{background:#ffdc61!important;background-image:none!important;box-shadow:0 4px 14px #d4a31e66!important}
html #ccsPageContent .ccs-billing #ccs-r84-finalize-actions #ccs-r84-finalize-button:disabled,html .ccs-billing #ccs-r84-finalize-actions #ccs-r84-finalize-button:disabled{background:#474747!important;background-image:none!important;border-color:#626262!important;color:#e2e2e2!important;box-shadow:none!important;cursor:not-allowed!important;opacity:1!important}
html .ccs-billing #ccs-r84-finalize-actions #ccs-r84-finalize-button:focus-visible,html .ccs-billing #ccs-r84-finalize-actions .r84-approval input:focus-visible{outline:2px solid #edc443!important;outline-offset:3px!important}
#ccs-r84-finalize-actions .r84-finalize-help{margin:9px 0 0!important;color:inherit!important;opacity:.78;font-size:12px!important;text-align:center;line-height:1.5}
#ccs-r84-finalize-actions .r84-ready{display:none}
#ccs-r84-finalize-actions:has(#ccs-r84-finalize-confirm:checked) .r84-awaiting{display:none}
#ccs-r84-finalize-actions:has(#ccs-r84-finalize-confirm:checked) .r84-ready{display:inline}
@media(prefers-reduced-motion:reduce){#ccs-r84-finalize-actions #ccs-r84-finalize-button{transition:none!important}}

/* Warranty Box Styling */
.bill-warranty { margin-bottom: 15px; padding: 12px; background: #163625; border: 1px solid #528c74; border-radius: 8px; }
.bill-warranty h3 { margin: 0 0 5px; font-size: 14px; color: #b5f5c9; }
.bill-warranty div { font-size: 12px; color: #a6c4b9; }

@media (max-width:900px){.ccs-billing .bill-grid{grid-template-columns:1fr}}@media (max-width:470px){.ccs-billing .bill-kv,.ccs-billing .bill-cols{grid-template-columns:1fr}.ccs-billing .bill-head{align-items:start;flex-direction:column}}  
@media print{  
 @page{size:A4;margin:13mm}  
 body,html{background:#fff!important;color:#111!important}.ccs-billing{color:#111!important}.ccs-billing .bill-grid{display:block}.ccs-billing .bill-card{background:white!important;color:#111!important;border:0!important;padding:8px 0!important}.ccs-billing .bill-table-wrap{max-height:none;overflow:visible}.ccs-billing th,.ccs-billing td{border-color:#ccc!important}.ccs-billing .bill-kv span,.ccs-billing .bill-note{color:#444!important}.ccs-billing .bill-status{background:white!important;color:#111!important;border:1px solid #bbb!important}.ccs-billing .bill-due{background:white!important;border:1px solid #aaa!important}.ccs-billing .bill-due strong{color:#111!important}.ccs-billing .no-print,.no-print,aside,nav{display:none!important}.ccs-billing .bill-head{margin:0!important}.ccs-billing .bill-amount b,.ccs-billing small{color:#111!important}.ccs-billing tr{break-inside:avoid}.ccs-billing th,.ccs-billing td{white-space:normal}footer{display:none!important}  
 .bill-warranty { background: white !important; border: 1px dashed #444 !important; color: #111 !important; }
 .bill-warranty h3 { color: #111 !important; }
 .bill-warranty div { color: #444 !important; }
}  

/* CCS_POLISH_R1: one visible orange primary action; no payment logic changes. */
html #ccsPageContent .ccs-billing #paymentForm #paymentSave,html .ccs-billing #paymentForm #paymentSave{display:flex!important;align-items:center!important;justify-content:center!important;gap:9px!important;width:100%!important;min-height:50px!important;height:auto!important;margin:15px 0 0!important;padding:13px 16px!important;background:#f97316!important;background-image:none!important;color:#18100a!important;border:1px solid #f97316!important;border-radius:10px!important;font-size:15px!important;font-weight:800!important;line-height:1.4!important;white-space:normal!important;box-shadow:0 3px 10px #f973162d!important;cursor:pointer!important}
html #ccsPageContent .ccs-billing #paymentForm #paymentSave:not(:disabled):hover{background:#fb923c!important}
html #ccsPageContent .ccs-billing #paymentForm #paymentSave:disabled,html .ccs-billing #paymentForm #paymentSave:disabled{background:#686868!important;border-color:#777!important;color:#fff!important;box-shadow:none!important;cursor:wait!important}
html .ccs-billing #paymentForm #paymentSave:focus-visible{outline:3px solid #f59e0b!important;outline-offset:3px!important}
</style>  
<div class="ccs-billing">  
 <div class="bill-head"><div><h1>Invoice {{ $invoice->invoice_number }}</h1><small>CCS Solutions · Workshop Billing</small></div><div class="bill-actions no-print"><a class="bill-link bill-secondary" href="{{ route('ccs.pos') }}">{{ __('← Back to POS') }}</a>
@if($isIssued)
<a id="ccs-r38-invoice-correct" class="bill-link r38-correct" href="{{ route('ccs.pos.rules.corrections',['invoice_id'=>$invoice->id]) }}"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 3 5 5-12 12-6 1 1-6zM13 6l5 5"/></svg> Correct Invoice</a>
@endif
<a id="ccs-r38-invoice-controls" class="bill-link bill-secondary" href="{{ route('ccs.pos.rules.index',['invoice_id'=>$invoice->id]) }}">Cancel / Refund / Payment correction</a><a class="bill-link bill-secondary" href="{{ route('ccs.warranties',['job_id'=>$invoice->repair_job_id]) }}">{{ __('Add / View Warranty') }}</a><a class="bill-link bill-secondary" href="{{ route('ccs.invoices.print',[$invoice->id,'print'=>1]) }}" target="_blank" rel="noopener">Print only</a></div></div>  
 @php
$r36Revision=\App\Services\CcsInvoiceCorrection::appliedCount((int)$invoice->id);
@endphp

@if($r36Revision>0)<div class="bill-card" style="margin:10px 0;border-left:3px solid #f97316"><strong>Revised invoice · Revision {{ $r36Revision }}</strong><p>Owner-approved correction recorded. <a class="no-print" href="{{ route('ccs.pos.rules.corrections',['invoice_id'=>$invoice->id]) }}">View correction history</a></p></div>@endif
@include('ccs.partials.r20-invoice-email',['r21'=>$r21])
 @if(session('payment_change_lkr') > 0)<div class="bill-alert no-print">{{ __('Change') }}: Rs. {{ number_format(session('payment_change_lkr'),2) }}</div>@endif
 @if(session('success'))<div class="bill-alert no-print" role="status" style="background: #184636; color: #b5f5c9; border-color: #528c74;">{{ session('success') }}</div>@endif  
 @if($errors->any())<div class="bill-alert no-print" role="alert" style="background: #62262b; color: #ffaaaa; border-color: #92383f;">@foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach</div>@endif  
 <div class="bill-grid">  
 <section class="bill-card" aria-label="Invoice details">  
 <div style="display:flex;justify-content:space-between;gap:8px;align-items:center"><h2>Invoice Details</h2><span class="bill-status">{{ strtoupper(str_replace('_',' ', $invoice->status)) }}</span></div>  
 @if($isDraft)<p class="bill-note" style="color:#ffcc00">DRAFT · Not final and not proof of payment</p>@endif  
 <div class="bill-kv"><div><span>{{ __('Customer') }}</span>{{ $invoice->customer_name }}<br>{{ $invoice->phone }}</div><div><span>Vehicle</span>{{ $invoice->make }} {{ $invoice->model }}<br>{{ $invoice->registration_number }}</div><div><span>Repair Job</span>{{ $invoice->job_number }}</div><div><span>Issued Date</span>{{ $invoice->issued_at ? \Illuminate\Support\Carbon::parse($invoice->issued_at)->format('d M Y') : 'Not finalized yet' }}</div></div>  

 @foreach($invoiceWarranties as $warranty)
 @php
$warrantyTerms=json_decode($warranty->terms_snapshot,true) ?? [];
@endphp
 <div class="bill-warranty">
    <h3>{{ $warranty->rule_name }}</h3><small>{{ $warrantyTerms['covered_description'] ?? '' }} {{ $warrantyTerms['covered_serial'] ?? '' }}</small>
    <div>
        Valid from: <strong>{{ \Illuminate\Support\Carbon::parse($warranty->starts_on)->format('d M Y') }}</strong> 
        @if($warranty->expires_on) to <strong>{{ \Illuminate\Support\Carbon::parse($warranty->expires_on)->format('d M Y') }}</strong> @endif
        @if($warranty->duration_months) ({{ $warranty->duration_months }} Months) @endif
        @if($warranty->mileage_limit_km) | Mileage Limit: <strong>{{ number_format($warranty->mileage_limit_km) }} km</strong> @endif
    </div>
    <p>{{ __('Free Services') }}: {{ $warranty->benefits['used'] }} / {{ $warranty->benefits['included'] }} · {{ __('Remaining') }}: {{ $warranty->benefits['remaining'] }}</p>
    <p style="white-space:pre-wrap">{{ $warrantyTerms['terms'] ?? '' }}</p>
    <small>{{ __('Warranty Limit Basis') }}: {{ $warrantyTerms['limit_basis'] ?? '—' }}</small>
 </div>
 @endforeach

 <div class="bill-table-wrap">
 <table>
 <thead><tr><th>{{ __('Service / Part') }}</th><th>{{ __('Qty') }}</th><th>Unit (Rs.)</th><th>Amount (Rs.)</th></tr></thead>
 <tbody>
 @foreach($items as $item)
 <tr>
 <td>
 {{ $item->description }}
 @if(($item->item_origin ?? '') === 'customer_supplied')
 <br><small>{{ __('Customer Supplied Part') }}</small>
 @endif
 @if($item->serial_number ?? null)
 <br><strong>{{ __('Serial Number') }}: {{ $item->serial_number }}</strong>
 @endif
 </td>
 <td>{{ $item->quantity }}</td>
 <td>{{ number_format($item->unit_price_lkr,2) }}</td>
 <td>{{ number_format($item->line_total_lkr,2) }}</td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
 <div class="bill-amount" style="margin-top: 20px;"><span>{{ __('Subtotal') }}</span><b>Rs. {{ number_format($invoice->subtotal_lkr,2) }}</b></div>  
 <div class="bill-amount"><span>Discount</span><b style="color: #ffcc00;">- Rs. {{ number_format($invoice->discount_lkr,2) }}</b></div>  
 @if((float)$invoice->tax_lkr > 0)
 <div class="bill-amount"><span>{{ __('Tax') }}</span><b>Rs. {{ number_format($invoice->tax_lkr, 2) }}</b></div>
 @endif
 <div class="bill-amount" style="border-top: 1px solid #315451; padding-top: 10px;"><span>{{ __('Grand Total') }}</span><b style="font-size: 16px;">Rs. {{ number_format($invoice->total_lkr,2) }}</b></div>  
 <div class="bill-amount"><span>{{ __('Paid So Far') }}</span><b style="color: #a4eac1;">Rs. {{ number_format($paid,2) }}</b></div>  
 @if($isIssued)
 <div class="r22-bill-tender">
 <div class="bill-amount"><span>Total amount given by customer</span><b>{{ $r22['given'] === null ? 'Not recorded' : 'Rs. '.number_format($r22['given']/100,2) }}</b></div>
 <div class="bill-amount"><span>Total change returned to customer</span><b>{{ $r22['change'] === null ? 'Not recorded' : 'Rs. '.number_format($r22['change']/100,2) }}</b></div>
 @if($r22['given'] === null)<p class="bill-note">Some historical receipts have no matching tender audit. The recorded paid amount and outstanding balance are unchanged.</p>@endif
 </div>
 @endif
 <div class="bill-due r22-outstanding" data-has-due="{{ $balance>0?'yes':'no' }}" style="margin-top:15px"><div class="bill-amount"><span>{{ $isDraft?'Current unpaid amount (draft)':'Outstanding balance due' }}</span><strong>Rs. {{ number_format($balance,2) }}</strong></div><small class="bill-note">{{ $isDraft?'Payment is not recorded until you finalize.':($balance>0?'Amount still owed by the customer.':'Fully paid — no outstanding debt.') }}</small></div>
 @if($isDraft)<div class="r22-bill-tender"><div class="bill-amount"><span>Estimated outstanding after finalizing</span><b id="ccs-finalize-due-preview" data-balance-cents="{{ (int) round($balance*100) }}" aria-live="polite">Rs. {{ number_format($balance,2) }}</b></div><p class="bill-note" id="ccs-finalize-preview-note">This is a preview, not a recorded payment.</p></div>@endif  
 <h2 style="margin-top:24px">{{ __('Payment History') }}</h2>
 <div class="bill-table-wrap"><table><thead><tr><th>{{ __('Payment Date') }}</th><th>{{ __('Payment Method') }}</th><th>{{ __('Payment Amount') }}</th><th>{{ __('Balance After Payment') }}</th></tr></thead><tbody>
 @php
$runningPaidCents=0;
@endphp
 @forelse($payments as $receipt)
 @php
$runningPaidCents+=(int)round((float)$receipt->amount_lkr*100);
@endphp
 <tr><td>{{ Illuminate\Support\Carbon::parse($receipt->paid_at)->format('d M Y H:i') }}</td><td>{{ __(ucwords(str_replace('_',' ',$receipt->method))) }}@if($receipt->reference)<br><small>{{ $receipt->reference }}</small>@endif</td><td>Rs. {{ number_format($receipt->amount_lkr,2) }} <!-- CCS_CARE_V3_PAYMENT -->@include('ccs.partials.care-icon',['careKind'=>'payment','careId'=>$receipt->id])</td><td>Rs. {{ number_format(max(0,(int)round((float)$invoice->total_lkr*100)-$runningPaidCents)/100,2) }}</td></tr>
 @empty<tr><td colspan="4">{{ __('No payments yet.') }}</td></tr>@endforelse
 </tbody></table></div>
 <p class="bill-note" style="margin-top: 15px;">Stock-selected parts reserve available stock when the invoice is saved. Manual service rows do not change stock.</p>  
 </section>  
 
 <aside class="bill-card no-print" aria-label="Invoice payment actions">
 @if($isDraft && $items->contains(fn($item)=>(bool)$item->stock_managed))
 <details style="margin-bottom:18px"><summary>{{ __('Cancel Draft & Release Stock') }}</summary>
 <form method="POST" action="{{ route('ccs.stock.cancel-draft',$invoice->id) }}">@csrf<label><input type="checkbox" name="confirmation" value="1" required style="width:auto;min-height:0">{{ __('Cancel this unpaid draft and return reserved stock.') }}</label><button type="submit">{{ __('Release Reserved Stock') }}</button></form>
 </details>
 @endif
  
 @if($isDraft)  
 @if($isDraft)
<div id="ccs-draft-payment-notice" role="status"
     style="margin:0 0 16px;padding:12px 14px;border:1px solid #d8a83c;border-radius:9px;background:#3b2d13;color:#fff1c2">
    <strong>Invoice not finalized — Payment not recorded</strong>
    <p lang="si" style="margin:5px 0 0">ඉන්වොයිසිය අවසන් කර නැත. ඇතුළත් කළ ගෙවීම තවම පද්ධතියේ සටහන් වී නැත.</p>
</div>
@endif
<h2>{{ __('Payment Finalization') }}</h2><p class="bill-note">Review customer, line items, amount and discount before finalizing. If this saved draft has incorrect items, use the existing cancellation / reservation release workflow before creating a replacement. Finalized invoices require an owner-approved correction.</p>  
 <form action="{{route('ccs.invoices.finalize',$invoice->id)}}" method="POST" style="margin-top: 20px;">@csrf
 <input type="hidden" name="request_token" value="{{ old('request_token',(string) Illuminate\Support\Str::uuid()) }}">
 <!-- CCS_WALKIN_R1_BILL_NOTE -->
 @if($invoice->is_system_walkin)
    @if(\App\Services\CcsWalkInSale::creditReady($invoice->walkin_details??null))
        <p class="bill-note">{{ __('Walk-in credit details confirmed. Full or partial payment can be recorded.') }}</p>
        <div class="bill-card" style="margin:8px 0;padding:12px;overflow-wrap:anywhere"><strong>{{ __('Credit Customer Details') }}</strong><p>{{ $invoice->customer_name }} · {{ $invoice->phone }}</p><p>{{ __('Address') }}: {{ $invoice->address }}</p>@if(filled($invoice->nic))<p>{{ __('NIC') }}: {{ $invoice->nic }}</p>@endif</div>
    @else
        <p class="bill-note">{{ __('Anonymous walk-in sale must be paid in full. For credit, create a named walk-in draft from POS.') }}</p>
    @endif
 @endif
 <label for="finalizeReceived">{{ __('Amount given by customer (Rs.)') }}</label>
 <input id="finalizeReceived" name="amount_received" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('amount_received',session('ccs_pos_payment.'.$invoice->id.'.amount',0)) }}">
 <label for="finalizeMethod">{{ __('Payment Method') }}</label>
 <select id="finalizeMethod" name="method"><option value="cash" @selected(old('method',session('ccs_pos_payment.'.$invoice->id.'.method','cash'))==='cash')>{{ __('Cash') }}</option><option value="bank_transfer" @selected(old('method',session('ccs_pos_payment.'.$invoice->id.'.method','cash'))==='bank_transfer')>{{ __('Bank Transfer') }}</option><option value="card" @selected(old('method',session('ccs_pos_payment.'.$invoice->id.'.method','cash'))==='card')>{{ __('Card') }}</option><option value="other" @selected(old('method',session('ccs_pos_payment.'.$invoice->id.'.method','cash'))==='other')>{{ __('Other') }}</option></select>
   
<label>{{ __('Reference (optional)') }}<input name="reference" maxlength="100" value="{{ old('reference',session('ccs_pos_payment.'.$invoice->id.'.reference','')) }}"></label>
 <div class="r22-bill-tender no-print" aria-live="polite">
 <div class="bill-amount"><span>Grand total</span><b>Rs. {{ number_format($invoice->total_lkr,2) }}</b></div>
 <div class="bill-amount"><span>Amount given</span><b id="r22FinalizeGiven">Rs. 0.00</b></div>
 <div class="bill-amount"><span>Payment to record</span><b id="r22FinalizeApplied">Rs. 0.00</b></div>
 <div class="bill-amount"><span>Change to customer</span><b id="r22FinalizeChange">Rs. 0.00</b></div>
 <div class="bill-amount"><span>Outstanding after finalizing</span><b id="r22FinalizeDue">Rs. {{ number_format($balance,2) }}</b></div>
 <p class="bill-note" id="r22FinalizeHint" role="status">Amounts are estimated until finalized.</p>
 </div>
@if($r21['customer'])
<div class="r21-draft-contact no-print">
 <strong>Invoice delivery preferences</strong>
 <p class="bill-note" style="margin:0">Confirm the customer's saved contact once. Future invoices use the same confirmed contact; no checkout OTP required.</p>
 @foreach(['email','whatsapp'] as $r21Ch)
 @php
 $r21Opt=$r21['channels'][$r21Ch];
 @endphp
 @if($r21Opt['contact']&&!$r21Opt['allowed'])
 <input type="hidden" name="r21_{{ $r21Ch }}_contact" value="{{ $r21Opt['contact'] }}">
 <label><input type="checkbox" name="r21_{{ $r21Ch }}_consent" value="1"> Customer confirms {{ $r21Opt['contact'] }} and agrees to {{ $r21Ch==='email'?'invoice emails':'WhatsApp workshop notifications' }}.</label>
 @elseif($r21Opt['allowed'])
 <p class="bill-note" style="margin:0">{{ ucfirst($r21Ch) }}: consent saved @if($r21Ch==='email')· {{ $r21Opt['automatic']?'Automatic ON':'Automatic OFF' }}@endif</p>
 @endif
 @endforeach
 <div class="r88-wa-actions" id="r88-whatsapp-delivery">
  <input type="hidden" name="r88_whatsapp_auto" value="0">
  <label class="r88-switch-label" for="r88-whatsapp-auto">
   <input id="r88-whatsapp-auto" type="checkbox" role="switch" name="r88_whatsapp_auto" value="1" @checked((string)old('r88_whatsapp_auto','1')==='1')>
   <span class="r88-switch-track" aria-hidden="true"></span>
   <span><strong>WhatsApp Auto Send</strong><small class="r88-switch-state"><span class="r88-on">ON</span><span class="r88-off">OFF</span></small></span>
  </label>
  <button type="button" id="r88-manual-mode" class="r88-manual-btn">Manual Send</button>
 </div>
 <p class="bill-note r88-helper" id="r88-wa-help" role="status">ON by default for every invoice. Finalize first; manual sending is available afterwards.</p>
 @if(!$r21['channels']['whatsapp']['automatic'])<p class="bill-note r88-helper">Global invoice WhatsApp automation is OFF. Automatic delivery still requires the owner settings.</p>@endif
 <script>
 (()=>{
   const control=document.getElementById('r88-whatsapp-auto'),manual=document.getElementById('r88-manual-mode'),help=document.getElementById('r88-wa-help');
   if(!control||!manual||!help)return;
   const sync=()=>{help.textContent=control.checked?'Automatic delivery after finalization, subject to consent and notification settings.':'Automatic invoice delivery is OFF. Finalize the invoice, then use Manual Send.';};
   control.addEventListener('change',sync);
   manual.addEventListener('click',()=>{control.checked=false;sync();});
   window.addEventListener('pageshow',sync);sync();
 })();
 </script>
</div>
@endif

 {{-- CCS_R84_FINALIZE_CTA: presentation only; preserve original submit and required approval. --}}
 <div id="ccs-r84-finalize-actions" class="no-print">
  <label class="r84-approval" for="ccs-r84-finalize-confirm"><input id="ccs-r84-finalize-confirm" type="checkbox" name="confirmation" value="1" required><span>{{ __('I checked this invoice and approve finalizing it') }}</span></label>
  <button id="ccs-r84-finalize-button" class="btn primary r84-finalize-cta" type="submit" aria-describedby="ccs-r84-finalize-help"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18M7 15h3"/></svg><span>{{ __('Finalize Invoice') }}</span><svg class="r84-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></button>
  <p class="r84-finalize-help" id="ccs-r84-finalize-help"><span class="r84-awaiting">{{ __('Tick the approval checkbox to enable finalization.') }}</span><span class="r84-ready">{{ __('Confirm payment and complete this invoice.') }}</span></p>
 </div>
 <script>
 (()=>{
   const approval=document.getElementById('ccs-r84-finalize-confirm'),button=document.getElementById('ccs-r84-finalize-button');
   if(!approval||!button)return;
   const sync=()=>{button.disabled=!approval.checked;};
   approval.addEventListener('change',sync);
   window.addEventListener('pageshow',event=>{if(event.persisted)sync();});
   sync();
 })();
 </script>
 </form>  
 
 @elseif($isIssued)  
 <h2>Record Payment</h2>
<div class="r38-side-action no-print"><a class="bill-link r38-correct" href="{{ route('ccs.pos.rules.corrections',['invoice_id'=>$invoice->id]) }}">Edit / Correct Invoice</a><a class="bill-link bill-secondary" href="{{ route('ccs.pos.rules.index',['invoice_id'=>$invoice->id]) }}">Payment corrections</a></div><p class="bill-note">Finalized invoice changes require owner approval. No direct editing.</p>  
 @if($balance > 0)  
 <div style="background: #184636; padding: 12px; border-radius: 8px; margin-bottom: 15px; border: 1px dashed #528c74; text-align: center;">
     <span style="color: #a6c4b9; font-size: 13px; display: block; margin-bottom: 5px;">Current Remaining Due</span>
     <strong style="color: #ffaaaa; font-size: 22px;">Rs. {{ number_format($balance, 2) }}</strong>
 </div>

 <form method="POST" action="{{route('ccs.invoices.payments.store',$invoice->id)}}" id="paymentForm">@csrf  
 <input type="hidden" name="request_token" value="{{ \Illuminate\Support\Str::uuid() }}">  
 
 
 <label for="tenderedAmount">Amount given by customer (Rs.)</label>
 <div class="v71-amount-action"><input id="tenderedAmount" name="amount_lkr" type="number" min="0.01" step="0.01" placeholder="Eg: 15000" required style="border-color: #ffcc00; width: 100%; padding: 10px; background: #091c1d; color: #fff; border-radius: 6px; font-size: 15px; font-weight: bold;"></div>  
 
 <div class="r22-bill-tender"><div class="bill-amount"><span>Payment to apply</span><b id="r22LaterApplied">Rs. 0.00</b></div><div class="bill-amount"><span>Outstanding after this payment</span><b id="r22LaterDue">Rs. {{ number_format($balance,2) }}</b></div></div>
 <!-- CHANGE CALCULATION BOX -->
 <div style="display:flex; justify-content: space-between; align-items: center; margin-top: 10px; background: #264943; padding: 12px; border-radius: 6px;">
     <span style="color: #a6c4b9; font-size: 13px;">Change (Ithuru):</span>
     <strong id="changeAmount" style="color: #b5f5c9; font-size: 18px;">Rs. 0.00</strong>
 </div>

 <div class="bill-cols" style="margin-top: 15px;">
    <div>
        <label for="paymentMethod">Method</label>
        <select id="paymentMethod" name="method" required>
            <option value="cash">{{ __('Cash') }}</option>
            <option value="bank_transfer">{{ __('Bank Transfer') }}</option>
            <option value="card">{{ __('Card') }}</option>
            <option value="other">{{ __('Other') }}</option>
        </select>
    </div>
    <div>
        <label for="paymentReference">Reference (optional)</label>
        <input id="paymentReference" name="reference" maxlength="100" placeholder="Receipt / transfer ref">
    </div>
 </div>  
 <button type="submit" id="paymentSave" style="width:100%;margin-top:15px; background: #a1ecb7; color: #062019;">Record Payment</button>  
 </form>  
 <p class="bill-note" style="margin-top: 10px;">{{ __('Enter this payment only. Partial payments reduce the balance; cash above the balance is returned as change.') }}</p>  
 <script>
    (()=>{
        const amount=document.getElementById('tenderedAmount'),method=document.getElementById('paymentMethod'),due={{ (int)round($balance*100) }};
        const fmt=cents=>'Rs. '+(cents/100).toLocaleString('en-LK',{minimumFractionDigits:2,maximumFractionDigits:2});
        function refresh(){
            const given=Number.isFinite(amount.valueAsNumber)?Math.max(0,Math.round(amount.valueAsNumber*100)):0;
            const applied=Math.min(given,due),cash=method.value==='cash';
            amount.setCustomValidity(!cash&&given>due?'Non-cash payment cannot exceed the outstanding balance.':'');
            document.getElementById('changeAmount').textContent=fmt(cash?Math.max(0,given-due):0);
            document.getElementById('r22LaterApplied').textContent=fmt(applied);
            document.getElementById('r22LaterDue').textContent=fmt(due-applied);
        }
        amount.addEventListener('input',refresh);method.addEventListener('change',refresh);refresh();
        document.getElementById('paymentForm').addEventListener('submit',function(e){refresh();if(!amount.checkValidity()){e.preventDefault();amount.reportValidity();return;}document.getElementById('paymentSave').disabled=true;document.getElementById('paymentSave').textContent='Saving...';});
    })();
 </script>  
 @else
 <div style="background: #184636; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #528c74;">
    <strong style="color: #b5f5c9; font-size: 18px;">Fully Paid!</strong>
    <p class="bill-note" style="margin-top: 5px;">No outstanding balance for this invoice.</p>
 </div>
 @endif  
 @endif  

 </aside>  
 </div>  
</div>  
@if(request()->boolean('print'))
<script>window.addEventListener('load',()=>window.print(),{once:true});</script>
@endif
@if($isDraft)
<script>
(() => {
    const received=document.getElementById('finalizeReceived'),method=document.getElementById('finalizeMethod'),preview=document.getElementById('ccs-finalize-due-preview');
    if(!received||!method||!preview)return;
    const balance=Number(preview.dataset.balanceCents),fmt=cents=>'Rs. '+(cents/100).toLocaleString('en-LK',{minimumFractionDigits:2,maximumFractionDigits:2});
    function updateDue(){
        const given=Number.isFinite(received.valueAsNumber)?Math.max(0,Math.round(received.valueAsNumber*100)):0;
        const cash=method.value==='cash',applied=Math.min(balance,given),due=balance-applied,change=cash?Math.max(0,given-balance):0;
        const invalid=given>0&&balance===0?'No payment is needed for a zero-total invoice.':!cash&&given>balance?'Non-cash payment cannot exceed the invoice total.':'';
        received.setCustomValidity(invalid);
        for(const [id,value] of Object.entries({r22FinalizeGiven:given,r22FinalizeApplied:applied,r22FinalizeChange:change,r22FinalizeDue:due,'ccs-finalize-due-preview':due}))document.getElementById(id).textContent=fmt(value);
        document.getElementById('r22FinalizeHint').textContent=invalid||(due>0?'This amount remains outstanding in Credit & Sales after finalizing.':'No outstanding balance after finalizing.');
    }
    received.addEventListener('input',updateDue);received.addEventListener('change',updateDue);method.addEventListener('change',updateDue);window.addEventListener('pageshow',updateDue);updateDue();
})();
</script>
@endif
@endsection