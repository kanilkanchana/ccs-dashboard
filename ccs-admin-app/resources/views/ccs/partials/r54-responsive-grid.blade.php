{{-- CCS R54 responsive data grids --}}
<style id="ccs-r54-grid-style">
:root{--r54-line:#cbd5e1;--r54-head:#f1f5f9;--r54-alt:rgba(100,116,139,.035)}
html[data-ccs-theme="dark"],html.dark,body:has(.dev-shell){--r54-line:#45546a;--r54-head:#263347;--r54-alt:rgba(148,163,184,.05)}
@media screen{
.ccs-r54-scroll{display:block;max-width:100%;min-width:0;overflow-x:auto!important;overscroll-behavior-x:contain;scrollbar-width:auto;scrollbar-color:var(--r54-line) transparent;-webkit-overflow-scrolling:touch}
.ccs-r54-scroll:focus-visible{outline:2px solid #f97316;outline-offset:-2px}
html body table.ccs-r54-grid{width:100%;max-width:none!important;border-collapse:separate!important;border-spacing:0!important;border:1px solid var(--r54-line)!important;table-layout:auto!important;font-size:clamp(12px,.85vw,14px)!important}
html body table.ccs-r54-grid> :is(thead,tbody,tfoot)>tr> :is(th,td){border:0!important;border-inline-end:1px solid var(--r54-line)!important;border-bottom:1px solid var(--r54-line)!important;padding:9px 10px!important;line-height:1.4!important;vertical-align:middle;overflow-wrap:anywhere;box-sizing:border-box}
html body table.ccs-r54-grid> :is(thead,tbody,tfoot)>tr> :is(th,td):last-child{border-inline-end:0!important}
html body table.ccs-r54-grid> :is(tbody,tfoot):last-child>tr:last-child> :is(th,td){border-bottom:0!important}
html body table.ccs-r54-grid>thead>tr>th{background:var(--r54-head)!important;font-weight:700!important;text-align:start}
html body table.ccs-r54-grid>tbody>tr:nth-child(even)>td{background-color:var(--r54-alt)}
html body table.ccs-r54-grid .money{white-space:nowrap;text-align:end;font-variant-numeric:tabular-nums}
html body #ccsPageContent table.finance-records.ccs-r54-grid{min-width:1120px!important}
html body #ccsPageContent table.finance-records.ccs-r54-grid :is(th,td):nth-child(1){min-width:104px}
html body #ccsPageContent table.finance-records.ccs-r54-grid :is(th,td):nth-child(2){min-width:116px}
html body #ccsPageContent table.finance-records.ccs-r54-grid :is(th,td):is(:nth-child(3),:nth-child(4),:nth-child(6),:nth-child(7)){white-space:nowrap}
html body #ccsPageContent table.finance-records.ccs-r54-grid :is(th,td):nth-child(5){min-width:105px;max-width:170px}
html body #ccsPageContent table.finance-records.ccs-r54-grid .r7-location{max-width:100%!important;white-space:normal!important;overflow-wrap:anywhere;text-align:start}
html body #ccsPageContent table.finance-records.ccs-r54-grid .r38-row-actions{min-width:0!important;gap:5px!important}
html body #ccsPageContent table.finance-records.ccs-r54-grid .finance-state{white-space:nowrap}
@media(max-width:700px){html body table.ccs-r54-grid> :is(thead,tbody,tfoot)>tr> :is(th,td){padding:7px 8px!important}}
}
</style>
<script id="ccs-r54-grid-script">
(function(){
'use strict';
function enhance(table){
 if(table.classList.contains('ccs-r54-grid') || table.closest('table table') || table.closest('[data-ccs-grid-skip]')) return;
 if(!table.querySelector('thead th') && !table.querySelector('tr th')) return;
 if(table.closest('[role="presentation"]') || table.getAttribute('role')==='presentation') return;
 table.classList.add('ccs-r54-grid');
 var parent=table.parentElement;
 if(!parent) return;
 var known=parent.matches('.finance-records-scroll,.tablewrap,.table-wrap,.table-scroll,.table-responsive,.directory-table-wrap,.overflow-x-auto,.ccs-r54-scroll');
 var scroll=known || /auto|scroll/.test(getComputedStyle(parent).overflowX);
 if(!scroll){var wrap=document.createElement('div');parent.insertBefore(wrap,table);wrap.appendChild(table);parent=wrap;}
 parent.classList.add('ccs-r54-scroll');
 if(!parent.hasAttribute('tabindex')) parent.tabIndex=0;
 if(!parent.hasAttribute('aria-label')) parent.setAttribute('aria-label','Scrollable data table');
 if(!parent.hasAttribute('role')) parent.setAttribute('role','region');
}
function scan(root){if(root.nodeType!==1 && root.nodeType!==9)return;if(root.matches && root.matches('table'))enhance(root);root.querySelectorAll('table').forEach(enhance);}
function start(){scan(document);new MutationObserver(function(records){records.forEach(function(r){r.addedNodes.forEach(scan);});}).observe(document.body,{childList:true,subtree:true});}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();
})();
</script>
