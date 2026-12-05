@extends('ccs.layout')
@php
$r35Labels=['service'=>'Service Warranty','item'=>'Item Warranty','serial'=>'Serial Number Warranty'];
$r35Type=request()->query('warranty_type');
$r35Type=is_string($r35Type)&&isset($r35Labels[$r35Type])?$r35Type:'';
$r35Title=$r35Labels[$r35Type]??'Warranty Types';
@endphp
@section('title',$r35Title)
@section('content')
<style>
.r10-warranty{display:grid;gap:18px}.r10-warranty .r10-card{background:var(--card,#18181b);border:1px solid var(--border,#303036);border-radius:14px;padding:20px;min-width:0}.r10-warranty h1,.r10-warranty h2{margin:0 0 8px}.r10-warranty .r10-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:14px;align-items:end}.r10-warranty label{display:block;margin:0 0 5px;font-weight:600}.r10-warranty input:not([type=checkbox]),.r10-warranty select{width:100%;min-width:0;box-sizing:border-box}.r10-warranty .r10-list{display:grid;gap:7px;margin:15px 0}.r10-warranty .r10-target{display:grid;grid-template-columns:minmax(0,1fr) minmax(125px,190px);gap:12px;align-items:center;padding:12px;border:1px solid var(--border,#303036);border-radius:9px;overflow-wrap:anywhere}.r10-warranty .r10-action{display:flex;justify-content:flex-end;gap:8px;align-items:center;flex-wrap:wrap}.r10-warranty .r10-confirm{display:flex;gap:9px;align-items:flex-start;margin:12px 0}.r10-warranty .r10-confirm input{width:auto;margin:4px 0 0;flex:none}.r10-warranty .r10-accent{color:#f97316;font-size:12px;font-weight:700;letter-spacing:.1em}.r10-warranty .r10-muted{opacity:.75;font-size:14px}.r10-warranty .r10-rows{max-height:min(58vh,650px);overflow:auto;padding:2px}.r10-warranty .r10-tabs{display:flex;gap:8px;flex-wrap:wrap}.r10-warranty .r10-tabs a{padding:10px 13px;border:1px solid var(--border,#303036);border-radius:8px}.r10-warranty .r10-panel{scroll-margin-top:95px}.r10-warranty .r10-error{color:#ef4444;font-size:13px}.r10-warranty .r10-past{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--border,#303036)}@media(max-width:560px){.r10-warranty .r10-card{padding:14px}.r10-warranty .r10-target{grid-template-columns:1fr}.r10-warranty .r10-past{grid-template-columns:1fr}}
html.light .r10-warranty .r10-card,html[data-ccs-theme=light] .r10-warranty .r10-card{background:#fff;border-color:#e4e4e7}
</style>
@include('ccs.partials.warranty-layout-r11')
<style id="ccs-r34-warranty-layout">
.r10-warranty.r11-warranty{--r34-line:var(--w-line,var(--line,var(--border,#34343a)));--r34-fill:var(--card,#18181b);gap:20px;font-size:15px;line-height:1.5}
.r10-warranty .r10-card{padding:20px;min-width:0;border-color:var(--r34-line)}
.r10-warranty h2{font-size:20px;line-height:1.3;margin:0 0 8px}.r10-warranty .r10-muted,.r10-warranty .r11-section-note,.r10-warranty .r11-desc{font-size:14px;line-height:1.55}.r10-warranty label{font-size:14px;line-height:1.45}
.r34-picker-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin-top:16px}.r34-picker{display:grid;align-content:start;gap:9px;padding:16px;min-width:0;border:1px solid var(--r34-line);border-radius:10px}.r34-picker h3{font-size:17px;margin:0}.r34-picker p{margin:0}.r34-picker input,.r34-picker select{width:100%;min-width:0;min-height:42px;font-size:15px}.r34-picker .r34-load{justify-self:start;min-height:40px;font-size:14px}.r34-picker .r34-match{min-height:1.5em;overflow-wrap:anywhere;font-size:13px}.r34-picker[aria-disabled=true]{opacity:.75}.r34-picker .r34-label{margin:0}.r34-warranty-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,350px),1fr));gap:16px;align-items:start}.r34-warranty-grid>.r10-card{height:auto;min-width:0}.r34-warranty-grid .r10-grid{grid-template-columns:minmax(0,1fr);gap:12px}.r34-warranty-grid input:not([type=checkbox]),.r34-warranty-grid select{min-height:40px;font-size:15px}.r34-warranty-grid .r10-action button{min-height:40px;white-space:normal;max-width:100%}.r34-warranty-grid .r10-confirm{align-items:flex-start;padding:12px;margin:14px 0;line-height:1.5;font-size:14px}.r34-warranty-grid .r10-confirm input{flex:none;margin:4px 0 0;width:auto}.r34-target-table{border:1px solid var(--r34-line);border-radius:9px;overflow:hidden;margin:16px 0}.r34-target-head,.r34-target-table .r10-target{display:grid;grid-template-columns:minmax(0,1fr) minmax(100px,125px);gap:10px;align-items:center;padding:11px}.r34-target-head{font-size:13px;font-weight:700;border-bottom:1px solid var(--r34-line)}.r34-target-table .r10-rows{margin:0;padding:0;gap:0;max-height:460px;overflow:auto}.r34-target-table .r10-target{border:0;border-radius:0;border-bottom:1px solid var(--r34-line);min-width:0;background:transparent}.r34-target-table .r10-target:last-child{border-bottom:0}.r34-target-table .r10-target strong{font-size:14px;overflow-wrap:anywhere;word-break:normal}.r34-target-table .r10-target select{width:100%;min-width:0}.r34-target-table .r10-target label{font-size:12px}.r34-existing-scroll{overflow-x:auto;max-width:100%;border:1px solid var(--r34-line);border-radius:10px;margin-top:14px}.r34-existing-table{width:100%;border-collapse:collapse;font-size:14px;text-align:left;min-width:870px}.r34-existing-table th,.r34-existing-table td{padding:12px;vertical-align:top;border-bottom:1px solid var(--r34-line);text-align:left;overflow-wrap:anywhere}.r34-existing-table th{font-size:13px;font-weight:700}.r34-existing-table tr:last-child td{border-bottom:0}.r34-existing-table .r34-id{white-space:nowrap}.r34-status{display:inline-block;font-size:12px;font-weight:700;border:1px solid currentColor;padding:3px 7px;border-radius:6px;white-space:nowrap}.r34-status.approved{color:#31c48d}.r34-status.pending{color:#f59e0b}.r34-status.revoked{color:#f87171}.r34-count{display:inline-block;margin-left:8px;font-size:13px;font-weight:500;opacity:.75}.r34-empty{padding:20px 12px;text-align:center;line-height:1.6}.r34-reminder-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin:14px 0}.r34-reminder-grid>div{padding:12px;border:1px solid var(--r34-line);border-radius:8px;overflow-wrap:anywhere}.r34-reminder-grid span{display:block;font-size:13px;opacity:.8}.r34-reminder-grid strong{display:block;margin-top:4px;font-size:15px}
html.light .r10-warranty,html[data-ccs-theme=light] .r10-warranty{--r34-line:#c4cbd4;--r34-fill:#fff}html.light .r34-status.approved,html[data-ccs-theme=light] .r34-status.approved{color:#087443}html.light .r34-status.pending,html[data-ccs-theme=light] .r34-status.pending{color:#946000}html.light .r34-status.revoked,html[data-ccs-theme=light] .r34-status.revoked{color:#b91c1c}
@media(max-width:800px){.r34-picker-grid{grid-template-columns:1fr}.r10-warranty .r10-card{padding:16px}}@media(max-width:440px){.r34-target-head{display:none}.r34-target-table .r10-target{grid-template-columns:1fr}.r34-warranty-grid{grid-template-columns:minmax(0,1fr)}.r34-picker{padding:12px}.r34-warranty-grid .r10-action button{width:100%}}
#ccsPageContent .r11-warranty.r10-warranty .r34-warranty-grid .r10-grid{grid-template-columns:minmax(0,1fr)}
#ccsPageContent .r11-warranty.r10-warranty .r34-warranty-grid .r10-target{background:transparent;border-radius:0;padding:11px;border-color:var(--r34-line)}
#ccsPageContent .r11-warranty.r10-warranty .r10-card{border-color:var(--r34-line)}
#ccsPageContent .r11-warranty.r10-warranty .r10-muted{font-size:14px}
#ccsPageContent .r11-warranty.r10-warranty .r34-picker :is(input:not([type=hidden]),select){display:block;width:100%;min-width:0;max-width:100%;box-sizing:border-box;padding:9px 11px;border:1px solid var(--r34-line);border-radius:8px;background:var(--w-bg,var(--bg));color:var(--w-ink,var(--ink));font-size:15px}
.r34-loaded{padding:12px 15px;border:1px solid var(--r34-line);border-radius:9px;overflow-wrap:anywhere}.r34-load-warning{margin:8px 0 0;color:#f59e0b;font-weight:600}.r34-load-warning[hidden]{display:none!important}html.light .r34-load-warning,html[data-ccs-theme=light] .r34-load-warning{color:#946000}
</style>
<style id="ccs-r35-combobox-style">
#ccsPageContent .r10-warranty .r35-picker-stack{display:grid;gap:15px;margin-top:14px;max-width:100%;min-width:0}
#ccsPageContent .r10-warranty .r35-picker{display:grid;grid-template-columns:minmax(0,1fr);gap:6px;min-width:0;margin:0;padding:0;border:0;background:none;align-content:start}
#ccsPageContent .r10-warranty .r35-picker label{font-size:14px;font-weight:650;margin:0;line-height:1.45}
#ccsPageContent .r10-warranty .r35-control{position:relative;min-width:0;width:100%;max-width:100%}
#ccsPageContent .r10-warranty .r35-combo{display:flex;align-items:stretch;width:100%;min-width:0;border:1px solid var(--r34-line);border-radius:9px;background:var(--w-bg,var(--bg));color:var(--w-ink,var(--ink));overflow:hidden}
#ccsPageContent .r10-warranty .r35-combo:focus-within{outline:2px solid #f97316;outline-offset:1px}
#ccsPageContent .r10-warranty .r35-combo input{min-width:0;flex:1;width:100%;height:44px;padding:10px 13px;border:0!important;border-radius:0;background:transparent;color:inherit;box-shadow:none!important;outline:0!important;font-size:15px;line-height:1.4}
#ccsPageContent .r10-warranty .r35-toggle{flex:0 0 44px;width:44px;display:grid;place-items:center;color:inherit;background:transparent;border:0!important;border-left:1px solid var(--r34-line)!important;border-radius:0;box-shadow:none;margin:0;padding:0;min-height:44px;cursor:pointer}
#ccsPageContent .r10-warranty .r35-toggle svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:2}
#ccsPageContent .r10-warranty .r35-combo:has(input:disabled){opacity:.6}
#ccsPageContent .r10-warranty .r35-list{position:absolute;z-index:45;top:calc(100% + 5px);left:0;right:0;padding:5px;background:var(--w-panel,var(--card,#18181b));color:var(--w-ink,var(--ink));border:1px solid var(--r34-line);border-radius:9px;max-height:290px;overflow:auto;box-shadow:0 8px 22px #0003}
#ccsPageContent .r10-warranty .r35-option{display:block;padding:10px 12px;border-radius:6px;cursor:pointer;overflow-wrap:anywhere;line-height:1.45;font-size:14px;color:inherit;min-height:40px}
#ccsPageContent .r10-warranty .r35-option[aria-selected=true]{background:color-mix(in srgb,#f97316 16%,var(--w-panel,var(--card,#18181b)));outline:1px solid #f97316}
#ccsPageContent .r10-warranty .r35-option:hover{background:color-mix(in srgb,#f97316 10%,var(--w-panel,var(--card,#18181b)))}
#ccsPageContent .r10-warranty .r35-empty,.r35-hint{font-size:13px;padding:9px 12px;color:var(--w-muted,var(--muted));overflow-wrap:anywhere}
#ccsPageContent .r10-warranty .r35-native[hidden],#ccsPageContent .r10-warranty .r35-fallback[hidden],#ccsPageContent .r10-warranty .r35-list[hidden]{display:none!important}
#ccsPageContent .r10-warranty #r10-customer-job{overflow:visible;position:relative;z-index:4}
#ccsPageContent .r10-warranty .r35-tabs a[aria-current=page]{border-color:#f97316;color:#f97316;background:color-mix(in srgb,#f97316 10%,var(--w-panel,var(--card,#18181b)))}
#ccsPageContent .r10-warranty .r35-active-panel{border-color:#f97316!important}
html.light #ccsPageContent .r10-warranty .r35-list,html[data-ccs-theme=light] #ccsPageContent .r10-warranty .r35-list{background:#fff;color:#172033}
@media(max-width:600px){#ccsPageContent .r10-warranty .r35-picker-stack{gap:12px}#ccsPageContent .r10-warranty .r35-combo input{font-size:16px}}
</style>
<div class="r10-warranty r11-warranty">
<header class="r11-head"><div><span class="r11-kicker">WORKSHOP / WARRANTY</span><h1 id="r35-warranty-title">{{ $r35Title }}</h1><p class="r11-desc">Choose the warranty type and set an individual duration in months. Existing approved cards and package terms stay unchanged.</p></div><div class="r11-actions"><a class="btn secondary" href="{{ route('ccs.warranties',['customer_id'=>$customerId?:null,'job_id'=>$job->id??null]) }}">&larr; Warranty cards &amp; packages</a></div></header>
<nav class="r10-tabs r35-tabs" aria-label="Warranty type">
@foreach([''=>'All warranty types']+$r35Labels as $r35Key=>$r35Label)
<a data-r35-type="{{ $r35Key }}" @if($r35Type===$r35Key) aria-current="page" @endif href="{{ route('ccs.warranties.typed',['customer_id'=>$customerId?:null,'job_id'=>$job->id??null,'warranty_type'=>$r35Key?:null]) }}">{{ $r35Label }}</a>
@endforeach
</nav>
<section class="r10-card" id="r10-customer-job"><div class="r11-section-head"><div><h2>Customer &amp; Job</h2><p class="r11-section-note">Search or choose a customer, then choose their job / vehicle.</p></div></div>
<div class="r35-picker-stack">
<form method="GET" action="{{ route('ccs.warranties.typed') }}" class="r35-picker" data-r35-picker="customer" data-r35-loaded="{{ $customerId?:'' }}" data-ccs-native-submit>
<input type="hidden" name="warranty_type" value="{{ $r35Type }}">
<label for="r10-customer">Registered customer</label>
<div class="r35-control"><select id="r10-customer" name="customer_id" required data-r35-placeholder="Search name, customer ID or phone number"><option value="">Choose customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" data-phone="{{ $c->phone }}" data-code="{{ $c->customer_code }}" data-search="{{ $c->name }} {{ $c->customer_code }} {{ $c->phone }} {{ $c->id }}" @selected($customerId===(int)$c->id)>{{ $c->name }} · {{ $c->customer_code }} · {{ $c->phone }}</option>@endforeach</select></div>
<button type="submit" class="btn primary r35-fallback">Load jobs</button>
</form>
<form method="GET" action="{{ route('ccs.warranties.typed') }}" class="r35-picker" data-r35-picker="job" data-r35-loaded="{{ $job->id??'' }}" data-ccs-native-submit>
<input type="hidden" name="warranty_type" value="{{ $r35Type }}"><input type="hidden" name="customer_id" value="{{ $customerId }}">
<label for="r10-job">Job / Vehicle</label>
<div class="r35-control"><select id="r10-job" name="job_id" required @disabled(!$customerId) data-r35-placeholder="{{ $customerId?'Search job number, plate or vehicle model':'Choose a customer first' }}"><option value="">{{ $customerId?'Choose job / vehicle':'Choose a customer first' }}</option>@foreach($jobs as $j)<option value="{{ $j->id }}" data-code="{{ $j->job_number }}" data-plate="{{ $j->registration_number }}" data-search="{{ $j->job_number }} {{ $j->registration_number }} {{ $j->make }} {{ $j->model }} {{ $j->service_type }} {{ $j->id }}" @selected((int)($job->id??0)===(int)$j->id)>{{ $j->job_number }} · {{ $j->registration_number }} · {{ trim($j->make.' '.$j->model) }} · {{ $j->service_type }}</option>@endforeach</select></div>
<button type="submit" class="btn primary r35-fallback" @disabled(!$customerId)>Load warranty targets</button>
</form>
</div><p class="r34-load-warning" data-r34-load-warning role="status" hidden>Finish selecting a customer or job before issuing a warranty.</p></section>
@if(!$job)
<section class="r11-empty"><span id="r10-service"></span><span id="r10-item"></span><span id="r10-serial"></span><span class="r11-icon" aria-hidden="true"><svg class="r11-svg" viewBox="0 0 24 24"><path d="m12 2 8 3v6c0 5-3.5 8-8 11-4.5-3-8-6-8-11V5zM8 12l3 3 5-6"/></svg></span><h3>Select a customer and job</h3><p>Warranty options and individual duration fields will appear after loading a saved job.</p><a class="btn secondary" href="#r10-customer-job">Choose customer &amp; job</a></section>
@endif
@if($job)
<!-- R35 warranty type navigation is above the customer picker. -->
<section class="r10-card"><div class="r11-section-head"><div><h2>Battery Module &amp; Service Records</h2><p class="r11-section-note">Saved module serials from this job are available under Serial Number Warranty. Review the selected vehicle before assigning an approved warranty.</p></div><div class="r10-action">@if(!str_starts_with($job->job_number,'CCS-POS-'))<a class="btn secondary" href="{{ route('ccs.jobs.battery',$job->id) }}">Open service record</a>@endif<a class="btn secondary" href="{{ route('ccs.customers.serial-records',['id'=>$job->customer_id,'vehicle_id'=>$job->vehicle_id]) }}">Vehicle serial records</a></div></div></section>
@if($packages->isEmpty())<section class="r10-card"><strong>No approved time-based warranty packages.</strong><p class="r10-muted">Create and approve a package from Warranty Cards &amp; Packages first. Choose time-based coverage with confirmed terms.</p><a class="btn" href="{{ route('ccs.warranties',['customer_id'=>$customerId,'packages'=>1]) }}">Manage packages</a></section>@endif
<div class="r34-loaded"><strong>Loaded job:</strong> {{ $job->job_number }} · {{ $job->customer_name }} · {{ $job->registration_number }} · {{ trim($job->make.' '.$job->model) }} · {{ $job->service_type }}</div>
<div class="r34-warranty-grid">
@foreach(\App\Services\CcsWarrantyType::LABELS as $kind=>$label)
<?php $r36EligiblePackages = $packages->filter(static fn($p) => trim((string) $p->terms) !== '' && ($kind === 'service' || (int) $p->free_service_count === 0)); ?>
<section class="r10-card r10-panel" id="r10-{{ $kind }}"><h2>{{ $label }} <span class="r34-count">{{ count($targets[$kind]) }} records</span></h2><p class="r10-muted">{{ ['service'=>'Manually select the workshop service or finalized service line.','item'=>'Choose months for each finalized invoice item.','serial'=>'Choose months independently for every saved battery module or billed serial number.'][ $kind ] }}</p>
@if(empty($targets[$kind]))<p>No eligible saved {{ $kind==='serial'?'serials or module readings':($kind==='item'?'invoice items':'services') }} for this job.</p>@if($kind==='serial'&&!str_starts_with($job->job_number,'CCS-POS-'))<a class="btn secondary" href="{{ route('ccs.jobs.battery',$job->id) }}">Add module readings</a>@endif
@else
<form method="POST" action="{{ route('ccs.warranties.typed.store') }}" data-ccs-native-submit data-ccs-r36-issue data-r36-default-mileage="{{ $job->mileage_at_service_km ?? '' }}">
@csrf<input type="hidden" name="job_id" value="{{ $job->id }}"><input type="hidden" name="warranty_type" value="{{ $kind }}">
@if($r36EligiblePackages->isEmpty())
<div class="r36-warranty-note" role="status"><strong>No eligible approved package for {{ $label }}.</strong><p>Create and approve an active time-based warranty package with written terms.@if($kind!=='service') For item and serial warranties, the package must have zero included free services.@endif</p><a class="btn secondary" href="{{ route('ccs.warranties',['customer_id'=>$customerId,'job_id'=>$job->id,'packages'=>1]) }}">Manage warranty packages</a></div>
@endif
<div class="r10-grid"><div><label for="r10-package-{{ $kind }}">Approved package / terms</label><select id="r10-package-{{ $kind }}" name="warranty_rule_id" required><option value="">Choose approved package</option>@foreach($r36EligiblePackages as $package)<option value="{{ $package->id }}" data-r36-distance="{{ (int)$package->distance_km }}" @selected(old('warranty_type')===$kind&&(int)old('warranty_rule_id')===(int)$package->id)>{{ $package->name }} · {{ $package->duration_months?:'Manual' }} months{{ $package->distance_km?' / '.$package->distance_km.' km':'' }}</option>@endforeach</select></div><div><label>Starts on</label><input type="date" name="starts_on" required value="{{ old('warranty_type')===$kind?old('starts_on',now('Asia/Colombo')->toDateString()):now('Asia/Colombo')->toDateString() }}"></div><div><label>Starting mileage (km)</label><input type="number" name="starting_mileage_km" min="0" max="2000000" value="{{ old('warranty_type')===$kind?old('starting_mileage_km',$job->mileage_at_service_km):$job->mileage_at_service_km }}"></div></div>
<div class="r34-target-table"><div class="r34-target-head"><span>Record / details</span><span>Duration</span></div><div class="r10-list r10-rows">@foreach($targets[$kind] as $key=>$target)<div class="r10-target"><div><strong>{{ $target['label'] }}</strong>@if($kind==='item'&&isset($target['quantity']))<div class="r10-muted">Quantity: {{ $target['quantity'] }}</div>@endif</div><div><label for="r10-m-{{ $kind }}-{{ $loop->index }}">Warranty months</label><select id="r10-m-{{ $kind }}-{{ $loop->index }}" name="months[{{ $key }}]"><option value="0">Not selected</option>@for($m=1;$m<=120;$m++)<option value="{{ $m }}" @selected(old('warranty_type')===$kind&&(int)(((array)old('months',[]))[$key]??0)===$m)>{{ $m }} {{ $m===1?'month':'months' }}</option>@endfor</select></div></div>@endforeach</div></div>
<label class="r10-confirm"><input type="checkbox" name="confirmation" value="1" required><span>I confirm the chosen durations and package terms for these records. Selected rows become approved customer-visible warranties.</span></label>
<div id="r36-issue-errors-{{ $kind }}" class="r36-warranty-note r36-server-error" role="alert" @if(old('warranty_type')!==$kind || (int)old('job_id')!==(int)$job->id || !$errors->any()) hidden @endif>
@if(old('warranty_type')===$kind && (int)old('job_id')===(int)$job->id && $errors->any())<strong>Warranty not issued. Review the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><p>Review your selected package and durations, then confirm again.</p>@endif
</div>
<div class="r36-warranty-note r36-client-error" data-r36-feedback role="alert" hidden></div>
<p class="r36-warranty-progress" data-r36-progress role="status" hidden></p>
<div class="r10-action"><button type="submit" @disabled($r36EligiblePackages->isEmpty())>Issue {{ $label }}</button></div></form>
@endif</section>
@endforeach
</div>
<section class="r10-card" id="r34-existing"><div class="r11-section-head"><div><h2>Existing warranty cards for this job <span class="r34-count">{{ count($records) }} records</span></h2><p class="r10-muted">Review the saved coverage, dates and approval status.</p></div></div>
@if($records->isEmpty())<div class="r34-empty r10-muted">No saved warranties yet.</div>@else
<div class="r34-existing-scroll" tabindex="0" role="region" aria-label="Existing warranty cards"><table class="r34-existing-table"><thead><tr><th scope="col">Card number</th><th scope="col">Warranty type</th><th scope="col">Covered service / item</th><th scope="col">Serial number</th><th scope="col">Duration</th><th scope="col">Starts on</th><th scope="col">Expires on</th><th scope="col">Status</th></tr></thead><tbody>
@foreach($records as $record)
@php
$snapshot=json_decode($record->terms_snapshot,true)??[];
$r34Status=($snapshot['revoked']??false)?'Revoked':(($snapshot['provisional']??true)?'Pending':'Approved');
@endphp
<tr><td class="r34-id"><strong>CCS-W{{ str_pad($record->id,6,'0',STR_PAD_LEFT) }}</strong></td><td>{{ \App\Services\CcsWarrantyType::label($snapshot,$record->invoice_item_id) }}</td><td>{{ $snapshot['covered_description']??$snapshot['name']??'Warranty' }}@if(!empty($snapshot['name'])&&$snapshot['name']!==($snapshot['covered_description']??$snapshot['name']))<div class="r10-muted">{{ $snapshot['name'] }}</div>@endif</td><td>{{ $snapshot['covered_serial']??'—' }}</td><td>{{ $snapshot['duration_months']??'—' }} months</td><td>{{ $record->starts_on }}</td><td>{{ $record->expires_on??'No date limit' }}</td><td><span class="r34-status {{ strtolower($r34Status) }}">{{ $r34Status }}</span></td></tr>
@endforeach
</tbody></table></div>@endif</section>
@endif
<section class="r10-card r10-panel" id="r10-reminders"><h2>Automatic expiry email reminders</h2><p class="r10-muted">One calendar month, 7 days and 1 day before the expiry date. Only verified customer email addresses receive reminders. The daily server scheduler and existing Gmail authorization must be working.</p><div class="r34-reminder-grid"><div><span>Status</span><strong>{{ $enabled?'Enabled':'Disabled' }}</strong></div>@if(is_array($last))<div><span>Last run</span><strong>{{ $last['at']??'—' }}</strong></div><div><span>Sent cards</span><strong>{{ $last['sent']??0 }}</strong></div><div><span>Review required</span><strong>{{ $last['review']??0 }}</strong></div>@endif</div><form method="POST" action="{{ route('ccs.warranties.reminders') }}" data-ccs-native-submit>@csrf<input type="hidden" name="enabled" value="{{ $enabled?0:1 }}"><button type="submit" class="{{ $enabled?'secondary':'' }}">{{ $enabled?'Disable reminders':'Enable reminders' }}</button></form></section>
</div>
<script id="ccs-r35-warranty-search">
(()=>{
 const root=document.querySelector('.r10-warranty.r11-warranty');
 if(!root||root.dataset.r35Ready==='yes')return;
 root.dataset.r35Ready='yes';
 const labels={service:'Service Warranty',item:'Item Warranty',serial:'Serial Number Warranty'};
 const title=root.querySelector('#r35-warranty-title');
 const typeFields=[...root.querySelectorAll('[data-r35-picker] input[name="warranty_type"]')];
 function selectType(type,updateUrl=true){
   type=Object.prototype.hasOwnProperty.call(labels,type)?type:'';
   const name=labels[type]||'Warranty Types';
   title.textContent=name;document.title=name+' | CCS Solutions';
   for(const field of typeFields)field.value=type;
   for(const tab of root.querySelectorAll('[data-r35-type]')){if(tab.dataset.r35Type===type)tab.setAttribute('aria-current','page');else tab.removeAttribute('aria-current');}
   for(const panel of root.querySelectorAll('.r34-warranty-grid .r10-panel'))panel.classList.toggle('r35-active-panel',type!==''&&panel.id==='r10-'+type);
   if(updateUrl){const url=new URL(location.href);if(type)url.searchParams.set('warranty_type',type);else url.searchParams.delete('warranty_type');if(/^#r10-(service|item|serial)$/.test(url.hash))url.hash='';history.replaceState(history.state,'',url);}
 }
 const legacy=location.hash.match(/^#r10-(service|item|serial)$/);
 selectType(legacy?.[1]||new URLSearchParams(location.search).get('warranty_type')||typeFields[0]?.value||'',Boolean(legacy));
 if(legacy)requestAnimationFrame(()=>window.scrollTo(0,0));
 root.querySelectorAll('[data-r35-type]').forEach(tab=>tab.addEventListener('click',event=>{if(event.button!==0||event.ctrlKey||event.metaKey||event.shiftKey||event.altKey)return;event.preventDefault();selectType(tab.dataset.r35Type);title.scrollIntoView({block:'nearest'});}));
 const norm=v=>String(v??'').normalize('NFKC').toLowerCase().trim();
 const compact=v=>norm(v).replace(/[^\p{L}\p{N}]/gu,'');
 const phone=v=>{let d=String(v??'').replace(/\D/g,'');if(d.startsWith('0094'))d=d.slice(4);else if(d.length===11&&d.startsWith('94'))d=d.slice(2);else if(d.length===10&&d.startsWith('0'))d=d.slice(1);return d;};
 const make=(tag,cls,text)=>{const el=document.createElement(tag);if(cls)el.className=cls;if(text!==undefined)el.textContent=text;return el;};
 const warning=root.querySelector('[data-r34-load-warning]');
 const pickers={};let loading=false;
 const issueButtons=[...root.querySelectorAll('.r34-warranty-grid button[type=submit]')].map(b=>({b,initial:b.disabled}));
 function blocked(){return loading||Object.values(pickers).some(p=>p.dirty||p.select.value!==p.form.dataset.r35Loaded);}
 function refreshGuard(){const pending=blocked();if(warning)warning.hidden=!pending;for(const {b,initial} of issueButtons)b.disabled=initial||pending;const c=pickers.customer,j=pickers.job;if(j){const disabled=j.initialDisabled||loading||Boolean(c&&(c.dirty||c.select.value!==c.form.dataset.r35Loaded));j.input.disabled=disabled;j.toggle.disabled=disabled;if(disabled)j.close(true);} }
 for(const form of root.querySelectorAll('[data-r35-picker]')){
   const select=form.querySelector('select'),box=form.querySelector('.r35-control'),fallback=form.querySelector('.r35-fallback'),label=form.querySelector('label');
   if(!select||!box||!fallback||!label)continue;
   const key=form.dataset.r35Picker;
   const options=Array.from(select.options).filter(o=>o.value).map(o=>({value:o.value,label:o.textContent.trim(),text:norm(o.dataset.search||o.textContent),code:compact(o.dataset.code),plate:compact(o.dataset.plate),phone:phone(o.dataset.phone)}));
   const combo=make('div','r35-combo'),input=make('input'),toggle=make('button','r35-toggle'),list=make('div','r35-list');
   input.id='r35-'+key+'-input';input.type='text';input.autocomplete='off';input.spellcheck=false;input.maxLength=500;input.placeholder=select.dataset.r35Placeholder;input.setAttribute('role','combobox');input.setAttribute('aria-autocomplete','list');input.setAttribute('aria-expanded','false');input.setAttribute('aria-controls','r35-'+key+'-list');
   toggle.type='button';toggle.tabIndex=-1;toggle.setAttribute('aria-label','Open '+(key==='customer'?'customer':'job / vehicle')+' list');toggle.innerHTML='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
   list.id='r35-'+key+'-list';list.setAttribute('role','listbox');list.hidden=true;
   const hint=make('div','r35-hint');hint.id='r35-'+key+'-hint';hint.setAttribute('role','status');hint.setAttribute('aria-live','polite');hint.hidden=true;
   input.setAttribute('aria-describedby',hint.id);
   const selected=()=>options.find(o=>o.value===select.value);
   input.value=selected()?.label||'';input.disabled=toggle.disabled=select.disabled;
   combo.append(input,toggle);box.append(combo,list);form.append(hint);label.htmlFor=input.id;
   select.classList.add('r35-native');select.hidden=true;select.required=false;fallback.hidden=true;
   let matches=[],active=-1;
   const p={form,select,input,toggle,initialDisabled:select.disabled,dirty:false,close};pickers[key]=p;
   function close(restore=false){list.hidden=true;input.setAttribute('aria-expanded','false');input.removeAttribute('aria-activedescendant');active=-1;hint.hidden=true;if(restore){input.value=selected()?.label||'';p.dirty=false;}}
   function find(q){const n=norm(q),c=compact(q),parts=n.split(/\s+/).filter(Boolean),num=/^[+\d\s()-]+$/.test(n)?phone(n):'';
     if(!n)return options;
     const exact=options.filter(o=>(c&&(o.code===c||o.plate===c))||(num.length>=9&&o.phone===num)||n===o.value);
     return exact.length?exact:options.filter(o=>parts.every(t=>o.text.includes(t))||(c&&(o.code.includes(c)||o.plate.includes(c)))||(num&&o.phone.includes(num)));
   }
   function mark(i,scroll=false){active=i;const nodes=list.querySelectorAll('[role=option]');nodes.forEach((node,j)=>node.setAttribute('aria-selected',String(j===i)));if(i>=0&&nodes[i]){input.setAttribute('aria-activedescendant',nodes[i].id);if(scroll)nodes[i].scrollIntoView({block:'nearest'});}else input.removeAttribute('aria-activedescendant');}
   function open(all=false){if(input.disabled||loading)return;const found=find(all?'':input.value);matches=found.slice(0,100);list.replaceChildren();
     if(!matches.length){list.append(make('div','r35-empty','No matching records. Try another search.'));}
     matches.forEach((o,i)=>{const row=make('div','r35-option',o.label);row.id=list.id+'-'+i;row.setAttribute('role','option');row.setAttribute('aria-selected','false');row.addEventListener('mousedown',e=>e.preventDefault());row.addEventListener('click',()=>commit(o));list.append(row);});
     if(found.length>100)list.append(make('div','r35-empty','Showing first 100 matches. Type more to narrow the results.'));
     list.hidden=false;input.setAttribute('aria-expanded','true');hint.textContent=found.length+' matching '+(found.length===1?'record':'records')+'. Use arrow keys and Enter, or click a result.';hint.hidden=false;
     const chosen=all?matches.findIndex(o=>o.value===select.value):-1;mark(matches.length===1?0:chosen);
   }
   function commit(option){if(!option||input.disabled||loading)return;select.value=option.value;input.value=option.label;p.dirty=false;close();if(select.value===form.dataset.r35Loaded){refreshGuard();return;}loading=true;refreshGuard();form.requestSubmit(fallback);}
   input.addEventListener('focus',()=>open(!p.dirty));
   input.addEventListener('input',()=>{p.dirty=true;open();refreshGuard();});
   input.addEventListener('keydown',e=>{
     if(e.isComposing)return;
     if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();if(list.hidden)open(!p.dirty);if(matches.length)mark(active<0?(e.key==='ArrowDown'?0:matches.length-1):(active+(e.key==='ArrowDown'?1:-1)+matches.length)%matches.length,true);}
     else if(e.key==='Enter'){e.preventDefault();if(list.hidden)open(!p.dirty);if(active>=0)commit(matches[active]);else if(matches.length===1)commit(matches[0]);else{hint.hidden=false;hint.textContent='Choose the correct result with the arrow keys or by clicking it.';}}
     else if(e.key==='Escape'){e.preventDefault();close(true);refreshGuard();}
     else if(e.key==='Tab'){close(true);refreshGuard();}
   });
   toggle.addEventListener('mousedown',e=>e.preventDefault());toggle.addEventListener('click',()=>{const wasOpen=!list.hidden;if(wasOpen){close(true);refreshGuard();}else{input.focus();open(!p.dirty);}});
   input.addEventListener('blur',()=>setTimeout(()=>{if(!box.contains(document.activeElement)&&!loading){close(true);refreshGuard();}},120));
   form.addEventListener('submit',e=>{if(!select.value||p.dirty||select.disabled||(key==='job'&&pickers.customer&&(pickers.customer.dirty||pickers.customer.select.value!==pickers.customer.form.dataset.r35Loaded))){e.preventDefault();loading=false;refreshGuard();}});
 }
 root.querySelectorAll('.r34-warranty-grid form').forEach(form=>form.addEventListener('submit',e=>{if(blocked())e.preventDefault();}));
 window.addEventListener('pageshow',()=>{loading=false;refreshGuard();});
 refreshGuard();
})();
</script>
<style id="ccs-r36-warranty-issue-style">
.r10-warranty .r36-warranty-note{border:1px solid #c45248;border-radius:9px;padding:12px;margin:12px 0;color:var(--ink,inherit);background:color-mix(in srgb,#c45248 9%,transparent);font-size:14px;line-height:1.5;overflow-wrap:anywhere}
.r10-warranty .r36-warranty-note strong{display:block;margin-bottom:4px}
.r10-warranty .r36-warranty-note p,.r10-warranty .r36-warranty-note ul{margin:5px 0 8px}
.r10-warranty .r36-warranty-note ul{padding-inline-start:20px}
.r10-warranty .r36-warranty-note[hidden],.r10-warranty .r36-warranty-progress[hidden]{display:none!important}
.r10-warranty .r36-warranty-progress{font-size:14px;margin:8px 0}
.r10-warranty [data-ccs-r36-issue] button[type=submit]:disabled{opacity:.55;cursor:not-allowed}
</style>
@verbatim
<script id="ccs-r36-warranty-issue-feedback">
(()=>{
  'use strict';
  const root=document.querySelector('.r10-warranty.r11-warranty');
  if(!root)return;
  for(const form of root.querySelectorAll('[data-ccs-r36-issue]')){
    if(form.dataset.r36Ready==='1')continue;
    form.dataset.r36Ready='1';
    const button=form.querySelector('button[type=submit]');
    const feedback=form.querySelector('[data-r36-feedback]');
    const progress=form.querySelector('[data-r36-progress]');
    const pkg=form.elements.namedItem('warranty_rule_id');
    const date=form.elements.namedItem('starts_on');
    const mileage=form.elements.namedItem('starting_mileage_km');
    const confirm=form.elements.namedItem('confirmation');
    const months=[...form.querySelectorAll('select[name^="months["]')];
    if(!button||!feedback||!progress||!pkg||!date||!mileage||!confirm)continue;
    let submitting=false,attempted=false;
    function issues(){
      const errors=[];
      if(!pkg.value)errors.push([pkg,'Choose an approved warranty package / terms.']);
      if(!date.value||!date.validity.valid)errors.push([date,'Choose a valid warranty start date.']);
      if(!mileage.validity.valid)errors.push([mileage,'Starting mileage must be a whole number from 0 to 2,000,000 km.']);
      else if(Number(pkg.selectedOptions[0]?.dataset.r36Distance)>0&&mileage.value===''&&(form.dataset.r36DefaultMileage||'')==='')errors.push([mileage,'Enter starting mileage for the selected distance-limited package.']);
      if(!months.some(m=>Number(m.value)>0&&Number(m.value)<=120))errors.push([months[0]||pkg,'Select warranty months for at least one record.']);
      if(!confirm.checked)errors.push([confirm,'Tick the confirmation checkbox to approve these warranty terms and durations.']);
      return errors;
    }
    function render(errors){
      feedback.replaceChildren();feedback.hidden=errors.length===0;
      if(!errors.length)return;
      const title=document.createElement('strong');title.textContent='Warranty not issued. Complete these fields:';
      const list=document.createElement('ul');
      for(const [,message] of errors){const li=document.createElement('li');li.textContent=message;list.append(li);}
      feedback.append(title,list);
    }
    function validate(event,focus){
      attempted=true;const errors=issues();render(errors);
      if(!errors.length)return true;
      event.preventDefault();
      if(focus)errors[0][0]?.focus();
      return false;
    }
    // Keep native required controls, CSRF, existing customer/job picker guard and
    // server-side approval/overlap checks. Never issue or confirm automatically.
    button.addEventListener('click',e=>{if(submitting){e.preventDefault();return;}validate(e,true);});
    form.addEventListener('invalid',()=>{attempted=true;render(issues());},true);
    for(const name of ['input','change'])form.addEventListener(name,()=>{if(attempted&&!submitting)render(issues());});
    form.addEventListener('submit',e=>{
      if(submitting){e.preventDefault();return;}
      if(e.defaultPrevented){progress.textContent='Finish selecting the customer and job before issuing.';progress.hidden=false;return;}
      if(!validate(e,true))return;
      submitting=true;progress.textContent='Submitting warranty for server approval...';progress.hidden=false;
    });
    window.addEventListener('pageshow',()=>{submitting=false;progress.hidden=true;});
  }
})();
</script>
@endverbatim
@endsection
