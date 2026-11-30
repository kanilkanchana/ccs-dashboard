@php
$adminSvc = app(\App\Services\CcsAdministration::class);
$prefs = $adminSvc->preferences(auth()->id());
$prefTheme = ($prefs['theme'] ?? 'dark') === 'light' ? 'light' : 'dark';
$isLightTheme = $prefTheme === 'light';
$curLocale = app()->getLocale();
$curInput = $prefs['input_method'] ?? 'english';
@endphp
<header class="v2-toolbar no-print">
  <div class="v2-toolbar-left">
    <div>
      <div style="font-size:11px;font-weight:700;letter-spacing:.6px;color:var(--v2-accent);text-transform:uppercase">CCS Solutions</div>
      <strong style="font-size:16px">@yield('title', __('Dashboard'))</strong>
    </div>
  </div>
  <div class="v2-toolbar-right">
    <div class="ccs-clock-bar"><time id="ccsLiveClock">{{ now()->format('Y-m-d H:i') }}</time></div>
    <script>(()=>{const el=document.getElementById('ccsLiveClock');if(el){function update(){const d=new Date();el.textContent=new Intl.DateTimeFormat(undefined,{year:'numeric',month:'short',day:'2-digit',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false}).format(d);el.dateTime=d.toISOString()}update();setInterval(update,1000);document.addEventListener('visibilitychange',()=>{if(!document.hidden)update()})}})();</script>

    <details class="v2-icon-drop">
      <summary title="{{ __('Input Method') }}" aria-label="{{ __('Input Method') }}">⌨ <span>{{ strtoupper(substr($curInput, 0, 2)) }}</span></summary>
      <div class="v2-drop-menu">
        <form class="ccs-input-switch" id="ccsInputSwitch" method="POST" action="{{ route('ccs.settings.input-method') }}">
          @csrf
          <label for="ccsInputMode" style="margin:0 0 6px">{{ __('Typing Method') }}</label>
          <select name="input_method" id="ccsInputMode">
            @foreach(['english'=>'English','phonetic'=>'Sinhala Phonetic','wijesekara'=>'Sinhala Wijesekara'] as $code=>$label)
              <option value="{{ $code }}" @selected($curInput===$code)>{{ __($label) }}</option>
            @endforeach
          </select>
          <button type="button" class="btn secondary" style="width:100%;margin-bottom:6px" data-open-phonetic-guide @if($curInput!=='phonetic') hidden @endif>{{ __('View Phonetic Guide') }}</button>
          <button type="submit" class="btn" style="width:100%">{{ __('Save') }}</button>
          <small id="ccsInputStatus" role="status"></small>
        </form>
      </div>
    </details>

    <details class="v2-icon-drop">
      <summary title="{{ __('System Language') }}" aria-label="{{ __('System Language') }}">🌐 <span>{{ strtoupper($curLocale) }}</span></summary>
      <div class="v2-drop-menu">
        <form id="ccsSystemLanguage" method="POST" action="{{ route('ccs.settings.language') }}">
          @csrf
          <label for="ccsSystemLocale" style="margin:0 0 6px">{{ __('System Language') }}</label>
          <select id="ccsSystemLocale" name="language">
            @foreach(config('ccs_admin.locales') as $code=>$label)
              <option value="{{ $code }}" @selected($curLocale===$code)>{{ $label }}</option>
            @endforeach
          </select>
          <button type="submit" class="btn" style="width:100%">{{ __('Save') }}</button>
          <small id="ccsLanguageStatus" role="status"></small>
        </form>
      </div>
    </details>

    <form class="pm-toggle-form" action="{{ route('ccs.settings.theme') }}" method="POST">
      @csrf
      <button type="submit" class="btn secondary" name="theme" value="{{ $isLightTheme ? 'dark' : 'light' }}">
        {{ $isLightTheme ? '🌙 ' . __('Dark') : '☀ ' . __('Light') }}
      </button>
    </form>

    <form action="{{ route('ccs.settings.ui-mode') }}" method="POST">
      @csrf
      <input type="hidden" name="touch_mode" value="{{ ($ccsTouch ?? false) ? '0' : '1' }}">
      <button type="submit" class="btn secondary">
        {{ ($ccsTouch ?? false) ? '🖥 Desktop' : '📱 Touch' }}
      </button>
    </form>
  </div>
</header>