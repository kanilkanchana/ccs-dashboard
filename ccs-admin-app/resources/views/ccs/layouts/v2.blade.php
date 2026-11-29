@php
    $admin = app(\App\Services\CcsAdministration::class);
    $staff = auth('web')->user();
    $prefs = $admin->preferences($staff->id);
    $ccsTheme = ($prefs['theme'] ?? '') === 'light' ? 'light' : 'dark';
    $ccsTouch = request()->is('t','t/*') || ($prefs['touch_mode'] ?? false);
    $can = fn($route, $method='GET') => \Illuminate\Support\Facades\Route::has($route) && $admin->can($staff,$route,$method);
@endphp
<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}" class="{{ $ccsTheme==='dark'?'dark':'light' }}" data-ccs-theme="{{ $ccsTheme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Admin') | CCS Solutions</title>
    <link rel="stylesheet" href="{{ asset('ccs-ui/v2-original.css') }}?v=1">
    <script>
        window.ccsTranslations = {{ Illuminate\Support\Js::from(in_array(app()->getLocale(),['si','ta','si_LK','ta_LK'],true) && is_file(lang_path(app()->getLocale().'.json')) ? (json_decode(file_get_contents(lang_path(app()->getLocale().'.json')),true) ?? []) : []) }};
        window.ccsScannerMode = {{ Illuminate\Support\Js::from($prefs['scanner'] ?? 'camera') }};
        window.ccsText = text => window.ccsTranslations[text] || text;
    </script>
    <script src="{{ asset('ccs-ui/workspace-v104-rules.js') }}?v=20261128r10" data-role="{{ $admin->role($staff) }}" data-old="{{ json_encode(array_intersect_key(session()->getOldInput(),array_flip(['plate_kind','province','rules_reason','rules_duplicate_phone','rules_chassis_confirm','chassis_number','email']))) }}" defer></script>
    <link rel="stylesheet" href="{{ asset('ccs-ui/workspace-v104-rules.css') }}?v=104">
    <link rel="stylesheet" href="{{ asset('ccs-ui/workspace-v106-dialog-errors.css') }}?v=106">
    <script src="{{ asset('ccs-ui/v2-dialog-errors-r9.js') }}?v=20261128r9" id="r9Recovery" data-dialog="{{ old('rules_dialog') ?: (old('r3_edit_customer') ? 'editCustomer'.old('r3_edit_customer') : (old('customer_form') ? 'customerDialog' : (old('vehicle_form') ? 'vehicleDialog' : ''))) }}" data-form="{{ old('rules_dialog_form',0) }}" data-label="{{ __('Please correct:') }}" data-errors="{{ json_encode(collect($errors->getBags())->flatMap(fn($bag)=>$bag->getMessages())->all()) }}" data-values="{{ json_encode(old('rules_dialog') ? collect(session()->getOldInput())->reject(fn($value,$key)=>preg_match('/password|token|secret/i',$key))->all() : []) }}" defer></script>
    @include('ccs.partials.feedback')
    @include('ccs.partials.plate-typing')
    <link rel="stylesheet" href="{{ asset('ccs-ui/v2-laravel.css') }}?v=20261128r2">
    <script src="{{ asset('ccs-ui/v2-laravel.js') }}?v=20261128r2" defer></script>
    <link rel="stylesheet" href="{{ asset('ccs-ui/v2-pages-r3.css') }}?v=20261128r3">
    <script src="{{ asset('ccs-ui/v2-pages-r3.js') }}?v=20261128r3" defer></script>
    <link rel="stylesheet" href="{{ asset('ccs-ui/v2-pages-r4.css') }}?v=20261128r4">
    <script src="{{ asset('ccs-ui/v2-pages-r4.js') }}?v=20261128r4" defer></script>
    <link rel="stylesheet" href="{{ asset('ccs-ui/v2-responsive-r6.css') }}?v=20261128r6">
    <link rel="stylesheet" href="{{ asset('ccs-ui/v2-pages-r7.css') }}?v=20261128r7">
    <script src="{{ asset('ccs-ui/v2-pages-r7.js') }}?v=20261128r8" defer></script>
    <link rel="stylesheet" href="{{ asset('ccs-ui/v2-stock-r8.css') }}?v=20261128r8">
    <script src="{{ asset('ccs-ui/v2-stock-r8.js') }}?v=20261128r8" defer></script>
    <link rel="stylesheet" href="{{ asset('ccs-ui/v2-directory-r9.css') }}?v=20261128r9">
    <script src="{{ asset('ccs-ui/v2-directory-r9.js') }}?v=20261128r9" defer></script>
    <link rel="stylesheet" href="{{ asset('ccs-ui/r18-models.css') }}?v=18">
    <script src="{{ route('ccs.website.content.public') }}?v=18" defer></script>
    <script src="{{ asset('ccs-ui/r18-models.js') }}?v=18" data-mode="admin" defer></script>
</head>
<body data-ccs-page="{{ request()->route()?->getName() }}" class="ccs-v2-live @yield('body-class') {{ $ccsTouch?'ccs-touch-mode':'' }}">
<div class="layout">
    @include('ccs.partials.v2-sidebar')
    <div id="ccsV2Backdrop" class="v2-backdrop" hidden></div>
    <main class="main">
        @include('ccs.partials.v2-topbar')

        <div class="content">
            @if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
            @if($errors->any())<div id="ccsValidationErrors" class="notice danger" role="alert"><strong>{{ __('Please correct:') }}</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <div id="ccsPageContent">@yield('content')</div>

        </div>
    </main>
</div>
@include('ccs.partials.input-method-script')
@include('ccs.partials.phonetic-guide')
</body>
</html>
