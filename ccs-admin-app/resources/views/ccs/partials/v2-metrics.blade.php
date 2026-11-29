<div class="metric-grid" style="--n:{{ count($metrics) }}">
@foreach($metrics as [$label,$value,$tone,$icon])
    <section class="card kpi"><div class="kpi-top"><span>{{ __($label) }}</span><span class="metric-icon {{ $tone }}">{{ $icon }}</span></div><strong>{{ $value }}</strong><small></small></section>
@endforeach
</div>
