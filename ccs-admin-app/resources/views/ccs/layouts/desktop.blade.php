@php
$prefs = app(\App\Services\CcsAdministration::class)->preferences(auth()->id());
$ccsTheme = ($prefs['theme'] ?? 'dark') === 'light' ? 'light' : 'dark';
$ccsTouch = false;
@endphp
<!DOCTYPE html>
<html data-ccs-theme="{{ $ccsTheme }}" lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Admin') | CCS Solutions</title>
  <script>
    window.ccsTranslations = {{ Illuminate\Support\Js::from(in_array(app()->getLocale(),['si','ta','si_LK','ta_LK'],true) ? json_decode(file_get_contents(lang_path(app()->getLocale().'.json')),true) : []) }};
    window.ccsScannerMode = {{ Illuminate\Support\Js::from($prefs['scanner'] ?? 'camera') }};
    window.ccsText = text => window.ccsTranslations[text] || text;
  </script>
  @include('ccs.partials.theme-styles')
  <script src="{{ asset('ccs-ui/workspace-v104-rules.js') }}?v=cms-ad-save-1" data-role="{{ app(\App\Services\CcsAdministration::class)->role(auth()->user()) }}" defer></script>
  <link rel="stylesheet" href="{{ asset('ccs-ui/workspace-v104-rules.css') }}?v=104">
  <link rel="stylesheet" href="{{ asset('ccs-ui/workspace-v106-dialog-errors.css') }}?v=106">
  <script src="{{ asset('ccs-ui/workspace-v106-dialog-errors.js') }}?v=106" defer></script>
  @include('ccs.partials.feedback')
  @include('ccs.partials.plate-typing')
    @include('ccs.partials.r56-neutral-grid')

@include('ccs.partials.r62-connectivity')

@include('ccs.partials.r64-smart-sync')

@include('ccs.partials.r65-settings-style')
<!-- CCS_R101_ICON BEGIN -->
<link rel="icon" href="/favicon.ico" type="image/x-icon" sizes="any">
<link rel="icon" href="/ccs-favicon.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180">
<!-- CCS_R101_ICON END -->
</head>
<body class="@yield('body-class')">
  <div class="wrap">
    @include('ccs.partials.sidebar', ['touchTop' => false])
    <main>
      @include('ccs.partials.workspace-toolbar')
      @if(session('success'))<div class="card" style="border-color:var(--v2-green);margin-bottom:14px">{{ session('success') }}</div>@endif
      @if($errors->any())<div id="ccsValidationErrors" class="card" style="border-color:var(--v2-red);margin-bottom:14px"><strong>{{ __('Please correct:') }}</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
      <div id="ccsPageContent">@yield('content')</div>
      @include('ccs.partials.input-method-script')
      @include('ccs.partials.phonetic-guide')
      <footer style="margin-top:28px;font-size:12px;color:var(--v2-muted)">CCS Solutions • Workshop Management V2</footer>
    </main>
  </div>
</body>
</html>