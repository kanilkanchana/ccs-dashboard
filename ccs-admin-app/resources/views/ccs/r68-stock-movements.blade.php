@extends('ccs.layout')
@section('title',__('Daily Stock Movements'))
@section('body-class','ccs-directory-page')
@section('content')
@include('ccs.partials.r68-stock-style')
@include('ccs.partials.r69-report-ui')
@include('ccs.partials.r70-stock-side')
{{-- CCS_R69_MOVEMENTS --}}
@php
$reasons = ['stock_received'=>'Stock received','pos_sale'=>'POS sale','pos_reservation_sold'=>'POS reservation finalized','pos_reserved'=>'POS draft reservation','draft_released'=>'Draft reservation released','serial_removed'=>'Serial removed','serial_restored'=>'Serial restored'];
$filter = array_filter(['q'=>$q,'direction'=>$direction], fn($v)=>$v!=='');
@endphp
<div class="r68-page r69-stock-report">
    <div class="heading"><div><div class="eyebrow">{{ __('WORKSHOP / STOCKS') }}</div><h1>{{ __('Daily Stock Movements') }}</h1><p>{{ __('Review daily stock receipts, issues and returns.') }}</p></div><div class="actions"><a class="btn secondary r69-control" href="{{ route('ccs.stock') }}">{{ __('← Back to Stocks') }}</a>{{-- CCS_R70_PRINT_LINK --}}<a class="btn r69-control r70-print-icon no-print" href="{{ route('ccs.stock.movements',['date'=>$date,'print'=>1]+$filter) }}" target="_blank" rel="noopener" title="{{ __('Print all matching movements') }}" aria-label="{{ __('Print all matching movements') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9V3h12v6M6 17H4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2M6 14h12v7H6z"/></svg>{{ __('Print / PDF') }}</a></div></div>
    <section class="card r69-filter-card" aria-label="{{ __('Movement filters') }}">
        <form method="GET" action="{{ route('ccs.stock.movements') }}" class="r68-filter">
            <label>{{ __('Date') }}<input type="date" name="date" value="{{ $date }}" required></label>
            <label>{{ __('Search movements') }}<input type="search" name="q" maxlength="150" value="{{ $q }}" placeholder="{{ __('Item, code, job, staff or reference') }}"></label>
            <label>{{ __('Movement') }}<select name="direction"><option value="">{{ __('All movements') }}</option><option value="in" @selected($direction==='in')>{{ __('Stock in') }}</option><option value="out" @selected($direction==='out')>{{ __('Stock out') }}</option></select></label>
            <div class="r69-filter-buttons"><button type="submit" class="btn r69-control r69-apply">{{ __('Filter') }}</button><a class="btn r69-control" href="{{ route('ccs.stock.movements') }}">{{ __('Reset') }}</a></div>
        </form>
        <div class="r69-datebar">
            <div class="r69-date-control" role="group" aria-label="{{ __('Select day') }}">
                <a class="btn r69-control" href="{{ route('ccs.stock.movements',['date'=>$prev]+$filter) }}" title="{{ __('Previous day') }}" aria-label="{{ __('Previous day') }}">‹</a>
                <strong>{{ \Illuminate\Support\Carbon::parse($date,'Asia/Colombo')->format('d M Y') }}</strong>
                <a class="btn r69-control" href="{{ route('ccs.stock.movements',['date'=>$next]+$filter) }}" title="{{ __('Next day') }}" aria-label="{{ __('Next day') }}">›</a>
            </div>
            <a class="btn r69-control" href="{{ route('ccs.stock.movements',['date'=>$today]+$filter) }}">{{ __('Today') }}</a>
            <small class="r69-date-note">{{ __('Sri Lanka time (UTC+05:30)') }}</small>
        </div>
    </section>
    <div class="r69-summary" aria-label="{{ __('Daily stock summary') }}">
        <div class="card r69-metric"><small>{{ __('New stock received') }}</small><strong class="r68-in-text">+{{ number_format((int)$summary->received) }}</strong></div>
        <div class="card r69-metric"><small>{{ __('All stock in') }}</small><strong class="r68-in-text">+{{ number_format((int)$summary->units_in) }}</strong></div>
        <div class="card r69-metric"><small>{{ __('All stock out') }}</small><strong class="r68-out-text">−{{ number_format((int)$summary->units_out) }}</strong></div>
        <div class="card r69-metric"><small>{{ __('Net quantity change') }}</small><strong>{{ number_format((int)$summary->units_in-(int)$summary->units_out) }}</strong></div>
    </div>
    <div class="card r69-secondary" aria-label="{{ __('Movement breakdown') }}">
        <div><small>{{ __('Direct POS stock-out units') }}</small><strong>{{ number_format((int)$summary->pos_sale) }}</strong></div>
        <div><small>{{ __('Draft reservations') }}</small><strong>{{ number_format((int)$summary->reserved) }}</strong></div>
        <div><small>{{ __('Reserved sale finalizations (lines)') }}</small><strong>{{ number_format((int)$summary->finalized_lines) }}</strong></div>
        <div><small>{{ __('Returns / other stock in') }}</small><strong>{{ number_format((int)$summary->units_in-(int)$summary->received) }}</strong></div>
    </div>
    <section class="card r69-history-card">
        <div class="r69-history-head"><h2>{{ __('Movement history') }}</h2><small>{{ number_format($rows->total()) }} {{ __('records') }}</small></div>
        <p class="r69-explain">{{ __('Totals reflect the selected date and search, including both directions. Reserved stock reduces availability; finalizing a draft does not issue those units twice. This is a stock movement report, not a paid-sales report.') }}</p>
        <div class="r68-table-wrap"><table class="r68-table r68-movement-table" data-ccs-grid-skip>
        <thead><tr><th>{{ __('Time') }}</th><th>{{ __('Item / Code') }}</th><th>{{ __('Stock in') }}</th><th>{{ __('Stock out') }}</th><th>{{ __('Movement type') }}</th><th>{{ __('Recorded by') }}</th><th>{{ __('Job / Reference') }}</th></tr></thead><tbody>
        @forelse($rows as $row)
            <tr>
                <td data-label="{{ __('Time') }}">{{ \Illuminate\Support\Carbon::parse($row->created_at,$storageTz)->setTimezone('Asia/Colombo')->format('h:i:s A') }}</td>
                <td data-label="{{ __('Item / Code') }}"><b>{{ $row->item_name ?? ('#'.$row->inventory_item_id) }}</b><small>{{ $row->item_code ?? '—' }}</small></td>
                <td data-label="{{ __('Stock in') }}" class="r68-in-text">{{ $row->quantity_change>0?'+'.number_format((int)$row->quantity_change):'—' }}</td>
                <td data-label="{{ __('Stock out') }}" class="r68-out-text">{{ $row->quantity_change<0?'−'.number_format(-(int)$row->quantity_change):'—' }}</td>
                <td data-label="{{ __('Movement type') }}"><span class="r69-movement-type {{ $row->quantity_change>0?'in':($row->quantity_change<0?'out':'') }}">{{ __($reasons[$row->reason] ?? \Illuminate\Support\Str::headline((string)$row->reason)) }}</span></td>
                <td data-label="{{ __('Recorded by') }}">{{ $row->staff_name ?? ($row->recorded_by?'Staff #'.$row->recorded_by:'—') }}</td>
                <td data-label="{{ __('Job / Reference') }}">@if($row->job_number)<b>{{ $row->job_number }}</b>@endif<small>{{ $row->notes ?: '—' }}</small></td>
            </tr>
        @empty
            <tr class="r68-empty-row"><td colspan="7">{{ __('No recorded movements for this date and filter.') }}</td></tr>
        @endforelse
        </tbody></table></div>
        <div class="r68-pagination"><span class="muted">{{ __('Showing') }} {{ $rows->firstItem()??0 }}–{{ $rows->lastItem()??0 }} / {{ $rows->total() }} {{ __('records') }}</span>{{ $rows->links() }}</div>
    </section>
</div>
@endsection
