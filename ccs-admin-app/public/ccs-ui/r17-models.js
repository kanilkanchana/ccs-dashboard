(()=>{'use strict';
const mode=document.currentScript?.dataset.mode||'public';
const norm=s=>String(s??'').trim().replace(/\s+/g,' ');
const key=s=>norm(s).toLocaleLowerCase();
const label=r=>`${r.make} ${r.model}${r.code?' — '+r.code:''}`;
function catalog(){const list=window.CCS_CONTENT?.models;if(!Array.isArray(list))return [];
 const seen=new Set(),rows=[];for(const m of list){if(!m||m._ccs_deleted||m.active===false||m.active===0)continue;
 const r={make:norm(m.make),model:norm(m.model),code:norm(m.code)};if(!r.make||!r.model)continue;
 const k=key(label(r));if(seen.has(k))continue;seen.add(k);rows.push(r);}
 return rows.sort((a,b)=>a.make.localeCompare(b.make)||a.model.localeCompare(b.model)||a.code.localeCompare(b.code));}
function populate(select,rows,{publicValue=false,other=false}={}){const groups=new Map();select.replaceChildren(new Option(rows.length?'Choose a vehicle model…':'No published models available',''));
 rows.forEach((r,i)=>{let g=groups.get(key(r.make));if(!g){g=document.createElement('optgroup');g.label=r.make;groups.set(key(r.make),g);select.append(g);}
 const o=new Option(`${r.model}${r.code?' — '+r.code:''}`,publicValue?label(r):String(i));g.append(o);});
 if(other)select.add(new Option('Other hybrid / not listed','Other hybrid / not listed'));}
function setValue(input,value){if(input.disabled||input.readOnly)return;input.value=value;input.dispatchEvent(new Event('input',{bubbles:true}));input.dispatchEvent(new Event('change',{bubbles:true}));}
function box(rows,change){const wrap=document.createElement('div');wrap.className='ccs-r17-model-picker';const title=document.createElement('label');title.textContent='Car Models · select from catalog';const select=document.createElement('select');select.className='ccs-r17-model-select';select.setAttribute('aria-label','Select a published car model');title.append(select);wrap.append(title);const hint=document.createElement('small');hint.textContent='Choose a model, or enter vehicle details manually below.';wrap.append(hint);populate(select,rows);select.addEventListener('change',()=>{if(select.value==='')return;const r=rows[Number(select.value)];if(r)change(r);});return wrap;}
function insertPicker(input,wrap){const parent=input.closest('label')||input.closest('.field')||input;parent.before(wrap);}
function admin(rows){for(const form of document.forms){const make=form.elements.namedItem('make'),model=form.elements.namedItem('model');if(!(make instanceof HTMLInputElement)||!(model instanceof HTMLInputElement)||model.disabled||model.readOnly||!form.elements.namedItem('registration_number')||form.closest('.cms-form')||model.id==='cms-model'||model.dataset.ccsR17)continue;
 model.dataset.ccsR17='1';const wrap=box(rows,r=>{setValue(make,r.make);setValue(model,r.model);});insertPicker(model,wrap);}}
function publicForms(rows){for(const select of document.querySelectorAll('select[name="vehicle"],select#inspection-vehicle')){if(select.closest('footer')||select.dataset.ccsR17)continue;select.dataset.ccsR17='1';const old=select.value;populate(select,rows,{publicValue:true,other:true});if([...select.options].some(o=>o.value===old))select.value=old;select.classList.add('ccs-r17-model-select');}
 for(const input of document.querySelectorAll('input[name="vehicle"]')){if(input.type==='hidden'||input.disabled||input.readOnly||input.closest('footer')||input.dataset.ccsR17)continue;input.dataset.ccsR17='1';insertPicker(input,box(rows,r=>setValue(input,label(r))));}}
const brandText=s=>/^c\s*\.\s*c\s*\.\s*s\s*\.\s*solutions$/i.test(norm(s));
function about(a){try{const u=new URL(a.getAttribute('href'),location.href);return u.origin===location.origin&&/^\/(?:about(?:[-_]?us)?)(?:\.html?|\/)?$/i.test(u.pathname);}catch{return false;}}
function clean(){for(const root of document.querySelectorAll('header,.site-header,nav,.mobile-nav,#site-loader,.site-loader,.loader-center')){if(root.closest('footer,.site-footer'))continue;
 for(const a of root.querySelectorAll('a[href]'))if(about(a)||/^about\s+us$/i.test(norm(a.textContent)))a.remove();
 if(root.matches('nav,.mobile-nav')&&!root.matches('header,.site-header,#site-loader,.site-loader,.loader-center'))continue;
 const walker=document.createTreeWalker(root,NodeFilter.SHOW_TEXT),hits=[];while(walker.nextNode()){const n=walker.currentNode;if(brandText(n.nodeValue)&&!n.parentElement.closest('script,style,footer,.site-footer'))hits.push(n);}
 for(const n of hits){const p=n.parentElement;if(!p)continue;if(p.children.length===0&&brandText(p.textContent)&&p!==root&&!p.matches('a,button'))p.remove();else n.remove();}}}
function start(){const rows=catalog();if(mode==='admin'){admin(rows);const watch=new MutationObserver(records=>{if(records.some(r=>[...r.addedNodes].some(n=>n.nodeType===1&&(n.matches?.('form,input')||n.querySelector?.('form,input')))))admin(rows);});watch.observe(document.body,{childList:true,subtree:true});}else{clean();publicForms(rows);const watch=new MutationObserver(records=>{if(records.some(r=>r.type==='characterData'||[...r.addedNodes].some(n=>n.nodeType===1||n.nodeType===3)))clean();});for(const r of document.querySelectorAll('header,.site-header,nav,.mobile-nav,#site-loader,.site-loader'))if(!r.closest('footer,.site-footer'))watch.observe(r,{childList:true,subtree:true,characterData:true});}}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();
})();
