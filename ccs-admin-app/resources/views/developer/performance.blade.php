@extends('developer.layout')
@section('title','Hostinger Performance')
@section('content')
<h1>Hostinger Performance</h1>
<section class="dev-card">
    @include('developer.partials.hosting-performance')
    <p class="dev-muted">Updates every 20 seconds while visible. Server response is measured at the application. Last DB update measures the latest successful Database Explorer commit in your session. Download is an estimate from a 256 KiB sample.</p>
</section>
@include('developer.partials.hosting-performance-script')
@endsection
