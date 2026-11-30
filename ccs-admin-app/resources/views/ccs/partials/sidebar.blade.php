@if($touchTop??false)<header class="ccs-touch-topbar" aria-label="{{ __('Main Navigation') }}">@else<aside class="ccs-sidebar" aria-label="{{ __('Main Navigation') }}">@endif
<svg width="0" height="0" style="position:absolute;pointer-events:none" aria-hidden="true"><defs>
<symbol id="v2-ico-dash" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></symbol>
<symbol id="v2-ico-jobs" viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2M9 9h6M9 13h6M9 17h4"/></symbol>
<symbol id="v2-ico-pos" viewBox="0 0 24 24"><path d="M5 2h14v20l-3-2-4 2-4-2-3 2zM8 7h8M8 11h8M8 15h5"/></symbol>
<symbol id="v2-ico-money" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="12" cy="12" r="3"/></symbol>
<symbol id="v2-ico-users" viewBox="0 0 24 24"><circle cx="10" cy="7" r="4"/><path d="M3 21v-2a7 7 0 0 1 14 0v2M17 4a4 4 0 0 1 0 7M21 21v-2a7 7 0 0 0-3-5"/></symbol>
<symbol id="v2-ico-car" viewBox="0 0 24 24"><path d="M5 17h14M5 17v3H3v-6l3-8h12l3 8v6h-2v-3M3 13h18M7 15h1M16 15h1"/></symbol>
<symbol id="v2-ico-box" viewBox="0 0 24 24"><path d="m12 2 9 5v10l-9 5-9-5V7l9-5Zm0 10v10M3 7l9 5 9-5"/></symbol>
<symbol id="v2-ico-shield" viewBox="0 0 24 24"><path d="m12 2 9 4v6c0 5-9 10-9 10S3 17 3 12V6l9-4Z"/><path d="m8 12 3 3 5-6"/></symbol>
<symbol id="v2-ico-gear" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M5 19l2-2M17 7l2-2"/></symbol>
</defs></svg>
<div class="ccs-sidebar-brand">
  <a href="{{ route('ccs.dashboard') }}" class="ccs-brand-link">
    <span class="ccs-brand-shell">
      <span class="ccs-brand-logo"><img src="{{ asset('ccs-ui/ccs-logo-premium.png') }}" alt="CCS Solutions"></span>
      <span class="ccs-brand-copy"><strong>CCS Solutions</strong><small>{{ __('Workshop management') }}</small></span>
    </span>
  </a>
  <button type="button" id="sidebarToggle" class="ccs-sidebar-toggle" onclick="this.closest('aside,header').dataset.open = this.closest('aside,header').dataset.open === 'true' ? 'false' : 'true'">☰</button>
</div>
<div id="sidebarContent" class="ccs-sidebar-content">
@php
$navSections = [
 ['Dashboard', [
   ['ccs.dashboard', 'Overview', 'dash', ['ccs.dashboard']],
 ]],
 ['Operations', [
   ['ccs.jobs', 'Job Cards', 'jobs', ['ccs.jobs*']],
   ['ccs.website.index', 'Website Requests', 'users', ['ccs.website.index*']],
   ['ccs.website.content', 'Website Content', 'dash', ['ccs.website.content*']],
 ]],
 ['Sales', [
   ['ccs.pos', 'POS', 'pos', ['ccs.pos*', 'ccs.invoices.*']],
   ['ccs.credit.ledger', 'Credit & Sales', 'money', ['ccs.credit.ledger']],
   ['ccs.payments.index', 'Payment Finalization', 'money', ['ccs.payments.*']],
   ['ccs.purchases', 'Customer Sales', 'pos', ['ccs.purchases']],
 ]],
 ['Customers', [
   ['ccs.customers', 'Customers', 'users', ['ccs.customers*']],
   ['ccs.vehicles.index', 'Vehicles', 'car', ['ccs.vehicles.*']],
 ]],
 ['Workshop', [
   ['ccs.stock', 'Stocks', 'box', ['ccs.stock*']],
   ['ccs.warranties', 'Warranties', 'shield', ['ccs.warranties*']],
   ['ccs.claims.index', 'Warranty Claims', 'shield', ['ccs.claims.*']],
 ]],
 ['System', [
   ['ccs.settings.users', 'Staff', 'users', ['ccs.settings.users*']],
   ['ccs.notifications.index', 'Notifications', 'gear', ['ccs.notifications.*']],
   ['ccs.settings', 'Settings', 'gear', ['ccs.settings', 'ccs.settings.backups*', 'ccs.settings.audit', 'ccs.customer-access.*']],
 ]],
];
@endphp
<nav class="v69-sidebar-nav" aria-label="{{ __('Main Navigation') }}">
@foreach($navSections as [$section, $items])
  @php
    $visible = collect($items)->filter(fn($it) => \Illuminate\Support\Facades\Route::has($it[0]) && app(\App\Services\CcsAdministration::class)->can(auth()->user(), $it[0]));
  @endphp
  @if($visible->isNotEmpty())
  <section class="v69-nav-section">
    <h2>{{ __($section) }}</h2>
    @foreach($visible as [$target, $label, $ico, $patterns])
      @php($navActive = request()->routeIs(...$patterns))
      <div class="v69-nav-item">
        <a href="{{ route($target) }}" @class(['v69-nav-link', 'active' => $navActive]) @if($navActive) aria-current="page" @endif>
          <svg class="ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-{{ $ico }}"/></svg>
          <span>{{ __($label) }}</span>
          @if($target === 'ccs.website.index')
            <small id="websiteRequestPending" class="website-request-pending">{{ app(\App\Services\CcsWebsiteNotifications::class)->pendingCount(auth()->user()) ?: '' }}</small>
          @elseif($target === 'ccs.notifications.index')
            <small id="staffNotificationCount"></small>
          @endif
        </a>
      </div>
    @endforeach
  </section>
  @endif
@endforeach
</nav>
<div class="ccs-sidebar-profile">
  <span class="ccs-profile-avatar">{{ mb_strtoupper(mb_substr(auth('web')->user()?->name ?? 'S', 0, 1)) }}</span>
  <div>
    <strong>{{ auth('web')->user()?->name ?? __('Staff') }}</strong>
    <small>{{ __(ucfirst(app(\App\Services\CcsAdministration::class)->role(auth('web')->user()))) }}</small>
  </div>
  <form method="POST" action="{{ route('ccs.logout') }}">@csrf<button type="submit" title="{{ __('Log out') }}">⎋</button></form>
</div>
</div>
@if($touchTop??false)
  <div style="margin-top:10px">@include('ccs.partials.workspace-toolbar')</div>
</header>@else</aside>@endif