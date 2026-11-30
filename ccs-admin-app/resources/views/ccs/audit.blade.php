@extends('ccs.layout')
@section('title',__('Audit Log'))
@section('body-class','ccs-directory-page')
@section('content')
{{-- R47 settings navigation context --}}
@include('ccs.partials.directory-styles')
<div class="directory-head"><h1>{{ __('Audit Log') }}</h1><a href="{{ route('ccs.settings') }}">{{ __('System Settings') }}</a></div><section class="directory-panel"><form class="directory-filter">@if(request()->query('ccs_settings') === '1')<input type="hidden" name="ccs_settings" value="1">@endif<input name="q" value="{{ $q }}" maxlength="100" placeholder="Action / staff / record type"><button>{{ __('Search') }}</button></form><div class="directory-scroll"><table class="directory-table"><thead><tr><th>{{ __('Date') }}</th><th>{{ __('Staff') }}</th><th>{{ __('Action') }}</th><th>{{ __('Record') }}</th></tr></thead><tbody>
@forelse($logs as $log)
<tr><td>{{ $log->created_at }}</td><td>{{ $log->staff_name??'System' }}</td><td>{{ $log->action }}</td><td>{{ $log->entity_type }} #{{ $log->entity_id }}</td></tr>
@empty
<tr><td colspan="4">{{ __('No records found.') }}</td></tr>
@endforelse
</tbody></table></div><div class="r45-pager" aria-label="{{ __('Audit Log pagination') }}"><span class="muted">{{ __('Showing') }} {{ $logs->firstItem() ?? 0 }}–{{ $logs->lastItem() ?? 0 }} / {{ $logs->total() }}</span><nav class="r45-page-buttons" aria-label="{{ __('Pages') }}">
@if($logs->onFirstPage())<span aria-disabled="true">‹ {{ __('Previous') }}</span>@else<a href="{{ $logs->previousPageUrl() }}" rel="prev">‹ {{ __('Previous') }}</a>@endif
@php
$r45Page = $logs->currentPage(); $r45Last = $logs->lastPage();
$r45Pages = array_unique(array_merge([1],range(max(1,min($r45Last,$r45Page-2)),max(1,min($r45Last,$r45Page+2))),[$r45Last]));sort($r45Pages);$r45Prev=0;
@endphp
@foreach($r45Pages as $r45Number)
@if($r45Prev && $r45Number>$r45Prev+1)<span aria-hidden="true">…</span>@endif
@if($r45Number===$r45Page)<span aria-current="page">{{ $r45Number }}</span>@else<a href="{{ $logs->url($r45Number) }}">{{ $r45Number }}</a>@endif
@php
$r45Prev=$r45Number;
@endphp
@endforeach
@if($logs->hasMorePages())<a href="{{ $logs->nextPageUrl() }}" rel="next">{{ __('Next') }} ›</a>@else<span aria-disabled="true">{{ __('Next') }} ›</span>@endif
</nav></div>
</section>
@endsection
