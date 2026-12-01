@extends('ccs.layout')
@section('title',__('Dashboard'))
@section('content')
@include('ccs.partials.r64-dashboard-fragment')
<style id="ccs-r26-overview">
#ccsPageContent .v2-overview .r26-overview-jobs {
    display: grid;
    grid-template-columns: minmax(0, 1fr) !important;
    gap: 16px;
    min-width: 0;
}
#ccsPageContent .v2-overview .r26-overview-jobs > .card { min-width: 0; }
</style>
@endsection
