{{-- CCS R55 premium responsive grid --}}
<style id="ccs-r55-grid-style">
:root{
  --r55-line:rgba(148,163,184,.34);
  --r55-line-strong:rgba(100,116,139,.42);
  --r55-surface:#ffffff;
  --r55-surface-soft:linear-gradient(180deg,rgba(255,255,255,.98),rgba(248,250,252,.97));
  --r55-head:linear-gradient(180deg,#fbfdff 0%,#f1f5f9 100%);
  --r55-cell:rgba(255,255,255,.92);
  --r55-alt:rgba(248,250,252,.96);
  --r55-hover:#f8fbff;
  --r55-shadow:0 18px 42px rgba(15,23,42,.08),0 4px 16px rgba(15,23,42,.05);
  --r55-ring:0 0 0 1px rgba(255,255,255,.7) inset;
  --r55-text:#0f172a;
  --r55-muted:#475569;
  --r55-tooltip-bg:rgba(15,23,42,.96);
  --r55-tooltip-text:#f8fafc;
}
html[data-ccs-theme="dark"],html.dark,body:has(.dev-shell){
  --r55-line:rgba(100,116,139,.5);
  --r55-line-strong:rgba(148,163,184,.45);
  --r55-surface:#111827;
  --r55-surface-soft:linear-gradient(180deg,rgba(17,24,39,.98),rgba(15,23,42,.98));
  --r55-head:linear-gradient(180deg,#233248 0%,#1e293b 100%);
  --r55-cell:rgba(17,24,39,.94);
  --r55-alt:rgba(30,41,59,.9);
  --r55-hover:#182537;
  --r55-shadow:0 22px 44px rgba(2,6,23,.35),0 0 0 1px rgba(255,255,255,.03) inset;
  --r55-ring:0 0 0 1px rgba(255,255,255,.04) inset;
  --r55-text:#e5eefb;
  --r55-muted:#c7d2e4;
  --r55-tooltip-bg:rgba(2,6,23,.97);
  --r55-tooltip-text:#f8fafc;
}
@media screen{
  .ccs-r55-scroll{
    display:block;max-width:100%;min-width:0;overflow:auto!important;overscroll-behavior-x:contain;
    -webkit-overflow-scrolling:touch;scrollbar-width:thin;scrollbar-color:var(--r55-line-strong) transparent;
    border:1px solid var(--r55-line);border-radius:22px;background:var(--r55-surface-soft);
    box-shadow:var(--r55-shadow),var(--r55-ring);padding:0 0 6px;position:relative;
  }
  .ccs-r55-scroll::-webkit-scrollbar{height:10px;width:10px}
  .ccs-r55-scroll::-webkit-scrollbar-thumb{background:linear-gradient(180deg,var(--r55-line-strong),var(--r55-line));border-radius:999px}
  .ccs-r55-scroll::-webkit-scrollbar-track{background:transparent}
  .ccs-r55-scroll:focus-visible{outline:2px solid #f97316;outline-offset:2px}

  html body table.ccs-r55-grid{
    width:100%;max-width:none!important;min-width:max(100%,var(--r55-min-width,100%));
    border-collapse:separate!important;border-spacing:0!important;border:0!important;background:transparent!important;
    table-layout:fixed!important;font-size:clamp(12.5px,.82vw,14px)!important;color:var(--r55-text)!important;
  }
  html body table.ccs-r55-grid> :is(thead,tbody,tfoot)>tr> :is(th,td){
    border:0!important;border-inline-end:1px solid var(--r55-line)!important;border-bottom:1px solid var(--r55-line)!important;
    padding:13px 14px!important;line-height:1.45!important;vertical-align:middle;overflow:hidden;box-sizing:border-box;
    background:var(--r55-cell)!important;color:inherit;min-width:0;
  }
  html body table.ccs-r55-grid> :is(thead,tbody,tfoot)>tr> :is(th,td):last-child{border-inline-end:0!important}
  html body table.ccs-r55-grid> :is(tbody,tfoot):last-child>tr:last-child> :is(th,td){border-bottom:0!important}
  html body table.ccs-r55-grid>thead>tr>th{
    background:var(--r55-head)!important;color:var(--r55-muted)!important;font-weight:750!important;text-align:start;
    letter-spacing:.015em;text-transform:uppercase;white-space:nowrap;box-shadow:inset 0 -1px 0 rgba(255,255,255,.08);
  }
  html body table.ccs-r55-grid>tbody>tr:nth-child(even)>td{background:var(--r55-alt)!important}
  html body table.ccs-r55-grid>tbody>tr:hover>td{background:var(--r55-hover)!important}
  html body table.ccs-r55-grid .money{white-space:nowrap;text-align:end;font-variant-numeric:tabular-nums}
  html body table.ccs-r55-grid td small{display:block;margin-top:4px;opacity:.78}
  html body table.ccs-r55-grid td strong{font-weight:700}

  html body table.ccs-r55-grid td[data-r55-role="actions"],
  html body table.ccs-r55-grid th[data-r55-role="actions"],
  html body table.ccs-r55-grid td[data-r55-role="status"],
  html body table.ccs-r55-grid th[data-r55-role="status"],
  html body table.ccs-r55-grid td[data-r55-role="vehicles"],
  html body table.ccs-r55-grid th[data-r55-role="vehicles"]{white-space:nowrap}

  html body table.ccs-r55-grid td[data-r55-nowrap="1"],
  html body table.ccs-r55-grid th[data-r55-nowrap="1"]{white-space:nowrap}

  html body table.ccs-r55-grid td[data-r55-role="clip"],
  html body table.ccs-r55-grid th[data-r55-role="clip"]{white-space:nowrap}

  html body table.ccs-r55-grid td[data-r55-role="clip"] > .r55-clip,
  html body table.ccs-r55-grid th[data-r55-role="clip"] > .r55-clip,
  html body table.ccs-r55-grid td[data-r55-role="clip"].r55-clip-self,
  html body table.ccs-r55-grid th[data-r55-role="clip"].r55-clip-self{
    display:block;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
  }

  html body table.ccs-r55-grid td[data-r55-role="clip"] .r7-location{
    display:block;max-width:100%!important;overflow:hidden;text-overflow:ellipsis;white-space:nowrap!important;
    background:transparent!important;border:0!important;padding:0!important;color:inherit!important;text-align:start;
  }

  html body table.ccs-r55-grid td[data-r55-role="code"]{font-weight:700}
  html body table.ccs-r55-grid td[data-r55-role="status"]{text-align:center}
  html body table.ccs-r55-grid td[data-r55-role="actions"] > *,
  html body table.ccs-r55-grid td[data-r55-role="actions"] .r38-payment-actions{justify-content:flex-start}

  html body table.ccs-r55-grid .finance-state,
  html body table.ccs-r55-grid .badge,
  html body table.ccs-r55-grid .r39-pay-action,
  html body table.ccs-r55-grid .r38-payment-correct,
  html body table.ccs-r55-grid .btn,
  html body table.ccs-r55-grid [class*="vehicle"],
  html body table.ccs-r55-grid a[href],
  html body table.ccs-r55-grid button{
    border-radius:999px;
  }
  html body table.ccs-r55-grid .r38-row-actions{min-width:0!important;gap:6px!important;flex-wrap:wrap}
  html body table.ccs-r55-grid .r39-pay-action,
  html body table.ccs-r55-grid .r38-payment-correct{box-shadow:0 2px 6px rgba(15,23,42,.08)}

  html body #ccsPageContent table.finance-records.ccs-r55-grid{--r55-min-width:1180px}

  #ccs-r55-tooltip{
    position:fixed;inset:auto auto 0 0;z-index:99999;display:none;max-width:min(420px,calc(100vw - 24px));
    padding:10px 12px;border-radius:14px;background:var(--r55-tooltip-bg);color:var(--r55-tooltip-text);
    font:500 12.5px/1.45 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
    box-shadow:0 16px 40px rgba(15,23,42,.35);pointer-events:none;white-space:normal;word-break:break-word;
  }
  #ccs-r55-tooltip[data-show="1"]{display:block}

  @media (max-width:1100px){
    .ccs-r55-scroll{border-radius:18px}
    html body table.ccs-r55-grid> :is(thead,tbody,tfoot)>tr> :is(th,td){padding:11px 12px!important}
  }
  @media (max-width:720px){
    .ccs-r55-scroll{border-radius:16px}
    html body table.ccs-r55-grid{font-size:12.5px!important}
    html body table.ccs-r55-grid> :is(thead,tbody,tfoot)>tr> :is(th,td){padding:9px 10px!important}
  }
}
</style>
<script id="ccs-r55-grid-script">
(function(){
'use strict';
var tooltip;
function ensureTooltip(){
  if(tooltip && document.body.contains(tooltip)) return tooltip;
  tooltip=document.createElement('div');
  tooltip.id='ccs-r55-tooltip';
  document.body.appendChild(tooltip);
  return tooltip;
}
function showTooltip(text,x,y){
  if(!text) return;
  var tip=ensureTooltip();
  tip.textContent=text;
  tip.setAttribute('data-show','1');
  positionTooltip(x,y);
}
function positionTooltip(x,y){
  if(!tooltip || tooltip.getAttribute('data-show')!=='1') return;
  var pad=14;
  var rect=tooltip.getBoundingClientRect();
  var left=x+16;
  var top=y+16;
  if(left+rect.width+pad>window.innerWidth) left=Math.max(pad,window.innerWidth-rect.width-pad);
  if(top+rect.height+pad>window.innerHeight) top=Math.max(pad,y-rect.height-18);
  tooltip.style.left=left+'px';
  tooltip.style.top=top+'px';
}
function hideTooltip(){ if(tooltip) tooltip.removeAttribute('data-show'); }
function normalize(text){ return (text||'').replace(/\s+/g,' ').trim().toLowerCase(); }
function roleForHeader(text){
  text=normalize(text);
  if(!text) return {key:'default',width:'10rem'};
  if(/^(id|code)$/.test(text) || /invoice|job|customer id|vehicle id/.test(text)) return {key:'code',width:'8.8rem',nowrap:true};
  if(/customer name|name/.test(text)) return {key:'name',width:'13rem'};
  if(/phone|whatsapp|mobile|nic/.test(text)) return {key:'contact',width:'9.6rem',nowrap:true};
  if(/email/.test(text)) return {key:'clip',width:'14rem',clip:true};
  if(/address|location/.test(text)) return {key:'clip',width:'16rem',clip:true};
  if(/vehicle|plate|registration/.test(text)) return {key:'vehicle',width:'8.8rem'};
  if(/date/.test(text)) return {key:'date',width:'8rem',nowrap:true};
  if(/total|paid|balance|due|amount|price/.test(text)) return {key:'money',width:'8.6rem',nowrap:true};
  if(/status/.test(text)) return {key:'status',width:'7rem'};
  if(/action/.test(text)) return {key:'actions',width:'14rem'};
  if(/vehicle(s)?/.test(text)) return {key:'vehicles',width:'8rem'};
  return {key:'default',width:'10rem'};
}
function setColgroup(table, specs){
  if(table.querySelector('colgroup[data-r55-generated]')) return;
  var cg=document.createElement('colgroup');
  cg.setAttribute('data-r55-generated','1');
  specs.forEach(function(spec){
    var col=document.createElement('col');
    col.style.width=spec.width;
    col.className='r55-w-'+spec.key;
    cg.appendChild(col);
  });
  table.insertBefore(cg, table.firstChild);
}
function directTextCell(cell){
  if(cell.querySelector('img,table,input,select,textarea')) return false;
  if(cell.children.length===0) return true;
  if(cell.children.length===1 && cell.firstElementChild.matches('.r7-location')) return true;
  return false;
}
function markClipCell(cell){
  if(cell.querySelector('.r55-clip')) return;
  if(cell.children.length===1 && cell.firstElementChild.matches('.r7-location')){
    var btn=cell.firstElementChild;
    btn.classList.add('r55-clip');
    return;
  }
  if(directTextCell(cell)){
    cell.classList.add('r55-clip-self');
    return;
  }
  var wrap=document.createElement('span');
  wrap.className='r55-clip';
  while(cell.firstChild) wrap.appendChild(cell.firstChild);
  cell.appendChild(wrap);
}
function candidateTipText(cell){
  var txt=(cell.getAttribute('aria-label')||cell.dataset.r7Location||cell.innerText||'').replace(/\s+/g,' ').trim();
  return txt.length>1 ? txt : '';
}
function bindTooltip(cell){
  if(cell.dataset.r55TooltipBound==='1') return;
  var text=candidateTipText(cell);
  if(!text || text.length<18) return;
  cell.dataset.r55Tip=text;
  cell.dataset.r55TooltipBound='1';
  function shouldShow(){
    var clip = cell.querySelector('.r55-clip, .r7-location');
    if(clip && clip.scrollWidth>clip.clientWidth+2) return true;
    return text.length>28;
  }
  cell.addEventListener('mouseenter',function(e){ if(shouldShow()) showTooltip(text,e.clientX,e.clientY); });
  cell.addEventListener('mousemove',function(e){ if(tooltip && tooltip.getAttribute('data-show')==='1') positionTooltip(e.clientX,e.clientY); });
  cell.addEventListener('mouseleave',hideTooltip);
  cell.addEventListener('focusin',function(){ if(shouldShow()){ var r=cell.getBoundingClientRect(); showTooltip(text,r.left+20,r.top+20); } });
  cell.addEventListener('focusout',hideTooltip);
}
function enhance(table){
  if(table.classList.contains('ccs-r55-grid') || table.closest('table table') || table.closest('[data-ccs-grid-skip]')) return;
  if(!table.querySelector('thead th') && !table.querySelector('tr th')) return;
  if(table.closest('[role="presentation"]') || table.getAttribute('role')==='presentation') return;
  table.classList.add('ccs-r55-grid');
  var parent=table.parentElement;
  if(!parent) return;
  var known=parent.matches('.finance-records-scroll,.tablewrap,.table-wrap,.table-scroll,.table-responsive,.directory-table-wrap,.overflow-x-auto,.ccs-r55-scroll,.ccs-r54-scroll');
  var scroll=known || /auto|scroll/.test(getComputedStyle(parent).overflowX);
  if(!scroll){var wrap=document.createElement('div');parent.insertBefore(wrap,table);wrap.appendChild(table);parent=wrap;}
  parent.classList.add('ccs-r55-scroll');
  parent.classList.remove('ccs-r54-scroll');
  if(!parent.hasAttribute('tabindex')) parent.tabIndex=0;
  if(!parent.hasAttribute('aria-label')) parent.setAttribute('aria-label','Scrollable data table');
  if(!parent.hasAttribute('role')) parent.setAttribute('role','region');

  var headers=Array.from((table.tHead && table.tHead.rows[0] ? table.tHead.rows[0].cells : (table.rows[0]||{}).cells)||[]);
  var specs=headers.map(function(th){ return roleForHeader(th.innerText||th.textContent||''); });
  if(specs.length) setColgroup(table,specs);

  headers.forEach(function(th,index){
    var spec=specs[index] || {key:'default'};
    th.dataset.r55Role=spec.key;
    if(spec.nowrap) th.dataset.r55Nowrap='1';
    var rows=Array.from(table.rows);
    rows.forEach(function(row,rowIndex){
      var cell=row.cells[index];
      if(!cell) return;
      cell.dataset.r55Role=spec.key;
      if(spec.nowrap) cell.dataset.r55Nowrap='1';
      if(rowIndex>0 && spec.clip){
        cell.dataset.r55Role='clip';
        markClipCell(cell);
        bindTooltip(cell);
      }
    });
  });
}
function scan(root){
  if(!root || (root.nodeType!==1 && root.nodeType!==9)) return;
  if(root.matches && root.matches('table')) enhance(root);
  root.querySelectorAll && root.querySelectorAll('table').forEach(enhance);
}
function start(){
  scan(document);
  new MutationObserver(function(records){ records.forEach(function(r){ r.addedNodes.forEach(scan); }); }).observe(document.body,{childList:true,subtree:true});
  window.addEventListener('scroll',hideTooltip,true);
  window.addEventListener('resize',hideTooltip);
}
if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',start,{once:true}); else start();
})();
</script>
