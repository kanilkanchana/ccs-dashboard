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
    <style id="ccs-r29-light-borders">
        /* Screen-only: strengthen the existing neutral outlines, not the layout. */
        @media screen {
            html[data-ccs-theme="light"] {
                --line: #c1c7d0;
            }
            /* Settings has some page-specific neutral border declarations. */
            html[data-ccs-theme="light"] body.ccs-v2-live #ccsPageContent .settings-nav,
            html[data-ccs-theme="light"] body.ccs-v2-live #ccsPageContent .r19-setting-group,
            html[data-ccs-theme="light"] body.ccs-v2-live #ccsPageContent .r19-management-grid > a:not(:hover):not(:focus-visible),
            html[data-ccs-theme="light"] body.ccs-v2-live #ccsPageContent .r19-password-form {
                border-color: var(--line);
            }
        }
    </style>
    <style id="ccs-r39-pill-buttons">
    /* R39: common action geometry. Keep existing semantic colors and behavior. */
    @media screen {
      body.ccs-v2-live #ccsPageContent :is(.btn,.btn-action,.bill-link,.finance-open-bill,.pos-action,.pos-primary,.pos-small,.pos-add,.battery-btn,.r38-correct,.r38-payment-correct):not(.iconbtn):not([role="tab"]):not([role="switch"]):not(.pos-product-icon):not(.pos-qty-stepper *),
      body.ccs-v2-live #ccsPageContent form button:is([type="submit"],:not([type])):not(.iconbtn):not(.link):not(.nav-label):not([role="switch"]):not([role="tab"]):not([aria-label]):not(.pos-qty-stepper *) {
        border-radius:999px!important;
      }
      body.ccs-v2-live #ccsPageContent :is(.btn,.bill-link,.finance-open-bill,.pos-action,.pos-primary,.pos-small,.battery-btn,.r38-payment-correct):focus-visible {
        outline:2px solid var(--accent,#f97316);outline-offset:3px;
      }
      body.ccs-v2-live #ccsPageContent :is(.badge,.finance-state,.badge-paid,.badge-due,.badge-draft,.payment-status-paid,.payment-status-partially_paid,.payment-status-due,.payment-status-draft,.claim-badge) {border-radius:999px!important;}
      /* Payment states: make the state readable without relying on color alone. */
      html[data-ccs-theme] body.ccs-v2-live #ccsPageContent :is(.finance-state-paid,.badge-paid,.payment-status-paid) {
        background:#087a47!important;color:#fff!important;border-color:#087a47!important;
      }
      html[data-ccs-theme] body.ccs-v2-live #ccsPageContent :is(.finance-state-partially_paid,.payment-status-partially_paid) {
        background:#f6cf78!important;color:#593800!important;border-color:#d5a447!important;
      }
      html[data-ccs-theme] body.ccs-v2-live #ccsPageContent :is(.finance-state-due,.badge-due,.payment-status-due) {
        background:#fce3e7!important;color:#941d32!important;border-color:#edb1ba!important;
      }
      html[data-ccs-theme] body.ccs-v2-live #ccsPageContent :is(.finance-state-draft,.badge-draft,.payment-status-draft) {
        background:#e5e7eb!important;color:#374151!important;border-color:#c7cbd2!important;
      }
      html[data-ccs-theme="dark"] body.ccs-v2-live #ccsPageContent :is(.finance-state-due,.badge-due,.payment-status-due) {
        background:#59202a!important;color:#ffd0d8!important;border-color:#863746!important;
      }
      html[data-ccs-theme="dark"] body.ccs-v2-live #ccsPageContent :is(.finance-state-draft,.badge-draft,.payment-status-draft) {
        background:#343945!important;color:#e7ebf1!important;border-color:#525968!important;
      }
      body.ccs-v2-live #ccsPageContent .finance-state {display:inline-flex;align-items:center;justify-content:center;gap:6px;font-size:13px;font-weight:650;min-height:30px;padding:5px 11px;line-height:1.25;white-space:nowrap;border-width:1px;border-style:solid;box-sizing:border-box;}
      body.ccs-v2-live #ccsPageContent .r39-state-icon {width:14px;height:14px;flex:none;}
      /* R38 payment actions: stable column width, genuine links, no JS handlers. */
      body.ccs-v2-live #ccsPageContent .r38-row-actions.r39-payment-row {display:grid;grid-template-columns:minmax(0,1fr) 36px;gap:8px;align-items:center;min-width:196px;max-width:236px;justify-content:start;}
      body.ccs-v2-live #ccsPageContent .r39-payment-row .r39-pay-action {display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:36px;box-sizing:border-box;padding:7px 12px;border:1px solid #24334d!important;background:#17233b!important;color:#f2f5ff!important;font-size:13px;font-weight:650;line-height:1.2;text-decoration:none;white-space:nowrap;border-radius:999px!important;}
      html[data-ccs-theme="dark"] body.ccs-v2-live #ccsPageContent .r39-payment-row .r39-pay-action {background:#202c45!important;border-color:#45536f!important;color:#edf2ff!important;}
      body.ccs-v2-live #ccsPageContent .r39-payment-row .r39-pay-action.r39-pay-due {background:#b7440a!important;border-color:#b7440a!important;color:#fff!important;}
      html[data-ccs-theme="dark"] body.ccs-v2-live #ccsPageContent .r39-payment-row .r39-pay-action.r39-pay-due {background:#fb923c!important;border-color:#fb923c!important;color:#251306!important;}
      body.ccs-v2-live #ccsPageContent .r39-payment-row a.r39-edit-icon {display:inline-flex;align-items:center;justify-content:center;width:36px;min-width:36px;min-height:36px;height:36px;padding:0;box-sizing:border-box;border:1px solid #e3b086!important;border-radius:50%!important;background:#fff0e4!important;color:#9c3709!important;text-decoration:none;}
      html[data-ccs-theme="dark"] body.ccs-v2-live #ccsPageContent .r39-payment-row a.r39-edit-icon {background:#392519!important;border-color:#89512b!important;color:#ffc38e!important;}
      body.ccs-v2-live #ccsPageContent .r39-payment-row :is(.r39-pay-action,.r39-edit-icon) svg {width:16px;height:16px;flex:none;pointer-events:none;}
      body.ccs-v2-live #ccsPageContent .r39-payment-row :is(.r39-pay-action,.r39-edit-icon):hover {filter:brightness(1.12);}
      body.ccs-v2-live #ccsPageContent .r39-payment-row :is(.r39-pay-action,.r39-edit-icon):focus-visible {outline:2px solid #f97316;outline-offset:3px;}
      @media (pointer:coarse) {
        body.ccs-v2-live #ccsPageContent .r38-row-actions.r39-payment-row {grid-template-columns:minmax(0,1fr) 44px;min-width:204px;}
        body.ccs-v2-live #ccsPageContent .r39-payment-row .r39-pay-action {min-height:44px;}
        body.ccs-v2-live #ccsPageContent .r39-payment-row a.r39-edit-icon {width:44px;min-width:44px;height:44px;min-height:44px;}
      }
    }
    </style>

@verbatim
<style id="ccs-r41-original-action-colors">
/* R41: action geometry and icons only. All existing color, border, shadow and interaction styles remain in the original CSS cascade. */
@media screen {
  html[data-ccs-theme] body.ccs-v2-live #ccsPageContent [data-ccs-r40-action="1"]:is(a,button),
  html[data-ccs-theme] body.ccs-v2-live #ccsPageContent .r39-payment-row .r39-pay-action[data-ccs-r40-action="1"],
  html[data-ccs-theme] body.ccs-v2-live #ccsPageContent .r39-payment-row .r39-pay-action.r39-pay-due[data-ccs-r40-action="1"],
  html[data-ccs-theme] body.ccs-v2-live #ccsPageContent .r39-payment-row a.r39-edit-icon[data-ccs-r40-action="1"] {
    border-radius:999px!important;
    text-decoration:none;align-items:center;justify-content:center;
    font-weight:600;line-height:1.25;vertical-align:middle;
    box-sizing:border-box;
  }
  html[data-ccs-theme] body.ccs-v2-live #ccsPageContent [data-ccs-r40-action="1"].btn.small {min-height:34px;padding:7px 12px;white-space:nowrap;}
  html[data-ccs-theme] body.ccs-v2-live #ccsPageContent [data-ccs-r40-action="1"][data-ccs-r40-icon]::before {
    content:"";display:inline-block;width:1em;height:1em;min-width:14px;min-height:14px;flex:none;
    vertical-align:-.13em;margin-inline-end:5px;background:currentColor;
    -webkit-mask:var(--r40-mask) center/contain no-repeat;mask:var(--r40-mask) center/contain no-repeat;
    pointer-events:none;
  }
  html[data-ccs-theme] body.ccs-v2-live #ccsPageContent [data-ccs-r40-action="1"] > svg {flex-shrink:0;}
  @media (pointer:coarse) {
    html[data-ccs-theme] body.ccs-v2-live #ccsPageContent [data-ccs-r40-action="1"].btn.small {min-height:44px;}
  }
  [data-ccs-r40-icon="search"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Ccircle%20cx%3D%2210.8%22%20cy%3D%2210.8%22%20r%3D%226.8%22%2F%3E%3Cpath%20d%3D%22m16%2016%204.2%204.2%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="reset"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M3%2010a9%209%200%201%201%202.5%208M3%204v6h6%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="edit"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22m15%205%204%204M4%2020l4.5-1%2012-12a2.83%202.83%200%200%200-4-4l-12%2012L4%2020z%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="car"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22m5%208%202-4h10l2%204%202%203v7h-2v-2H5v2H3v-7l2-3zM5%208h14M6%2012h2m8%200h2%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="history"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M3%2010a9%209%200%201%201%202.5%208M3%204v6h6M12%207v5l3%202%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="serial"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M4%205v14M8%205v14M11%205v14M15%205v14M19%205v14M22%205v14%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="printer"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M6%209V3h12v6M6%2018H4a2%202%200%200%201-2-2v-5a2%202%200%200%201%202-2h16a2%202%200%200%201%202%202v5a2%202%200%200%201-2%202h-2M6%2014h12v7H6zM18%2012h.01%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="wallet"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Crect%20x%3D%223%22%20y%3D%225%22%20width%3D%2218%22%20height%3D%2214%22%20rx%3D%223%22%2F%3E%3Cpath%20d%3D%22M3%2010h18M7%2015h4%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="plus"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M12%205v14M5%2012h14%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="user-plus"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Ccircle%20cx%3D%229%22%20cy%3D%227%22%20r%3D%224%22%2F%3E%3Cpath%20d%3D%22M2%2021v-3a7%207%200%200%201%2012-4.9M19%209v8M15%2013h8%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="eye"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M2%2012s3.5-7%2010-7%2010%207%2010%207-3.5%207-10%207S2%2012%202%2012z%22%2F%3E%3Ccircle%20cx%3D%2212%22%20cy%3D%2212%22%20r%3D%223%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="save"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M4%203h13l4%204v13a1%201%200%200%201-1%201H4a1%201%200%200%201-1-1V4a1%201%200%200%201%201-1zM7%203v6h10V3M7%2021v-8h10v8%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="download"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M12%203v12m-5-5%205%205%205-5M4%2016v4h16v-4%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="upload"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M12%2016V4m-5%205%205-5%205%205M4%2016v4h16v-4%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="check"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22m5%2012%204%204L19%206%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="x"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22m6%206%2012%2012M18%206%206%2018%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="left"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22m14%206-6%206%206%206%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="right"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22m10%206%206%206-6%206%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="delete"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M3%206h18M9%206V3h6v3M6%206l1%2015h10l1-15M10%2010v7m4-7v7%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="shield"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22m12%203%208%203v6c0%205-5%208-8%209-3-1-8-4-8-9V6l8-3zM8.5%2012l2.5%202.5%204.5-5%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="file"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M5%203h10l4%204v14H5zM14%203v5h5M8%2013h8m-8%204h8%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="settings"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Ccircle%20cx%3D%2212%22%20cy%3D%2212%22%20r%3D%223%22%2F%3E%3Cpath%20d%3D%22M10%202h4l1%203%203%201%203%203-2%203%201%203-3%203-3-1-2%204h-4l-1-3-3-1-3-3%202-3-1-3%203-3%203%201z%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="filter"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M3%204h18l-7%208v6l-4%202v-8z%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="phone"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M7%203H4a1%201%200%200%200-1%201c0%209%207%2017%2017%2017a1%201%200%200%200%201-1v-3l-5-2-2%202a13%2013%200%200%201-7-7l2-2z%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="message"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M4%204h16v12H9l-5%204V4zM8%208h8m-8%204h5%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="mail"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Crect%20x%3D%223%22%20y%3D%225%22%20width%3D%2218%22%20height%3D%2214%22%20rx%3D%222%22%2F%3E%3Cpath%20d%3D%22m3%207%209%206%209-6%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="lock"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Crect%20x%3D%225%22%20y%3D%2210%22%20width%3D%2214%22%20height%3D%2211%22%20rx%3D%222%22%2F%3E%3Cpath%20d%3D%22M8%2010V7a4%204%200%200%201%208%200v3M12%2014v3%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="copy"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Crect%20x%3D%228%22%20y%3D%228%22%20width%3D%2212%22%20height%3D%2213%22%20rx%3D%222%22%2F%3E%3Cpath%20d%3D%22M16%208V3H4v13h4%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="box"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22m3%207%209-4%209%204v10l-9%204-9-4zM3%207l9%205%209-5M12%2012v9%22%2F%3E%3C%2Fsvg%3E");}
  [data-ccs-r40-icon="calendar"]{--r40-mask:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22black%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Crect%20x%3D%223%22%20y%3D%225%22%20width%3D%2218%22%20height%3D%2216%22%20rx%3D%222%22%2F%3E%3Cpath%20d%3D%22M7%203v4m10-4v4M3%2010h18%22%2F%3E%3C%2Fsvg%3E");}
}
</style>
<script id="ccs-r41-action-icons">
(function(){
  'use strict';
  // Do not replace HTML, labels, URLs, event handlers or form values.
  const selector='a,button';
  const explicit='.btn,.btn-action,.bill-link,.finance-open-bill,.pos-action,.pos-primary,.pos-small,.pos-add,.battery-btn,.r38-correct,.r38-payment-correct,.r39-pay-action,.r39-edit-icon,.wr25-btn,.wc25-btn,.r11-primary,.job-primary,.veh-count-pill,.r9-copy-phone';
  const excluded='[role="tab"],[role="switch"],[role="option"],[role="menuitem"],[aria-pressed],[aria-selected],[aria-expanded],.iconbtn,.nav-label,.wizard-step,.search-dropdown-item,.pos-product-icon,.r35-fallback,[data-stock-filter],[data-queue-filter],[data-package-filter],[data-intake-step],[data-r35-type],[data-settings-tab],[data-r7-location]';
  const excludedParents='nav,[role="listbox"],[role="menu"],[role="tablist"],.pos-qty-stepper,.pos-catalog-tabs,.v70-queue-tabs,.r35-picker,.settings-nav,.settings-sidebar,.sidebar,.topbar';
  function normalize(s){return String(s||'').trim().toLowerCase().replace(/\s+/g,' ').replace(/^[+←→↗✕×\s]+|[←→↗\s]+$/gu,'').trim();}
  const rules=[
    ['printer',/^(view\s*\/\s*print|print\b|save as pdf|මුද්‍රණය|බලන්න\s*\/\s*මුද්‍රණය)/u],
    ['wallet',/^(record payment|finalize\b|payment finalization|open invoice|correct payment|pay\b|pos sale|credit & sales|payment සටහන් කරන්න)/u],
    ['edit',/^(edit\b|correct invoice|invoice corrections|change\b|update\b|සංස්කරණය)/u],
    ['history',/^(history\b|view history|review history|audit log|ඉතිහාසය)/u],
    ['serial',/^(view serial|all (customer )?serial|customer serial search|serial records|scan barcode|scan qr)/u],
    ['user-plus',/^(new customer|register customer|add customer|new staff|add staff)/u],
    ['car',/^(vehicle$|new vehicle|add vehicle|register vehicle|\d+ vehicles?)/u],
    ['search',/^(search\b|find\b|සොයන්න)/u],
    ['reset',/^(reset\b|refresh\b|clear filters|reload\b)/u],
    ['filter',/^(filter\b|apply filters)/u],
    ['delete',/^(delete\b|remove\b|clear cart|clear items|clear$|මකන්න)/u],
    ['download',/^(download\b|export\b|backup\b)/u],
    ['upload',/^(upload\b|import\b|restore backup)/u],
    ['save',/^(save\b|record\b|keep in job card)/u],
    ['check',/^(confirm\b|approve\b|issue\b|submit\b|apply\b|enable\b)/u],
    ['x',/^(cancel\b|close\b|reject\b|disable\b|back to edit$)/u],
    ['left',/^(back\b|previous\b|ආපසු)/u],
    ['right',/^(next\b|continue\b|load\b)/u],
    ['phone',/^(call\b)/u],['message',/^(whatsapp\b|send message)/u],['mail',/^(send email|email\b)/u],
    ['settings',/^(settings\b|connection settings|website connection|open settings)/u],
    ['shield',/^(warranty\b|customer warranties|review.*warranty|add\s*\/\s*view warranty)/u],
    ['lock',/^(password\b|security\b)/u],['copy',/^(copy\b|use phone number)/u],
    ['box',/^(parts & stock|service\s*\/\s*parts record|open service\s*\/\s*parts record)/u],
    ['file',/^(job cards?\b|open job card|view a4 job card|battery module & service records|invoice\b)/u],
    ['calendar',/^(reservations?\b|bookings?\b)/u],
    ['plus',/^(add\b|new\b|create\b|register\b|එකතු කරන්න)/u],
    ['eye',/^(view\b|open\b|preview\b|review\b|බලන්න)/u]
  ];
  function iconFor(label){for(const [icon,re] of rules){if(re.test(label))return icon;}return '';}
  // CCS_UI_CMS_R1_GLYPH_CLEANUP: keep one theme icon; strip redundant label-edge glyphs only.
  function cleanActionGlyphs(el){
    const walker=document.createTreeWalker(el,NodeFilter.SHOW_TEXT,{
      acceptNode(node){
        const parent=node.parentElement;
        if(!parent||parent.closest('svg,img,i,[data-icon],[class*="icon"],.ico,script,style,input,select,textarea,[contenteditable=true]'))return NodeFilter.FILTER_REJECT;
        return NodeFilter.FILTER_ACCEPT;
      }
    });
    const nodes=[];while(walker.nextNode())nodes.push(walker.currentNode);
    const raw=nodes.map(n=>n.nodeValue||'').join('');
    // Only decorative markers bordering a real word. Keep +10, C++, math and icon-only buttons.
    const lead=raw.match(/^\s*(?:[+\u2190\u2192\u2197\u2039\u203a]\s*)+(?=\p{L})/u);
    const rest=lead?raw.slice(lead[0].length):raw;
    const tail=rest.match(/\s*(?:[\u2190\u2192\u2197\u2039\u203a]\s*)+$/u);
    const clean=tail?rest.slice(0,-tail[0].length):rest;
    if(!/\p{L}/u.test(clean)||(!lead&&!tail))return;
    // Do not strip the external-link indicator of a new-tab link.
    const cutStart=lead?lead[0].length:0;
    const cutEnd=tail&&el.getAttribute('target')!=='_blank'?raw.length-tail[0].length:raw.length;
    let offset=0;
    for(const n of nodes){const value=n.nodeValue||'',end=offset+value.length;
      const replacement=value.slice(Math.min(value.length,Math.max(0,cutStart-offset)),Math.min(value.length,Math.max(0,cutEnd-offset)));
      if(replacement!==value)n.nodeValue=replacement;
      offset=end;
    }
  }
  function enhance(el){
    if(!(el instanceof Element)||!el.matches(selector))return;
    const label=normalize(el.textContent);
    const known=iconFor(label);
    const hasExistingIcon=!!el.querySelector('svg,img,i,[data-icon],[class*="icon"],.ico')||/^[×✕✖…]$/.test((el.textContent||'').trim());
    const shared=el.matches(explicit);
    // Unknown custom buttons and selection widgets are not guessed from their text.
    const allowed=!el.matches(excluded)&&!el.closest(excludedParents)&&
      (shared||(el.tagName==='BUTTON'&&!!known))&&
      (shared||!el.querySelector('input,select,textarea,[role="option"]'));
    if(!allowed){el.removeAttribute('data-ccs-r40-action');el.removeAttribute('data-ccs-r40-icon');return;}
    if(el.getAttribute('data-ccs-r40-action')!=='1')el.setAttribute('data-ccs-r40-action','1');
    const fallback=el.tagName==='A'?'right':(el.type==='submit'?'check':'');
    const icon=hasExistingIcon?'':(known||(!label?'':fallback));
    if(icon||hasExistingIcon)cleanActionGlyphs(el);
    if(icon){if(el.getAttribute('data-ccs-r40-icon')!==icon)el.setAttribute('data-ccs-r40-icon',icon);}
    else el.removeAttribute('data-ccs-r40-icon');
  }
  function init(){
    const root=document.getElementById('ccsPageContent');if(!root)return;
    root.querySelectorAll(selector).forEach(enhance);
    // Dynamic drawers, AJAX lists and button label changes. Never attach click/submit handlers.
    const pending=new Set();let scheduled=false;
    function queue(node){
      const el=node.nodeType===1?node:node.parentElement;if(!el||!root.contains(el))return;
      const parent=el.closest(selector);if(parent)pending.add(parent);
      if(el.matches(selector))pending.add(el);
      el.querySelectorAll(selector).forEach(a=>pending.add(a));
    }
    const observer=new MutationObserver(records=>{
      for(const r of records){
        if(r.type==='attributes'||r.type==='characterData'){queue(r.target);continue;}
        const par=r.target.nodeType===1?r.target.closest(selector):null;if(par)pending.add(par);
        r.addedNodes.forEach(queue);
      }
      if(!scheduled&&pending.size){scheduled=true;requestAnimationFrame(()=>{scheduled=false;for(const el of pending){if(root.contains(el))enhance(el);}pending.clear();});}
    });
    observer.observe(root,{subtree:true,childList:true,characterData:true,attributes:true,attributeFilter:['class','role','aria-pressed','aria-selected','aria-expanded']});
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
})();
</script>
@endverbatim
{{-- R45: device-local settings, no credentials or business records in browser storage. --}}
<script>
window.ccsR45Key = {{ \Illuminate\Support\Js::from('ccs.r45.preferences.'.(string)$staff->id) }};
window.ccsR45Sites = {{ \Illuminate\Support\Js::from($r45Sites ?? []) }};
</script>
@verbatim
<style id="ccs-r45-style">
@media screen {
#ccsPageContent .r45-setting-box{border:1px solid var(--line,#45454c);border-radius:13px;background:var(--panel,#18181b);padding:18px;display:grid;gap:14px;min-width:0;margin:16px 0}
#ccsPageContent .r45-setting-box h3,#ccsPageContent .r45-setting-box p{margin:0}
#ccsPageContent .r45-setting-box .muted{line-height:1.55}
#ccsPageContent .settings-main :is(form,.settings-subsection,.settings-ui-mode){min-width:0}
#ccsPageContent .settings-main label:not(.settings-checks label):not(.ccs107-policy-row label),#ccsPageContent .r45-setting-box label:not(.r45-check),#ccsPageContent .r45-gmail label{display:grid!important;gap:7px;align-content:start;font-weight:600;line-height:1.45;min-width:0;margin:8px 0}
#ccsPageContent :is(.settings-main,.r45-setting-box,.r45-gmail) :is(input:not([type=hidden]):not([type=checkbox]):not([type=radio]):not([type=submit]),select,textarea){width:100%;max-width:100%;min-width:0;box-sizing:border-box;min-height:42px}
#ccsPageContent .settings-main #input-practice{max-width:620px}
#ccsPageContent .settings-main .r19-password-form{display:grid;gap:8px;max-width:100%;grid-template-columns:repeat(3,minmax(0,1fr));padding:18px}
#ccsPageContent .r19-password-form :is(h3,p,button){grid-column:1/-1;justify-self:start}
#ccsPageContent .settings-main .settings-ui-mode-buttons{display:flex;flex-wrap:wrap;gap:9px}
#ccsPageContent .settings-ui-mode-buttons button[aria-pressed=false]{background:var(--panel);color:var(--ink);border:1px solid var(--line)}
#ccsPageContent .settings-main .ccs107-policy-row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px 18px;border:1px solid var(--line);border-radius:10px;padding:12px 16px;margin:0 0 12px;min-width:0}
#ccsPageContent .ccs107-policy-row legend{padding:0 8px;font-weight:700}
#ccsPageContent .ccs107-policy-row label,#ccsPageContent .r45-check{display:flex!important;gap:9px;align-items:center;margin:0;min-width:0;font-weight:500}
#ccsPageContent .r45-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 18px;align-items:start}
#ccsPageContent .r45-grid>*{min-width:0}
#ccsPageContent .r45-actions{display:flex;gap:9px;align-items:center;flex-wrap:wrap;margin-top:8px}
#ccsPageContent .r45-actions button{margin:0!important;width:auto}
#ccsPageContent .r45-preview{padding:16px;border:1px dashed var(--line);border-radius:12px;display:grid;gap:10px;min-width:0;overflow:auto}
#ccsPageContent .r45-preview p{margin:0}
#ccsPageContent .r45-preview .r45-preview-heading{font-weight:800}
#ccsPageContent .r45-preview .r45-preview-buttons{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
#ccsPageContent .r45-print-stage{background:#d4d7dd;color:#111;padding:15px;border-radius:10px;min-width:0;overflow:auto;min-height:160px;display:grid;place-items:start center}
#ccsPageContent #r45PrintSettings .r45-grid{align-items:stretch}
#ccsPageContent #r45PrintSettings .r45-grid>div{display:grid;grid-template-rows:auto 1fr auto auto;gap:7px;align-items:start}
#ccsPageContent #r45PrintSettings .r45-grid>div>.r45-print-stage{align-self:stretch;min-height:210px}
#ccsPageContent .r45-paper{background:#fff;color:#111;border:1px solid #ccc;box-shadow:0 3px 9px #0002;box-sizing:border-box;max-width:100%;padding:12px;font:12px/1.45 Arial,sans-serif;overflow-wrap:anywhere}
#ccsPageContent .r45-paper *{color:#111!important;font-family:Arial,sans-serif}
#ccsPageContent .r45-paper table{width:100%;border-collapse:collapse;font-size:inherit}#ccsPageContent .r45-paper td{padding:5px 2px;border-bottom:1px solid #bbb;font-size:inherit}
#ccsPageContent .r45-paper h4{font-size:15px;text-align:center;margin:0 0 8px}
#ccsPageContent .r45-label{display:grid;place-items:center;align-content:center;text-align:center;gap:3px;padding:4px;line-height:1.2}
#ccsPageContent .r45-label svg{width:min(55%,88px);height:auto;display:block}
#ccsPageContent .r45-pager{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:12px 14px;border-top:1px solid var(--line)}
#ccsPageContent .r45-pager .r45-page-buttons{display:flex;gap:6px;align-items:center;flex-wrap:wrap}
#ccsPageContent .r45-pager :is(a,span[aria-disabled=true],span[aria-current=page]){display:inline-flex;align-items:center;justify-content:center;gap:5px;min-height:34px;min-width:34px;padding:6px 11px;border:1px solid var(--line);border-radius:999px;text-decoration:none;font-size:13px}
#ccsPageContent .r45-pager span[aria-current=page]{background:var(--accent,#f97316);border-color:var(--accent,#f97316);color:#18100a;font-weight:700}
#ccsPageContent .r45-pager span[aria-disabled=true]{opacity:.5}
#ccsPageContent .r45-settings-shell{display:grid;grid-template-columns:220px minmax(0,1fr);gap:16px;align-items:start;min-width:0}
#ccsPageContent .r45-settings-shell>div{min-width:0}
#ccsPageContent .r45-settings-rail{position:sticky;top:16px;border:1px solid var(--line);border-radius:14px;background:var(--panel);padding:14px;display:grid;gap:5px;min-width:0}
#ccsPageContent .r45-settings-rail b{padding:7px;color:var(--accent,#f97316)}
#ccsPageContent .r45-settings-rail a{display:block;padding:9px 10px;border-radius:8px;color:var(--ink);text-decoration:none;overflow-wrap:anywhere}
#ccsPageContent .r45-settings-rail a[aria-current=page]{background:var(--bg);box-shadow:inset 3px 0 var(--accent,#f97316);font-weight:700}
#ccsPageContent .r45-settings-rail a:hover{background:var(--bg)}
#ccsPageContent .r45-settings-rail small{padding:8px 10px;color:var(--muted);font-weight:700;border-top:1px solid var(--line)}
#ccsPageContent .r45-gmail{display:grid;gap:14px}
#ccsPageContent .r45-gmail .card{padding:20px!important;margin:0!important;min-width:0}
#ccsPageContent .r45-gmail .cardbody{display:grid;gap:10px}
#ccsPageContent .r45-gmail .cardbody form{max-width:560px;display:grid;gap:8px;justify-items:start}
#ccsPageContent .r45-gmail .cardbody form label{width:100%}
#ccsPageContent .wc25 .r45-origin-timing{grid-column:1/-1;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;border-top:1px solid var(--line);padding-top:10px}
#ccsPageContent .wc25 .r45-origin-timing p{grid-column:1/-1}
@media(max-width:1100px){#ccsPageContent .r45-settings-shell{grid-template-columns:1fr}#ccsPageContent .r45-settings-rail{position:static;display:flex;flex-wrap:wrap;align-items:center}#ccsPageContent .r45-settings-rail small{border:0}}
@media(max-width:740px){#ccsPageContent :is(.r45-grid,.settings-main .r19-password-form,.settings-main .ccs107-policy-row,.wc25 .r45-origin-timing){grid-template-columns:minmax(0,1fr)}#ccsPageContent .r45-setting-box{padding:12px}}
/* Optional device-local scaling. Defaults do not override existing R41/R44 styles. */
html.r45-scale #ccsPageContent{zoom:var(--r45-scale,1)}
html.r45-body #ccsPageContent :is(p,label,input,select,textarea,td,th,li):not(.r45-paper *, .r45-preview *){font-size:var(--r45-body)!important}
html.r45-heading #ccsPageContent :is(h2,h3,.settings-card-title):not(.r45-paper *, .r45-preview *){font-size:var(--r45-heading)!important}
html.r45-small #ccsPageContent :is(small,.muted,.caption,.settings-card-subtitle,.pos-hint,.wc25-muted,.directory-muted):not(.r45-paper *, .r45-preview *){font-size:var(--r45-small)!important}
html.r45-button #ccsPageContent :is(.btn,button:not(.iconbtn):not(.pos-remove):not(.pos-item-card):not(.qty-stepper button),.wc25-btn,.finance-open-bill):not(.r45-paper *, .r45-preview *){font-size:var(--r45-button)!important;min-height:var(--r45-button-height)!important}
}
</style>
<script id="ccs-r45-preferences">
(()=>{'use strict';
const key=window.ccsR45Key,defaults={auto:true,minutes:2,scale:100,body:0,heading:0,small:0,button:0,camera:'',printer:''};
const limits={minutes:[1,60],scale:[80,125],body:[12,22],heading:[15,30],small:[10,19],button:[11,20]};
function clean(raw){const p={...defaults};if(!raw||typeof raw!=='object')return p;p.auto=raw.auto!==false;for(const [k,[lo,hi]] of Object.entries(limits)){const n=Number(raw[k]);if(Number.isInteger(n)&&(n>=lo&&n<=hi||n===0&&['body','heading','small','button'].includes(k)))p[k]=n;}for(const k of ['camera','printer'])if(typeof raw[k]==='string')p[k]=raw[k].slice(0,250);return p;}
function load(){try{return clean(JSON.parse(localStorage.getItem(key)||'null'));}catch{return {...defaults};}}
let saved=load();function apply(p){const root=document.documentElement;root.classList.toggle('r45-scale',p.scale!==100);root.style.setProperty('--r45-scale',String(p.scale/100));for(const k of ['body','heading','small','button']){root.classList.toggle('r45-'+k,p[k]>0);root.style.setProperty('--r45-'+k,p[k]+'px');}root.style.setProperty('--r45-button-height',Math.max(34,p.button+20)+'px');}
window.ccsR45={read:()=>({...saved}),apply,save(p){const next=clean({...saved,...p});try{localStorage.setItem(key,JSON.stringify(next));saved=next;apply(saved);return true;}catch{return false;}},resetLook(){return this.save({scale:100,body:0,heading:0,small:0,button:0});}};apply(saved);
window.addEventListener('storage',e=>{if(e.key===key){saved=load();apply(saved);}});
})();
</script>
@endverbatim
<style id="ccs-r50-settings-menu">
/* Hide only redundant Website Content shortcuts within Settings navigation.
   The Dashboard sidebar, Website Connection and Website Requests remain available. */
#ccsPageContent :is(.settings-nav,.r45-settings-rail,.r19-management-grid) a:is(
  [href$="/ccs/website-content"], [href*="/ccs/website-content?"],
  [href*="/ccs/website-content#"], [href*="/ccs/website-content/"],
  [href$="/t/website-content"], [href*="/t/website-content?"],
  [href*="/t/website-content#"], [href*="/t/website-content/"],
  [href="website-content"], [href^="website-content?"], [href^="website-content#"]
){display:none!important}
</style>
<style id="ccs-r51-settings-ui">
@media screen {
/* Keep selection separate from hover/focus; retain keyboard focus indication. */
#ccsPageContent nav.settings-nav a:not([aria-current=page]){box-shadow:none!important;background:transparent!important;color:var(--ink,var(--text,#e4e4e7))!important;font-weight:400;}
#ccsPageContent nav.settings-nav a:not([aria-current=page]):hover{background:var(--bg)!important;box-shadow:none!important;}
#ccsPageContent nav.settings-nav a[aria-current=page]{background:rgba(249,115,22,.12)!important;box-shadow:inset 3px 0 var(--accent,#f97316)!important;color:var(--accent,#f97316)!important;font-weight:700!important;border-radius:7px;}
#ccsPageContent nav.settings-nav a[aria-current=page] .settings-icon{color:inherit!important;}
#ccsPageContent nav.settings-nav a:focus-visible{outline:2px solid var(--accent,#f97316);outline-offset:2px;}
#ccsPageContent #r45Appearance .r51-look-field{display:grid;gap:8px;padding:13px 15px;border:1px solid var(--line);border-radius:10px;min-width:0;background:var(--panel);}
#ccsPageContent #r45Appearance .r51-look-field label{display:flex!important;align-items:center;justify-content:space-between;gap:10px;margin:0!important;line-height:1.35;font-weight:600;flex-wrap:wrap;}
#ccsPageContent #r45Appearance .r51-look-field output{font-weight:700;color:var(--accent,#f97316);white-space:nowrap;font-variant-numeric:tabular-nums;}
#ccsPageContent #r45Appearance input[type=range][data-r45-look]{appearance:none!important;-webkit-appearance:none!important;display:block!important;width:100%!important;min-width:0!important;max-width:none!important;height:30px!important;min-height:30px!important;padding:0!important;margin:0!important;background:transparent!important;border:0!important;border-radius:0!important;box-shadow:none!important;cursor:pointer;accent-color:var(--accent,#f97316);}
#ccsPageContent #r45Appearance input[type=range][data-r45-look]::-webkit-slider-runnable-track{height:7px;background:linear-gradient(to right,var(--accent,#f97316) 0,var(--accent,#f97316) var(--r51-fill,0%),var(--line,#45454c) var(--r51-fill,0%),var(--line,#45454c) 100%);border-radius:999px;}
#ccsPageContent #r45Appearance input[type=range][data-r45-look]::-webkit-slider-thumb{appearance:none;-webkit-appearance:none;width:18px;height:18px;border-radius:50%;background:var(--accent,#f97316);border:2px solid var(--panel,#18181b);box-shadow:0 0 0 1px var(--accent,#f97316);margin-top:-5.5px;}
#ccsPageContent #r45Appearance input[type=range][data-r45-look]::-moz-range-track{height:7px;background:var(--line,#45454c);border-radius:999px;}
#ccsPageContent #r45Appearance input[type=range][data-r45-look]::-moz-range-progress{height:7px;background:var(--accent,#f97316);border-radius:999px;}
#ccsPageContent #r45Appearance input[type=range][data-r45-look]::-moz-range-thumb{width:15px;height:15px;border-radius:50%;background:var(--accent,#f97316);border:2px solid var(--panel,#18181b);box-shadow:0 0 0 1px var(--accent,#f97316);}
#ccsPageContent #r45Appearance input[type=range][data-r45-look]:focus-visible{outline:2px solid var(--accent,#f97316)!important;outline-offset:3px;}
#ccsPageContent #r45Appearance .r51-range-ends{display:flex;justify-content:space-between;gap:8px;color:var(--muted);font-size:12px;line-height:1.2;}
}
</style>
    
    @include('ccs.partials.r56-neutral-grid')

@include('ccs.partials.r62-connectivity')

@include('ccs.partials.r64-smart-sync')

@include('ccs.partials.r65-settings-style')
<!-- CCS_R101_ICON BEGIN -->
<link rel="icon" href="/favicon.ico" type="image/x-icon" sizes="any">
<link id="ccs-r52-favicon" rel="icon" href="/ccs-favicon.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180">
<!-- CCS_R101_ICON END -->
</head>
<body data-ccs-page="{{ request()->route()?->getName() }}" class="ccs-v2-live @yield('body-class') {{ $ccsTouch?'ccs-touch-mode':'' }}">
<div class="layout">
    @include('ccs.partials.v2-sidebar')
    <div id="ccsV2Backdrop" class="v2-backdrop" hidden></div>
    <main class="main">
        @include('ccs.partials.v2-topbar')

        <div class="content">
            @if(session('success'))
            <div class="notice" role="status" @if(session('ccs_r102_theme_notice')) data-ccs-r102-theme-notice @endif>{{ session('success') }}</div>
            @if(session('ccs_r102_theme_notice'))
            <script id="ccs-r102-theme-notice-timer">
            (() => {
                const notice = document.querySelector('[data-ccs-r102-theme-notice]');
                if (!notice) return;
                const dismiss = () => window.setTimeout(() => notice.remove(), 3000);
                if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', dismiss, {once:true});
                else dismiss();
            })();
            </script>
            @endif
            @endif
            @if($errors->any())<div id="ccsValidationErrors" class="notice danger" role="alert"><strong>{{ __('Please correct:') }}</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            {{-- R47: Settings context is explicit in the URL, never stored globally. --}}
@php
$r45Route = preg_replace('/^t\./','ccs.',(string) request()->route()?->getName());
$r47Shared = in_array($r45Route,['ccs.settings.audit'],true);
$r47FromSettings = request()->query('ccs_settings') === '1';
$r45Rail = $can('ccs.settings') && ($r47Shared ? $r47FromSettings : in_array($r45Route,['ccs.settings.website.index','ccs.gmail.index','ccs.settings.ycloud.index','ccs.settings.backups'],true));
@endphp
<div id="ccsPageContent">
@if($r45Rail)
<style id="ccs-r47-settings-nav-style">
@media screen {
#ccsPageContent .r47-shell{grid-template-columns:240px minmax(0,1fr);gap:16px}
#ccsPageContent .r47-nav{display:block;padding:16px;min-height:calc(100dvh - 170px);color:var(--ink);box-sizing:border-box;max-height:calc(100dvh - 100px);overflow-y:auto}
#ccsPageContent .r47-nav .settings-brand{display:block;padding:8px 10px 16px;border-bottom:1px solid var(--line);margin:0 0 12px;font-size:14px;font-weight:800;color:var(--accent,#f97316)!important}
#ccsPageContent .r47-nav .settings-brand small{display:block;border:0;padding:6px 0 0;color:var(--muted);font-size:12px;font-weight:400}
#ccsPageContent .r47-nav .r19-setting-group{margin:10px 0;border:1px solid var(--line);border-radius:9px;padding:8px;min-width:0}
#ccsPageContent .r47-nav h2{font-size:12px;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);padding:10px;margin:0}
#ccsPageContent .r47-nav summary{cursor:pointer;font-size:14px;font-weight:700;padding:10px;list-style:none}
#ccsPageContent .r47-nav summary::-webkit-details-marker{display:none}
#ccsPageContent .r47-nav summary:after{content:'+';float:right}
#ccsPageContent .r47-nav details[open] summary:after{content:'−'}
#ccsPageContent .r47-nav .r19-setting-group a{display:flex;align-items:center;gap:9px;padding:10px;font-size:13px;line-height:1.4;overflow-wrap:anywhere;border-radius:7px}
#ccsPageContent .r47-nav .settings-icon{width:20px;flex:none;text-align:center;color:var(--muted)}
#ccsPageContent .r47-nav a[aria-current=page]{background:var(--bg)!important;box-shadow:inset 3px 0 var(--accent,#f97316)!important;font-weight:700}
#ccsPageContent .r47-nav a[aria-current=page] .settings-icon{color:var(--accent,#f97316)}
@media(max-width:1100px){#ccsPageContent .r47-shell{grid-template-columns:minmax(0,1fr)}#ccsPageContent .r47-nav{position:static;min-height:0;max-height:none;overflow:visible}}
}
@media print{#ccsPageContent .r47-nav{display:none!important}#ccsPageContent .r47-shell{display:block!important}}
</style>
<div class="r45-settings-shell r47-shell"><nav class="r45-settings-rail settings-nav r47-nav no-print" aria-label="{{ __('Settings Categories') }}">
<a class="settings-brand" href="{{ route('ccs.settings') }}">CCS SOLUTIONS<small>{{ __('System Settings') }}</small></a>
@if($admin->owner($staff))
<div class="r19-setting-group"><h2>{{ __('Management') }}</h2>
@foreach(['ccs.settings.website.index'=>['Website Connection','↗'],'ccs.settings.ycloud.index'=>['WhatsApp & Email API','◉'],'ccs.gmail.index'=>['Invoice Email Settings','✉'],'ccs.settings.audit'=>['Audit Log','☷'],'ccs.settings.backups'=>['Backup & Restore','▣']] as $r45Name=>$r47Item)
@if($can($r45Name))<a href="{{ route($r45Name,in_array($r45Name,['ccs.website.index','ccs.settings.audit'],true)?['ccs_settings'=>'1']:[]) }}" @if($r45Route===$r45Name||($r45Name==='ccs.website.index'&&$r45Route==='ccs.website.show')) class="is-active" aria-current="page" @endif><span class="settings-icon" aria-hidden="true">{{ $r47Item[1] }}</span>{{ __($r47Item[0]) }}</a>@endif
@endforeach
</div>
<details class="r19-setting-group"><summary>{{ __('Security') }}</summary><a href="{{ route('ccs.settings') }}#settings-security">{{ __('Owner Password & Security') }}</a></details>
@endif
<details class="r19-setting-group"><summary>{{ __('System') }}</summary>
@foreach(['settings-smart-sync'=>'Smart Syncing','settings-devices'=>'Devices & Preferences','settings-theme'=>'Appearance & Themes','settings-notifications'=>'Notifications','settings-language'=>'System Language','settings-keyboard'=>'Keyboard Input Method','settings-scanner'=>'Scanner','settings-printing'=>'Printing'] as $r45Hash=>$r45Label)
<a href="{{ route('ccs.settings') }}#{{ $r45Hash }}">{{ __($r45Label) }}</a>
@endforeach
</details>
</nav><div class="r45-settings-content">
@endif
@yield('content')
@if($r45Rail)</div></div>@endif
</div>


        </div>
    </main>
</div>
@include('ccs.partials.input-method-script')
@include('ccs.partials.phonetic-guide')
@include('ccs.partials.r81-contact-format')
</body>
</html>
