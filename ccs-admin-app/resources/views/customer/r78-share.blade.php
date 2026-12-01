@extends('customer.layout')
@section('title','Share vehicle access')
@section('actions')
<a class="portal-btn" href="{{ route('customer.home') }}">My Service Book</a>
<form method="POST" action="{{ route('customer.logout') }}">@csrf<button type="submit">Sign Out</button></form>
@endsection
@section('content')
<section class="portal-card" style="max-width:850px;margin-inline:auto">
<h1>Share vehicle access / වාහන ප්‍රවේශය බෙදාගන්න</h1>
<p>Generate a separate password for one vehicle. Give its registration number and this password only to the person who needs access. Never share your phone-login account password.</p>
<p class="portal-muted">Shared access is read-only and hides the owner's account contact details. Generating a new password or revoking access ends previous shared sessions. A change to the customer account password or vehicle ownership invalidates shared access.</p>
@if(session('r78_share_result'))<p role="status">{{ session('r78_share_result') }}</p>@endif
@if(session('r78_share_secret'))<div class="vehicle-summary" role="status"><label for="r78-share-secret">Vehicle-only password — copy now; it will not be shown again</label><input id="r78-share-secret" type="text" value="{{ session('r78_share_secret') }}" readonly autocomplete="off" spellcheck="false"><p class="portal-muted">Do not use or share your account password instead.</p></div>@endif
@forelse($vehicles as $v)
<form method="post" action="{{ route('customer.r78.share.save') }}" class="warranty-record">@csrf
<input type="hidden" name="vehicle_id" value="{{ $v->id }}"><h2>{{ $v->registration_number }} · {{ $v->make }} {{ $v->model }}</h2><p class="portal-muted">{{ $v->share_active ? 'Shared access enabled' : 'No active shared access' }}</p>
<label>Confirm your account password<input type="password" name="password" maxlength="72" required autocomplete="current-password"></label>
<div class="portal-form-actions" style="display:flex;gap:10px;flex-wrap:wrap"><button type="submit" name="action" value="generate">{{ $v->share_active ? 'Replace vehicle password' : 'Generate vehicle password' }}</button>@if($v->share_active)<button type="submit" name="action" value="revoke">Revoke access</button>@endif</div>
</form>
@empty<p>No vehicles are linked to your account.</p>@endforelse
<a href="{{ route('customer.home') }}">Back to service book</a>
</section>
@endsection
