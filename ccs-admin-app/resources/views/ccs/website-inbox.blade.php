@extends('ccs.layout')
@section('title', __('Website Requests'))
@section('body-class','ccs-directory-page ccs-website-requests')
@section('content')
{{-- R47 settings navigation context --}}
@php
    $r47Context = request()->query('ccs_settings') === '1' ? ['ccs_settings'=>'1'] : [];
    $states = ['new'=>'New','reviewing'=>'Reviewing','confirmed'=>'Confirmed visits','in_progress'=>'Follow-up','resolved'=>'Resolved','converted'=>'Linked to job','cancelled'=>'Cancelled'];
    $types = ['inspection'=>'Inspection','quote'=>'Quote','contact'=>'Contact','warranty'=>'Warranty','complaint'=>'Complaint'];
    $ccsPanelItem = $items->getCollection()->first(fn($item) => (string)$item->id === (string)request('details')) ?? $items->first();
    $hasFilters = request()->filled('q') || request()->filled('kind') || request()->filled('date') || request()->filled('status');
@endphp
<style id="ccs-r25-inbox-style">
#ccsPageContent .wr25{--wr-line:var(--line,#303237);--wr-panel:var(--panel,#191a1f);--wr-bg:var(--bg,#101114);--wr-text:var(--ink,#edf0f5);--wr-muted:var(--muted,#a4aab6);--wr-accent:var(--accent,#f97316);min-width:0;display:grid;gap:18px;padding:clamp(8px,1.5vw,18px);color:var(--wr-text);container-type:inline-size}
#ccsPageContent .wr25 *{box-sizing:border-box;min-width:0}
#ccsPageContent .wr25 :is(h1,h2,h3,p,dl,dd){margin:0}
#ccsPageContent .wr25-head{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
#ccsPageContent .wr25 h1{font-size:clamp(24px,2.4vw,31px);font-weight:750;letter-spacing:-.025em;line-height:1.2}
#ccsPageContent .wr25 h2{font-size:17px;font-weight:700;line-height:1.4}
#ccsPageContent .wr25 h3{font-size:13px;font-weight:700}
#ccsPageContent .wr25-sub{font-size:13px;color:var(--wr-muted);line-height:1.5;margin-top:6px!important}
#ccsPageContent .wr25-actions{display:flex;align-items:center;flex-wrap:wrap;gap:8px}
#ccsPageContent .wr25 :is(.wr25-btn,button.wr25-btn){display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:40px;border:1px solid var(--wr-line);border-radius:9px;background:var(--wr-panel);color:var(--wr-text);padding:9px 13px;font-size:13px;font-weight:650;line-height:1.3;text-align:center;text-decoration:none;white-space:normal;cursor:pointer}
#ccsPageContent .wr25 .wr25-btn.primary{background:var(--wr-accent);border-color:var(--wr-accent);color:#fff}
#ccsPageContent .wr25 .wr25-btn:hover{border-color:var(--wr-accent)}
#ccsPageContent .wr25 .wr25-icon{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;flex:none}
#ccsPageContent .wr25-tabs{display:flex;gap:4px;flex-wrap:wrap;border-bottom:1px solid var(--wr-line)}
#ccsPageContent .wr25-tabs a{display:flex;align-items:center;gap:8px;padding:11px 15px;border-bottom:2px solid transparent;color:var(--wr-muted);font-size:13px;font-weight:650;margin-bottom:-1px}
#ccsPageContent .wr25-tabs a[aria-current=page]{color:var(--wr-text);border-color:var(--wr-accent)}
#ccsPageContent .wr25-tabs strong{background:var(--wr-panel);border:1px solid var(--wr-line);padding:2px 8px;border-radius:6px;font-size:12px;font-variant-numeric:tabular-nums}
#ccsPageContent .wr25-stats{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:10px}
#ccsPageContent .wr25-stat{display:grid;gap:9px;background:var(--wr-panel);border:1px solid var(--wr-line);border-radius:12px;padding:13px 15px;min-height:88px;align-content:start}
#ccsPageContent .wr25-stat[aria-current=true],#ccsPageContent .wr25-stat:hover{border-color:var(--wr-accent)}
#ccsPageContent .wr25-stat span{font-size:12px;color:var(--wr-muted);line-height:1.3;font-weight:650}
#ccsPageContent .wr25-stat strong{font-size:24px;font-weight:750;line-height:1.1;font-variant-numeric:tabular-nums}
#ccsPageContent .wr25-card{border:1px solid var(--wr-line);border-radius:13px;background:var(--wr-panel);min-width:0;margin:0!important;overflow:hidden}
#ccsPageContent .wr25-filter{display:grid;grid-template-columns:minmax(170px,2fr) minmax(110px,1fr) minmax(120px,1fr) auto;align-items:end;gap:12px;padding:16px}
#ccsPageContent .wr25-filter.reviewed{grid-template-columns:minmax(170px,2fr) repeat(3,minmax(110px,1fr)) auto}
#ccsPageContent .wr25 label{display:grid;gap:7px;margin:0;font-size:12px;font-weight:650;color:var(--wr-muted)}
#ccsPageContent .wr25 :is(input,select){width:100%;min-height:40px;border:1px solid var(--wr-line);background:var(--wr-bg);color:var(--wr-text);border-radius:8px;padding:9px 11px;font-size:13px;box-shadow:none}
#ccsPageContent .wr25-split{display:grid;grid-template-columns:minmax(0,1.8fr) minmax(265px,1fr);gap:16px;align-items:start}
#ccsPageContent .wr25-cardhead{padding:16px 18px;border-bottom:1px solid var(--wr-line);display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap}
#ccsPageContent .wr25-table-scroll{overflow-x:auto;width:100%;overscroll-behavior-x:contain}
#ccsPageContent .wr25 table{width:100%;min-width:640px;border-collapse:collapse;table-layout:fixed}
#ccsPageContent .wr25 :is(td,th){text-align:left;padding:12px;vertical-align:top;white-space:normal;overflow-wrap:anywhere;border-bottom:1px solid var(--wr-line);font-size:13px;line-height:1.45}
#ccsPageContent .wr25 th{color:var(--wr-muted);font-size:11px;font-weight:700;background:var(--wr-bg)}
#ccsPageContent .wr25 tr:last-child td{border-bottom:0}
#ccsPageContent .wr25 tr[data-selected=true]{background:color-mix(in srgb,var(--wr-accent) 7%,var(--wr-panel))}
#ccsPageContent .wr25 td strong{font-size:13px;display:block}
#ccsPageContent .wr25 small{display:block;font-size:11px;color:var(--wr-muted);line-height:1.5;overflow-wrap:anywhere}
#ccsPageContent .wr25 .wr25-ref{font-size:11px;line-height:1.5;font-weight:650;overflow-wrap:anywhere}
#ccsPageContent .wr25 .wr25-tag{display:inline-flex;align-items:center;padding:4px 8px;border-radius:6px;background:var(--wr-bg);border:1px solid var(--wr-line);font-size:11px;font-weight:650;line-height:1.3;color:var(--wr-text);white-space:normal}
#ccsPageContent .wr25 .wr25-tag[data-status=reviewing],#ccsPageContent .wr25 .wr25-tag[data-status=in_progress]{color:var(--wr-accent);border-color:color-mix(in srgb,var(--wr-accent) 40%,var(--wr-line))}
#ccsPageContent .wr25 .wr25-tag[data-status=confirmed],#ccsPageContent .wr25 .wr25-tag[data-status=converted],#ccsPageContent .wr25 .wr25-tag[data-status=resolved]{color:var(--green,#169865)}
#ccsPageContent .wr25 .wr25-tag[data-status=cancelled]{color:#dc6b72}
#ccsPageContent .wr25-row-actions{display:flex;gap:5px;flex-wrap:wrap;margin-top:8px}
#ccsPageContent .wr25-row-actions .wr25-btn{font-size:11px;min-height:31px;padding:6px 9px}
#ccsPageContent .wr25-row-actions a[aria-current=true]{border-color:var(--wr-accent);color:var(--wr-accent)}
#ccsPageContent .wr25-detail{display:grid;gap:16px;padding:18px}
#ccsPageContent .wr25-detail-name{font-size:17px;font-weight:750;line-height:1.4;overflow-wrap:anywhere}
#ccsPageContent .wr25-dl{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 14px}
#ccsPageContent .wr25-dl>div{padding:10px 0;border-bottom:1px solid var(--wr-line)}
#ccsPageContent .wr25-dl dt{font-size:11px;font-weight:650;color:var(--wr-muted);margin-bottom:5px}
#ccsPageContent .wr25-dl dd{font-size:13px;line-height:1.4;overflow-wrap:anywhere;font-weight:550}
#ccsPageContent .wr25-wide{grid-column:1/-1}
#ccsPageContent .wr25-note{background:var(--wr-bg);border:1px solid var(--wr-line);border-radius:9px;padding:12px;display:grid;gap:6px}
#ccsPageContent .wr25-note p{font-size:13px;white-space:pre-wrap;overflow-wrap:anywhere}
#ccsPageContent .wr25-history{border-top:1px solid var(--wr-line);padding-top:12px}
#ccsPageContent .wr25-history li{font-size:12px;border-bottom:1px solid var(--wr-line)}
#ccsPageContent .wr25-history li:last-child{border:0}
#ccsPageContent .wr25-empty{display:grid;justify-items:center;text-align:center;gap:10px;padding:38px 18px;max-width:450px;margin:auto}
#ccsPageContent .wr25-empty .wr25-icon{width:32px;height:32px;color:var(--wr-muted)}
#ccsPageContent .wr25-empty p{font-size:13px;color:var(--wr-muted)}
@media(max-width:1500px){#ccsPageContent .wr25-stats{grid-template-columns:repeat(4,minmax(0,1fr))}}
@media(max-width:1280px){#ccsPageContent .wr25-split{grid-template-columns:minmax(0,1fr)}#ccsPageContent .wr25-filter.reviewed{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:800px){#ccsPageContent .wr25-filter,#ccsPageContent .wr25-filter.reviewed{grid-template-columns:repeat(2,minmax(0,1fr))}#ccsPageContent .wr25-stats{grid-template-columns:repeat(3,minmax(0,1fr))}#ccsPageContent .wr25-stat{padding:12px;min-height:78px}}
@media(max-width:530px){#ccsPageContent .wr25{gap:13px;padding:5px}#ccsPageContent .wr25-stats{grid-template-columns:repeat(2,minmax(0,1fr))}#ccsPageContent .wr25-filter,#ccsPageContent .wr25-filter.reviewed{grid-template-columns:1fr}#ccsPageContent .wr25-detail{padding:14px}#ccsPageContent .wr25-tabs a{padding:10px 9px}#ccsPageContent .wr25 table{min-width:600px}}
#ccsPageContent #wr25-details{scroll-margin-top:95px}
@container (max-width:1080px){#ccsPageContent .wr25-split{grid-template-columns:minmax(0,1fr)}#ccsPageContent .wr25-stats{grid-template-columns:repeat(4,minmax(0,1fr))}}
@container (max-width:740px){#ccsPageContent .wr25-filter,#ccsPageContent .wr25-filter.reviewed{grid-template-columns:repeat(2,minmax(0,1fr))}#ccsPageContent .wr25-stats{grid-template-columns:repeat(3,minmax(0,1fr))}}
@container (max-width:580px){
 #ccsPageContent .wr25 table{display:block;width:100%;min-width:0!important;table-layout:auto}
 #ccsPageContent .wr25 :is(thead,colgroup){display:none}
 #ccsPageContent .wr25 tbody{display:grid;gap:0}
 #ccsPageContent .wr25 tbody tr{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0;padding:9px 12px;border-bottom:1px solid var(--wr-line)}
 #ccsPageContent .wr25 td{display:block;padding:8px;max-width:100%;border:0}
 #ccsPageContent .wr25 td::before{content:attr(data-label);display:block;font-size:11px;color:var(--wr-muted);font-weight:650;margin-bottom:4px}
 #ccsPageContent .wr25 tbody tr td:first-child,#ccsPageContent .wr25 tbody tr td:last-child{grid-column:1/-1}
 #ccsPageContent .wr25-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@container (max-width:400px){#ccsPageContent .wr25-filter,#ccsPageContent .wr25-filter.reviewed{grid-template-columns:1fr}}
</style>
<style id="ccs-r53-named-buttons">
#ccsPageContent .wr25 .wr53-tabs{display:flex!important;flex-wrap:wrap;align-items:stretch;gap:12px;border:0;margin:0;padding:3px 0;min-width:0}
#ccsPageContent .wr25 .wr53-tabs>a.wr53-request-btn{box-sizing:border-box;display:inline-flex!important;align-items:center;justify-content:center;gap:10px;min-height:46px;padding:10px 18px;max-width:100%;min-width:0;margin:0;border:1px solid var(--wr-line)!important;border-radius:999px!important;background:var(--wr-panel)!important;color:var(--wr-text)!important;font-size:var(--r45-button,14px);font-weight:700;line-height:1.4;text-decoration:none!important;box-shadow:0 1px 3px rgba(0,0,0,.12)!important;white-space:normal;cursor:pointer}
#ccsPageContent .wr25 .wr53-tabs>a.wr53-request-btn:hover{border-color:var(--wr-accent)!important}
#ccsPageContent .wr25 .wr53-tabs>a.wr53-request-btn[aria-current=page]{border-color:var(--wr-accent)!important;background:#fb923c!important;color:#17100b!important;box-shadow:none!important}
#ccsPageContent .wr25 .wr53-tabs>a.wr53-request-btn:focus-visible,#ccsPageContent .wr25 a.wr53-connection-btn:focus-visible{outline:2px solid var(--wr-accent);outline-offset:3px}
#ccsPageContent .wr25 .wr53-tabs>a.wr53-request-btn>svg{display:block!important;width:19px!important;height:19px!important;flex:0 0 19px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
#ccsPageContent .wr25 .wr53-tabs>a.wr53-request-btn>span{display:inline!important;min-width:0;overflow-wrap:anywhere}
#ccsPageContent .wr25 .wr53-tabs>a.wr53-request-btn>strong{display:inline-flex!important;align-items:center;justify-content:center;flex:none;min-width:26px;min-height:26px;padding:3px 8px;border-radius:999px;border:1px solid var(--wr-line);background:var(--wr-bg);color:var(--wr-text);font-size:12px;font-weight:750;font-variant-numeric:tabular-nums;line-height:1.2}
#ccsPageContent .wr25 .wr53-tabs>a.wr53-request-btn[aria-current=page]>strong{border-color:transparent;background:#24170e;color:#fff}
#ccsPageContent .wr25 .wr25-actions>a.wr53-connection-btn{display:inline-flex!important;align-items:center;justify-content:center;gap:8px;min-height:40px;max-width:100%;padding:9px 14px;border-radius:999px!important;white-space:normal}
#ccsPageContent .wr25 .wr25-actions>a.wr53-connection-btn>span{display:inline!important;overflow-wrap:anywhere}
@container (max-width:480px){#ccsPageContent .wr25 .wr53-tabs>a.wr53-request-btn{flex:1 1 100%;justify-content:flex-start}#ccsPageContent .wr25 .wr53-tabs>a.wr53-request-btn>strong{margin-inline-start:auto}}
</style>

<div class="wr25">
    <header class="wr25-head">
        <div><h1>{{ __('Website Requests') }}</h1><p class="wr25-sub">{{ __('Manage bookings, enquiries and customer follow-ups in one place.') }}</p></div>
        <div class="wr25-actions"><a class="wr25-btn" href="{{ route('ccs.jobs') }}"><svg class="wr25-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5" width="14" height="16" rx="2"/><path d="M9 5V3h6v2M9 10h6m-6 4h6m-6 4h4"/></svg>{{ __('Job Cards') }}</a>
        @if(app(\App\Services\CcsAdministration::class)->owner(auth('web')->user()))<a class="wr25-btn wr53-connection-btn" href="{{ route('ccs.settings.website.index') }}" title="{{ __('Website connection settings') }}" aria-label="{{ __('Website connection settings') }}"><svg class="wr25-icon" viewBox="0 0 24 24" aria-hidden="true"><polygon points="8.79,4.24 10.25,3.78 10.25,2.05 13.75,2.05 13.75,3.78 15.21,4.24 16.57,4.96 17.79,3.73 20.27,6.21 19.04,7.43 19.76,8.79 20.22,10.25 21.95,10.25 21.95,13.75 20.22,13.75 19.76,15.21 19.04,16.57 20.27,17.79 17.79,20.27 16.57,19.04 15.21,19.76 13.75,20.22 13.75,21.95 10.25,21.95 10.25,20.22 8.79,19.76 7.43,19.04 6.21,20.27 3.73,17.79 4.96,16.57 4.24,15.21 3.78,13.75 2.05,13.75 2.05,10.25 3.78,10.25 4.24,8.79 4.96,7.43 3.73,6.21 6.21,3.73 7.43,4.96"/><circle cx="12" cy="12" r="3.6"/></svg><span>{{ __('Connection Settings') }}</span></a>@endif</div>
    </header>
    <nav class="wr53-tabs" aria-label="{{ __('Request lists') }}">
        @foreach(['pending' => [__('Pending requests'),$pendingCount], 'reviewed'=>[__('Reviewed / Processed'),$reviewedCount]] as $list=>[$label,$total])
            <a class="wr53-request-btn" href="{{ route('ccs.website.index',['scope'=>$list]+$r47Context) }}" @if($scope===$list) aria-current="page" @endif>@if($list==='pending')<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16l2 10v5a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-5L4 4Z"/><path d="M2 14h6l2 3h4l2-3h6"/></svg>@else<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="m8 13 3 3 5-6M9 4V2h6v2"/></svg>@endif<span>{{ $label }}</span><strong>{{ $total }}</strong></a>
        @endforeach
    </nav>
    <div class="wr25-stats">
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
<style id="ccs-r26-requests-readability">
/* Supports the original inbox and the R24/R25 review and inbox layouts. */
body.ccs-v2-live.ccs-website-requests #ccsPageContent { font-size: 16px; line-height: 1.55; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 h1,.web-intake-head h1,.web-review-title h1) { font-size: clamp(25px,2.5vw,32px); line-height: 1.25; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 h2,.web-request-panel h2,.r24-card h2,.web-review-grid h2) { font-size: 21px; line-height: 1.4; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 h3,.web-request-panel h3,.r24-card h3,.web-review-grid h3) { font-size: 17px; line-height: 1.4; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-sub,.web-intake-head p,.web-review-title p,.r24-header-meta) { font-size: 16px; line-height: 1.55; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 label,.web-intake-filters label,.web-review-grid label,#booking-vehicle-dialog label) { font-size: 15px; line-height: 1.5; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25,.web-intake-filters,.web-review-grid,#booking-vehicle-dialog) :is(input,select,textarea):not([type=checkbox]):not([type=radio]):not([type=hidden]) { font-size: 16px; min-height: 44px; line-height: 1.45; min-width: 0; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 .wr25-btn,.wr25-row-actions .wr25-btn,.web-review-grid .btn,.web-review-grid button,.r24-actions .btn,.r24-actions button,.web-intake-head .btn,.web-intake-filters button,.web-status-actions .btn) { font-size: 15px; min-height: 42px; line-height: 1.35; white-space: normal; max-width: 100%; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-tabs a,.web-intake-stats a,.wr25-stat span) { font-size: 15px; line-height: 1.4; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-tabs strong { font-size: 14px; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-stat strong { font-size: 28px; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 td,.web-intake-table td) { font-size: 15px; line-height: 1.5; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 th,.web-intake-table th) { font-size: 14px; line-height: 1.4; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 td strong,.wr25 .wr25-ref,.wr25 .wr25-tag,.web-status-actions>span) { font-size: 14px; line-height: 1.45; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25 small,.web-review-grid small,.web-request-panel small,.r24-muted,.r24-source,#review-history small) { font-size: 14px; line-height: 1.55; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-dl dt,.web-request-panel dt,.r24-submission dt,.r24-consents,.r24-status) { font-size: 14px; line-height: 1.5; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-dl dd,.web-request-panel dd,.r24-submission dd,.r24-note p,.wr25-note p,.wr25-empty p,.wr25-history li,.web-review-grid p) { font-size: 16px; line-height: 1.55; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-detail-name,.r24-submission .r24-name dd) { font-size: 20px; line-height: 1.4; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent .r24-review .r24-notify { font-size: 15px!important; line-height: 1.5; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-stat { min-height: 98px; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25 table { min-width: 720px; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-detail,.wr25-dl>div,.web-review-grid>section,.r24-submission>div) { min-width: 0; }
body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-row-actions,.r24-actions,.wr25-actions,.web-status-actions) { flex-wrap: wrap; }
@container (max-width:1180px){
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-split { grid-template-columns: minmax(0,1fr); }
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-stats { grid-template-columns: repeat(4,minmax(0,1fr)); }
}
@container (max-width:820px){
 body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-filter,.wr25-filter.reviewed) { grid-template-columns: repeat(2,minmax(0,1fr)); }
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-stats { grid-template-columns: repeat(3,minmax(0,1fr)); }
}
@container (max-width:580px){
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25 table { min-width: 0!important; }
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25 td::before { font-size: 14px; line-height: 1.4; }
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .wr25-stats { grid-template-columns: repeat(2,minmax(0,1fr)); }
}
@container (max-width:400px){
 body.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.wr25-filter,.wr25-filter.reviewed) { grid-template-columns: minmax(0,1fr); }
}
@media(max-width:650px){
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .web-request-split { grid-template-columns: minmax(0,1fr); }
 body.ccs-v2-live.ccs-website-requests #ccsPageContent .web-intake-filters { grid-template-columns: minmax(0,1fr); }
}
</style>
@endsection
