{{-- CCS R56 neutral premium grid --}}
<style id="ccs-r56-grid-style">
:root{--r56-line:rgba(110,110,115,.28);--r56-head:rgba(120,120,128,.075);--r56-alt:rgba(120,120,128,.035);--r56-hover:rgba(120,120,128,.09);--r56-tip:#29292b;--r56-tip-text:#fff}
html[data-ccs-theme="dark"],html.dark,body:has(.dev-shell){--r56-line:rgba(255,255,255,.15);--r56-head:rgba(255,255,255,.065);--r56-alt:rgba(255,255,255,.025);--r56-hover:rgba(255,255,255,.07);--r56-tip:#303033;--r56-tip-text:#fff}
@media screen{
.ccs-r56-scroll{max-width:100%;min-width:0;overflow-x:auto!important;overscroll-behavior-x:contain;border:1px solid var(--r56-line);border-radius:13px;scrollbar-width:thin;scrollbar-color:var(--r56-line) transparent;box-sizing:border-box}
.ccs-r56-scroll:focus-visible{outline:2px solid currentColor;outline-offset:-2px}
html body table.ccs-r56-grid{width:100%;max-width:none!important;border-collapse:separate!important;border-spacing:0!important;border:0!important;table-layout:auto!important;font-size:clamp(12px,.85vw,14px)!important}
html body table.ccs-r56-grid> :is(thead,tbody,tfoot)>tr> :is(th,td){display:table-cell!important;box-sizing:border-box;vertical-align:middle;border:0!important;border-inline-end:1px solid var(--r56-line)!important;border-bottom:1px solid var(--r56-line)!important;padding:9px 10px!important;line-height:1.4!important;background:transparent!important;overflow:visible!important;white-space:normal;overflow-wrap:normal}
html body table.ccs-r56-grid> :is(thead,tbody,tfoot)>tr> :is(th,td):last-child{border-inline-end:0!important}
html body table.ccs-r56-grid> :is(tbody,tfoot):last-child>tr:last-child> :is(th,td){border-bottom:0!important}
html body table.ccs-r56-grid>thead>tr>th{background:var(--r56-head)!important;text-align:start;font-weight:700!important;white-space:normal!important;overflow-wrap:normal;min-width:4rem}
html body table.ccs-r56-grid>tbody>tr:nth-child(even)>td{background:var(--r56-alt)!important}
html body table.ccs-r56-grid>tbody>tr:hover>td{background:var(--r56-hover)!important}
html body table.ccs-r56-grid .money{white-space:nowrap!important;text-align:end;font-variant-numeric:tabular-nums}
html body table.ccs-r56-grid td[data-r56-kind="long"]{min-width:7rem;max-width:clamp(9rem,15vw,14rem)}
html body table.ccs-r56-grid td[data-r56-kind="name"]{min-width:7rem;max-width:clamp(9rem,13vw,13rem);overflow-wrap:anywhere}
html body table.ccs-r56-grid td[data-r56-kind="short"]{white-space:nowrap!important}
html body table.ccs-r56-grid td[data-r56-kind="actions"]{min-width:8rem;max-width:none!important;overflow:visible!important}
html body table.ccs-r56-grid td[data-r56-kind="actions"] :is(a,button){white-space:nowrap!important;max-width:none!important}
html body table.ccs-r56-grid td[data-r56-kind="actions"] .r38-row-actions{min-width:0!important;flex-wrap:wrap;gap:5px}
html body table.ccs-r56-grid .r56-clip,html body table.ccs-r56-grid td[data-r56-kind="long"] .r7-location{display:block;box-sizing:border-box;width:100%;max-width:clamp(9rem,15vw,14rem)!important;white-space:nowrap!important;overflow:hidden!important;text-overflow:ellipsis;text-align:start}
html body #ccsPageContent table.finance-records.ccs-r56-grid{min-width:1120px!important}
#ccs-r56-tip{position:fixed;z-index:2147483647;display:none;max-width:min(380px,calc(100vw - 24px));background:var(--r56-tip);color:var(--r56-tip-text);padding:9px 12px;border-radius:10px;box-shadow:0 5px 18px #0003;font:13px/1.5 system-ui,sans-serif;white-space:normal;overflow-wrap:anywhere;pointer-events:none}
#ccs-r56-tip[data-show]{display:block}
@media(max-width:700px){html body table.ccs-r56-grid> :is(thead,tbody,tfoot)>tr> :is(th,td){padding:7px 8px!important}.ccs-r56-scroll{border-radius:10px}}
}
</style>
<script id="ccs-r56-grid-script">
(function(){'use strict';
let tip, active;
function hide(){if(tip)tip.removeAttribute('data-show');active=null;}
function show(el,x,y){const text=(el.getAttribute('data-r7-location')||el.textContent||'').trim();if(!text)return;if(!tip){tip=document.createElement('div');tip.id='ccs-r56-tip';tip.setAttribute('role','tooltip');document.body.append(tip);}tip.textContent=text;tip.setAttribute('data-show','');active=el;const r=tip.getBoundingClientRect();tip.style.left=Math.max(8,Math.min(x+12,innerWidth-r.width-8))+'px';tip.style.top=Math.max(8,Math.min(y+14,innerHeight-r.height-8))+'px';}
function kind(s){s=s.toLowerCase().trim();if(/action|operation/.test(s))return 'actions';if(/address|location|email|description|remarks|notes/.test(s))return 'long';if(/name|customer$/.test(s))return 'name';if(/phone|whatsapp|nic|status|date|^id$|total|paid|balance|amount|price/.test(s))return 'short';return '';}
function enhance(t){if(t.closest('table table,[data-ccs-grid-skip],[role="presentation"]'))return;const h=t.tHead?.rows[0]||t.rows[0];if(!h||!Array.from(h.cells).some(c=>c.tagName==='TH'))return;if(!t.classList.contains('ccs-r56-grid')){t.classList.add('ccs-r56-grid');let p=t.parentElement;if(!p)return;if(!p.matches('.finance-records-scroll,.tablewrap,.table-wrap,.table-scroll,.table-responsive,.directory-table-wrap,.overflow-x-auto,.ccs-r56-scroll')&&!/auto|scroll/.test(getComputedStyle(p).overflowX)){const w=document.createElement('div');p.insertBefore(w,t);w.append(t);p=w;}p.classList.add('ccs-r56-scroll');if(!p.hasAttribute('tabindex'))p.tabIndex=0;if(!p.hasAttribute('aria-label'))p.setAttribute('aria-label','Scrollable data table');}
if(Array.from(h.cells).some(c=>c.colSpan!==1||c.rowSpan!==1))return;const kinds=Array.from(h.cells,c=>kind(c.textContent||''));for(const row of t.rows){if(row===h||row.closest('thead')||row.cells.length!==kinds.length||Array.from(row.cells).some(c=>c.colSpan!==1||c.rowSpan!==1))continue;Array.from(row.cells).forEach((cell,i)=>{if(kinds[i])cell.dataset.r56Kind=kinds[i];if(kinds[i]!=='long'||cell.querySelector('.r56-clip'))return;const location=cell.querySelector('.r7-location');if(location){location.classList.add('r56-clip');return;}if(cell.children.length)return;const span=document.createElement('span');span.className='r56-clip';span.tabIndex=0;span.textContent=cell.textContent;cell.replaceChildren(span);});}}
function scan(){document.querySelectorAll('table').forEach(enhance);}
function target(e){return e.target.closest?.('.r56-clip');}
function start(){scan();let pending=false;new MutationObserver(()=>{if(!pending){pending=true;requestAnimationFrame(()=>{pending=false;scan();});}}).observe(document.body,{childList:true,subtree:true});document.addEventListener('pointerover',e=>{const a=target(e);if(a&&a.scrollWidth>a.clientWidth+1)show(a,e.clientX,e.clientY);});document.addEventListener('pointerout',e=>{if(active&&!active.contains(e.relatedTarget))hide();});document.addEventListener('focusin',e=>{const a=target(e);if(a&&a.scrollWidth>a.clientWidth+1){const r=a.getBoundingClientRect();show(a,r.left,r.bottom);}});document.addEventListener('focusout',hide);document.addEventListener('keydown',e=>{if(e.key==='Escape')hide();});window.addEventListener('scroll',hide,true);window.addEventListener('resize',hide);}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();})();
</script>
