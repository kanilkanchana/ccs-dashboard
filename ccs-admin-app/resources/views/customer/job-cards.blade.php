@extends('customer.layout')
@section('title','My Job Cards')
@section('actions')
<a class="portal-btn" href="{{ route('customer.home') }}">My Service Book</a>
<form method="POST" action="{{ route('customer.logout') }}">@csrf<button type="submit">Sign Out</button></form>
@endsection
@section('content')
<section class="portal-card"><h1>My Job Cards / මගේ වැඩ කාඩ්පත්</h1><p class="portal-muted">View and download the saved job cards for your own vehicles.</p>
<form method="GET" action="{{ route('customer.jobs.index') }}"><label>Vehicle<select name="vehicle_id"><option value="">All my vehicles</option>@foreach($vehicles as $vehicle)<option value="{{ $vehicle->id }}" @selected($vehicleId===(int)$vehicle->id)>{{ $vehicle->registration_number }} · {{ $vehicle->make }} {{ $vehicle->model }}</option>@endforeach</select></label><button type="submit" style="margin-top:10px">Show cards</button></form></section>
<section class="portal-card"><h2>Saved job cards</h2>
@forelse($jobs as $job)
<div class="portal-result" style="flex-wrap:wrap"><div><strong>{{ $job->job_number }} · {{ $job->registration_number }}</strong><p class="portal-muted">{{ $job->make }} {{ $job->model }} · {{ $job->service_type }} · {{ substr($job->received_at??$job->created_at,0,10) }}</p></div><div style="display:flex;gap:8px;flex-wrap:wrap"><a class="portal-btn" href="{{ route('customer.jobs.document',$job->id) }}" target="_blank" rel="noopener">View Job Card</a><a class="portal-btn" href="{{ route('customer.jobs.document',['id'=>$job->id,'download'=>1]) }}">Download PDF</a></div></div>
@empty<p class="portal-muted">No saved job cards yet.</p>@endforelse
{{ $jobs->links() }}</section>
@endsection
