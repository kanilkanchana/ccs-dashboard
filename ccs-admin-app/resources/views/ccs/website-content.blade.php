@extends('ccs.layout')
@section('title','Website Content')
@section('body-class','ccs-cms-layout')
@section('content')
@php
$kinds=\App\Services\CcsWebsiteContent::KINDS;$data=$editing?->data??[];
$value=fn($key,$default='')=>old($key,$data[$key]??$default);
@endphp
<style>
.cms-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.cms-tabs{display:flex;gap:8px;flex-wrap:wrap;margin:16px 0}.cms-tabs a{padding:12px 16px;border:1px solid var(--t-border,#29414e);border-radius:9px}.cms-tabs a[aria-current=page]{background:var(--t-button,#ffd129);color:var(--t-button-ink,#111)}.cms-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,280px),1fr));gap:16px}.cms-card{padding:0!important;overflow:hidden;margin:0!important;min-width:0}.cms-photo{width:100%;height:190px;object-fit:contain;background:#071117}.cms-card-body{padding:16px}.cms-card h2{font-size:17px;margin:8px 0;overflow-wrap:anywhere}.cms-status{padding:4px 9px;border-radius:20px;background:#164b3d;color:#b7ffe4;font-size:12px}.cms-status.off{background:#523b28;color:#ffe3bc}.cms-card .actions{margin-top:16px;gap:8px}.cms-card p{overflow-wrap:anywhere}.cms-editor{margin:16px 0}.cms-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.cms-fields .wide{grid-column:1/-1}.cms-editor input[type=checkbox]{width:auto}.cms-editor textarea{min-height:95px}.cms-guide{font-size:12px;color:var(--t-muted,#a9becd)}.cms-filter{margin:12px 0}.cms-filter input{max-width:460px}.cms-card small{display:block}.cms-card[hidden]{display:none!important}@media(max-width:650px){.cms-fields{grid-template-columns:1fr}.cms-photo{height:170px}.cms-head .btn{width:100%;text-align:center}}
</style>
@if(session('success'))<div class="cms-feedback" role="status">{{ session('success') }}</div>@endif
@if($errors->any() && !($editing || request()->boolean('new')))<div class="cms-feedback cms-feedback-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="cms-head"><div><h1>{{ __('Website Content') }}</h1><p class="muted">Ads, car models, videos and offers shown on the public website.</p></div><a class="btn" href="{{ route('ccs.website.content',['kind'=>$kind,'new'=>1]) }}#content-form">+ Add {{ ['ads'=>'Advertisement','models'=>'Car Model','videos'=>'Video','offers'=>'Offer'][$kind] }}</a></div>
@php
$activeCount = $rows->where('active',true)->count();
$latest = $rows->max('updated_at');
@endphp
<section class="cms-kpis" aria-label="Content summary">
<div><small>Total {{ $kind === 'ads' ? 'Ads' : $kinds[$kind] }}</small><strong>{{ $rows->count() }}</strong><small>All records</small></div>
<div><small>{{ __('Active') }}</small><strong>{{ $activeCount }}</strong><small>Visible on the website</small></div>
<div><small>{{ __('Disabled') }}</small><strong>{{ $rows->count() - $activeCount }}</strong><small>Hidden from the website</small></div>
<div><small>Last Updated</small><strong>{{ $latest ? \Illuminate\Support\Carbon::parse($latest)->format('M j, Y') : '—' }}</strong><small>Most recent change</small></div>
</section>
<nav class="cms-tabs" aria-label="Website content categories">@foreach($kinds as $key=>$label)<a href="{{ route('ccs.website.content',['kind'=>$key]) }}" @if($key===$kind) aria-current="page" @endif>{{ $key === 'ads' ? 'All Ads'.($kind === 'ads' ? ' ('.$rows->count().')' : '') : $label }}</a>@endforeach
{{-- CCS_UI_CMS_R1_EFFECTS_TAB BEGIN --}}
@if(auth()->user() && app(\App\Services\CcsAdministration::class)->owner(auth()->user()))
    @if(\Illuminate\Support\Facades\Route::has('ccs.website.content.effects'))
        <a href="{{ url('/ccs/website-content/effects') }}">{{ __('Effects') }}</a>
    @else
        <span class="muted" title="Effects route is not registered">{{ __('Effects unavailable') }}</span>
    @endif
@endif
{{-- CCS_UI_CMS_R1_EFFECTS_TAB END --}}
</nav>
@if($kind==='videos')
<div class="actions" style="margin:0 0 10px">
    <a class="btn" href="{{ route('ccs.website.content',['kind'=>'videos','new'=>1]) }}#content-form">Add Video by URL</a>
</div>
<details class="card" style="margin-bottom:10px"><summary>Facebook Video Sync</summary>@include('ccs.partials.facebook-sync')</details>
@endif
<details class="card cms-editor" id="content-form" @if($editing||request()->boolean('new')||old('title')) open @endif><summary><span>{{ $editing?'Edit card':'Add a new card' }}</span><small>{{ $editing?'Update details and visibility':'Create and publish website content' }}</small></summary>
<form data-ccs-cms-save data-ccs-native-submit method="POST" enctype="multipart/form-data" action="{{ route('ccs.website.content.save') }}">@csrf
@if($errors->any())
<div role="alert" style="border:1px solid #bf6b66;padding:12px;margin-bottom:12px;border-radius:8px">
<strong>Could not save the website card</strong>
<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
<input type="hidden" name="kind" value="{{ $kind }}">@if($editing)<input type="hidden" name="id" value="{{ $editing->id }}"><input type="hidden" name="revision" value="{{ $editing->revision }}">@endif
<div class="cms-fields">
<div><label for="cms-title">Title / card name *</label><input id="cms-title" name="title" required maxlength="180" value="{{ old('title',$editing?->title??'') }}"></div>
<div><label for="cms-order">Display order</label><input id="cms-order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order',$editing?->sort_order??0) }}"></div>
<div class="wide"><label><input name="active" type="hidden" value="0"><input name="active" type="checkbox" value="1" @checked(old('active',$editing?->active??true))> Active — visible on the website</label></div>
@if($kind==='models')
@foreach(['make'=>'Make / brand','model'=>'Model name','code'=>'Model / chassis code'] as $field=>$label)<div><label for="cms-{{ $field }}">{{ $label }} *</label><input id="cms-{{ $field }}" name="{{ $field }}" required maxlength="120" value="{{ $value($field) }}"></div>@endforeach
<div><label for="cms-type">Vehicle type</label><select id="cms-type" name="type">@foreach(['EV', 'HEV', 'HEV / PHEV', 'HEV/PHEV', 'ICE', 'IMA', 'IMA / HEV', 'IMA / i-DCD / HEV', 'MHEV', 'MHEV/HEV', 'PHEV', 'SERIES HEV', 'Series hybrid', 'Mild hybrid', 'Plug-in hybrid', 'e:HEV', 'i-DCD', 'i-DCD / e:HEV'] as $type)<option @selected($value('type','HEV')===$type)>{{ $type }}</option>@endforeach</select></div>
@endif
@if($kind==='videos')
<div><label for="cms-platform">Video source *</label><select id="cms-platform" name="platform">@foreach(['video'=>'Direct video / upload','facebook'=>'Facebook','instagram'=>'Instagram','tiktok'=>'TikTok','youtube'=>'YouTube'] as $code=>$label)<option value="{{ $code }}" @selected(strtolower($value('platform','video'))===$code)>{{ $label }}</option>@endforeach</select></div>
<div><label for="cms-url">Video URL (manual entry)</label><input id="cms-url" name="url" type="url" maxlength="1500" value="{{ $value('url') }}" placeholder="https://..."><small class="cms-guide">Paste the original public video/reel link. Embed HTML is not needed.</small></div>
<div class="wide"><label for="cms-video">Or upload MP4 / WebM (Direct video only)</label><input id="cms-video" name="video" type="file" accept="video/mp4,video/webm"><small class="cms-guide">Up to 100 MB, subject to your hosting upload limit. Use an HTTPS video URL for larger files.</small></div>
@endif
<div><label for="cms-image">{{ $kind==='videos'?'Thumbnail':'Image' }} upload</label><input id="cms-image" name="image" type="file" accept="image/jpeg,image/png,image/webp,image/avif"><small class="cms-guide">JPG, PNG, WebP, AVIF; up to 10 MB. Existing file is retained when left empty.</small></div>
<div><label for="cms-image-url">Or new HTTPS image URL</label><input id="cms-image-url" name="image_url" type="url" maxlength="1500" value="{{ old('image_url','') }}" placeholder="https://..."><small class="cms-guide">Leave blank to retain the current image and full-size original.</small>
@if($editing && !empty($data['image'] ?? $data['asset'] ?? ''))<small class="cms-guide cms-current-media">Current image: {{ \Illuminate\Support\Str::limit($data['image'] ?? $data['asset'],120) }}</small>@endif</div>
<div class="wide"><label for="cms-description">Description</label><textarea id="cms-description" name="description" maxlength="4000">{{ $value('description') }}</textarea></div>
@if(in_array($kind,['ads','offers']))
@foreach(['subtitle'=>'Highlighted second title line','kicker'=>'Small heading / category','service'=>'Service for enquiry','cta_label'=>'Button text','cta_url'=>'Button link (optional)','discount_label'=>'Discount label','terms'=>'Terms / note'] as $field=>$label)<div><label for="cms-{{ $field }}">{{ $label }}</label><input id="cms-{{ $field }}" name="{{ $field }}" value="{{ $value($field) }}"></div>@endforeach
<div><label for="cms-discount">Discount % (optional)</label><input id="cms-discount" name="discount" type="number" step="0.01" min="0" max="100" value="{{ $value('discount') }}"></div>
@endif
@if($kind==='offers')<div class="wide"><label for="cms-bullets">Details — one per line</label><textarea id="cms-bullets" name="bullets">{{ old('bullets',implode("\n",$data['bullets']??[])) }}</textarea></div>@endif
<div class="wide"><label for="cms-alt">Image description / alt text</label><input id="cms-alt" name="alt" maxlength="250" value="{{ $value('alt') }}"></div>
</div><div class="actions" style="margin-top:16px"><button type="submit" class="btn primary">Save {{ $editing?'changes':'card' }}</button><a class="btn secondary" href="{{ route('ccs.website.content',['kind'=>$kind]) }}">Cancel</a></div>
</form></details>
<section class="cms-results">
<div class="cms-filter">
<input id="cms-search" type="search" aria-label="{{ __('Search website content') }}" placeholder="{{ __('Search title, description or code…') }}">
<select id="cms-status-filter" aria-label="Filter by status"><option value="">{{ __('All Status') }}</option><option value="1">{{ __('Active') }}</option><option value="0">{{ __('Disabled') }}</option></select>
<select id="cms-sort" aria-label="Sort cards"><option value="new">{{ __('Newest First') }}</option><option value="order">{{ __('Display Order') }}</option><option value="old">{{ __('Oldest First') }}</option></select>
</div>
<p id="cms-results-count" class="muted" aria-live="polite">{{ $rows->count() }} cards · {{ $activeCount }} active · {{ $rows->count() - $activeCount }} disabled</p>
<div class="cms-grid" id="cms-cards">@forelse($rows as $row)
<article class="card cms-card" data-id="{{ $row->id }}" data-order="{{ $row->sort_order }}" data-active="{{ $row->active ? 1 : 0 }}" data-search="{{ mb_strtolower($row->title.' '.($row->data['make']??'').' '.($row->data['code']??'').' '.($row->data['description']??'')) }}">
@php
$videoPoster = '';
if ($kind === 'videos' && preg_match('~^https://www\.youtube-nocookie\.com/embed/([A-Za-z0-9_-]{11})$~D', $row->data['embed_url'] ?? '', $videoMatch)) {
    $videoPoster = 'https://i.ytimg.com/vi/'.$videoMatch[1].'/hqdefault.jpg';
}
$directPreview = $kind === 'videos' && ($row->data['platform'] ?? '') === 'video'
    && str_starts_with($row->data['url'] ?? '', 'https://');
@endphp
@if($kind === 'videos')<div class="cms-video-preview"><span class="cms-video-missing" hidden>Video thumbnail unavailable</span>
@endif
@if(!empty($row->data['photo'])&&empty($row->data['image'])&&empty($row->data['asset']))<img class="cms-photo" src="{{ rtrim(config('ccs_website.public_site_url') ?: preg_replace('~^(https?://)admin\\.~','$1',config('app.url')), '/') }}/assets/vehicles/{{ rawurlencode($row->data['photo']) }}" alt="{{ $row->title }}" loading="lazy">@elseif($kind === 'videos' && ($row->data['platform'] ?? '') === 'facebook'
    && str_starts_with($row->data['embed_url'] ?? '', 'https://www.facebook.com/plugins/video.php?')
    && (empty($row->data['image'] ?? $row->data['asset'] ?? '') || app(\App\Services\CcsFacebookVideoSync::class)->videoId((string)($row->data['image'] ?? $row->data['asset'] ?? ''))))
    <iframe class="cms-photo" title="{{ $row->title }}" src="{{ $row->data['embed_url'] }}{{ str_contains($row->data['url'] ?? '', '/reel/') ? '&height=640' : '' }}" loading="lazy" allow="fullscreen" style="border:0"></iframe>
@elseif(!empty($row->data['image'])||!empty($row->data['asset']))<img class="cms-photo" src="{{ $row->data['image']??$row->data['asset'] }}" alt="{{ $row->data['alt']??$row->title }}" loading="lazy">@elseif($videoPoster)<img class="cms-photo" src="{{ $videoPoster }}" alt="{{ $row->title }}" loading="lazy">
@elseif($directPreview)<video class="cms-photo" muted playsinline preload="metadata" aria-label="{{ $row->title }}"><source src="{{ explode('#',$row->data['url'],2)[0] }}#t=0.1"></video>
@else<div class="cms-photo" style="display:grid;place-items:center">{{ $kind==='models'?'Photo unavailable':'Video thumbnail unavailable' }}</div>@endif
@if($kind === 'videos')
    @if(str_starts_with($row->data['url'] ?? '', 'https://'))
        <a class="cms-watch btn secondary" href="{{ $row->data['url'] }}" target="_blank" rel="noopener noreferrer">{{ __('Watch Video') }}</a>
    @endif
</div>
@endif
<div class="cms-card-body"><span class="cms-status {{ $row->active?'':'off' }}">{{ $row->active?'Active':'Disabled' }}</span><h2>{{ $row->title }}</h2><small class="muted">Order {{ $row->sort_order }} · {{ $row->data['make']??$row->data['platform']??$row->data['kicker']??'' }}</small><p>{{ \Illuminate\Support\Str::limit($row->data['description']??$row->data['code']??'',120) }}</p><div class="actions"><a class="btn secondary" href="{{ route('ccs.website.content',['kind'=>$kind,'edit'=>$row->id]) }}#content-form">Edit</a><form data-ccs-native-submit method="POST" action="{{ route('ccs.website.content.status',$row->id) }}">@csrf<input type="hidden" name="kind" value="{{ $kind }}"><input type="hidden" name="active" value="{{ $row->active?0:1 }}"><input type="hidden" name="revision" value="{{ $row->revision }}"><button type="submit" class="btn secondary">{{ $row->active?'Disable':'Activate' }}</button></form><form data-ccs-native-submit data-cms-delete method="POST" action="{{ route('ccs.website.content.delete',$row->id) }}">@csrf<input type="hidden" name="kind" value="{{ $kind }}"><input type="hidden" name="revision" value="{{ $row->revision }}"><button type="submit" class="btn cms-delete">Delete</button></form></div></div></article>
@empty<p>No cards yet. Add your first {{ strtolower($kinds[$kind]) }} card above.</p>@endforelse</div>
<p id="cms-no-match" hidden>No matching cards.</p>
<div class="cms-pagination"><span id="cms-range"></span><nav aria-label="Content pages"><button type="button" class="secondary" id="cms-prev" aria-label="Previous page">‹</button><span id="cms-page" aria-live="polite"></span><button type="button" class="secondary" id="cms-next" aria-label="Next page">›</button></nav></div>
</section>
<script>
(() => {
 const grid = document.getElementById('cms-cards');
 const cards = Array.from(grid.querySelectorAll('[data-search]'));
 const search = document.getElementById('cms-search');
 const status = document.getElementById('cms-status-filter');
 const sort = document.getElementById('cms-sort');
 const prev = document.getElementById('cms-prev'), next = document.getElementById('cms-next');
 const size = 12;
 let page = 1;
 function render() {
   const query = search.value.toLocaleLowerCase().trim();
   const matched = cards.filter(card => card.dataset.search.includes(query) && (!status.value || card.dataset.active === status.value));
   matched.sort((a,b) => sort.value === 'order' ? a.dataset.order-b.dataset.order || a.dataset.id-b.dataset.id
       : sort.value === 'old' ? a.dataset.id-b.dataset.id : b.dataset.id-a.dataset.id);
   const pages = Math.max(1, Math.ceil(matched.length/size));
   page = Math.max(1, Math.min(page,pages));
   const start = (page-1)*size, end = Math.min(start+size,matched.length);
   const visible = new Set(matched.slice(start,end));
   cards.forEach(card => { card.hidden = !visible.has(card); });
   // CSS order avoids detaching form controls already initialized by the workspace.
   matched.forEach((card,i) => { card.style.order = i; });
   const active = matched.filter(card => card.dataset.active === '1').length;
   document.getElementById('cms-results-count').textContent = 'Showing '+matched.length+' cards · '+active+' active · '+(matched.length-active)+' disabled';
   document.getElementById('cms-no-match').hidden = matched.length > 0 || cards.length === 0;
   document.getElementById('cms-range').textContent = (matched.length ? start+1 : 0)+'–'+end+' of '+matched.length;
   document.getElementById('cms-page').textContent = page+' / '+pages;
   prev.disabled = page <= 1; next.disabled = page >= pages;
 }
 search.addEventListener('input',()=>{page=1;render();});
 [status,sort].forEach(control=>control.addEventListener('change',()=>{page=1;render();}));
 prev.addEventListener('click',()=>{page--;render();});
 next.addEventListener('click',()=>{page++;render();});
 render();
 document.querySelectorAll('form[data-cms-delete]').forEach(form=>form.addEventListener('submit',e=>{
    if (!window.confirm('Delete this card? It will be removed from the website and content list.')) e.preventDefault();
 }));
 document.querySelectorAll('.cms-editor form[data-ccs-native-submit], .cms-card form[data-ccs-native-submit]').forEach(form=>{
    form.addEventListener('submit',e=>{if(e.defaultPrevented)return;if(form.dataset.cmsSaving==='1'){e.preventDefault();return;}form.dataset.cmsSaving='1';e.submitter?.setAttribute('aria-busy','true');});
    window.addEventListener('pageshow',()=>{delete form.dataset.cmsSaving;form.querySelectorAll('[aria-busy=true]').forEach(b=>b.removeAttribute('aria-busy'));});
 });
})();
</script>
<style id="ccs-cms-reference">
.ccs-cms-layout .cms-head h1{font-size:22px;margin:0}
.ccs-cms-layout .cms-head p{margin:3px 0 0}
.ccs-cms-layout .cms-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin:14px 0}
.ccs-cms-layout .cms-kpis>div,.ccs-cms-layout .cms-results{border:1px solid var(--t-border,#344351);border-radius:12px;background:var(--t-surface,#19212a);padding:10px 13px;min-width:0}
.ccs-cms-layout .cms-kpis :is(small,strong){display:block}
.ccs-cms-layout .cms-kpis small{color:var(--t-muted,#b7c3d1)}
.ccs-cms-layout .cms-kpis strong{font-size:19px;margin:3px 0}
.ccs-cms-layout .cms-tabs{margin:10px 0}
.ccs-cms-layout .cms-tabs a{padding:7px 12px}
.ccs-cms-layout .cms-editor:not([open]){display:none}
.ccs-cms-layout .cms-filter{display:grid;grid-template-columns:minmax(0,1fr) minmax(115px,16%) minmax(115px,16%);gap:8px;margin:0}
.ccs-cms-layout .cms-filter :is(input,select){min-width:0;width:100%;margin:0}
.ccs-cms-layout .cms-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.ccs-cms-layout .cms-grid [hidden],.ccs-cms-layout .cms-results>[hidden]{display:none!important}
.ccs-cms-layout .cms-card{position:relative;display:flex;flex-direction:column;min-width:0;border-radius:12px}
.ccs-cms-layout .cms-card .cms-photo{width:100%;height:135px;object-fit:contain!important;display:block;background:var(--t-bg,#101217)}
.ccs-cms-layout .cms-card .cms-status{position:absolute;top:8px;left:8px}
.ccs-cms-layout .cms-card-body{display:flex;flex:1;flex-direction:column;padding:10px 12px}
.ccs-cms-layout .cms-card-body h2{font-size:16px;margin:0 0 3px}
.ccs-cms-layout .cms-card-body p{margin:5px 0 8px}
.ccs-cms-layout .cms-card-body .actions{margin-top:auto;gap:6px}
.ccs-cms-layout .cms-pagination,.ccs-cms-layout .cms-pagination nav{display:flex;align-items:center;gap:8px}
.ccs-cms-layout .cms-pagination{justify-content:space-between;margin-top:10px}
@media(max-width:900px){.ccs-cms-layout .cms-kpis,.ccs-cms-layout .cms-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:530px){.ccs-cms-layout .cms-grid{grid-template-columns:minmax(0,1fr)}.ccs-cms-layout .cms-filter{grid-template-columns:repeat(2,minmax(0,1fr))}.ccs-cms-layout #cms-search{grid-column:1/-1}}
</style>
<style id="ccs-video-preview-size">
.ccs-cms-layout .cms-video-preview {position:relative;display:grid;place-items:center;min-width:0;background:var(--t-bg,#101217)}
.ccs-cms-layout .cms-card .cms-video-preview .cms-photo {
  width:100%!important;height:clamp(220px,25vw,330px)!important;
  object-fit:contain!important;object-position:center!important;
}
.ccs-cms-layout .cms-video-preview>.cms-watch {
  position:absolute;bottom:9px;right:9px;background:var(--t-surface,#19212a)!important;
  color:var(--t-ink,#e9f2f8)!important;min-height:36px
}
.ccs-cms-layout .cms-video-preview .cms-video-missing:not([hidden]) {
  position:absolute;left:12px;top:50%;right:12px;text-align:center;pointer-events:none
}
.ccs-cms-layout .cms-video-preview [hidden]{display:none!important}
@media(max-width:530px){.ccs-cms-layout .cms-card .cms-video-preview .cms-photo {height:clamp(230px,78vw,310px)!important}}
</style>
<script>
(() => {
    document.querySelectorAll('.cms-video-preview img').forEach(img => {
        const fallback = () => {
            img.style.visibility = 'hidden';
            img.closest('.cms-video-preview').querySelector('.cms-video-missing').hidden = false;
        };
        img.addEventListener('error',fallback);
        if (img.complete && !img.naturalWidth) fallback();
    });
})();
</script>
<style id="ccs-video-frame-aspect">
.ccs-cms-layout .cms-video-preview {height:clamp(240px,28vw,380px);overflow:hidden}
.ccs-cms-layout .cms-card .cms-video-preview .cms-photo {max-height:100%;height:100%!important;min-height:0}
.ccs-cms-layout .cms-card .cms-video-preview iframe.cms-photo[src*="%2Freel%2F"] {
    width:auto!important;aspect-ratio:9/16;max-width:100%;margin-inline:auto
}
</style>
@include('ccs.partials.r16-website-style')
<style id="ccs-r26-content-readability">
/* Website Content only; no changes to public website or saved content. */
body.ccs-v2-live.ccs-cms-layout #ccsPageContent { font-size: 16px; line-height: 1.55; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-head h1 { font-size: clamp(26px, 2.5vw, 32px); }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-head p { font-size: 16px; line-height: 1.55; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-kpis small { font-size: 14px; line-height: 1.45; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-kpis strong { font-size: 28px; line-height: 1.3; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-tabs a { font-size: 15px; line-height: 1.45; padding: 10px 15px; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-editor summary { font-size: 21px; line-height: 1.4; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-editor summary small { font-size: 16px; line-height: 1.45; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent :is(.cms-fields,.fb-sync-fields) label { font-size: 15px; line-height: 1.5; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent :is(.cms-fields,.fb-sync-fields,.cms-filter) :is(input,select,textarea):not([type=checkbox]):not([type=radio]):not([type=hidden]) { font-size: 16px; line-height: 1.5; min-height: 45px; min-width: 0; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent :is(.cms-guide,.cms-current-media,.fb-sync-meta,small) { font-size: 14px; line-height: 1.55; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-card-body h2 { font-size: 20px; line-height: 1.35; margin-bottom: 6px; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-card-body p { font-size: 16px; line-height: 1.55; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-card-body small { font-size: 15px; line-height: 1.45; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-status { font-size: 14px; line-height: 1.35; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent :is(.cms-head,.cms-editor,.cms-card-body,.fb-sync-card,.cms-pagination,.cms-results,.actions) :is(.btn,button) { font-size: 15px; line-height: 1.35; min-height: 42px; white-space: normal; max-width: 100%; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent :is(.cms-card-body,.cms-editor,.fb-sync-card) .actions { flex-wrap: wrap; gap: 8px; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent :is(.cms-pagination,#cms-results-count,.fb-sync-message,.fb-sync-card pre) { font-size: 15px; line-height: 1.55; overflow-wrap: anywhere; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .fb-sync-card summary { font-size: 17px; line-height: 1.45; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .fb-sync-card h2 { font-size: 21px; line-height: 1.4; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent :is(.cms-grid,.cms-kpis) > * { min-width: 0; }
body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-filter { grid-template-columns: minmax(0,1fr) minmax(135px,20%) minmax(150px,20%); }
@media(max-width:700px){
 body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-filter { grid-template-columns: repeat(2,minmax(0,1fr)); }
 body.ccs-v2-live.ccs-cms-layout #ccsPageContent #cms-search { grid-column: 1/-1; }
 body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-pagination { flex-wrap: wrap; }
}
@media(max-width:400px){ body.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-filter { grid-template-columns: minmax(0,1fr); } }
</style>
@endsection
