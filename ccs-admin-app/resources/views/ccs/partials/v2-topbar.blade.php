<header class="top no-print">
  <div class="top-left">
    <button type="button" class="iconbtn mobilemenu" id="ccsV2MenuOpen" aria-label="{{ __('Menu') }}" aria-controls="ccsV2Sidebar" aria-expanded="false"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-menu"/></svg></button>
    <style id="ccs-r28-clock-style">
      .ccs-v2-live .top .ccs-r28-clock{display:flex;align-items:center;gap:10px;min-width:0;max-width:100%;padding:6px 12px;border:1px solid var(--line);border-radius:10px;background:var(--panel);color:var(--ink);white-space:nowrap}
      .ccs-r28-clock .clock-icon{width:21px;height:21px;flex:none;stroke:var(--accent,#f97316);fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
      .ccs-r28-clock .clock-copy{display:grid;gap:1px;line-height:1.3;min-width:0}
      .ccs-r28-clock .clock-date{font-size:14px;color:var(--muted);font-weight:600}
      .ccs-r28-clock .clock-time{font-size:18px;font-weight:750;font-variant-numeric:tabular-nums;letter-spacing:.015em}
      .ccs-r28-clock .clock-zone{font-size:11px;font-weight:600;color:var(--muted);margin-inline-start:4px}
      @media(max-width:760px){.ccs-v2-live .top .ccs-r28-clock{padding:4px 6px;gap:5px;border:0;background:transparent}.ccs-r28-clock .clock-icon,.ccs-r28-clock .clock-zone{display:none}.ccs-r28-clock .clock-date{font-size:12px}.ccs-r28-clock .clock-time{font-size:15px}.ccs-v2-live .top .top-left{min-width:0;flex-wrap:wrap;gap:4px}}
    </style>
    @php($r28ClockNow=now('Asia/Colombo'))
    <div class="ccs-r28-clock" id="ccsR28Clock" data-epoch="{{ $r28ClockNow->getTimestamp() }}" aria-label="{{ __('Sri Lanka date and time') }}">
      <svg class="clock-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
      <div class="clock-copy"><span class="clock-date" id="ccsR28Date">{{ $r28ClockNow->format('D, d M Y') }}</span><span class="clock-time"><time id="ccsR28Time" datetime="{{ $r28ClockNow->toIso8601String() }}">{{ $r28ClockNow->format('h:i:s A') }}</time><span class="clock-zone">SL</span></span></div>
    </div>
    <script>
    (()=>{
      const clock=document.getElementById('ccsR28Clock'),date=document.getElementById('ccsR28Date'),time=document.getElementById('ccsR28Time');
      if(!clock||!date||!time)return;
      const epoch=Number(clock.dataset.epoch);if(!Number.isFinite(epoch)||epoch<=0)return;
      try{
        const offset=epoch*1000-Date.now(),zone='Asia/Colombo';
        const df=new Intl.DateTimeFormat('en-GB',{timeZone:zone,weekday:'short',day:'2-digit',month:'short',year:'numeric'});
        const tf=new Intl.DateTimeFormat('en-US',{timeZone:zone,hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:true});
        const tick=()=>{const current=new Date(Date.now()+offset);date.textContent=df.format(current);time.textContent=tf.format(current);time.dateTime=current.toISOString();};
        tick();setInterval(tick,1000);document.addEventListener('visibilitychange',()=>{if(!document.hidden)tick();});
      }catch(error){/* Server-rendered Sri Lanka timestamp remains available. */}
    })();
    </script>
    <span class="ccs-r42-refresh" id="ccsR42Refresh" data-recovered="{{ ($errors->any() || count(session()->getOldInput()) > 0) ? '1' : '0' }}" data-get="{{ request()->isMethod('GET') ? '1' : '0' }}">
      <button type="button" class="ccs-r42-refresh-button" id="ccsR42RefreshButton" aria-label="{{ __('Refresh') }}" title="{{ __('Refresh') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 7v5h-5M4 17v-5h5M5.5 8a8 8 0 0 1 13-2L20 8M4 16l1.5 2a8 8 0 0 0 13-2"/></svg>
      </button>
      <span id="ccsR42RefreshStatus" class="ccs-r42-refresh-status" role="status" aria-live="off" hidden></span>
    </span>
    @verbatim
    <style id="ccs-r42-refresh-style">
      /* R43: quiet refresh indicator; no visible status popover. */
      .ccs-r42-refresh{display:inline-flex;position:relative;align-items:center;flex:none;align-self:center;vertical-align:middle}
      .ccs-v2-live .top .ccs-r42-refresh-button{display:inline-grid;place-items:center;width:35px;height:35px;min-height:35px;min-width:35px;padding:0;border:1px solid var(--line);border-radius:999px;background:var(--panel);color:var(--muted);cursor:pointer;box-sizing:border-box}
      .ccs-v2-live .top .ccs-r42-refresh-button:hover{color:var(--ink);border-color:var(--muted)}
      .ccs-r42-refresh-button:focus-visible{outline:2px solid var(--accent,#f97316);outline-offset:2px}
      .ccs-r42-refresh-button svg{width:18px;height:18px;display:block}
      .ccs-v2-live .top .ccs-r42-refresh-button{transition:color .2s ease,border-color .2s ease,background-color .2s ease}
      .ccs-v2-live .top .ccs-r42-refresh-button[data-refresh-state="running"],.ccs-v2-live .top .ccs-r42-refresh-button[data-refresh-state="done"]{color:#4ade80;border-color:#24643e;background:#142b20}
      html[data-ccs-theme="light"] .ccs-v2-live .top .ccs-r42-refresh-button[data-refresh-state="running"],html[data-ccs-theme="light"] .ccs-v2-live .top .ccs-r42-refresh-button[data-refresh-state="done"]{color:#15803d;border-color:#a7d8b6;background:#eaf7ee}
      .ccs-r42-refresh-button[data-busy="1"] svg{animation:ccs-r42-spin 1s linear infinite}
      .ccs-r42-refresh-status{position:absolute!important;width:1px!important;height:1px!important;padding:0!important;margin:-1px!important;overflow:hidden!important;clip:rect(0,0,0,0)!important;clip-path:inset(50%)!important;white-space:nowrap!important;border:0!important;pointer-events:none}
      .ccs-r42-refresh-status[hidden]{display:none!important}
      @keyframes ccs-r42-spin{to{transform:rotate(360deg)}}
      @media(prefers-reduced-motion:reduce){.ccs-r42-refresh-button[data-busy="1"] svg{animation:none}.ccs-v2-live .top .ccs-r42-refresh-button{transition:none}}
      @media(max-width:760px){.ccs-v2-live .top .ccs-r42-refresh-button{width:30px;height:30px;min-width:30px;min-height:30px}.ccs-r42-refresh-button svg{width:16px;height:16px}}
    </style>
    
<!-- R64: navigation-based refresh retired; Smart Sync owns this button. -->

    @endverbatim
  
  </div>
  <div class="topright">
    <details class="v2-icon-drop" id="ccsInputDrop">
      <summary class="iconbtn" title="{{ __('Input Method') }}" aria-label="{{ __('Input Method') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-keyboard"/></svg> <b id="ccsV2InputBadge">{{ ($prefs['input_method']??'english')==='english'?'EN':'සි' }}</b></summary>
      <div class="v2-drop-menu">
        <form class="ccs-input-switch" id="ccsInputSwitch" method="POST" action="{{ route('ccs.settings.input-method') }}">
          @csrf
          <label for="ccsInputMode">{{ __('Typing Method') }}</label>
          <select name="input_method" id="ccsInputMode">
            @foreach(['english'=>'English','phonetic'=>'Sinhala Phonetic','wijesekara'=>'Sinhala Wijesekara'] as $code=>$label)
              <option value="{{ $code }}" @selected(($prefs['input_method']??'english')===$code)>{{ __($label) }}</option>
            @endforeach
          </select>
          <button type="button" class="btn small" data-open-phonetic-guide @if(($prefs['input_method']??'english')!=='phonetic') hidden @endif>{{ __('View Phonetic Guide') }}</button>
          <button type="submit" class="btn primary v2-input-save">{{ __('Save') }}</button>
          <small id="ccsInputStatus" role="status"></small>
        </form>
      </div>
    </details>
    @if($can('ccs.notifications.index'))<a class="iconbtn" data-r66-bell-link href="{{ route('ccs.notifications.index') }}" title="{{ __('Notifications') }}" aria-label="{{ __('Notifications') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-bell"/></svg>
@include('ccs.partials.r66-bell-count')
</a>@endif
    <style id="ccs-r25-theme-style">
      .ccs-v2-live .topright #ccsV2ThemeButton.ccs-r25-theme{--track:#e5e7eb;--thumb:#fff;--mark:#536171;--label:#465364;position:relative;display:inline-flex!important;align-items:center;justify-content:space-between;gap:5px;box-sizing:border-box;width:105px;min-width:105px;height:34px;min-height:34px;border:1px solid #cbd0d8!important;border-radius:30px!important;padding:4px 8px!important;background:var(--track)!important;color:var(--label)!important;box-shadow:inset 0 1px 4px #0002;overflow:hidden}
      .ccs-v2-live .topright #ccsV2ThemeButton.ccs-r25-theme[data-dark=true]{--track:#343b48;--label:#e5e7eb;--mark:#46566c;border-color:#252a32!important}
      .ccs-r25-theme .ccs-r25-theme-label{position:absolute;font-size:9px;font-weight:750;letter-spacing:.055em;line-height:1;white-space:nowrap;left:34px;right:5px;text-align:center}
      .ccs-r25-theme[data-dark=true] .ccs-r25-theme-label{left:5px;right:34px}
      .ccs-r25-theme .ccs-r25-thumb{position:absolute;left:3px;top:3px;height:26px;width:26px;border-radius:50%;display:grid;place-items:center;background:#fff;box-shadow:0 1px 4px #0004;color:var(--mark);transition:transform .18s ease}
      .ccs-r25-theme[data-dark=true] .ccs-r25-thumb{transform:translateX(71px)}
      .ccs-r25-theme .ccs-r25-thumb svg{height:18px;width:18px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
      @media(max-width:1100px){.ccs-v2-live .topright #ccsV2ThemeButton.ccs-r25-theme{width:59px;min-width:59px}.ccs-r25-theme .ccs-r25-theme-label{display:none}.ccs-r25-theme[data-dark=true] .ccs-r25-thumb{transform:translateX(25px)}}
      @media(prefers-reduced-motion:reduce){.ccs-r25-theme .ccs-r25-thumb{transition:none}}
    </style>
    <form action="{{ route('ccs.settings.theme') }}" method="POST" data-ccs-native-submit>@csrf<input type="hidden" name="theme" value="{{ $ccsTheme==='dark'?'light':'dark' }}"><button type="submit" class="iconbtn ccs-r25-theme" id="ccsV2ThemeButton" data-dark="{{ $ccsTheme==='dark'?'true':'false' }}" role="switch" aria-checked="{{ $ccsTheme==='dark'?'true':'false' }}" aria-label="{{ __('Dark mode') }}" title="{{ $ccsTheme==='dark'?__('Switch to light mode'):__('Switch to dark mode') }}"><span class="ccs-r25-theme-label">{{ $ccsTheme==='dark'?__('DARK MODE'):__('LIGHT MODE') }}</span><span class="ccs-r25-thumb"><svg viewBox="0 0 24 24" aria-hidden="true">@if($ccsTheme==='dark')<path d="M20 15a8.5 8.5 0 0 1-11-11 8.5 8.5 0 1 0 11 11Z"/><path d="M17 3v4m-2-2h4"/>@else<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/>@endif</svg></span></button></form>
    @if($can('ccs.settings'))<a class="iconbtn" href="{{ route('ccs.settings') }}" title="{{ __('Settings') }}" aria-label="{{ __('Settings') }}" @if(request()->routeIs('ccs.settings')) aria-current="page" @endif><svg class="ico ccs-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><polygon points="8.79,4.24 10.25,3.78 10.25,2.05 13.75,2.05 13.75,3.78 15.21,4.24 16.57,4.96 17.79,3.73 20.27,6.21 19.04,7.43 19.76,8.79 20.22,10.25 21.95,10.25 21.95,13.75 20.22,13.75 19.76,15.21 19.04,16.57 20.27,17.79 17.79,20.27 16.57,19.04 15.21,19.76 13.75,20.22 13.75,21.95 10.25,21.95 10.25,20.22 8.79,19.76 7.43,19.04 6.21,20.27 3.73,17.79 4.96,16.57 4.24,15.21 3.78,13.75 2.05,13.75 2.05,10.25 3.78,10.25 4.24,8.79 4.96,7.43 3.73,6.21 6.21,3.73 7.43,4.96"/><circle cx="12" cy="12" r="3.6"/></svg></a>@endif
    <form action="{{ route('ccs.settings.ui-mode') }}" method="POST">@csrf<input type="hidden" name="ui_mode" value="{{ $ccsTouch?'desktop':'touch' }}"><button type="submit" class="iconbtn" title="{{ $ccsTouch?__('Desktop UI'):__('Touch UI') }}" aria-label="{{ $ccsTouch?__('Desktop UI'):__('Touch UI') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-{{ $ccsTouch?'desktop':'touch' }}"/></svg></button></form>
    <a class="user" href="{{ route('ccs.settings') }}"><span class="avatar">{{ mb_strtoupper(mb_substr($staff->name,0,2)) }}</span><div><b>{{ $staff->name }}</b><small>{{ __(ucfirst($admin->role($staff))) }} · CCS Solutions</small></div></a>
    <form method="POST" action="{{ route('ccs.logout') }}">@csrf<button type="submit" class="btn small logout-btn" aria-label="{{ __('Logout') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-logout"/></svg> <span>{{ __('Logout') }}</span></button></form>
  </div>

{{-- R63: legacy R48 network banner and monitor retired. --}}

</header>
