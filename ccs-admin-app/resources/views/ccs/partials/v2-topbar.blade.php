<header class="top no-print">
  <div class="top-left">
    <button type="button" class="iconbtn mobilemenu" id="ccsV2MenuOpen" aria-label="{{ __('Menu') }}" aria-controls="ccsV2Sidebar" aria-expanded="false"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-menu"/></svg></button>
    @if($can('ccs.jobs'))<form action="{{ route('ccs.jobs') }}" method="GET" class="searchtop v2-search-form"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-search"/></svg><input id="ccsV2Search" type="search" name="q" maxlength="150" aria-label="{{ __('Search jobs') }}" placeholder="{{ __('Search jobs') }}"><kbd>Ctrl K</kbd></form>@endif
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
    @if($can('ccs.notifications.index'))<a class="iconbtn" href="{{ route('ccs.notifications.index') }}" title="{{ __('Notifications') }}" aria-label="{{ __('Notifications') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-bell"/></svg></a>@endif
    <form action="{{ route('ccs.settings.theme') }}" method="POST">@csrf<input type="hidden" name="theme" value="{{ $ccsTheme==='dark'?'light':'dark' }}"><button type="submit" class="iconbtn" id="ccsV2ThemeButton" title="{{ $ccsTheme==='dark'?__('Switch to light mode'):__('Switch to dark mode') }}" aria-label="{{ $ccsTheme==='dark'?__('Switch to light mode'):__('Switch to dark mode') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-{{ $ccsTheme==='dark'?'sun':'moon' }}"/></svg></button></form>
    @if($can('ccs.settings'))<a class="iconbtn" href="{{ route('ccs.settings') }}" title="{{ __('Settings') }}" aria-label="{{ __('Settings') }}" @if(request()->routeIs('ccs.settings')) aria-current="page" @endif><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-gear"/></svg></a>@endif
    <form action="{{ route('ccs.settings.ui-mode') }}" method="POST">@csrf<input type="hidden" name="ui_mode" value="{{ $ccsTouch?'desktop':'touch' }}"><button type="submit" class="iconbtn" title="{{ $ccsTouch?__('Desktop UI'):__('Touch UI') }}" aria-label="{{ $ccsTouch?__('Desktop UI'):__('Touch UI') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-{{ $ccsTouch?'desktop':'touch' }}"/></svg></button></form>
    <a class="user" href="{{ route('ccs.settings') }}"><span class="avatar">{{ mb_strtoupper(mb_substr($staff->name,0,2)) }}</span><div><b>{{ $staff->name }}</b><small>{{ __(ucfirst($admin->role($staff))) }} · CCS Solutions</small></div></a>
    <form method="POST" action="{{ route('ccs.logout') }}">@csrf<button type="submit" class="btn small logout-btn" aria-label="{{ __('Logout') }}"><svg class="ico ccs-nav-icon" aria-hidden="true"><use href="#v2-ico-logout"/></svg> <span>{{ __('Logout') }}</span></button></form>
  </div>
</header>
