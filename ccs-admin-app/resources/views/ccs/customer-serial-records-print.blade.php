<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>C.C.S. Solutions · Job Card</title>
<style>
*{box-sizing:border-box}body{margin:24px;background:#eef0f3;color:#171717;font:13px Arial,sans-serif}
.controls,.sheet,.empty{max-width:190mm;margin:0 auto 20px}.controls button{padding:9px 14px;cursor:pointer}
.sheet,.empty{background:#fff;padding:9mm}.brand{text-align:center}.brand h1{font-size:34px;margin:0 0 6px}.brand h2{font-size:20px;margin:0 0 18px}
.info,.columns{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:5mm}
.info{margin-bottom:6mm}.info div div{border-bottom:1px dotted #777;padding:3px 0;min-height:20px;overflow-wrap:anywhere}
table{width:100%;border-collapse:collapse;table-layout:fixed;font-size:11px}th,td{border:1px solid #222;text-align:left;padding:3px 4px;overflow-wrap:anywhere}th{background:#f1f1f1}td{height:6.6mm}tr{break-inside:avoid}
th:first-child{width:12%}th:nth-child(2){width:22%}.services{margin-top:3mm;font-size:11px}.service{min-height:6mm;border-bottom:1px dotted #777;padding:2px 0;overflow-wrap:anywhere}.note{font-size:10px}
@page{size:A4;margin:12mm}@media print{body{margin:0;background:#fff}.controls{display:none}.sheet,.empty{padding:0}.sheet{margin:0;break-after:page}.sheet:last-child{break-after:auto}thead{display:table-header-group}}
</style>
</head>
<body>
<div class="controls"><button type="button" onclick="window.print()">{{ __('Print / Save as PDF') }}</button></div>
@forelse($records->groupBy('job_id') as $jobId => $jobRows)
@php
    $job = $jobs->get($jobId);
    $vehicle = $jobRows->first();
    $serialRows = $jobRows->values();
    $serviceRows = ($services->get($jobId) ?? collect())->values();
    $stamp = $job?->created_at ? \Illuminate\Support\Carbon::parse($job->created_at) : null;
    $pages = max((int) ceil($serialRows->count() / 34), (int) ceil($serviceRows->count() / 6));
@endphp
@for($page = 0; $page < $pages; $page++)
<section class="sheet">
<div class="brand"><h1>C.C.S. Solutions</h1><h2>Job Card</h2></div>
<div class="info">
<div>
<div><strong>Job No:</strong> {{ $vehicle->job_number }}</div>
<div><strong>Vehicle:</strong> {{ $vehicle->make }} {{ $vehicle->model }}</div>
<div><strong>Vehicle No:</strong> {{ $vehicle->registration_number }}</div>
<div><strong>Mileage:</strong> {{ isset($job->mileage_at_service_km) ? number_format($job->mileage_at_service_km).' km' : '—' }}</div>
<div><strong>Customer Name:</strong> {{ $customer->name }}</div>
</div>
<div>
<div><strong>Date:</strong> {{ $stamp?->format('d M Y') ?? '—' }}</div>
<div><strong>Time:</strong> {{ $stamp?->format('h:i A') ?? '—' }}</div>
<div><strong>Nature of Job:</strong> {{ ($job->service_type ?? null) ?: ($job->complaint ?? '—') }}</div>
<div><strong>Phone No:</strong> {{ $customer->phone ?: '—' }}</div>
</div>
</div>
<div class="columns">
@foreach([[0, 20], [20, 34]] as [$start, $end])
<div>
<table><thead><tr><th>No.</th><th>Voltage</th><th>Serial Number</th></tr></thead><tbody>
@for($index = $start; $index < $end; $index++)
@php
    $number = ($page * 34) + $index + 1;
    $row = $serialRows->get($number - 1);
@endphp
<tr><td>{{ $number }}</td><td>{{ $row?->voltage !== null ? $row->voltage.' V' : '' }}</td><td>{{ $row?->serial_number }}</td></tr>
@endfor
</tbody></table>
@if($loop->last)
<div class="services">
@for($index = 0; $index < 6; $index++)
@php
    $serviceIndex = $page * 6 + $index;
    $service = $serviceRows->get($serviceIndex);
@endphp
<div class="service"><strong>Service {{ $serviceIndex + 1 }}:</strong>
@if($service) {{ $service->service_date }} @if($service->mileage_km !== null) · {{ number_format($service->mileage_km) }} km @endif @if($service->notes) · {{ $service->notes }} @endif @endif
</div>
@endfor
</div>
@endif
</div>
@endforeach
</div>
<p class="note">{{ $serialRows->count() }} serial record(s) for this job @if($pages > 1) · Sheet {{ $page + 1 }} / {{ $pages }} @endif @if($serial !== '') · Serial filter: {{ $serial }} @endif</p>
</section>
@endfor
@empty
<p class="empty">{{ __('No serial records found for this customer.') }}</p>
@endforelse
</body></html>
