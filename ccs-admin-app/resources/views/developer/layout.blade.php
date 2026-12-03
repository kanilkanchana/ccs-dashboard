<!doctype html><html lang="{{ str_replace('_','-',app()->getLocale()) }}"><head>
<script id="ccs-system-no-leave-prompt" data-version="2">
window.addEventListener('beforeunload', event => {
    event.stopImmediatePropagation();
}, {capture: true});

if (/^\/(?:ccs|t)\/jobs(?:\/|$)/.test(window.location.pathname)) {
    const confirm = window.confirm;
    window.confirm = function (message) {
        // The Save button confirms the ordinary repair-job edit.
        if (typeof message === 'string' && message.trim() === 'Save the changes to this repair job?') {
            return true;
        }
        return confirm.apply(window, arguments);
    };
}
</script>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="robots" content="noindex,nofollow"><title>@yield('title','Developer Maintenance') | CCS Solutions</title><style>
*{box-sizing:border-box}body{margin:0;background:#071719;color:#eaf8ef;font:15px/1.6 system-ui,'Nirmala UI',sans-serif}.dev-shell{display:grid;grid-template-columns:230px minmax(0,1fr);min-height:100dvh}.dev-side{background:#14262e;border-right:1px solid #31514d;padding:24px;display:flex;flex-direction:column;gap:20px}.dev-side strong{color:#ffce39;font-size:21px}.dev-side a{color:#ceecda;text-decoration:none}.dev-side form{margin-top:auto}.dev-main{padding:28px;min-width:0}.dev-head{display:flex;gap:16px;align-items:center;justify-content:space-between;flex-wrap:wrap;margin-bottom:22px}h1{margin:0;font-size:28px}h2{font-size:19px;margin-top:0}.dev-muted{color:#a8c1b6}.dev-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.dev-card{border:1px solid #31514d;border-radius:12px;background:#10292b;padding:24px;margin-bottom:18px;min-width:0}.dev-card p:first-child{margin-top:0}label{display:block;margin:14px 0 5px}input,select,textarea{width:100%;padding:11px;background:#08191e;color:#eaf8ef;border:1px solid #4b7770;border-radius:6px;font:inherit}input[type=checkbox]{width:auto}button,.dev-btn{display:inline-block;padding:11px 18px;background:#a1ecb7;color:#062019;border:0;border-radius:7px;font:inherit;font-weight:700;text-decoration:none;cursor:pointer}button:disabled{opacity:.6;cursor:wait}.dev-secondary{background:#274d45;color:#eaf8ef}.dev-danger{border-color:#bc7761}.dev-danger button{background:#f0b18d}.dev-notice{padding:16px 20px;border:1px solid #98715e;border-radius:9px;background:#432b25;margin-bottom:20px}.dev-success{background:#153c2b;border-color:#57926b}.dev-table-wrap{overflow:auto;max-height:62vh}table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:12px;border-bottom:1px solid #31514d;vertical-align:top}th{color:#b9d9c8;font-size:12px}code{overflow-wrap:anywhere;background:#08191e;padding:3px 6px;border-radius:4px}.dev-login{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:32px;align-items:start;padding:clamp(24px,6vw,90px);min-height:100dvh}.dev-actions{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-top:20px}@media(max-width:800px){.dev-shell{grid-template-columns:1fr}.dev-side{padding:14px 20px;flex-direction:row;align-items:center;flex-wrap:wrap;border-right:0;border-bottom:1px solid #31514d}.dev-side form{margin:0 0 0 auto}.dev-main{padding:16px}.dev-grid,.dev-login{grid-template-columns:1fr}.dev-card{padding:18px}.dev-login{padding:20px}}
textarea{min-height:400px;resize:vertical;font-family:ui-monospace,monospace}.dev-dialog{position:fixed;inset:16px;width:calc(100% - 32px);height:calc(100dvh - 32px);max-width:none;max-height:none;padding:0;background:#10292b;color:#eaf8ef;border:1px solid #4b7770;border-radius:12px}.dev-dialog::backdrop{background:#000b}.dev-dialog form{height:100%;display:flex;flex-direction:column}.dev-dialog header,.dev-dialog footer{padding:18px 24px;background:#142e30;display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap}.dev-dialog header h2{margin:0}.dev-dialog .dev-body{overflow:auto;flex:1;padding:24px}.dev-dialog footer{border-top:1px solid #31514d}.dev-side nav{display:grid;gap:14px}th{position:sticky;top:0;background:#10292b}td,th{overflow-wrap:anywhere}details summary{cursor:pointer;padding:12px 0}.dev-check{display:flex;gap:10px;align-items:start}.dev-check input{margin-top:7px}
</style>@include('developer.partials.dashboard-theme')@include('ccs.partials.mobile-comfort')
    @include('ccs.partials.r56-neutral-grid')

@include('ccs.partials.r62-connectivity')
@include('developer.partials.r90-theme')
<!-- CCS_R101_ICON BEGIN -->
<link rel="icon" href="/favicon.ico" type="image/x-icon" sizes="any">
<link rel="icon" href="/ccs-favicon.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180">
<!-- CCS_R101_ICON END -->
</head><body>
@if(\Illuminate\Support\Facades\View::hasSection('login'))
@yield('login')
@else
<div class="dev-shell"><aside class="dev-side"><strong>CCS Developer</strong><a href="{{ route('developer.home') }}">{{ __('Maintenance') }}</a><nav><!-- CCS_WEBSITE_DEV_NAV -->
<a href="{{ route('developer.r87-features') }}" @if(request()->routeIs('developer.r87-features*')) aria-current="page" @endif>Features On / Off</a>
<!-- CCS_R57_AUTH_NAV -->@if(\Illuminate\Support\Facades\Route::has('developer.r57-auth'))<a href="{{ route('developer.r57-auth') }}">Customer Authentication</a>@endif
@if(\Illuminate\Support\Facades\Route::has('developer.website.index'))<a href="{{ route('developer.website.index') }}">Website Controls</a>@endif<!-- CCS_CARE_V3_DEV -->@if(\Illuminate\Support\Facades\Route::has('developer.messaging.index'))<a href="{{ route('developer.messaging.index') }}">Messaging Controls</a>@endif<a href="{{ route('developer.test-data') }}">Test Data Import</a><a href="{{ route('developer.calendar') }}">Calendar & Backups</a>
<a href="{{ route('developer.database') }}">Database Explorer</a>
<a href="{{ route('developer.r89-passkeys.index') }}" @if(request()->routeIs('developer.r89-passkeys.*')) aria-current="page" @endif>Device Sign-in</a>

<a href="{{ route('developer.purge') }}">Selective Data Purge</a>
@if(($developer->can_manage_accounts ?? false))<a href="{{ route('developer.team') }}">Developer Team</a>@endif<a href="{{ route('developer.performance') }}">Hostinger Performance</a>
@if(($developer->can_clear_data ?? false) && ($developer->can_manage_accounts ?? false) && \Illuminate\Support\Facades\Route::has('developer.master-cleanup'))
<a href="{{ route('developer.master-cleanup') }}">Master Data Cleanup</a>
@endif
</nav><span class="dev-muted">{{ $developer->name ?? '' }}</span>@if(auth('ccs_developer')->check())<form method="POST" action="{{ route('developer.logout') }}">@csrf<button class="dev-secondary">{{ __('Sign Out') }}</button></form>@endif</aside><main class="dev-main">
@include('developer.partials.r90-topbar')
@if(session('success'))<div class="dev-notice dev-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="dev-notice" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')</main></div>
@endif
</body></html>
