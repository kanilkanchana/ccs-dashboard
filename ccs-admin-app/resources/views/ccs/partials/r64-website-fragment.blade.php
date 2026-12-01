@php
    $r47Context = request()->query('ccs_settings') === '1' ? ['ccs_settings'=>'1'] : [];
    $states = ['new'=>'New','reviewing'=>'Reviewing','confirmed'=>'Confirmed visits','in_progress'=>'Follow-up','resolved'=>'Resolved','converted'=>'Linked to job','cancelled'=>'Cancelled'];
    $types = ['inspection'=>'Inspection','quote'=>'Quote','contact'=>'Contact','warranty'=>'Warranty','complaint'=>'Complaint'];
    $ccsPanelItem = $items->getCollection()->first(fn($item) => (string)$item->id === (string)request('details')) ?? $items->first();
    $hasFilters = request()->filled('q') || request()->filled('kind') || request()->filled('date') || request()->filled('status');
@endphp
<div class="wr25">
    <header class="wr25-head">
        <div><h1>{{ __('Website Requests') }}</h1><p class="wr25-sub">{{ __('Manage bookings, enquiries and customer follow-ups in one place.') }}</p></div>
        <div class="wr25-actions"><a class="wr25-btn" href="{{ route('ccs.jobs') }}"><svg class="wr25-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5" width="14" height="16" rx="2"/><path d="M9 5V3h6v2M9 10h6m-6 4h6m-6 4h4"/></svg>{{ __('Job Cards') }}</a>
        @if(app(\App\Services\CcsAdministration::class)->owner(auth('web')->user()))<a class="wr25-btn wr53-connection-btn" href="{{ route('ccs.settings.website.index') }}" title="{{ __('Website connection settings') }}" aria-label="{{ __('Website connection settings') }}"><svg class="wr25-icon" viewBox="0 0 24 24" aria-hidden="true"><polygon points="8.79,4.24 10.25,3.78 10.25,2.05 13.75,2.05 13.75,3.78 15.21,4.24 16.57,4.96 17.79,3.73 20.27,6.21 19.04,7.43 19.76,8.79 20.22,10.25 21.95,10.25 21.95,13.75 20.22,13.75 19.76,15.21 19.04,16.57 20.27,17.79 17.79,20.27 16.57,19.04 15.21,19.76 13.75,20.22 13.75,21.95 10.25,21.95 10.25,20.22 8.79,19.76 7.43,19.04 6.21,20.27 3.73,17.79 4.96,16.57 4.24,15.21 3.78,13.75 2.05,13.75 2.05,10.25 3.78,10.25 4.24,8.79 4.96,7.43 3.73,6.21 6.21,3.73 7.43,4.96"/><circle cx="12" cy="12" r="3.6"/></svg><span>{{ __('Connection Settings') }}</span></a>@endif</div>
    </header>
    <nav data-ccs-r64-region="website-tabs" class="wr53-tabs" aria-label="{{ __('Request lists') }}">
        @foreach(['pending' => [__('Pending requests'),$pendingCount], 'reviewed'=>[__('Reviewed / Processed'),$reviewedCount]] as $list=>[$label,$total])
            <a class="wr53-request-btn" href="{{ route('ccs.website.index',['scope'=>$list]+$r47Context) }}" @if($scope===$list) aria-current="page" @endif>@if($list==='pending')<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16l2 10v5a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-5L4 4Z"/><path d="M2 14h6l2 3h4l2-3h6"/></svg>@else<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="m8 13 3 3 5-6M9 4V2h6v2"/></svg>@endif<span>{{ $label }}</span><strong>{{ $total }}</strong></a>
        @endforeach
    </nav>
    <div data-ccs-r64-region="website-stats" class="wr25-stats">
        @foreach($states as $key=>$label)
            <a class="wr25-stat" href="{{ route('ccs.website.index',['scope'=>$key==='new'?'pending':'reviewed']+($key==='new'?[]:['status'=>$key])+$r47Context) }}" @if(request('status')===$key) aria-current="true" @endif><span>{{ __($label) }}</span><strong>{{ number_format((int)($counts[$key]??0)) }}</strong></a>
        @endforeach
    </div>
    <section class="wr25-card" aria-label="{{ __('Filter requests') }}">
        <form method="GET" action="{{ route('ccs.website.index') }}" class="wr25-filter {{ $scope==='reviewed'?'reviewed':'' }}">
            <input type="hidden" name="scope" value="{{ $scope }}">@if(request()->query('ccs_settings') === '1')<input type="hidden" name="ccs_settings" value="1">@endif
            <label>{{ __('Search') }}<input type="search" name="q" maxlength="150" value="{{ request('q') }}" placeholder="{{ __('Name, phone, plate or reference') }}"></label>
            <label>{{ __('Type') }}<select name="kind"><option value="">{{ __('All requests') }}</option>@foreach($types as $key=>$label)<option value="{{ $key }}" @selected(request('kind')===$key)>{{ __($label) }}</option>@endforeach</select></label>
            @if($scope==='reviewed')<label>{{ __('Status') }}<select name="status"><option value="">{{ __('All statuses') }}</option>@foreach($states as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ __($label) }}</option>@endforeach</select></label>@endif
            <label>{{ __('Visit date') }}<input type="date" name="date" value="{{ request('date') }}"></label>
            <div class="wr25-actions"><button type="submit" class="wr25-btn primary">{{ __('Filter') }}</button>@if($hasFilters)<a class="wr25-btn" href="{{ route('ccs.website.index',['scope'=>$scope]+$r47Context) }}">{{ __('Reset') }}</a>@endif</div>
        </form>
    </section>
    <div data-ccs-r64-region="website-results">
    @if($items->isEmpty())
        <section class="wr25-card"><div class="wr25-empty"><svg class="wr25-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 9h18M8 14h8M10 17h4"/></svg><h2>{{ $hasFilters?__('No matching requests'):($scope==='pending'?__('You are all caught up'):__('No reviewed requests yet')) }}</h2><p>{{ $hasFilters?__('Try changing the search or filters.'):($scope==='pending'?__('New website requests will appear here.'):__('Requests appear here after staff review.')) }}</p><div class="wr25-actions">@if($hasFilters)<a class="wr25-btn" href="{{ route('ccs.website.index',['scope'=>$scope]+$r47Context) }}">{{ __('Clear filters') }}</a>@endif @if($scope==='pending'&&$reviewedCount>0)<a class="wr25-btn primary" href="{{ route('ccs.website.index',['scope'=>'reviewed']+$r47Context) }}">{{ __('View reviewed requests') }} ({{ $reviewedCount }})</a>@endif</div></div></section>
    @else
    <div class="wr25-split">
        <section class="wr25-card" aria-label="{{ __('Request list') }}">
            <div class="wr25-cardhead"><h2>{{ $scope==='pending'?__('Pending requests'):__('Reviewed requests') }}</h2><small>{{ $items->firstItem() }}–{{ $items->lastItem() }} / {{ $items->total() }}</small></div>
            <div class="wr25-table-scroll"><table><colgroup><col style="width:22%"><col style="width:23%"><col style="width:20%"><col style="width:16%"><col style="width:19%"></colgroup><thead><tr><th>{{ __('Reference') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Request') }}</th><th>{{ __('Visit date') }}</th><th>{{ __('Status / Actions') }}</th></tr></thead><tbody>
            @foreach($items as $item)
                <tr data-selected="{{ (string)($ccsPanelItem?->id)===(string)$item->id?'true':'false' }}">
                    <td data-label="{{ __('Reference') }}"><div class="wr25-ref">{{ $item->public_reference }}</div><small>{{ $item->created_at }}</small></td>
                    <td data-label="{{ __('Customer') }}"><strong>{{ $item->name }}</strong><small>{{ $item->phone }}</small>@if($item->customer_id)<small>{{ __('Customer saved') }}</small>@endif</td>
                    <td data-label="{{ __('Request') }}"><strong>{{ __($types[$item->kind]??ucfirst($item->kind)) }}</strong><small>{{ $item->vehicle ?: __('Not supplied') }}</small></td>
                    <td data-label="{{ __('Visit date') }}">{{ $item->confirmed_date ?: ($item->preferred_date ?: '—') }}<small>{{ $item->confirmed_time ?: $item->preferred_time }}</small>@if($item->confirmed_date)<small>{{ __('Confirmed') }}</small>@endif</td>
                    <td data-label="{{ __('Status / Actions') }}"><span class="wr25-tag" data-status="{{ $item->status }}">{{ __($states[$item->status]??ucfirst($item->status)) }}</span><div class="wr25-row-actions"><a class="wr25-btn" href="{{ route('ccs.website.show',['id'=>$item->id]+$r47Context) }}">{{ __('Review') }}</a><a class="wr25-btn" href="{{ request()->fullUrlWithQuery(['details'=>$item->id]) }}#wr25-details" @if((string)($ccsPanelItem?->id)===(string)$item->id) aria-current="true" @endif>{{ __('Details') }}</a></div></td>
                </tr>
            @endforeach
            </tbody></table></div>
            @if($items->hasPages())<div class="wr25-cardhead">{{ $items->links() }}</div>@endif
        </section>
        @if($ccsPanelItem)
        <aside class="wr25-card" id="wr25-details" aria-labelledby="wr25-details-title">
            <div class="wr25-cardhead"><h2 id="wr25-details-title">{{ __('Request details') }}</h2><span class="wr25-tag" data-status="{{ $ccsPanelItem->status }}">{{ __($states[$ccsPanelItem->status]??ucfirst($ccsPanelItem->status)) }}</span></div>
            <div class="wr25-detail">
                <div><small>{{ __('Customer name') }}</small><div class="wr25-detail-name">{{ $ccsPanelItem->name }}</div><small>{{ $ccsPanelItem->public_reference }}</small></div>
                <dl class="wr25-dl"><div><dt>{{ __('Phone') }}</dt><dd>{{ $ccsPanelItem->phone ?: '—' }}</dd></div><div><dt>{{ __('WhatsApp') }}</dt><dd>{{ $ccsPanelItem->whatsapp ?: '—' }}</dd></div><div><dt>{{ __('Request type') }}</dt><dd>{{ __($types[$ccsPanelItem->kind]??ucfirst($ccsPanelItem->kind)) }}</dd></div><div><dt>{{ __('Customer record') }}</dt><dd>{{ $ccsPanelItem->customer_id?__('Saved'):__('Not yet saved') }}</dd></div><div class="wr25-wide"><dt>{{ __('Vehicle') }}</dt><dd>{{ $ccsPanelItem->vehicle ?: '—' }} @if($ccsPanelItem->registration_number) · {{ $ccsPanelItem->registration_number }} @endif</dd></div><div><dt>{{ __('Preferred visit') }}</dt><dd>{{ $ccsPanelItem->preferred_date ?: '—' }} {{ $ccsPanelItem->preferred_time }}</dd></div><div><dt>{{ __('Confirmed visit') }}</dt><dd>{{ $ccsPanelItem->confirmed_date ?: '—' }} {{ $ccsPanelItem->confirmed_time }}</dd></div></dl>
                @if($ccsPanelItem->message)<div class="wr25-note"><h3>{{ __('Question / symptoms') }}</h3><p>{{ $ccsPanelItem->message }}</p></div>@endif
                <a class="wr25-btn primary" href="{{ route('ccs.website.show',['id'=>$ccsPanelItem->id]+$r47Context) }}">{{ __('Open full review') }}</a>
                @if($reviewHistory->isNotEmpty())<div class="wr25-history"><h3>{{ __('Recent review activity') }}</h3>@include('ccs.partials.website-review-history',['compact'=>true])</div>@endif
                <a class="wr25-btn" href="{{ route('ccs.website.show',['id'=>$ccsPanelItem->id,'manage'=>'history']+$r47Context) }}">{{ __('Review history') }}</a>
            </div>
        </aside>
        @endif
    </div>
    @endif
</div>
</div>
