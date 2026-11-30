@php
    $websiteAdmin=app(\App\Services\CcsAdministration::class);
    $websiteStaff=auth('web')->user();
    $websiteCanContent=$websiteAdmin->can($websiteStaff,'ccs.website.content') && \Illuminate\Support\Facades\Route::has('ccs.website.content') && \Illuminate\Support\Facades\Schema::hasTable('ccs_website_content');
    $websiteCanRequests=$websiteAdmin->can($websiteStaff,'ccs.website.index') && \Illuminate\Support\Facades\Route::has('ccs.website.index') && \Illuminate\Support\Facades\Schema::hasTable('ccs_website_requests');
@endphp
@if($websiteCanContent || $websiteCanRequests)
<div class="section-label"><h2>{{ __('Website activity') }}</h2><span>{{ __('Current website records') }}</span></div>
<div class="overview-lists r16-website-charts">
@if($websiteCanContent)
@php
    $websiteCards=\Illuminate\Support\Facades\DB::table('ccs_website_content')->whereRaw("COALESCE(json_extract(data, '$._ccs_deleted'), 0) = 0")->selectRaw('kind, COUNT(*) AS total, SUM(CASE WHEN active=1 THEN 1 ELSE 0 END) AS active')->groupBy('kind')->get()->keyBy('kind');
@endphp
<section class="card"><div class="cardhead"><div><h2>{{ __('Website Content') }}</h2><p>{{ __('Published and disabled cards') }}</p></div><a class="btn small" href="{{ route('ccs.website.content') }}">{{ __('Manage') }}</a></div><div class="cardbody">
@foreach(\App\Services\CcsWebsiteContent::KINDS as $key=>$label)
@php
    $record=$websiteCards->get($key);
    $total=(int)($record->total??0);
    $active=(int)($record->active??0);
@endphp
<div class="r16-web-chart-line"><a href="{{ route('ccs.website.content',['kind'=>$key]) }}">{{ __($label) }}</a><strong>{{ $active }} / {{ $total }}</strong><div class="r16-web-chart-track" role="img" aria-label="{{ $active }} active, {{ $total-$active }} disabled"><i style="width:{{ $total ? 100*$active/$total : 0 }}%"></i></div></div>
@endforeach
<small class="muted">{{ __('Active / total · all current records') }}</small></div></section>
@endif
@if($websiteCanRequests)
@php
    $websiteRequests=\Illuminate\Support\Facades\DB::table('ccs_website_requests')->selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total','status');
    $websiteRequestTotal=(int)$websiteRequests->sum();
@endphp
<section class="card"><div class="cardhead"><div><h2>{{ __('Website Requests') }}</h2><p>{{ $websiteRequestTotal }} {{ __('total requests') }}</p></div><a class="btn small" href="{{ route('ccs.website.index') }}">{{ __('Review') }}</a></div><div class="cardbody">
@foreach(['new'=>'New','reviewing'=>'Reviewing','confirmed'=>'Confirmed','in_progress'=>'Follow-up','resolved'=>'Resolved','converted'=>'Linked to job','cancelled'=>'Cancelled'] as $key=>$label)
@php
    $count=(int)$websiteRequests->get($key,0);
@endphp
<div class="r16-web-chart-line"><a href="{{ route('ccs.website.index',['status'=>$key]) }}">{{ __($label) }}</a><strong>{{ $count }}</strong><div class="r16-web-chart-track" role="img" aria-label="{{ $count }} of {{ $websiteRequestTotal }} requests"><i style="width:{{ $websiteRequestTotal ? 100*$count/$websiteRequestTotal : 0 }}%"></i></div></div>
@endforeach
</div></section>
@endif
</div>
<style>.r16-website-charts{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:14px;margin-bottom:16px}.r16-web-chart-line{display:grid;grid-template-columns:1fr auto;gap:5px 12px;margin:0 0 13px;font-size:13px;align-items:center}.r16-web-chart-line a:hover{text-decoration:underline}.r16-web-chart-track{grid-column:1/-1;height:7px;border-radius:999px;background:var(--line,#30343b);overflow:hidden}.r16-web-chart-track i{display:block;background:var(--blue,#f97316);height:100%;border-radius:inherit}.r16-website-charts .cardbody small{font-size:12px}</style>
@endif
