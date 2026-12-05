@extends('ccs.layout')
@section('title', __('Website Content').' / Effects')
@section('body-class','ccs-cms-layout')
@section('content')
<style id="ccs-effects-r25-style">
#ccsPageContent .wc25{--wc-line:var(--line,var(--t-border,#303237));--wc-panel:var(--panel,var(--t-panel,#191a1f));--wc-bg:var(--bg,#101114);--wc-text:var(--ink,var(--t-ink,#edf0f5));--wc-muted:var(--muted,var(--t-muted,#a4aab6));--wc-accent:var(--accent,var(--t-button,#f97316));min-width:0;display:grid;gap:18px;padding:clamp(8px,1.5vw,18px);color:var(--wc-text)}
#ccsPageContent .wc25 *{min-width:0;box-sizing:border-box}
#ccsPageContent .wc25 :is(h1,h2,p){margin:0}
#ccsPageContent .wc25 h1{font-size:clamp(24px,2.4vw,31px);font-weight:750;letter-spacing:-.025em}
#ccsPageContent .wc25 h2{font-size:17px;font-weight:700;line-height:1.4}
#ccsPageContent .wc25 .wc25-head{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
#ccsPageContent .wc25 .wc25-muted{color:var(--wc-muted);font-size:13px;line-height:1.55}
#ccsPageContent .wc25 .wc25-card{padding:clamp(13px,2vw,22px);background:var(--wc-panel);border:1px solid var(--wc-line);border-radius:13px;display:grid;gap:16px;min-width:0}
#ccsPageContent .wc25 .wc25-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
#ccsPageContent .wc25 .wc25-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:42px;padding:9px 13px;border-radius:8px;background:var(--wc-panel);border:1px solid var(--wc-line);color:var(--wc-text);font-size:13px;font-weight:650;line-height:1.3;cursor:pointer;text-decoration:none}
#ccsPageContent .wc25 .wc25-btn.primary,#ccsPageContent .wc25 .wc25-btn[aria-current=page]{background:var(--wc-accent);border-color:var(--wc-accent);color:var(--t-button-ink,#fff)}
#ccsPageContent .wc25 .wc25-btn:hover{border-color:var(--wc-accent)}
#ccsPageContent .wc25 .wc25-label{display:grid;gap:7px;font-size:12px;color:var(--wc-muted);font-weight:650;margin:0}
#ccsPageContent .wc25 input:not([type=checkbox]):not([type=hidden]):not([type=radio]){min-height:42px;width:100%;max-width:none;border-radius:8px;border:1px solid var(--wc-line);padding:10px 12px;background:var(--wc-bg);color:var(--wc-text);font-size:13px}
#ccsPageContent .wc25 .wc25-switch{display:inline-flex;align-items:center;gap:7px;font-size:13px;font-weight:650;color:var(--wc-text);cursor:pointer;margin:0}
#ccsPageContent .wc25 .wc25-switch input{appearance:none!important;position:relative;width:36px!important;height:21px!important;min-height:0!important;margin:0!important;border:1px solid var(--wc-line);border-radius:20px;background:var(--wc-muted);cursor:pointer;flex:none;padding:0!important}
#ccsPageContent .wc25 .wc25-switch input:checked{background:#159366;border-color:#159366}
#ccsPageContent .wc25 .wc25-switch input:before{content:'';position:absolute;left:2px;top:2px;width:15px;height:15px;background:white;border-radius:50%;transition:transform .16s ease}
#ccsPageContent .wc25 .wc25-switch input:checked:before{transform:translateX(15px)}
#ccsPageContent .wc25 .wc25-switch input:focus-visible,#ccsPageContent .wc25 .wc25-btn:focus-visible{outline:2px solid var(--wc-accent);outline-offset:3px}
#ccsPageContent .wc25 .wc25-pill{font-size:12px;border:1px solid var(--wc-line);border-radius:6px;padding:4px 8px;color:var(--wc-muted);display:inline-flex;justify-self:start}
#ccsPageContent .wc25 .wc25-pill[data-on=true]{color:var(--green,#169865)}
@media(max-width:600px){#ccsPageContent .wc25 .wc25-actions>*{flex:1 1 auto}#ccsPageContent .wc25 input:not([type=checkbox]):not([type=radio]):not([type=hidden]){font-size:16px}}
</style>
<div class="wc25" id="ccs-website-effects-r25">
<header class="wc25-head"><div><h1>Website Content / Effects</h1><p class="wc25-muted">Manage public seasonal artwork, festival selection and Santa flight timing.</p></div><a class="wc25-btn" href="{{ route('ccs.website.content') }}">Back to Website Content</a></header>
<nav class="wc25-actions" aria-label="Website content categories">
@foreach(\App\Services\CcsWebsiteContent::KINDS as $key=>$label)<a class="wc25-btn" href="{{ route('ccs.website.content',['kind'=>$key]) }}">{{ $key==='ads'?'All Ads':$label }}</a>@endforeach
<a class="wc25-btn" aria-current="page" href="{{ route('ccs.website.content.effects') }}">Effects</a>
</nav>
@include('ccs.partials.seasonal-r2')
</div>
@endsection
