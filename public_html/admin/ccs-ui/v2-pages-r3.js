/* Live V2 directory interactions. No sample records, no storage writes. */
(()=>{'use strict';
const by=id=>document.getElementById(id);
document.addEventListener('click',e=>{
const open=e.target.closest('[data-r3-open]');if(open){const d=by(open.dataset.r3Open);if(d&&!d.open)d.showModal();return;}
const close=e.target.closest('[data-r3-close]');if(close){close.closest('dialog')?.close();return;}
if(e.target.closest('[data-r3-clear-cart]')){by('clearItems')?.click();return;}
const csv=e.target.closest('[data-r3-csv]');if(!csv)return;const table=by(csv.dataset.r3Csv);if(!table)return;
const quote=s=>{s=String(s).trim();if(/^[=+@\-\t\r]/.test(s))s="'"+s;return '"'+s.replaceAll('"','""')+'"';};
const rows=[...table.rows].filter(r=>!r.hidden).map(r=>[...r.cells].slice(0,-1).map(c=>quote(c.innerText)).join(','));
const href=URL.createObjectURL(new Blob(['\ufeff'+rows.join('\r\n')],{type:'text/csv;charset=utf-8'}));const a=document.createElement('a');a.href=href;a.download='ccs-'+location.pathname.split('/').filter(Boolean).pop()+'-page.csv';a.click();setTimeout(()=>URL.revokeObjectURL(href),1000);
});
for(const field of document.querySelectorAll('[data-r3-filter],[data-r3-status]'))field.addEventListener('input',()=>{const table=by(field.dataset.r3Filter||field.dataset.r3Status);if(!table)return;const search=document.querySelector('[data-r3-filter="'+table.id+'"]')?.value.toLowerCase().trim()||'';const status=document.querySelector('[data-r3-status="'+table.id+'"]')?.value||'';for(const r of table.tBodies[0].rows)r.hidden=!!(search&&!r.textContent.toLowerCase().includes(search)||status&&r.dataset.r3RowStatus!==status);});
})();
