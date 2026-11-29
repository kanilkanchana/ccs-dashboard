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
</style>
<div class="page-head"><div><h1>{{ __('Payment Finalization') }}</h1><p class="muted">{{ __('Review a bill, then open it to finalize, record a payment or print the receipt.') }}</p></div><a class="btn" href="{{ route('ccs.pos') }}">{{ __('← Back to POS') }}</a></div>
<section class="finance-table-card"><form method="GET" action="{{ route('ccs.payments.index') }}" class="finance-filter r5-payment-filter"><div class="r5-payment-search"><label for="paymentSearch">{{ __('Search') }}</label><input id="paymentSearch" type="search" name="q" maxlength="150" autocomplete="off" value="{{ $q }}" placeholder="{{ __('Search name, customer ID, NIC, phone, location, job or invoice number') }}"></div><div><label for="paymentStatus">{{ __('Status') }}</label><select id="paymentStatus" name="status"><option value="">{{ __('All Statuses') }}</option>
@foreach(['draft'=>'Draft','issued'=>'Due','partially_paid'=>'Partially Paid','paid'=>'Paid'] as $value=>$label)
<option value="{{ $value }}" @selected($status===$value)>{{ __($label) }}</option>
@endforeach
</select></div><button type="submit">{{ __('Search') }}</button><a class="btn secondary" href="{{ route('ccs.payments.index') }}">{{ __('Reset') }}</a></form>
<div class="finance-records-scroll" tabindex="0" aria-label="{{ __('Scrollable invoices') }}"><table class="finance-records"><thead><tr><th>{{ __('Invoice / Job') }}</th><th>{{ __('Customer') }}</th><th>{{ __('NIC') }}</th><th>{{ __('Phone') }}</th><th>{{ __('Location') }}</th><th>{{ __('Vehicle') }}</th><th>{{ __('Date') }}</th><th class="money">{{ __('Total') }}</th><th class="money">{{ __('Paid') }}</th><th class="money">{{ __('Balance Due') }}</th><th>{{ __('Status') }}</th><th>{{ __('Action') }}</th></tr></thead><tbody>
@forelse($invoices as $invoice)
<tr><td><strong>{{ $invoice->invoice_number }}</strong><small>{{ $invoice->job_number }}</small></td><td>{{ $invoice->customer_name }}<small>{{ $invoice->customer_code }}</small></td><td>{{ $invoice->nic ?: '—' }}</td><td>{{ $invoice->phone ?: '—' }}</td><td>@if(filled($invoice->customer_location))<button type="button" class="r7-location" data-r7-location="{{ $invoice->customer_location }}" aria-label="{{ $invoice->customer_location }}">{{ $invoice->customer_location }}</button>@else — @endif</td><td>{{ $invoice->registration_number }}</td><td>{{ substr($invoice->issued_at??$invoice->created_at??'',0,10)?:'—' }}</td><td class="money">{{ number_format($invoice->total_lkr,2) }}</td><td class="money">{{ number_format($invoice->paid_lkr,2) }}</td><td class="money">{{ number_format($invoice->due_lkr,2) }}</td><td><span class="finance-state finance-state-{{ $invoice->display_status }}">{{ __($invoice->status==='draft'?'Draft':($invoice->due_lkr<=0?'Paid':($invoice->paid_lkr>0?'Partially Paid':'Due'))) }}</span></td><td><a class="finance-open-bill" href="{{ route('ccs.invoices.show',$invoice->id) }}">{{ __($invoice->status==='draft'?'Finalize':($invoice->due_lkr>0?'Record Payment':'View / Print')) }} →</a></td></tr>
@empty
<tr><td colspan="12" class="muted">{{ __('No matching invoices.') }}</td></tr>
@endforelse
</tbody></table></div><div class="finance-table-footer"><span>{{ $invoices->firstItem()??0 }}–{{ $invoices->lastItem()??0 }} / {{ $invoices->total() }}</span>{{ $invoices->links() }}</div></section>
@endsection
