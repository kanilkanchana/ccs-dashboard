@if(auth()->user() && app(\App\Services\CcsAdministration::class)->owner(auth()->user()))
@php
    $seasonalR2=app(\App\Services\CcsSeasonalR2::class)->read();
    $santaR2=is_array($seasonalR2['santa']??null)?$seasonalR2['santa']:[];
    $seasonalOnR2=($seasonalR2['enabled']??false)===true && !($seasonalR2['emergencyOff']??false);
    $santaOnR2=($santaR2['enabled']??true)===true;
    $seasonManualR22=($seasonalR2['mode']??'automatic')==='manual';
    $seasonIdR22=$seasonalR2['manual']['id']??'christmas';
    if(!is_string($seasonIdR22)||!isset(\App\Services\CcsSeasonalR2::SEASONS[$seasonIdR22])) $seasonIdR22='christmas';
    $manualR21=($santaR2['mode']??'automatic')==='manual';
@endphp
<section class="wc25-card" id="ccs-seasonal-r2" aria-labelledby="ccs-seasonal-r2-title">
<style>
#ccsPageContent #ccs-seasonal-r2 .season-r22-control{display:grid;gap:12px;padding:15px;border:1px solid var(--wc-line);border-radius:10px;background:var(--wc-bg)}
#ccsPageContent #ccs-seasonal-r2 .season-r22-picker{display:grid;gap:10px}
#ccsPageContent #ccs-seasonal-r2 .season-r22-options{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,180px),1fr));gap:8px;border:0;margin:0;padding:0}
#ccsPageContent #ccs-seasonal-r2 .season-r22-options legend{font-size:13px;font-weight:700;margin-bottom:8px}
#ccsPageContent #ccs-seasonal-r2 .season-r22-choice{display:flex;align-items:center;gap:8px;min-height:44px;padding:9px 10px;border:1px solid var(--wc-line);border-radius:8px;background:var(--wc-panel);color:var(--wc-text);cursor:pointer;font-size:13px}
#ccsPageContent #ccs-seasonal-r2 .season-r22-choice input[type=radio]{appearance:auto!important;width:16px!important;height:16px!important;min-height:0!important;padding:0!important;margin:0!important;accent-color:var(--wc-accent);flex:none}
#ccsPageContent #ccs-seasonal-r2 .season-r22-choice:has(input:checked){border-color:var(--wc-accent);color:var(--wc-accent)}
#ccsPageContent #ccs-seasonal-r2 .season-r22-control .season-r22-on{display:none}
#ccsPageContent #ccs-seasonal-r2 .season-r22-control:has(#ccs-season-manual-r22:checked) .season-r22-on{display:inline-flex}
#ccsPageContent #ccs-seasonal-r2 .season-r22-control:has(#ccs-season-manual-r22:checked) .season-r22-off{display:none}
#ccsPageContent #ccs-seasonal-r2 .season-r22-control:has(#ccs-season-manual-r22:not(:checked)) .season-r22-picker{display:none}
#ccsPageContent #ccs-seasonal-r2 .santa-r2-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,170px),1fr));gap:12px}
#ccsPageContent #ccs-seasonal-r2 .santa-r2-toggles{display:flex;gap:18px;flex-wrap:wrap;padding:12px;border:1px solid var(--wc-line);border-radius:8px;background:var(--wc-bg)}
#ccsPageContent #ccs-seasonal-r2 .santa-r2-form{display:grid;gap:15px}
#ccsPageContent #ccs-seasonal-r2 .santa-r21-mode{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:12px;border:1px solid var(--wc-line);border-radius:8px;background:var(--wc-bg)}
#ccsPageContent #ccs-seasonal-r2 .santa-r21-mode strong{margin-right:auto}
#ccsPageContent #ccs-seasonal-r2 .santa-r21-selected{border-color:var(--wc-accent);color:var(--wc-accent)}
#ccsPageContent #ccs-seasonal-r2 .santa-r2-note{padding:10px 12px;border:1px solid var(--wc-line);border-radius:8px;line-height:1.45}
#ccsPageContent #ccs-seasonal-r2 .santa-r2-error{border-color:#d96b72;color:#d96b72}
#ccsPageContent #ccs-seasonal-r2 .santa-r2-flight{border-color:var(--wc-accent);color:var(--wc-text)}
</style>
<div class="wc25-head"><div><h2 id="ccs-seasonal-r2-title">Seasonal effects</h2><p class="wc25-muted">Public website &middot; ccssolutions.lk &middot; Asia/Colombo festival calendar</p></div><span class="wc25-pill" data-on="{{ $seasonalOnR2?'true':'false' }}">{{ $seasonalOnR2?'Enabled':'Disabled' }}</span></div>
@if(session('ccs_seasonal_error'))<p class="santa-r2-note santa-r2-error" role="alert">{{ session('ccs_seasonal_error') }}</p>@endif
@if(session('ccs_seasonal_success'))<p class="santa-r2-note" role="status">{{ session('ccs_seasonal_success') }}</p>@endif
@if($seasonalR2===null)
<p class="santa-r2-note" role="alert">Seasonal engine configuration unavailable. Check the R2.5 installation.</p>
@else
<form class="santa-r2-form" id="ccs-seasonal-r2-form" action="{{ route('ccs.settings.website.seasonal.save') }}" method="POST" data-ccs-native-submit autocomplete="off">
@csrf
<div class="wc25-actions"><a class="wc25-btn" href="#ccs-seasonal-master-r2">Effects ON/OFF</a><a class="wc25-btn" href="#ccs-season-selector-r25">Season selection</a><a class="wc25-btn" href="#ccs-santa-timing-r25">Santa timing</a></div>
<div class="santa-r2-toggles">
<input type="hidden" name="seasonal_enabled" value="0"><label class="wc25-switch"><input type="checkbox" name="seasonal_enabled" value="1" id="ccs-seasonal-master-r2" @checked($seasonalOnR2)>All seasonal effects</label>
<input type="hidden" name="santa_enabled" value="0"><label class="wc25-switch"><input type="checkbox" name="santa_enabled" value="1" id="ccs-santa-on-r2" @checked($santaOnR2)>Santa flight</label>
</div>
<div class="season-r22-control" id="ccs-season-selector-r25">
<div class="wc25-head"><div><h2>Season selection</h2><p class="wc25-muted">Saved mode: {{ $seasonManualR22 ? 'Manual mode ON - '.(\App\Services\CcsSeasonalR2::SEASONS[$seasonIdR22]) : 'Automatic calendar ON' }}</p></div><div class="wc25-actions"><span class="wc25-pill season-r22-on" data-on="true">Manual mode ON</span><span class="wc25-pill season-r22-off" data-on="true">Automatic mode ON</span><input type="hidden" name="season_manual" value="0"><label class="wc25-switch"><input type="checkbox" id="ccs-season-manual-r22" name="season_manual" value="1" @checked($seasonManualR22)>Manual season</label></div></div>
<div class="season-r22-picker"><fieldset class="season-r22-options"><legend>Select season</legend>@foreach(\App\Services\CcsSeasonalR2::SEASONS as $id=>$label)<label class="season-r22-choice"><input type="radio" name="season_id" value="{{ $id }}" @checked($seasonIdR22===$id) required><span>{{ $label }}</span></label>@endforeach</fieldset><p class="wc25-muted">Choose one of the 13 available seasons. Manual mode overrides automatic festival dates until switched off. Save animation settings to publish your selection. Turning Manual season OFF restores the automatic calendar.</p></div>
<p class="wc25-muted">Master seasonal switch and visitor motion preferences always take priority. Santa flight controls below apply only to Christmas. Decorations keep fixed positions during scrolling; the national flag is included for Independence Day. Easter and World Environment Day have been removed.</p>
</div>
<input type="hidden" name="santa_mode" value="{{ $manualR21?'manual':'automatic' }}">
<div class="santa-r21-mode" id="ccs-santa-timing-r25"><h2 style="flex-basis:100%">Santa timing &amp; automatic repeat</h2><strong>Saved flight mode: <span class="wc25-pill" data-on="true">{{ $manualR21?'Manual':'Automatic repeat' }}</span></strong><span class="wc25-muted">Enter your password, then choose a mode below.</span></div>
<div class="santa-r2-grid">

<label class="wc25-label">First delay (seconds)<input type="number" name="santa_delay" min="0" max="120" step="1" value="{{ (int)($santaR2['firstDelay']??4) }}" required></label>
<label class="wc25-label">Repeat gap (seconds)<input type="number" name="santa_interval" min="5" max="900" step="1" value="{{ (int)($santaR2['interval']??25) }}" required></label>
<label class="wc25-label">Flight duration (seconds)<input type="number" name="santa_duration" min="4" max="30" step="1" value="{{ (int)($santaR2['duration']??8) }}" required></label>
</div>
<p class="wc25-muted">Auto: repeats after the saved gap on visible, unobstructed Christmas pages. Santa manual: select Save Santa Manual, or press Manual + Fly now to save Manual and launch in one step (2-minute request window). The selected season, visitor opt-out and reduced-motion preference always take priority. Turning Santa off leaves snowfall and other seasonal effects running.</p>
<label class="wc25-label">Current owner password<input type="password" name="current_password" maxlength="200" autocomplete="current-password" required></label>
<div class="wc25-actions"><button class="wc25-btn primary" type="submit" name="intent" value="save">Save animation settings</button><button class="wc25-btn {{ !$manualR21?'santa-r21-selected':'' }}" type="submit" name="intent" value="automatic">Automatic repeat — save</button><button class="wc25-btn {{ $manualR21?'santa-r21-selected':'' }}" type="submit" name="intent" value="manual">Manual — save</button><button class="wc25-btn santa-r2-flight" type="submit" name="intent" value="fly">Manual + Fly now</button><a class="wc25-btn" href="https://ccssolutions.lk/" target="_blank" rel="noopener noreferrer">Open public website</a></div>
</form>
@endif
</section>
@endif
