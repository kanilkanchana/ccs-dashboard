@php
    $r66Pending = null;
    try { $r66Pending = app(\App\Services\CcsWebsiteNotifications::class)->pendingCount($staff); } catch (\Throwable $r66Error) { /* Do not turn an unknown count into zero. */ }
@endphp
<small class="website-request-pending" data-r66-website-count data-r66-value="{{ $r66Pending ?? '' }}" @if(!$r66Pending) hidden @endif>{{ $r66Pending ?? '' }}</small>
