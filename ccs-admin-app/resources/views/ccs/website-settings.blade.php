@extends('ccs.layout')
@section('title', __('Website Connection'))
@section('body-class','ccs-directory-page')
@section('content')
{{-- R47 settings navigation context --}}
<style id="ccs-r25-connection-style">
#ccsPageContent .wc25{--wc-line:var(--line,#303237);--wc-panel:var(--panel,#191a1f);--wc-bg:var(--bg,#101114);--wc-text:var(--ink,#edf0f5);--wc-muted:var(--muted,#a4aab6);--wc-accent:var(--accent,#f97316);min-width:0;display:grid;gap:18px;padding:clamp(8px,1.5vw,18px);color:var(--wc-text);container-type:inline-size}
#ccsPageContent .wc25 *{min-width:0;box-sizing:border-box}
#ccsPageContent .wc25 :is(h1,h2,p){margin:0}
#ccsPageContent .wc25 h1{font-size:clamp(24px,2.4vw,31px);font-weight:750;letter-spacing:-.025em}
#ccsPageContent .wc25 h2{font-size:17px;font-weight:700;line-height:1.4}
#ccsPageContent .wc25 .wc25-head{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
#ccsPageContent .wc25 .wc25-muted{color:var(--wc-muted);font-size:13px;line-height:1.5}
#ccsPageContent .wc25 .wc25-layout{display:grid;grid-template-columns:minmax(0,1.8fr) minmax(260px,1fr);gap:16px;align-items:start}
#ccsPageContent .wc25 .wc25-stack{display:grid;gap:16px;min-width:0}
#ccsPageContent .wc25 .wc25-card{padding:20px;background:var(--wc-panel);border:1px solid var(--wc-line);border-radius:13px;display:grid;gap:16px;min-width:0}
#ccsPageContent .wc25 .wc25-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
#ccsPageContent .wc25 .wc25-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:40px;padding:9px 13px;border-radius:8px;background:var(--wc-panel);border:1px solid var(--wc-line);color:var(--wc-text);font-size:13px;font-weight:650;line-height:1.3;cursor:pointer}
#ccsPageContent .wc25 .wc25-btn.primary{background:var(--wc-accent);border-color:var(--wc-accent);color:#fff}
#ccsPageContent .wc25 .wc25-btn:hover{border-color:var(--wc-accent)}
#ccsPageContent .wc25 .wc25-btn.remove{color:#d96b72}
#ccsPageContent .wc25 .wc25-icon{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;flex:none}
#ccsPageContent .wc25 .wc25-label{display:grid;gap:7px;font-size:12px;color:var(--wc-muted);font-weight:650;margin:0}
#ccsPageContent .wc25 input:not([type=checkbox]):not([type=hidden]){min-height:42px;width:100%;max-width:none;border-radius:8px;border:1px solid var(--wc-line);padding:10px 12px;background:var(--wc-bg);color:var(--wc-text);font-size:13px}
#ccsPageContent .wc25 .wc25-origin-grid{display:grid;gap:9px}
#ccsPageContent .wc25 .wc25-origin-row{display:grid;grid-template-columns:minmax(0,1fr) auto auto;align-items:center;gap:8px;padding:12px;border:1px solid var(--wc-line);background:var(--wc-bg);border-radius:9px}
#ccsPageContent .wc25 .wc25-origin-row .wc25-btn{min-height:36px;padding:8px;font-size:12px}
#ccsPageContent .wc25 .wc25-origin-row input[type=url]{font-family:ui-monospace,Consolas,monospace;min-height:38px!important;font-size:12px!important}
#ccsPageContent .wc25 .wc25-switch{display:inline-flex;align-items:center;gap:7px;font-size:12px;font-weight:650;color:var(--wc-text);cursor:pointer;white-space:nowrap;margin:0}
#ccsPageContent .wc25 .wc25-switch input{appearance:none!important;position:relative;width:36px!important;height:21px!important;min-height:0!important;margin:0!important;border:1px solid var(--wc-line);border-radius:20px;background:var(--wc-muted);cursor:pointer;flex:none;padding:0!important}
#ccsPageContent .wc25 .wc25-switch input:checked{background:#159366;border-color:#159366}
#ccsPageContent .wc25 .wc25-switch input:before{content:'';position:absolute;left:2px;top:2px;width:15px;height:15px;background:white;border-radius:50%;transition:transform .16s ease}
#ccsPageContent .wc25 .wc25-switch input:checked:before{transform:translateX(15px)}
#ccsPageContent .wc25 .wc25-switch input:focus-visible{outline:2px solid var(--wc-accent);outline-offset:3px}
#ccsPageContent .wc25 .wc25-pill{font-size:12px;border:1px solid var(--wc-line);border-radius:6px;padding:4px 8px;color:var(--wc-muted);display:inline-flex;justify-self:start}
#ccsPageContent .wc25 .wc25-pill[data-on=true]{color:var(--green,#169865)}
#ccsPageContent .wc25 .wc25-meta{display:grid;gap:12px;margin:0}
#ccsPageContent .wc25 .wc25-meta>div{border-bottom:1px solid var(--wc-line);padding-bottom:12px}
#ccsPageContent .wc25 .wc25-meta>div:last-child{border:0;padding:0}
#ccsPageContent .wc25 .wc25-meta dt{color:var(--wc-muted);font-size:12px;margin-bottom:5px}
#ccsPageContent .wc25 .wc25-meta dd{font-size:14px;font-weight:650;margin:0;overflow-wrap:anywhere}
@media(max-width:1250px){#ccsPageContent .wc25 .wc25-layout{grid-template-columns:minmax(0,1fr)}}
@media(max-width:700px){#ccsPageContent .wc25 .wc25-origin-row{grid-template-columns:minmax(0,1fr) auto}#ccsPageContent .wc25 .wc25-origin-row>label:first-child{grid-column:1/-1}}
@media(max-width:450px){#ccsPageContent .wc25 .wc25-card{padding:15px}#ccsPageContent .wc25{padding:5px}#ccsPageContent .wc25 .wc25-origin-row{grid-template-columns:1fr}#ccsPageContent .wc25 .wc25-origin-row>label:first-child{grid-column:auto}}
@container (max-width:900px){#ccsPageContent .wc25 .wc25-layout{grid-template-columns:minmax(0,1fr)}}
@container (max-width:640px){#ccsPageContent .wc25 .wc25-origin-row{grid-template-columns:minmax(0,1fr) auto}#ccsPageContent .wc25 .wc25-origin-row>label:first-child{grid-column:1/-1}}
@container (max-width:370px){#ccsPageContent .wc25 .wc25-origin-row{grid-template-columns:1fr}#ccsPageContent .wc25 .wc25-origin-row>label:first-child{grid-column:auto}}
</style>
<div class="wc25">
    <header class="wc25-head"><div><h1>{{ __('Website Connection') }}</h1><p class="wc25-muted">{{ __('Manage the websites allowed to connect to your dashboard.') }}</p></div><a class="wc25-btn" href="{{ route('ccs.website.index',['ccs_settings'=>'1']) }}">{{ __('Website Requests') }}</a></header>
    
{{-- CCS_UI_CMS_R1_EFFECTS_LINK BEGIN --}}
@if(auth()->user() && app(\App\Services\CcsAdministration::class)->owner(auth()->user()))
    @if(\Illuminate\Support\Facades\Route::has('ccs.website.content.effects'))
        <div class="wc25-actions"><a class="wc25-btn" href="{{ url('/ccs/website-content/effects') }}">{{ __('Manage seasonal effects in Website Content') }}</a></div>
    @endif
@endif
{{-- CCS_UI_CMS_R1_EFFECTS_LINK END --}}

@if(!$ready)<section class="wc25-card"><p>{{ __('Run the website migration before saving.') }}</p></section>
    @else
    @php
        $activeOrigins = $values['origins'];
        $disabledOrigins = $values['disabled_origins'] ?? [];
        $originRows = array_merge(array_map(fn($url)=>['url'=>$url,'active'=>1],$activeOrigins),array_map(fn($url)=>['url'=>$url,'active'=>0],$disabledOrigins));
        if(session()->hasOldInput('origin_rows_present')) {
            $oldRows=old('origin_rows',[]);
            if(is_array($oldRows)) $originRows=array_values(array_filter(array_slice($oldRows,0,40),fn($row)=>is_array($row)&&is_string($row['url']??null)));
        }
    @endphp
    <form method="POST" id="wc25-form" action="{{ route('ccs.settings.website.save') }}" autocomplete="off" data-input-english data-ccs-native-submit>
        @csrf
        <input type="hidden" name="origin_rows_present" value="1">
        <input type="hidden" name="settings_version" value="{{ old('settings_version',hash('sha256',json_encode([$values['enabled'],$activeOrigins,$disabledOrigins,$values['origin_timing']??[]]))) }}">
        <div class="wc25-layout">
            <div class="wc25-stack">
                <section class="wc25-card">
                    <div class="wc25-head"><div><h2>{{ __('Public website connection') }}</h2><p class="wc25-muted">{{ __('Accept website forms and configured record lookups.') }}</p></div><label class="wc25-switch"><input type="checkbox" name="enabled" value="1" id="wc25-enabled" @checked(old('origin_rows_present')?old('enabled',false):$values['enabled'])><span id="wc25-master-label">{{ __('Enabled') }}</span></label></div>
                    <p class="wc25-muted">{{ __('Submissions enter Website Requests. A staff review saves or links the customer; vehicles, jobs and warranty claims still require staff action.') }}</p>
                </section>
                <section class="wc25-card" aria-labelledby="wc25-origins-title">
                    <div class="wc25-head"><div><h2 id="wc25-origins-title">{{ __('Allowed website origins') }}</h2><p class="wc25-muted">{{ __('Edit, temporarily disable or remove origins. Save to apply changes.') }}</p></div><button class="wc25-btn" type="button" id="wc25-add"><svg class="wc25-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>{{ __('Add website') }}</button></div>
                    <div class="wc25-origin-grid" id="wc25-rows">
                        @foreach($originRows as $i=>$row)
                        <div class="wc25-origin-row" data-origin-row>
                            <label class="wc25-label">{{ __('Website URL') }}<input type="url" name="origin_rows[{{ $i }}][url]" value="{{ $row['url'] }}" required maxlength="255" placeholder="https://example.com" data-origin-url></label>
                            <label class="wc25-switch"><input type="checkbox" name="origin_rows[{{ $i }}][active]" value="1" @checked(!empty($row['active'])) data-origin-active><span data-origin-label>{{ __('Enabled') }}</span></label>
                            <div class="wc25-actions"><button type="button" class="wc25-btn" data-origin-edit title="{{ __('Edit website') }}"><svg class="wc25-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 6.5l4 4M4 20l4.5-1 11-11a2.8 2.8 0 0 0-4-4l-11 11L4 20z"/></svg>{{ __('Edit') }}</button><button type="button" class="wc25-btn remove" data-origin-delete title="{{ __('Remove website') }}"><svg class="wc25-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13M10 10v7m4-7v7"/></svg>{{ __('Delete') }}</button></div>
<div class="r45-origin-timing"><label class="wc25-label">{{ __('Check requests (minutes)') }}<input type="number" min="0" max="60" step="1" required data-r45-scan name="origin_rows[{{ $i }}][scan]" value="{{ $row['scan'] ?? ($values['origin_timing'][$row['url']]['scan'] ?? 2) }}"></label><label class="wc25-label">{{ __('Refresh interval (minutes)') }}<input type="number" min="0" max="60" step="1" required data-r45-refresh name="origin_rows[{{ $i }}][refresh]" value="{{ $row['refresh'] ?? ($values['origin_timing'][$row['url']]['refresh'] ?? 2) }}"></label><p class="wc25-muted">{{ __('0 = off. Checks read submitted requests; visible reload waits until the workspace is inactive.') }}</p></div>
                        </div>
                        @endforeach
                    </div>
                    <template id="wc25-row-template"><div class="wc25-origin-row" data-origin-row><label class="wc25-label">{{ __('Website URL') }}<input type="url" data-origin-url required maxlength="255" placeholder="https://example.com"></label><label class="wc25-switch"><input type="checkbox" value="1" checked data-origin-active><span data-origin-label>{{ __('Enabled') }}</span></label><div class="wc25-actions"><button class="wc25-btn" type="button" data-origin-edit>{{ __('Edit') }}</button><button class="wc25-btn remove" type="button" data-origin-delete>{{ __('Delete') }}</button></div><div class="r45-origin-timing"><label class="wc25-label">{{ __('Check requests (minutes)') }}<input type="number" min="0" max="60" step="1" required data-r45-scan value="2"></label><label class="wc25-label">{{ __('Refresh interval (minutes)') }}<input type="number" min="0" max="60" step="1" required data-r45-refresh value="2"></label><p class="wc25-muted">{{ __('0 = off. Checks read submitted requests; visible reload waits until the workspace is inactive.') }}</p></div>
</div></template>
                    <p id="wc25-empty" class="wc25-muted" @if(count($originRows)) hidden @endif>{{ __('No website origins. Add a website to allow its connection.') }}</p>
                    <p class="wc25-muted">{{ __('Use an exact HTTPS origin, e.g. https://ccssolutions.lk. Do not include a path, trailing slash or API key. Disabled websites are excluded from the active allowlist.') }}</p>
                    @error('origins')<p role="alert">{{ $message }}</p>@enderror
                </section>
            </div>
            <div class="wc25-stack">
                <section class="wc25-card"><h2>{{ __('Connection summary') }}</h2><dl class="wc25-meta"><div><dt>{{ __('Saved connection') }}</dt><dd><span class="wc25-pill" data-on="{{ $values['enabled']?'true':'false' }}">{{ $values['enabled']?__('Enabled'):__('Disabled') }}</span></dd></div><div><dt>{{ __('Allowed origins') }}</dt><dd id="wc25-count">{{ count($activeOrigins) }}</dd></div><div><dt>{{ __('Disabled origins') }}</dt><dd id="wc25-disabled-count">{{ count($disabledOrigins) }}</dd></div><div><dt>{{ __('Public lookup mode') }}</dt><dd>{{ $values['lookup_mode'] }}</dd><p class="wc25-muted">{{ __('Managed in Developer → Website Controls.') }}</p></div></dl></section>
                <section class="wc25-card"><h2>{{ __('Save changes') }}</h2><p class="wc25-muted">{{ __('Confirm your owner password before applying connection changes.') }}</p><label class="wc25-label">{{ __('Current owner password') }}<input name="current_password" type="password" required maxlength="200" autocomplete="current-password"></label>@error('settings')<p role="alert">{{ $message }}</p>@enderror<div class="wc25-actions"><button class="wc25-btn primary" type="submit">{{ __('Save connection') }}</button><a class="wc25-btn" href="{{ route('ccs.settings.website.index') }}">{{ __('Reset') }}</a></div><p class="wc25-muted">{{ __('Deleting or disabling an origin can stop that website from submitting new requests. Existing customer records are not deleted.') }}</p></section>
            </div>
        </div>
    </form>
    <script>
    (()=>{
        const form=document.getElementById('wc25-form'),rows=document.getElementById('wc25-rows'),tpl=document.getElementById('wc25-row-template'),add=document.getElementById('wc25-add'),master=document.getElementById('wc25-enabled');
        if(!form||!rows||!tpl||!add||!master)return;
        let next=rows.querySelectorAll('[data-origin-row]').length;
        const enabled={{ \Illuminate\Support\Js::from(__('Enabled')) }},disabled={{ \Illuminate\Support\Js::from(__('Disabled')) }};
        const sync=()=>{const list=[...rows.querySelectorAll('[data-origin-row]')];let count=0;for(const row of list){const on=row.querySelector('[data-origin-active]').checked;count+=Number(on);row.querySelector('[data-origin-label]').textContent=on?enabled:disabled;}document.getElementById('wc25-master-label').textContent=master.checked?enabled:disabled;document.getElementById('wc25-count').textContent=count;document.getElementById('wc25-disabled-count').textContent=list.length-count;document.getElementById('wc25-empty').hidden=list.length!==0;add.disabled=list.length>=40;};
        add.addEventListener('click',()=>{if(rows.querySelectorAll('[data-origin-row]').length>=40)return;const row=tpl.content.firstElementChild.cloneNode(true),url=row.querySelector('[data-origin-url]'),on=row.querySelector('[data-origin-active]');url.name=`origin_rows[${next}][url]`;on.name=`origin_rows[${next}][active]`;row.querySelector('[data-r45-scan]').name=`origin_rows[${next}][scan]`;row.querySelector('[data-r45-refresh]').name=`origin_rows[${next}][refresh]`;next++;rows.append(row);sync();url.focus();});
        rows.addEventListener('click',event=>{const button=event.target.closest('button');if(!button)return;const row=button.closest('[data-origin-row]');if(!row)return;if(button.hasAttribute('data-origin-edit')){const input=row.querySelector('[data-origin-url]');input.focus();input.select();}if(button.hasAttribute('data-origin-delete')&&window.confirm({{ \Illuminate\Support\Js::from(__('Remove this website from the list? Save connection to apply.')) }})){row.remove();sync();add.focus();}});
        rows.addEventListener('change',sync);master.addEventListener('change',sync);sync();
    })();
    </script>
    @endif
</div>
@endsection
