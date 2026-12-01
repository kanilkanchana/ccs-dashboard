@extends('ccs.layout')
@section('title','Customer Activation Keys')
@section('content')
<div class="page-head"><h1>Customer Activation Keys</h1><a class="btn secondary" href="{{ route('ccs.customer-access.index') }}">Customer Portal Access</a></div>
<section class="card" style="max-width:780px"><h2>Private first-time access key</h2><p>Issue once to the identified customer during workshop registration. They can add their unique email and set a password themselves; no email approval or WhatsApp message is required. A key expires in 30 days and is consumed at password setup. Issuing a new key invalidates the previous key and pending enrollment link.</p>
@if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
@if($key)
<div role="status" style="border:1px solid var(--line,#888);padding:16px;border-radius:12px"><p>Customer: {{ $code }}</p><p><strong style="font-family:monospace;overflow-wrap:anywhere">{{ $key }}</strong></p><p>Share privately with this identified customer only. It is displayed once. Do not send it to an unverified address.</p></div>
@else
<form method="post" action="{{ route('ccs.r61-keys.issue') }}">@csrf
<label>Customer ID<input name="customer_code" maxlength="100" value="{{ old('customer_code') }}" required placeholder="CCS-C000125"></label>
<label>Owner password<input type="password" name="password" maxlength="200" autocomplete="current-password" required></label>
<label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="confirmed" value="1" required style="width:auto"> I independently identified this customer and will hand the key to them privately.</label>
<button type="submit">Generate activation key</button></form>
@endif
</section>
@endsection
