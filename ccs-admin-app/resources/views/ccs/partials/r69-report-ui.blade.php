{{-- CCS R69: scoped finance toolbar, address reveal, stock report layout --}}
@verbatim
<style id="ccs-r69-report-ui">
@media screen {
#ccsPageContent .credit-report .credit-toolbar.r69-credit-toolbar{display:grid!important;grid-template-columns:minmax(0,1fr);gap:14px!important;padding:18px!important;container-type:inline-size}
#ccsPageContent .r69-credit-toolbar h1{font-size:clamp(18px,2vw,24px);margin:0;line-height:1.35}
#ccsPageContent .r69-credit-toolbar .r69-credit-actions{display:flex!important;align-items:center!important;justify-content:flex-start!important;gap:9px!important;flex-wrap:wrap!important;width:100%;min-width:0}
#ccsPageContent .r69-credit-toolbar .r69-credit-actions>*,#ccsPageContent .r69-credit-toolbar .r69-credit-filter>*{flex-shrink:0;min-width:0}
#ccsPageContent .r69-credit-toolbar .r69-credit-filter{display:flex!important;align-items:center!important;gap:8px!important;flex-wrap:wrap!important;margin:0!important;min-width:0}
#ccsPageContent .r69-credit-toolbar .r69-credit-filter label{display:flex!important;align-items:center;gap:8px;white-space:nowrap;font-size:13px;margin:0!important;color:var(--muted,#a1a1aa)}
#ccsPageContent .r69-credit-toolbar .r69-credit-filter input{width:155px!important;max-width:100%;min-width:0!important;height:38px!important;min-height:38px!important;border:1px solid var(--line,#353539)!important;border-radius:9px!important;padding:0 10px!important;margin:0!important;background:var(--panel,#18181b)!important;color:var(--ink,#eee)!important;box-sizing:border-box}
#ccsPageContent .r69-credit-toolbar .credit-button,#ccsPageContent .r69-stock-report .r69-control{display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:7px!important;min-width:0!important;min-height:38px!important;height:38px!important;padding:0 12px!important;margin:0!important;border:1px solid var(--line,#353539)!important;border-radius:9px!important;box-sizing:border-box;background:var(--panel,#18181b)!important;color:var(--ink,#eee)!important;text-decoration:none!important;font-size:13px!important;line-height:1.25!important;font-weight:600!important;white-space:nowrap!important;box-shadow:none!important}
#ccsPageContent .r69-credit-toolbar .credit-button:hover,#ccsPageContent .r69-stock-report .r69-control:hover{border-color:var(--accent,#f97316)!important;color:var(--accent,#f97316)!important}
#ccsPageContent .r69-credit-toolbar .r69-apply,#ccsPageContent .r69-stock-report .r69-apply{background:#c45110!important;border-color:#c45110!important;color:#fff!important}
#ccsPageContent .r69-credit-toolbar .r69-apply:hover,#ccsPageContent .r69-stock-report .r69-apply:hover{background:#a83e0a!important;color:white!important}
#ccsPageContent .r69-credit-toolbar [aria-current="page"]{background:color-mix(in srgb,var(--panel,#18181b) 86%,#f97316)!important;border-color:#a45a32!important;color:var(--ink,#eee)!important}
#ccsPageContent .r69-credit-toolbar #reportRefreshStatus{order:99;flex:1 1 100%!important;color:var(--muted,#a1a1aa);font-size:12px!important;min-height:0;line-height:1.4}
#ccsPageContent .r69-credit-toolbar #reportRefreshStatus:empty{display:none}
#ccsPageContent .credit-report .r69-address-cell{min-width:130px;max-width:205px;overflow-wrap:anywhere}
#ccsPageContent .credit-report .r69-address-trigger{display:inline-flex!important;align-items:center!important;gap:5px!important;width:auto!important;max-width:100%;min-height:28px!important;height:auto!important;padding:3px 0!important;margin:3px 0 0!important;border:0!important;background:transparent!important;color:var(--muted,#a1a1aa)!important;border-radius:4px!important;box-shadow:none!important;font:inherit!important;font-size:12px!important;cursor:help;text-align:left;text-decoration:underline dotted;text-underline-offset:3px}
#ccsPageContent .credit-report .r69-address-trigger:hover,#ccsPageContent .credit-report .r69-address-trigger:focus-visible{color:var(--accent,#f97316)!important}
#ccsPageContent .credit-report .r69-address-trigger svg{width:14px;height:14px;flex:none;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
#ccsPageContent .credit-report .r69-address-print{display:none!important}
#ccs-r69-address-tooltip{position:fixed!important;z-index:2147483646;display:block;box-sizing:border-box;max-width:min(340px,calc(100vw - 20px));padding:10px 13px;border:1px solid #555;border-radius:10px;background:#28282c;color:#fff;box-shadow:0 8px 30px #0005;white-space:pre-wrap;overflow-wrap:anywhere;font:13px/1.55 system-ui,sans-serif;pointer-events:none}
#ccs-r69-address-tooltip[hidden]{display:none!important}
html[data-ccs-theme=light] #ccs-r69-address-tooltip{background:#fff;color:#202024;border-color:#d4d4d8;box-shadow:0 8px 28px #0002}
#ccsPageContent .r69-stock-report{container-type:inline-size;gap:12px!important}
#ccsPageContent .r69-stock-report .r69-filter-card,#ccsPageContent .r69-stock-report .r69-history-card{display:grid;gap:14px;padding:clamp(12px,1.5vw,20px)!important;min-width:0}
#ccsPageContent .r69-stock-report .r68-filter{grid-template-columns:minmax(135px,.9fr) minmax(180px,2fr) minmax(140px,1fr) auto;gap:10px!important;margin:0!important;align-items:end!important}
#ccsPageContent .r69-stock-report .r68-filter label{font-size:13px;font-weight:600;line-height:1.35;gap:6px!important;color:var(--muted,#a1a1aa)}
#ccsPageContent .r69-stock-report .r68-filter :is(input,select){height:40px!important;min-height:40px!important;padding:0 10px!important;margin:0!important;border:1px solid var(--line,#353539)!important;border-radius:9px!important;background:var(--panel,#18181b)!important;color:var(--ink,#eee)!important;font-size:14px!important}
#ccsPageContent .r69-stock-report .r69-filter-buttons{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin:0!important}
#ccsPageContent .r69-stock-report .r69-datebar{display:flex!important;align-items:center!important;justify-content:flex-start!important;gap:8px!important;flex-wrap:wrap!important;padding-top:12px;border-top:1px solid var(--line,#353539)}
#ccsPageContent .r69-stock-report .r69-date-control{display:flex;align-items:center;gap:5px;border:1px solid var(--line,#353539);border-radius:10px;padding:3px;max-width:100%}
#ccsPageContent .r69-stock-report .r69-date-control .r69-control{width:32px!important;height:32px!important;min-height:32px!important;padding:0!important;border:0!important;background:transparent!important;font-size:22px!important}
#ccsPageContent .r69-stock-report .r69-date-control strong{min-width:115px;text-align:center;font-size:14px;line-height:1.3;padding:0 5px;font-variant-numeric:tabular-nums}
#ccsPageContent .r69-stock-report .r69-date-note{margin-inline-start:auto;color:var(--muted,#a1a1aa);font-size:12px}
#ccsPageContent .r69-stock-report .r69-summary{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;min-width:0}
#ccsPageContent .r69-stock-report .r69-metric{display:grid;gap:8px;padding:14px!important;min-width:0;border-radius:12px!important;overflow-wrap:anywhere}
#ccsPageContent .r69-stock-report .r69-metric small{font-size:12px!important;color:var(--muted,#a1a1aa);font-weight:600;line-height:1.4}
#ccsPageContent .r69-stock-report .r69-metric strong{font-size:clamp(20px,2vw,28px)!important;font-variant-numeric:tabular-nums;line-height:1.1}
#ccsPageContent .r69-stock-report .r69-secondary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;padding:12px!important;border-radius:12px!important}
#ccsPageContent .r69-stock-report .r69-secondary>div{display:flex;align-items:center;justify-content:space-between;gap:8px;min-width:0;padding:3px 12px;border-inline-end:1px solid var(--line,#353539);overflow-wrap:anywhere}
#ccsPageContent .r69-stock-report .r69-secondary>div:last-child{border-inline-end:0}
#ccsPageContent .r69-stock-report .r69-secondary small{color:var(--muted,#a1a1aa);font-size:12px!important;line-height:1.35}
#ccsPageContent .r69-stock-report .r69-secondary strong{font-size:18px;font-variant-numeric:tabular-nums}
#ccsPageContent .r69-stock-report .r69-history-head{display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap}
#ccsPageContent .r69-stock-report .r69-history-head h2{margin:0;font-size:17px;line-height:1.35}
#ccsPageContent .r69-stock-report .r69-history-head small{color:var(--muted,#a1a1aa);font-size:12px}
#ccsPageContent .r69-stock-report .r69-explain{margin:0!important;color:var(--muted,#a1a1aa);font-size:12px!important;line-height:1.6}
#ccsPageContent .r69-stock-report table.r68-movement-table :is(th,td){font-size:13px!important;padding:11px 9px!important}
#ccsPageContent .r69-stock-report table.r68-movement-table td small{font-size:12px!important;line-height:1.5}
#ccsPageContent .r69-stock-report table.r68-movement-table :is(th,td):nth-child(1){width:12%}
#ccsPageContent .r69-stock-report table.r68-movement-table :is(th,td):nth-child(2){width:21%}
#ccsPageContent .r69-stock-report table.r68-movement-table :is(th,td):nth-child(3),#ccsPageContent .r69-stock-report table.r68-movement-table :is(th,td):nth-child(4){width:9%;text-align:center!important;font-variant-numeric:tabular-nums}
#ccsPageContent .r69-stock-report table.r68-movement-table :is(th,td):nth-child(5){width:17%}
#ccsPageContent .r69-stock-report table.r68-movement-table :is(th,td):nth-child(6){width:12%}
#ccsPageContent .r69-stock-report table.r68-movement-table :is(th,td):nth-child(7){width:20%}
#ccsPageContent .r69-stock-report .r69-movement-type{display:inline-block;max-width:100%;padding:4px 7px;border:1px solid var(--line,#353539);border-radius:7px;font-size:12px;line-height:1.35;white-space:normal}
#ccsPageContent .r69-stock-report .r69-movement-type.in{color:#67d8a0;background:#15803d12}
#ccsPageContent .r69-stock-report .r69-movement-type.out{color:#f49191;background:#b91c1c12}
html[data-ccs-theme=light] #ccsPageContent .r69-stock-report .r69-movement-type.in{color:#166534}
html[data-ccs-theme=light] #ccsPageContent .r69-stock-report .r69-movement-type.out{color:#b91c1c}
@container (min-width:1100px){#ccsPageContent .r69-credit-toolbar .r69-credit-actions{justify-content:flex-start}}
@container (max-width:850px){#ccsPageContent .r69-stock-report .r68-filter{grid-template-columns:repeat(2,minmax(0,1fr))!important}#ccsPageContent .r69-stock-report .r69-summary{grid-template-columns:repeat(2,minmax(0,1fr))}#ccsPageContent .r69-stock-report .r69-secondary{grid-template-columns:repeat(3,minmax(0,1fr))}#ccsPageContent .r69-stock-report .r69-secondary>div{display:grid;gap:6px;padding:3px 7px}}
@container (max-width:500px){#ccsPageContent .r69-credit-toolbar .r69-credit-filter{flex:1 1 100%!important}#ccsPageContent .r69-credit-toolbar .r69-credit-filter label{flex:1 1 0;min-width:0}#ccsPageContent .r69-credit-toolbar .r69-credit-filter input{width:100%!important}#ccsPageContent .r69-stock-report .r68-filter{grid-template-columns:minmax(0,1fr)!important}#ccsPageContent .r69-stock-report .r69-secondary{grid-template-columns:1fr}#ccsPageContent .r69-stock-report .r69-secondary>div{display:flex;border-inline-end:0;border-bottom:1px solid var(--line,#353539);padding:8px 4px}#ccsPageContent .r69-stock-report .r69-secondary>div:last-child{border-bottom:0}#ccsPageContent .r69-stock-report .r69-date-note{margin-inline-start:0;flex-basis:100%}}
@container (max-width:650px){#ccsPageContent .r69-stock-report table.r68-movement-table tbody td{width:auto!important;text-align:start!important;padding:7px 8px!important}#ccsPageContent .r69-stock-report table.r68-movement-table tbody .r68-empty-row td{grid-column:1/-1}}
}
@media print{#ccsPageContent .r69-address-trigger,#ccs-r69-address-tooltip{display:none!important}#ccsPageContent .r69-address-print{display:inline!important}}
</style>
<script id="ccs-r69-address-reveal">
(function(){'use strict';if(window.ccsR69Address)return;window.ccsR69Address=true;
let tip,active=null,tapped=false,lastPointer="mouse";
const target=e=>e.target?.closest?.('[data-r69-address]');
function hide(){if(active)active.removeAttribute('aria-describedby');active=null;tapped=false;if(tip)tip.hidden=true;}
function show(el,lock=false){if(!el?.isConnected)return;const value=el.dataset.r69Address;if(!value)return;if(active!==el)hide();if(!tip){tip=document.createElement('div');tip.id='ccs-r69-address-tooltip';tip.role='tooltip';tip.hidden=true;document.body.append(tip);}active=el;tapped=lock;el.setAttribute('aria-describedby',tip.id);tip.textContent=value;tip.hidden=false;const r=el.getBoundingClientRect(),t=tip.getBoundingClientRect();tip.style.left=Math.max(10,Math.min(r.left,innerWidth-t.width-10))+'px';tip.style.top=Math.max(10,Math.min(r.bottom+7,innerHeight-t.height-10))+'px';if(r.bottom+7+t.height>innerHeight-10&&r.top-t.height-7>=10)tip.style.top=(r.top-t.height-7)+'px';}
document.addEventListener('pointerover',e=>{const el=target(e);if(el&&e.pointerType!=='touch')show(el);});
document.addEventListener('pointerout',e=>{const el=target(e);if(el&&el===active&&!tapped&&!el.contains(e.relatedTarget))hide();});
document.addEventListener('focusin',e=>{const el=target(e);if(el)show(el);});
document.addEventListener('focusout',e=>{if(target(e)===active)hide();});
document.addEventListener('pointerdown',e=>{lastPointer=e.pointerType||'mouse';});
document.addEventListener('click',e=>{const el=target(e);if(el){if(lastPointer==='touch'||e.detail===0){if(tapped&&active===el)hide();else show(el,true);}else show(el);}else if(active)hide();});
document.addEventListener('keydown',e=>{if(e.key==='Escape')hide();});
window.addEventListener('scroll',hide,true);window.addEventListener('resize',hide);window.addEventListener('pagehide',hide);
function observe(){new MutationObserver(()=>{if(active&&!active.isConnected)hide();}).observe(document.body,{childList:true,subtree:true});}if(document.body)observe();else document.addEventListener('DOMContentLoaded',observe,{once:true});
})();
</script>
@endverbatim
