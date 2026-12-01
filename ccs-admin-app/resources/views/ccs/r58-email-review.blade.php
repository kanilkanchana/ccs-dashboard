@extends('ccs.layout')
@section('title','Customer Email Review')
@section('content')
<div class="page-head"><h1>Customer Email Review</h1><a class="btn secondary" href="{{ route('ccs.customer-access.index') }}">Back to Customer Access</a></div>
<p class="muted">Owner only. Confirm the customer's identity in person or by contacting the number already saved in the customer directory. Ask them to confirm the proposed email. Never approve based only on the number plate and WhatsApp number typed on the public website.</p>
@if(session('success'))<div class="card">{{ session('success') }}</div>@endif
@if($errors->any())<div class="card" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:16px">
@forelse($items as $item)
@php($c=$item['customer'])
@php($e=$item['request'])
<section class="card"><h2>{{ $c->name }} <small>{{ $c->customer_code }}</small></h2><p>Vehicle: <strong>{{ $e['plate'] }}</strong></p><p>Registered WhatsApp: <strong>{{ $c->whatsapp }}</strong></p><p>Saved email: {{ $c->email ?: 'Not saved' }}</p><p style="overflow-wrap:anywhere">Requested email: <strong>{{ $e['email'] }}</strong></p><p class="muted">Pending identity review · Expires {{ date('Y-m-d H:i', $e['expires']) }} (server time)</p>
<form method="POST" action="{{ route('ccs.r58-email-review.decide',$c->id) }}">@csrf<input type="hidden" name="request_id" value="{{ $e['request_id'] }}"><label style="display:flex;gap:8px;align-items:start"><input type="checkbox" name="identity_confirmed" value="1">I independently confirmed this customer's identity and email address.</label><label>Owner password<input name="password" type="password" autocomplete="current-password" required maxlength="200"></label><div class="inline" style="margin-top:12px;gap:10px"><button type="submit" name="decision" value="approve">Approve email</button><button type="submit" class="secondary" name="decision" value="reject">Reject</button></div></form></section>
@empty <section class="card"><h2>No pending email requests</h2><p class="muted">Requests from the customer login page will appear here.</p></section>
@endforelse
</div>
@endsection
