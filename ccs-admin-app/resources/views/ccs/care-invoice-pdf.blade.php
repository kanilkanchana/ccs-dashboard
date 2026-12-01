@if($forEmail ?? false)
<!doctype html>
<html lang="en"><body style="margin:0;background:#eef2f4;color:#18303d;font-family:Arial,sans-serif;font-size:14px;line-height:1.55">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#eef2f4"><tr><td align="center" style="padding:20px 10px">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:640px;background:#fff;border:1px solid #dae3e8">
<tr><td style="background:#102633;color:#fff;padding:22px;border-top:4px solid #f5c744">
<strong style="color:#ffdb68">CCS SOLUTIONS</strong>
<h1 style="font-size:23px;margin:6px 0">Invoice {{ $s['invoice']['invoice_number'] }}</h1>
<span style="color:#d9e5eb">{{ ucwords(str_replace('_', ' ', $s['invoice']['status'])) }}</span>
</td></tr><tr><td style="padding:20px">
@php
$invoice = $s['invoice'];
$money = static fn ($amount) => number_format((float) $amount, 2);
$date = static fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d M Y') : '—';
@endphp
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f2f6f8">
<tr><td width="50%" valign="top" style="padding:12px"><strong>Customer</strong><br>{{ $s['customer']['name'] }}<br>{{ $invoice['phone'] }}</td>
<td valign="top" style="padding:12px"><strong>Vehicle</strong><br>{{ trim($invoice['make'].' '.$invoice['model']) }}<br>{{ $invoice['registration_number'] }}</td></tr>
<tr><td style="padding:12px"><strong>Repair Job</strong><br>{{ $invoice['job_number'] }}</td><td style="padding:12px"><strong>Issued Date</strong><br>{{ $date($invoice['issued_at']) }}</td></tr>
</table>
@foreach($warranties as $warranty)
@php($terms = json_decode($warranty->terms_snapshot, true) ?? [])
<div style="background:#edf7f0;border:1px solid #b9d9c3;padding:14px;margin:16px 0;color:#214b33">
<h2 style="font-size:16px;margin:0 0 6px">{{ $warranty->rule_name }}</h2>
<div>{{ $terms['covered_description'] ?? '' }} {{ $terms['covered_serial'] ?? '' }}</div>
<div>Valid from {{ $date($warranty->starts_on) }}@if($warranty->expires_on) to {{ $date($warranty->expires_on) }}@endif
@if($warranty->duration_months) ({{ $warranty->duration_months }} months)@endif</div>
@if($warranty->mileage_limit_km)<div>Mileage limit: {{ number_format($warranty->mileage_limit_km) }} km</div>@endif
<div>Free services used: {{ $warranty->benefits['used'] }} / {{ $warranty->benefits['included'] }} · Remaining: {{ $warranty->benefits['remaining'] }}</div>
@if(!empty($terms['terms']))<p style="margin:8px 0">{!! nl2br(e($terms['terms'])) !!}</p>@endif
@if(!empty($terms['limit_basis']))<div>Warranty limit basis: {{ ucfirst(str_replace('_', ' ', $terms['limit_basis'])) }}</div>@endif
</div>
@endforeach
<h2 style="font-size:17px;margin:20px 0 8px">Invoice items</h2>
<table width="100%" cellspacing="0" cellpadding="0" style="font-size:13px">
<tr style="background:#102633;color:#fff"><th align="left" style="padding:7px">Service / Part</th><th>Qty</th><th align="right" style="padding:7px">Unit (LKR)</th><th align="right" style="padding:7px">Amount (LKR)</th></tr>
@foreach($s['items'] as $item)
<tr><td style="padding:7px;border-bottom:1px solid #dae3e8;overflow-wrap:anywhere">{{ $item['description'] }}@if(!empty($item['serial_number']))<br><small>Serial: {{ $item['serial_number'] }}</small>@endif</td>
<td align="center" style="border-bottom:1px solid #dae3e8">{{ $item['quantity'] }}</td><td align="right" style="padding:7px;border-bottom:1px solid #dae3e8">{{ $money($item['unit_price_lkr']) }}</td><td align="right" style="padding:7px;border-bottom:1px solid #dae3e8">{{ $money($item['line_total_lkr']) }}</td></tr>
@endforeach
</table>
<table role="presentation" width="100%" cellspacing="0" cellpadding="5" style="margin-top:14px">
<tr><td>Subtotal</td><td align="right">LKR {{ $money($invoice['subtotal_lkr'] ?? $invoice['total_lkr']) }}</td></tr>
<tr><td>Discount</td><td align="right">LKR {{ $money($invoice['discount_lkr'] ?? 0) }}</td></tr>
@if((float)($invoice['tax_lkr'] ?? 0) > 0)
<tr><td>Tax</td><td align="right">LKR {{ $money($invoice['tax_lkr']) }}</td></tr>
@endif
<tr><td><strong>Total</strong></td><td align="right"><strong>LKR {{ $money($invoice['total_lkr']) }}</strong></td></tr>
<tr><td>Paid</td><td align="right">LKR {{ $money($s['paid']) }}</td></tr>
<tr style="background:#fff3cb"><td><strong>Balance Due</strong></td><td align="right"><strong>LKR {{ $money($s['due']) }}</strong></td></tr>
</table>
<p style="color:#416070;margin:18px 0 0">Your invoice is attached for your records.</p>
</td></tr></table></td></tr></table></body></html>
@else
<!doctype html><html><head><meta charset="utf-8"><style>body{font-family:freeserif;font-size:11pt;color:#173332}h1{font-size:22pt}table{border-collapse:collapse;width:100%;margin-top:14px}td,th{border-bottom:1px solid #ccc;padding:8px;text-align:left}th{background:#e6efea}.number{text-align:right}small{font-size:9pt}h2{font-size:15pt}.totals{margin-top:20px}</style></head><body>
<h1>CCS Solutions</h1><h2>{{ __('Invoice') }} {{ $s['invoice']['invoice_number'] }}</h2>
<p>{{ __('Customer') }}: {{ $s['customer']['name'] }} / {{ $s['customer']['code'] }}<br>{{ __('Vehicle') }}: {{ $s['invoice']['registration_number'] }}<br>{{ __('Job') }}: {{ $s['invoice']['job_number'] }}<br>{{ __('Date') }}: {{ $s['invoice']['issued_at'] ?? '—' }}</p>
<table><thead><tr><th>{{ __('Service / Part') }} / {{ __('Serial Number') }}</th><th>{{ __('Qty') }}</th><th>{{ __('Unit Price') }} (LKR)</th><th>{{ __('Amount') }} (LKR)</th></tr></thead><tbody>
@foreach($s['items'] as $item)<tr><td>{{ $item['description'] }}@if(!empty($item['serial_number']))<br><small>{{ __('Serial Number') }}: {{ $item['serial_number'] }}</small>@endif</td><td>{{ $item['quantity']??1 }}</td><td class="number">{{ number_format((float)($item['unit_price_lkr']??0),2) }}</td><td class="number">{{ number_format((float)($item['line_total_lkr']??0),2) }}</td></tr>@endforeach
</tbody></table><table class="totals"><tr><td>{{ __('Subtotal') }}</td><td class="number">{{ number_format((float)($s['invoice']['subtotal_lkr']??$s['invoice']['total_lkr']),2) }}</td></tr><tr><td>{{ __('Discount') }}</td><td class="number">{{ number_format((float)($s['invoice']['discount_lkr']??0),2) }}</td></tr>@if((float)($s['invoice']['tax_lkr'] ?? 0) > 0)<tr><td>{{ __('Tax') }}</td><td class="number">{{ number_format((float)$s['invoice']['tax_lkr'],2) }}</td></tr>@endif<tr><th>{{ __('Total') }} (LKR)</th><th class="number">{{ number_format((float)$s['invoice']['total_lkr'],2) }}</th></tr><tr><td>{{ __('Paid') }}</td><td class="number">{{ number_format($s['paid'],2) }}</td></tr><tr><th>{{ __('Balance Due') }}</th><th class="number">{{ number_format($s['due'],2) }}</th></tr></table>
<h2>{{ __('Payment History') }}</h2><table><thead><tr><th>{{ __('Date') }}</th><th>{{ __('Method') }}</th><th>{{ __('Amount') }} (LKR)</th></tr></thead><tbody>@forelse($s['payments'] as $pay)<tr><td>{{ $pay['paid_at']??$pay['created_at']??'—' }}</td><td>{{ $pay['method']??'—' }}</td><td class="number">{{ number_format((float)$pay['amount_lkr'],2) }}</td></tr>@empty<tr><td colspan="3">No payments recorded.</td></tr>@endforelse</tbody></table><p><small>Balances reflect the records captured when this document was prepared. Warranty coverage follows the separate approved warranty card.</small></p></body></html>
@endif
