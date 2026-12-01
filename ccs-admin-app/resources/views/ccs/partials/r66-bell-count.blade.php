@php
    $r66Unread = null;
    try {
        $r66Staff = auth('web')->user();
        if ($r66Staff && app(\App\Services\CcsAdministration::class)->can($r66Staff, 'ccs.notifications.index')) {
            $r66Items = app(\App\Services\CcsStaffNotifications::class)->items($r66Staff);
            $r66Unread = count(array_filter($r66Items, static fn($item) => empty($item['read'])));
        }
    } catch (\Throwable $r66Error) { /* Keep the last confirmed count on transient errors. */ }
@endphp
<span id="ccsR64BellCount" data-r66-bell-count data-r66-value="{{ $r66Unread ?? '' }}" @if(!$r66Unread) hidden @endif>{{ $r66Unread === null ? '' : ($r66Unread > 99 ? '99+' : $r66Unread) }}</span>
