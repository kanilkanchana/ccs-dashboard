<style>
#ccsPageContent .r5-finance-tabs{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-bottom:16px}
@media(max-width:600px){#ccsPageContent .r5-finance-tabs{grid-template-columns:1fr}}
</style>
<nav class="cs-step-bar r5-finance-tabs no-print" aria-label="{{ __('Finance Navigation') }}">
@foreach([['ccs.payments.index','Payment Finalization','01'],['ccs.purchases','Sales & Payments','02']] as [$target,$label,$number])
@if(app(\App\Services\CcsAdministration::class)->can(auth()->user(),$target))
<a href="{{ route($target) }}" @class(['cs-step-tab','active'=>request()->routeIs($target)]) @if(request()->routeIs($target)) aria-current="page" @endif><span class="cs-step-left"><span class="cs-step-num">{{ $number }}</span><span>{{ __($label) }}</span></span><span class="cs-step-arrow">&#8599;</span></a>
@endif
@endforeach
</nav>
