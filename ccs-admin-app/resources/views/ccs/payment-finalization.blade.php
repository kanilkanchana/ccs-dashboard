@extends('ccs.layout')
@section('title',__('Payment Finalization'))
@section('body-class','ccs-finance-page')
@section('content')
@include('ccs.partials.finance-nav')
<style>
#ccsPageContent .r5-payment-filter{display:grid;grid-template-columns:minmax(0,1fr) minmax(150px,210px) auto auto;gap:12px;align-items:end;padding:16px}
#ccsPageContent .r5-payment-filter>div{min-width:0}
#ccsPageContent .r5-payment-filter label{display:block;margin-bottom:7px;font-weight:600}
#ccsPageContent .r5-payment-filter input,#ccsPageContent .r5-payment-filter select{width:100%;box-sizing:border-box;min-height:48px;font-size:16px}
#ccsPageContent .r5-payment-filter button,#ccsPageContent .r5-payment-filter .btn{min-height:48px;box-sizing:border-box;display:inline-flex;align-items:center;justify-content:center;white-space:nowrap}
@media(max-width:1050px){#ccsPageContent .r5-payment-filter{grid-template-columns:minmax(0,1fr) auto auto}#ccsPageContent .r5-payment-search{grid-column:1/-1}}
@media(max-width:480px){#ccsPageContent .r5-payment-filter{grid-template-columns:1fr 1fr}#ccsPageContent .r5-payment-filter>div{grid-column:1/-1}}
#ccsPageContent .r38-payment-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:flex-end}
#ccsPageContent .r38-row-actions{justify-content:flex-start;min-width:200px}
#ccsPageContent .r38-payment-correct{display:inline-flex;align-items:center;justify-content:center;padding:9px 12px;border:1px solid #c2410c;border-radius:8px;color:#fff!important;background:#c2410c!important;text-decoration:none;font-size:13px;font-weight:750;line-height:1.35;white-space:nowrap;min-height:36px;box-sizing:border-box}
html[data-ccs-theme="dark"] #ccsPageContent .r38-payment-correct{background:#fb923c!important;border-color:#fb923c!important;color:#18100a!important}
#ccsPageContent .r38-payment-correct:focus-visible{outline:2px solid #fb923c;outline-offset:3px}
@media(max-width:660px){#ccsPageContent .page-head .r38-payment-actions{justify-content:flex-start}}

/* CCS_POLISH_R1: keep all action labels visible, including narrow tables. */
#ccsPageContent .finance-records th:last-child,#ccsPageContent .finance-records td:last-child{min-width:180px!important;width:180px;overflow:visible!important}
#ccsPageContent .r39-payment-row{display:flex!important;flex-wrap:wrap!important;gap:7px!important;min-width:166px!important;align-items:flex-start!important;justify-content:flex-start!important}
#ccsPageContent .r39-payment-row .r39-pay-action{width:auto!important;min-width:0!important;max-width:100%!important;height:auto!important;min-height:38px!important;padding:9px 12px!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:7px!important;white-space:nowrap!important;overflow:visible!important;box-sizing:border-box!important}
#ccsPageContent .r39-payment-row .r39-pay-action svg{flex:0 0 16px!important;width:16px!important;height:16px!important}
#ccsPageContent .r39-payment-row .r39-pay-action span{white-space:nowrap!important;overflow:visible!important;text-overflow:clip!important}
#ccsPageContent .r39-payment-row .r39-edit-icon{flex:none!important}
#ccsPageContent .ccs-polish-draft-delete{flex:1 0 100%;min-width:166px;max-width:265px;font-size:12px;white-space:normal!important}
#ccsPageContent .ccs-polish-draft-delete summary{display:flex;align-items:center;justify-content:center;gap:7px;cursor:pointer;list-style:none;border:1px solid #ef7777;background:rgba(185,28,28,.10);color:#b91c1c!important;border-radius:8px;font-weight:700;padding:9px;min-height:38px;box-sizing:border-box}
html[data-ccs-theme="dark"] #ccsPageContent .ccs-polish-draft-delete summary{color:#fca5a5!important}
#ccsPageContent .ccs-polish-draft-delete summary::-webkit-details-marker{display:none}
#ccsPageContent .ccs-polish-draft-delete form{display:grid;gap:8px;margin-top:8px;padding:10px;border:1px solid #ef777777;border-radius:8px}
#ccsPageContent .ccs-polish-draft-delete p{margin:0;line-height:1.5;font-size:12px;white-space:normal}
#ccsPageContent .ccs-polish-draft-delete textarea{width:100%;min-height:55px;box-sizing:border-box;white-space:normal;resize:vertical;margin-top:4px}
#ccsPageContent .ccs-polish-confirm{display:flex!important;align-items:flex-start;gap:7px;white-space:normal!important;line-height:1.45}
#ccsPageContent .ccs-polish-confirm input{appearance:auto!important;width:16px!important;height:16px!important;min-height:16px!important;flex:0 0 16px;margin:2px 0!important}
#ccsPageContent .ccs-polish-draft-delete button[type=submit]{display:block!important;width:100%!important;min-height:39px!important;background:#b91c1c!important;background-image:none!important;border:1px solid #b91c1c!important;color:white!important;border-radius:8px!important;padding:8px!important;font-weight:700!important;white-space:normal!important}
#ccsPageContent .ccs-polish-draft-delete :is(summary,button):focus-visible{outline:2px solid #f87171!important;outline-offset:3px!important}
</style>
<div class="page-head"><div><h1>{{ __('Payment Finalization') }}</h1><p class="muted">{{ __('Review a bill, then open it to finalize, record a payment or print the receipt.') }}</p></div><div class="r38-payment-actions"><a class="btn" href="{{ route('ccs.pos') }}">{{ __('← Back to POS') }}</a><a class="btn r38-payment-correct" href="{{ route('ccs.pos.rules.corrections') }}">Invoice Corrections &rarr;</a></div></div>
<section class="finance-table-card"><form method="GET" action="{{ route('ccs.payments.index') }}" class="finance-filter r5-payment-filter"><!-- CCS_COUNTER_REGISTERED_R2_FORM -->@if(request()->filled('customer_id'))<input type="hidden" name="customer_id" value="{{ (int)request('customer_id') }}">@endif<div class="r5-payment-search"><label for="paymentSearch">{{ __('Search') }}</label><input id="paymentSearch" type="search" name="q" maxlength="150" autocomplete="off" value="{{ $q }}" placeholder="{{ __('Search name, customer ID, NIC, phone, location, job or invoice number') }}"></div><div><label for="paymentStatus">{{ __('Status') }}</label><select id="paymentStatus" name="status"><option value="">{{ __('All Statuses') }}</option>
@foreach(['draft'=>'Draft','issued'=>'Due','partially_paid'=>'Partially Paid','paid'=>'Paid'] as $value=>$label)
<option value="{{ $value }}" @selected($status===$value)>{{ __($label) }}</option>
@endforeach
</select></div><button type="submit">{{ __('Search') }}</button><a class="btn secondary" href="{{ route('ccs.payments.index') }}">{{ __('Reset') }}</a></form>
<div class="finance-records-scroll" tabindex="0" aria-label="{{ __('Scrollable invoices') }}"><table class="finance-records"><thead><tr><th>{{ __('Invoice / Job') }}</th><th>{{ __('Customer') }}</th><th>{{ __('NIC') }}</th><th>{{ __('Phone') }}</th><th>{{ __('Location') }}</th><th>{{ __('Vehicle') }}</th><th>{{ __('Date') }}</th><th class="money">{{ __('Total') }}</th><th class="money">{{ __('Paid') }}</th><th class="money">{{ __('Balance Due') }}</th><th>{{ __('Status') }}</th><th>{{ __('Action') }}</th></tr></thead><tbody>
@forelse($invoices as $invoice)
<tr><td><strong>{{ $invoice->invoice_number }}</strong><small>{{ $invoice->job_number }}</small></td><td>{{ $invoice->customer_name }}<small>{{ $invoice->customer_code }}</small></td><td>{{ $invoice->nic ?: '—' }}</td><td>{{ $invoice->phone ?: '—' }}</td><td>@if(filled($invoice->customer_location))<button type="button" class="r7-location" data-r7-location="{{ $invoice->customer_location }}" aria-label="{{ $invoice->customer_location }}">{{ $invoice->customer_location }}</button>@else — @endif</td><td>{{ $invoice->registration_number }}</td><td>{{ substr($invoice->issued_at??$invoice->created_at??'',0,10)?:'—' }}</td><td class="money">{{ number_format($invoice->total_lkr,2) }}</td><td class="money">{{ number_format($invoice->paid_lkr,2) }}</td><td class="money">{{ number_format($invoice->due_lkr,2) }}</td><td><span class="finance-state finance-state-{{ $invoice->display_status }}">@if($invoice->display_status==='paid')<svg class="r39-state-icon" aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>@elseif($invoice->display_status==='partially_paid')<svg class="r39-state-icon" aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>@elseif($invoice->display_status==='due')<svg class="r39-state-icon" aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5m0 4h.01"/></svg>@elseif($invoice->display_status==='draft')<svg class="r39-state-icon" aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M8 13h8m-8 4h5"/></svg>@endif {{ __($invoice->status==='draft'?'Draft':($invoice->due_lkr<=0?'Paid':($invoice->paid_lkr>0?'Partially Paid':'Due'))) }}</span></td><td><div class="r38-payment-actions r38-row-actions r39-payment-row"><a class="finance-open-bill r39-pay-action {{ $invoice->status==='draft'||$invoice->due_lkr>0?'r39-pay-due':'r39-pay-view' }}" href="{{ route('ccs.invoices.show',$invoice->id) }}">
@if($invoice->status==='draft'||$invoice->due_lkr>0)<svg aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18M7 15h4"/></svg>@else<svg aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6zM18 12h.01"/></svg>@endif
<span>{{ __($invoice->status==='draft'?'Finalize':($invoice->due_lkr>0?'Record Payment':'View / Print')) }}</span></a>
@if($invoice->status==='draft' && app(\App\Services\CcsAdministration::class)->can(auth()->user(),'ccs.stock.cancel-draft','POST'))
<details class="ccs-polish-draft-delete">
<summary><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7M14 10v7"/></svg>{{ __('Delete Draft') }}</summary>
<form method="POST" action="{{ route('ccs.stock.cancel-draft',$invoice->id) }}" data-ccs-native-submit="1">
@csrf
<p>{{ __('Cancel this unpaid draft and return reserved parts and serials to available stock. The cancelled invoice remains in audit history.') }}</p>
<label>{{ __('Cancellation reason') }}<textarea name="rules_reason" required minlength="5" maxlength="500" rows="2" placeholder="{{ __('Reason for deleting this draft') }}"></textarea></label>
<label class="ccs-polish-confirm"><input type="checkbox" name="confirmation" value="1" required> {{ __('Confirm stock return and draft cancellation') }}</label>
<button type="submit">{{ __('Confirm Delete Draft') }}</button>
</form>
</details>
@endif
@if(in_array($invoice->status,['issued','partially_paid','paid'],true))
<a class="r38-payment-correct r39-edit-icon" href="{{ route('ccs.pos.rules.corrections',['invoice_id'=>$invoice->id]) }}" aria-label="Correct invoice {{ $invoice->invoice_number }}" title="{{ __('Edit / Correct') }}"><svg aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15.5 4.5 4 4M4 20l4.5-1 12-12a2.83 2.83 0 0 0-4-4l-12 12L4 20z"/></svg></a>
@endif
</div></td></tr>
@empty
<tr><td colspan="12" class="muted">{{ __('No matching invoices.') }}</td></tr>
@endforelse
</tbody></table></div><div class="finance-table-footer"><span>{{ $invoices->firstItem()??0 }}–{{ $invoices->lastItem()??0 }} / {{ $invoices->total() }}</span>{{ $invoices->links() }}</div></section>
@endsection
