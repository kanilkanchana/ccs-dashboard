@php
    $screen = request()->query('screen','overview');
    $groups = [
      ['DASHBOARD', [['ccs.dashboard','Overview','dash',['ccs.dashboard'],['screen'=>'overview']], ['ccs.dashboard','Charts','chart',['ccs.dashboard'],['screen'=>'charts']], ['ccs.website.content','Website Content','globe',['ccs.website.content*','ccs.website.facebook.*'],[]], ['ccs.website.index','Website Requests','portal',['ccs.website.index','ccs.website.show'],[]]]],
      ['OPERATIONS', [['ccs.jobs','Job Cards','jobs',['ccs.jobs*'],[]]]],
      ['SALES', [['ccs.pos','POS','pos',['ccs.pos'],[]], ['ccs.payments.index','Credit & Sales','money',['ccs.credit.ledger','ccs.purchases','ccs.invoice-items.*','ccs.payments.*','ccs.invoices.*'],[]]]],
      ['CUSTOMERS', [['ccs.customers','Customers','users',['ccs.customers*'],[]], ['ccs.vehicles.index','Vehicles','car',['ccs.vehicles.*'],[]]]],
      ['WORKSHOP', [['ccs.stock','Stocks','box',['ccs.stock*'],[]], ['ccs.warranties','Warranty','shield',['ccs.warranties*'],[]], ['ccs.settings.users','Staff','users',['ccs.settings.users'],[]], ['ccs.settings.audit','Audit Log','chart',['ccs.settings.audit'],[]]]],
    ];
@endphp
<svg width="0" height="0" style="position:absolute;pointer-events:none" aria-hidden="true"><defs>
<symbol id="v2-ico-dash" viewBox="0 0 24 24"><path d="M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z"/></symbol>
<symbol id="v2-ico-jobs" viewBox="0 0 24 24"><path d="M8 4H5a2 2 0 0 0-2 2v14h18V6a2 2 0 0 0-2-2h-3 M8 2h8v5H8z M7 11h10 M7 15h10"/></symbol>
<symbol id="v2-ico-pos" viewBox="0 0 24 24"><path d="M5 2h14v20l-3-2-4 2-4-2-3 2z M8 7h8 M8 11h8 M8 15h5"/></symbol>
<symbol id="v2-ico-money" viewBox="0 0 24 24"><path d="M3 5h18v14H3z M3 9h18 M7 15h4"/></symbol>
<symbol id="v2-ico-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2 M9.5 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8 M17 4a4 4 0 0 1 0 7 M21 21v-2a4 4 0 0 0-3-4"/></symbol>
<symbol id="v2-ico-car" viewBox="0 0 24 24"><path d="M5 17h14 M5 17v3H3v-6l3-8h12l3 8v6h-2v-3 M3 13h18 M7 15h1 M16 15h1"/></symbol>
<symbol id="v2-ico-box" viewBox="0 0 24 24"><path d="M3 7l9-5 9 5v10l-9 5-9-5z M3 7l9 5 9-5 M12 12v10 M7 5l10 5"/></symbol>
<symbol id="v2-ico-shield" viewBox="0 0 24 24"><path d="M12 2l9 4v6c0 5-9 10-9 10S3 17 3 12V6zM8 12l3 3 5-6"/></symbol>
<symbol id="v2-ico-gear" viewBox="0 0 24 24"><path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8 M12 2v3 M12 19v3 M2 12h3 M19 12h3 M5 5l2 2 M17 17l2 2 M5 19l2-2 M17 7l2-2"/></symbol>
<symbol id="v2-ico-chart" viewBox="0 0 24 24"><path d="M3 3v18h18 M7 16v-5 M12 16V7 M17 16V4"/></symbol>
<symbol id="v2-ico-portal" viewBox="0 0 24 24"><path d="M3 4h18v13H3z M8 21h8 M12 17v4"/></symbol>
<symbol id="v2-ico-globe" viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20M2 12h20M12 2c5 5 5 15 0 20M12 2c-5 5-5 15 0 20"/></symbol>
<symbol id="v2-ico-menu" viewBox="0 0 24 24"><path d="M3 6h18 M3 12h18 M3 18h18"/></symbol>
<symbol id="v2-ico-search" viewBox="0 0 24 24"><path d="M10 3a7 7 0 1 0 0 14 7 7 0 0 0 0-14 M15 15l6 6"/></symbol>
<symbol id="v2-ico-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M10 21h4"/></symbol>
<symbol id="v2-ico-moon" viewBox="0 0 24 24"><path d="M20 15A9 9 0 0 1 9 4a9 9 0 1 0 11 11"/></symbol>
<symbol id="v2-ico-sun" viewBox="0 0 24 24"><path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10M12 2v2m0 16v2M2 12h2m16 0h2M5 5l2 2m10 10 2 2M5 19l2-2m10-10 2-2"/></symbol>
<symbol id="v2-ico-keyboard" viewBox="0 0 24 24"><path d="M3 5h18v14H3z M6 9h1m3 0h1m3 0h1m3 0h1M6 13h1m3 0h1m3 0h1m3 0h1M7 16h10"/></symbol>
<symbol id="v2-ico-touch" viewBox="0 0 24 24"><path d="M8 2h8a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zM10 18h4"/></symbol>
<symbol id="v2-ico-desktop" viewBox="0 0 24 24"><path d="M3 3h18v14H3zM12 17v4M8 21h8"/></symbol>
<symbol id="v2-ico-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4 M16 17l5-5-5-5 M21 12H9"/></symbol>
<symbol id="v2-ico-x" viewBox="0 0 24 24"><path d="M6 6l12 12 M18 6L6 18"/></symbol>
<symbol id="v2-ico-down" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
</defs></svg>
<aside class="sidebar no-print" id="ccsV2Sidebar" aria-label="{{ __('Main Navigation') }}">
    <a class="brand" href="{{ route('ccs.dashboard') }}">
        <div class="mark"><img src="{{ asset('ccs-ui/ccs-logo-premium.png') }}" width="36" height="36" alt="CCS Solutions"></div>
        <div><b>CCS<span> Solutions</span></b><small>{{ __('Workshop management') }}</small></div>
    </a>
    <button type="button" id="ccsV2MenuClose" class="v2-menu-close" aria-label="{{ __('Close menu') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-x"/></svg></button>
    <nav class="nav">
      @foreach($groups as [$group,$items])
        @php
            $visible = collect($items)->filter(fn($it) => $can($it[0]) && !($it[0]==='ccs.dashboard' && $admin->role($staff)==='cashier'));
        @endphp
        @if($visible->isNotEmpty())
          <details class="navgroup" open>
            <summary class="nav-label"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-{{ $visible->first()[2] }}"/></svg><span>{{ strtoupper(__(ucfirst(strtolower($group)))) }}</span><i aria-hidden="true"><span class="v2-group-open">&#8963;</span><span class="v2-group-closed">&#8250;</span></i></summary>
            @foreach($visible as [$target,$label,$ico,$patterns,$params])
              @php($active = request()->routeIs(...$patterns) && ($target!=='ccs.dashboard' || ($params['screen']==='charts' ? in_array($screen,['charts','alerts'],true) : !in_array($screen,['charts','alerts'],true))) && !($target==='ccs.settings' && request()->routeIs('ccs.settings.users')))
              <a href="{{ route($target,$params) }}" @class(['active'=>$active]) @if($active) aria-current="page" @endif>
                <svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-{{ $ico }}"/></svg>{{ app()->getLocale() === 'en' ? $label : __($label) }}
                @if($target==='ccs.website.index')<small class="website-request-pending">{{ app(\App\Services\CcsWebsiteNotifications::class)->pendingCount($staff) ?: '' }}</small>@endif
              </a>
            @endforeach
          </details>
        @endif
      @endforeach
    </nav>
</aside>
