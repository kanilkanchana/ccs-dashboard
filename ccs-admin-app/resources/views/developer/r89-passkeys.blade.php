@extends('developer.layout')
@section('title','Device Sign-in')
@section('content')
<div class="dev-head"><div><h1>Device Sign-in / Passkeys</h1><p class="dev-muted">Secure Windows Hello / device sign-in. Your Windows PIN, fingerprint and face data never leave your authenticator.</p></div><a class="dev-btn dev-secondary" href="{{ route('developer.home') }}">Back</a></div>
<div class="dev-grid">
<section class="dev-card"><h2>Device &amp; account readiness</h2>
<dl style="display:grid;grid-template-columns:minmax(100px,1fr) 2fr;gap:9px;margin:0;align-items:center;overflow-wrap:anywhere"><dt class="dev-muted">Developer email</dt><dd style="margin:0"><strong>{{ $developer->email }}</strong></dd><dt class="dev-muted">Server library</dt><dd style="margin:0">{{ $available?'Ready':'Unavailable' }}</dd><dt class="dev-muted">Passkeys registered</dt><dd style="margin:0"><strong>{{ $available?(string)$count.' / 5':'Not checked' }}</strong></dd><dt class="dev-muted">Browser / device</dt><dd style="margin:0" data-r90-passkey-browser>Checking…</dd></dl>
<p class="dev-muted">Use the exact developer email above on the login page. A staff/admin account or a saved browser password does not register a passkey.</p>
@if($available&&$count)<button type="button" class="dev-secondary" data-r89-passkey-login data-options="{{ route('developer.r89-passkeys.login-options') }}" data-finish="{{ route('developer.r89-passkeys.login-finish') }}">Test Passkey Sign-in</button><input type="hidden" name="email" data-r90-passkey-email value="{{ $developer->email }}"><p class="dev-muted">This performs a real verification and opens your Developer Dashboard again if successful. You do not need to sign out first.</p>@endif
</section>
<section class="dev-card"><h2>Register this device</h2>
@if($available)
<p>{{ $count?'Add another passkey if needed.':'No passkeys are registered yet. Add one before using the Passkey button on the login page.' }}</p><p class="dev-muted">Your normal password remains available. If your developer password changes, account access is disabled or the database is restored, old passkeys must be registered again.</p>
<label for="r89-current-password">Current developer password</label><input id="r89-current-password" type="password" maxlength="128" required autocomplete="current-password">
<div class="dev-actions"><button type="button" data-r89-passkey-enroll data-options="{{ route('developer.r89-passkeys.enroll-options') }}" data-finish="{{ route('developer.r89-passkeys.enroll-finish') }}" @disabled($count>=5)>Register this device</button><button type="button" class="dev-secondary" data-r89-passkey-revoke data-url="{{ route('developer.r89-passkeys.revoke') }}" @disabled(!$count)>Remove all passkeys</button></div>
@else<p>Passkey verification is unavailable. Check the R89 verified WebAuthn library and storage permissions. Your password sign-in is unchanged.</p>@endif
</section></div>
<div class="dev-card" role="status" aria-live="polite"><strong>Passkey status</strong><p data-r89-passkey-status style="overflow-wrap:anywhere;margin-bottom:0">Ready. Requests are made only when you select an action.</p></div>
@include('ccs.partials.r89-passkey-js')
@endsection
