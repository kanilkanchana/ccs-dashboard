@extends('ccs.layout')
@section('title','Website Requests')
@section('body-class','ccs-directory-page ccs-website-requests')
@section('content')
<style>.ccs-directory-page main{max-width:none;padding:24px;min-width:0}.web-intake-head{display:flex;justify-content:space-between;gap:14px;align-items:center;flex-wrap:wrap}.web-intake-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:10px;margin:20px 0}.web-intake-stats a{border:1px solid var(--line,#395b54);background:var(--panel,#17332e);padding:15px;border-radius:10px}.web-intake-stats strong{display:block;font-size:23px}.web-intake-filters{display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:12px;align-items:end}.web-intake-table{overflow:auto;max-height:68vh}.web-intake-table td{white-space:normal;min-width:130px}.web-intake-table th{position:sticky;top:0;background:var(--panel,#17332e)}@media(max-width:900px){.web-intake-filters{grid-template-columns:1fr 1fr}}@media(max-width:500px){.web-intake-filters{grid-template-columns:1fr}}</style>
<div class="web-intake-head"><div><h1>Website Requests / වෙබ් ඉල්ලීම්</h1><p>Bookings, quotes, warranty questions and customer concerns. Review before confirming or creating a job.</p></div><div class="actions"><a class="btn secondary" href="{{ route('ccs.jobs') }}">Job Cards</a>@if(app(\App\Services\CcsAdministration::class)->owner(auth('web')->user()))<a class="btn secondary" href="{{ route('ccs.settings.website.index') }}">Connection settings</a>@endif</div></div>
<style>@media(min-width:901px){.web-intake-filters.web-intake-pending{grid-template-columns:minmax(0,2fr) minmax(0,1fr) minmax(0,1fr) auto}}</style>
<nav class="actions" style="display:flex;gap:8px;flex-wrap:wrap;margin:12px 0 8px" aria-label="{{ __('Request lists') }}">
    @foreach(['pending' => [__('Pending requests'), $pendingCount], 'reviewed' => [__('Reviewed / Processed'), $reviewedCount]] as $list => [$label, $total])
        <a class="btn{{ $scope === $list ? '' : ' secondary' }}"
            href="{{ route('ccs.website.index', request()->only(['q', 'kind', 'date']) + ['scope' => $list]) }}"
            @if($scope === $list) aria-current="page" @endif>
            {{ $label }} <strong>{{ $total }}</strong>
        </a>
    @endforeach
</nav>
<div class="web-intake-stats">@foreach(['new'=>'New','reviewing'=>'Reviewing','confirmed'=>'Confirmed visits','in_progress'=>'Follow-up','resolved'=>'Resolved','converted'=>'Linked to job'] as $key=>$label)<a href="{{ route('ccs.website.index',['status'=>$key]) }}">{{ $label }}<strong>{{ $counts[$key]??0 }}</strong></a>@endforeach</div>
<section class="card"><form class="web-intake-filters{{ $scope === 'pending' ? ' web-intake-pending' : '' }}" method="GET"><input type="hidden" name="scope" value="{{ $scope }}"><label>Search<input name="q" maxlength="150" value="{{ request('q') }}" placeholder="Name / phone / plate / reference"></label><label>Type<select name="kind"><option value="">All requests</option>@foreach(['inspection','quote','contact','warranty','complaint'] as $v)<option @selected(request('kind')===$v)>{{ $v }}</option>@endforeach</select></label>@if($scope === 'reviewed')<label>Status<select name="status"><option value="">All statuses</option>@foreach(\App\Http\Controllers\CcsWebsiteInboxController::STATES as $v)<option @selected(request('status')===$v)>{{ $v }}</option>@endforeach</select></label>@endif<label>Visit date<input type="date" name="date" value="{{ request('date') }}"></label><button>Filter</button></form></section>
@php
    $ccsPanelItem = $items->getCollection()->first(fn($item) => (string)$item->id === (string)request('details')) ?? $items->first();
@endphp
<div class="web-request-split">
<section class="card web-intake-table"><table><thead><tr><th>Reference / received</th><th>Customer</th><th>Request</th><th>Preferred / confirmed visit</th><th>Status / Review</th></tr></thead><tbody>@forelse($items as $item)<tr><td><strong>{{ $item->public_reference }}</strong><br><small>{{ $item->created_at }}</small></td><td>{{ $item->name }}<br>{{ $item->phone }}</td><td>{{ $item->kind }}<br>{{ $item->vehicle }}<br><small>{{ $item->registration_number }}</small></td><td>{{ $item->preferred_date?:'Not selected' }} {{ $item->preferred_time }}@if($item->confirmed_date)<br><strong>Confirmed: {{ $item->confirmed_date }} {{ $item->confirmed_time }}</strong>@endif</td><td><div class="web-status-actions"><span>{{ str_replace('_',' ',$item->status) }}</span><a class="btn secondary" href="{{ route('ccs.website.show',$item->id) }}">Review</a><a class="btn secondary" data-ccs-open-request-panel href="{{ request()->fullUrlWithQuery(['details'=>$item->id]) }}" @if((string)($ccsPanelItem?->id) === (string)$item->id) aria-current="true" @endif>{{ __('Details') }}</a>
</div></td></tr>@empty<tr><td colspan="5">{{ $scope === 'pending' ? __('No pending requests match these filters.') : __('No reviewed or processed requests match these filters.') }}</td></tr>@endforelse</tbody></table></section>
<aside class="card web-request-panel" aria-labelledby="web-request-panel-heading">
    <h2 id="web-request-panel-heading">{{ __('Details') }}</h2>
    @if($ccsPanelItem)
        <dl>
            <dt>{{ __('Reference / received') }}</dt>
            <dd>{{ $ccsPanelItem->public_reference }}<br>{{ $ccsPanelItem->created_at }}</dd>
            <dt>{{ __('Customer') }}</dt>
            <dd>{{ $ccsPanelItem->name }}<br>{{ $ccsPanelItem->phone }}</dd>
            <dt>{{ __('Request') }}</dt>
            <dd>{{ $ccsPanelItem->kind }}<br>{{ $ccsPanelItem->vehicle }} {{ $ccsPanelItem->registration_number }}</dd>
            <dt>{{ __('Preferred / confirmed visit') }}</dt>
            <dd>{{ $ccsPanelItem->confirmed_date ?: ($ccsPanelItem->preferred_date ?: __('Not selected')) }}
                {{ $ccsPanelItem->confirmed_time ?: $ccsPanelItem->preferred_time }}</dd>
            <dt>{{ __('Status') }}</dt>
            <dd>{{ str_replace('_', ' ', $ccsPanelItem->status) }}</dd>
        </dl>
        <section style="padding-top:12px" aria-labelledby="web-panel-review-history">
            <h3 id="web-panel-review-history">{{ __('Review History') }}</h3>
            @include('ccs.partials.website-review-history', ['compact' => true])
            <a href="{{ route('ccs.website.show', $ccsPanelItem->id) }}#review-history">{{ __('Open full review history') }}</a>
        </section>
    @else
        <p>{{ $scope === 'pending' ? __('No pending requests match these filters.') : __('No reviewed or processed requests match these filters.') }}</p>
    @endif
</aside>
</div>
{{ $items->links() }}
@include('ccs.partials.r16-website-style')
@endsection
