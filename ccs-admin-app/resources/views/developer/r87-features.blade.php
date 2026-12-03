@extends('developer.layout')
@section('title','Features On / Off')
@section('content')
<div class="dev-head"><div><h1>Features On / Off</h1><p class="dev-muted">Manage live customer requirements and public website features.</p></div></div>
<form class="dev-card" method="POST" action="{{ route('developer.r87-features.save') }}">@csrf
<input type="hidden" name="version" value="{{ hash('sha256',json_encode($flags)) }}">
@foreach(['require_email'=>['Require customer email','Registered customer add/edit and POS credit confirmation. Email is optional when off; secure email login still needs an eligible email.'],'customer_login'=>['Customer login & portal','Disables customer account login, activation, recovery and portal access. Staff and developer access are not affected.'],'website_offers'=>['Website deals / offers','Publish or hide all website offer cards. Existing offers remain saved.']] as $key=>[$label,$description])
<div style="display:flex;gap:16px;align-items:center;justify-content:space-between;padding:16px 0;border-bottom:1px solid #31514d"><div><strong>{{ $label }}</strong><p class="dev-muted" style="margin:4px 0">{{ $description }}</p></div><select aria-label="{{ $label }}" name="{{ $key }}" style="width:108px;flex-shrink:0" @disabled(!$developer->can_manage_accounts)><option value="1" @selected($flags[$key])>ON</option><option value="0" @selected(!$flags[$key])>OFF</option></select></div>
@endforeach
@if($developer->can_manage_accounts)<label>Confirm developer password<input type="password" name="current_password" maxlength="128" autocomplete="current-password" required></label><button>Save feature settings</button>@else<p class="dev-muted">Read-only. Account-management permission is required to change features.</p>@endif
</form>
<section class="dev-card"><h2>Authentication & messaging</h2><p>WhatsApp OTP approval, email link mode and transactional notifications remain managed by the existing secure authentication controls.</p><a class="dev-btn dev-secondary" href="{{ route('developer.r57-auth') }}">Customer Authentication settings</a></section>
@endsection
