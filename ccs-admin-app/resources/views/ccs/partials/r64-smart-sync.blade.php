@if(\Illuminate\Support\Facades\Route::has('ccs.notifications.smart-sync'))
<meta name="ccs-r64-status-url" content="{{ route('ccs.notifications.smart-sync') }}">
@endif
@if(auth('web')->check())
<meta name="ccs-r66-settings-scope" content="{{ hash_hmac('sha256', 'r66-sync:'.auth('web')->id(), (string)config('app.key')) }}">
@endif
<meta name="ccs-r64-page" content="{{ request()->route()?->getName() }}">
@verbatim
<style id="ccs-r64-smart-sync-style">
[data-ccs-r64-region=dashboard],[data-ccs-r64-region=website-results],[data-ccs-r64-region=vehicles]{display:contents}
.r64-monitor{--r64-green:#259866;--r64-amber:#c38b33;--r64-red:#dc626a;min-width:0}
.r64-head,.r64-subhead{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin:0 0 16px}.r64-head h2,.r64-subhead h3{margin:0 0 4px}.r64-head p,.r64-subhead p{margin:0}.r64-eyebrow{font-size:11px;letter-spacing:.09em;font-weight:750;color:var(--muted,#aaa)}.r64-always,.r64-state{display:inline-flex;align-items:center;gap:7px;font-size:12px;font-weight:650;border:1px solid var(--line,#404047);border-radius:999px;padding:5px 10px;white-space:nowrap}.r64-always{color:var(--r64-green)}.r64-always i,.r64-state i{width:7px;height:7px;border-radius:50%;background:currentColor;flex:none}.r64-state[data-tone=ok]{color:var(--r64-green)}.r64-state[data-tone=warn]{color:var(--r64-amber)}.r64-state[data-tone=bad]{color:var(--r64-red)}.r64-state[data-tone=neutral]{color:var(--muted,#aaa)}
.r64-overview{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}.r64-overview>div{border:1px solid var(--line,#404047);border-radius:14px;padding:15px 17px;background:color-mix(in srgb,var(--panel,#202024) 94%,var(--ink,#eee) 6%);display:grid;gap:5px;min-width:0}.r64-overview span,.r64-overview small{font-size:12px;color:var(--muted,#aaa)}.r64-overview strong{font-size:clamp(15px,1.3vw,20px);font-weight:740;font-variant-numeric:tabular-nums;overflow-wrap:anywhere}.r64-progress{margin:18px 0 24px;display:grid;gap:8px;color:var(--muted,#aaa);font-size:12px}.r64-track{height:4px;background:var(--line,#404047);border-radius:10px;overflow:hidden}.r64-track i{height:100%;width:0%;display:block;background:var(--r64-green);border-radius:inherit;transition:width .3s linear}.r64-subhead{margin-top:25px}.r64-scroll{overflow:auto;border:1px solid var(--line,#404047);border-radius:12px}.r64-table{width:100%;border-collapse:collapse;min-width:680px;font-size:13px}.r64-table th,.r64-table td{padding:12px 13px;text-align:left;border-bottom:1px solid var(--line,#404047);vertical-align:top;line-height:1.5}.r64-table th{font-size:11px;color:var(--muted,#aaa);font-weight:700;letter-spacing:.03em;background:color-mix(in srgb,var(--panel,#202024) 93%,var(--ink,#eee) 7%)}.r64-table tr:last-child td{border-bottom:0}.r64-table td:first-child{font-weight:650}.r64-table small{display:block;color:var(--muted,#aaa);font-size:11px;margin-top:4px}.r64-foot{color:var(--muted,#aaa);font-size:12px;line-height:1.5;margin-top:14px}.r64-queue{display:flex;flex-wrap:wrap;gap:5px;margin:5px 0}.r64-queue span{border:1px solid var(--line,#404047);border-radius:7px;padding:3px 6px;font-size:11px;font-weight:600}.r64-inline-status{display:flex;align-items:center;gap:9px;justify-content:space-between;flex-wrap:wrap;border:1px solid var(--line,#404047);border-radius:10px;padding:8px 12px;margin:0 0 12px;color:var(--muted,#aaa);font-size:12px}.r64-inline-status[hidden]{display:none!important}.r64-inline-status a{font-weight:650;color:var(--ink,#eee)}
#ccsR64BellCount{position:absolute;top:-3px;right:-4px;min-width:14px;height:14px;border-radius:999px;background:#dc4e58;color:#fff;font-size:9px;font-weight:700;padding:0 3px;display:grid;place-items:center;pointer-events:none}#ccsR64BellCount[hidden]{display:none!important}
@media(max-width:1000px){.r64-overview{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:480px){.r64-overview{grid-template-columns:1fr}}@media(prefers-reduced-motion:reduce){.r64-track i{transition:none}}@media print{.r64-inline-status,#ccsR64BellCount{display:none!important}}
/* R67: adapted from the supplied sync.html; only actual sync states animate. */
#ccsR42RefreshButton{box-sizing:border-box!important;display:inline-grid!important;place-items:center!important;width:34px!important;height:34px!important;min-width:34px!important;min-height:34px!important;border:1px solid transparent!important;border-radius:50%!important;background:transparent!important;color:var(--muted,#9ca3af)!important;padding:0!important;box-shadow:none!important;cursor:pointer!important;transition:color .18s ease,border-color .18s ease!important}
#ccsR42RefreshButton:hover{background:transparent!important;color:var(--ink,#e5e7eb)!important;border-color:var(--line,#404047)!important;box-shadow:none!important}
#ccsR42RefreshButton:focus-visible{outline:2px solid var(--accent,#f97316)!important;outline-offset:2px}
#ccsR42RefreshButton>svg{width:19px!important;height:19px!important;animation:none!important;display:block!important;transform:none!important}
#ccsR42RefreshButton .r67-spinner-badge{display:none;position:relative;width:22px;height:22px;flex:none;align-items:center;justify-content:center;pointer-events:none}
#ccsR42RefreshButton:is([data-r67-sync="running"],[data-r67-sync="done"])>svg{display:none!important}
#ccsR42RefreshButton:is([data-r67-sync="running"],[data-r67-sync="done"]) .r67-spinner-badge{display:flex}
#ccsR42RefreshButton .r67-spinner-ring{position:absolute;inset:0;border-radius:50%;border:2.5px solid #16a34a;border-left-color:transparent;border-right-color:transparent;background:transparent;box-sizing:border-box;transition:background-color .3s ease,border-color .3s ease}
#ccsR42RefreshButton[data-r67-sync="running"] .r67-spinner-ring{animation:ccs-r67-spin 1s linear infinite}
#ccsR42RefreshButton[data-r67-sync="done"] .r67-spinner-ring{animation:none;border-color:#009600;background:#009600}
#ccsR42RefreshButton .r67-checkmark{position:relative;z-index:2;width:14px!important;height:14px!important;display:block!important;animation:none!important;transform:none!important;pointer-events:none}
#ccsR42RefreshButton .r67-checkmark path{fill:none;stroke:#fff;stroke-width:2.8;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:22;stroke-dashoffset:22;opacity:0}
#ccsR42RefreshButton[data-r67-sync="done"] .r67-checkmark path{opacity:1;animation:ccs-r67-draw .42s cubic-bezier(.22,1,.36,1) .1s forwards}
#ccsR42RefreshButton[data-r67-sync="error"]{color:#d97706!important}
@keyframes ccs-r67-spin{to{transform:rotate(360deg)}}
@keyframes ccs-r67-draw{to{stroke-dashoffset:0}}
@media(prefers-reduced-motion:reduce){#ccsR42RefreshButton[data-r67-sync="running"] .r67-spinner-ring{animation:none}#ccsR42RefreshButton[data-r67-sync="done"] .r67-checkmark path{animation:none;stroke-dashoffset:0}}
[data-r66-bell-link]{position:relative!important;overflow:visible!important}
#ccsR64BellCount[data-r66-bell-count]{position:absolute!important;inset:auto -5px auto auto!important;top:-4px!important;min-width:17px!important;height:17px!important;padding:0 4px!important;box-sizing:border-box!important;border-radius:999px!important;background:#dc4e58!important;color:white!important;font:700 10px/17px system-ui,sans-serif!important;text-align:center!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;z-index:2;pointer-events:none;white-space:nowrap}
#ccsR64BellCount[data-r66-bell-count][hidden],.website-request-pending[data-r66-website-count][hidden]{display:none!important}
.website-request-pending[data-r66-website-count]:not([hidden]){display:inline-flex!important;align-items:center!important;justify-content:center!important;flex:none!important;min-width:18px!important;min-height:18px!important;padding:1px 6px!important;margin-inline-start:auto!important;border-radius:999px!important;background:#b91c1c!important;color:#fff!important;font:700 11px/1.3 system-ui,sans-serif!important;white-space:nowrap!important}
.r66-interval-box{display:flex;align-items:end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:0 0 20px;padding:16px;border:1px solid var(--line,#404047);border-radius:14px;background:color-mix(in srgb,var(--panel,#202024) 96%,var(--ink,#eee) 4%)}
.r66-interval-box h3{margin:0 0 5px!important}.r66-interval-box p{margin:0!important}.r66-interval-controls{display:flex;align-items:end;gap:9px;flex-wrap:wrap}.r66-interval-controls label{display:grid;gap:5px;margin:0!important;min-width:145px}.r66-interval-controls select{min-height:38px}.r66-interval-controls button{margin:0!important;min-height:38px}.r66-interval-feedback{flex-basis:100%;font-size:12px;color:var(--muted,#aaa)}
</style>
<script id="ccs-r64-smart-sync-script">
(()=>{'use strict';
if(window.__ccsR64SmartSync)return;window.__ccsR64SmartSync=true;
const start=()=>{
 const meta=document.querySelector('meta[name="ccs-r64-status-url"]');if(!meta||!document.body)return;
 let endpoint;try{endpoint=new URL(meta.content,location.href);if(endpoint.origin!==location.origin)return;}catch(_){return;}
 const page=String(document.body.dataset.ccsPage||document.querySelector('meta[name="ccs-r64-page"]')?.content||'').replace(/^t\./,'ccs.');
 const refresh=document.getElementById('ccsR42RefreshButton');const monitor=document.getElementById('settings-smart-sync');
 // R67: reuse the existing button and click handler; do not start any demo timer loop.
 let r67Hold=0;
 if(refresh){
  const badge=document.createElement('span');badge.className='r67-spinner-badge';badge.setAttribute('aria-hidden','true');
  const ring=document.createElement('span');ring.className='r67-spinner-ring';
  const svg=document.createElementNS('http://www.w3.org/2000/svg','svg');svg.setAttribute('class','r67-checkmark');svg.setAttribute('viewBox','0 0 24 24');
  const path=document.createElementNS('http://www.w3.org/2000/svg','path');path.setAttribute('d','M5 12.5l4.5 4.5L19 7.5');svg.append(path);badge.append(ring,svg);refresh.append(badge);
  refresh.dataset.r67Sync='idle';
 }
 function r67Indicator(s){
  if(!refresh)return;clearTimeout(r67Hold);r67Hold=0;
  const previous=refresh.dataset.r67Sync;
  const mode=document.hidden?'idle':s==='Checking'?'running':s==='Connected'&&previous==='running'&&navigator.onLine!==false?'done':s==='Retrying'||s==='Session ended'?'error':'idle';
  refresh.dataset.r67Sync=mode;
  refresh.setAttribute('aria-label',mode==='running'?'Checking for updated data':mode==='done'?'Data check completed; check again':mode==='error'?'Data check failed; check again':'Check for updated data');
  if(mode==='done')r67Hold=setTimeout(()=>{if(refresh.dataset.r67Sync==='done'){refresh.dataset.r67Sync='idle';refresh.setAttribute('aria-label','Check for updated data');}},2000);
 }
 document.addEventListener('visibilitychange',()=>{if(document.hidden)r67Indicator('Idle');});
 window.addEventListener('pagehide',()=>r67Indicator('Idle'));

 const editable='input:not([type=hidden]):not([type=button]):not([type=submit]):not([type=reset]),textarea,select,[contenteditable]:not([contenteditable=false]),[role=textbox]';
 const dialogs='dialog[open],.pos-layer.open,.modal.show,.modal.open,.dialog.open,.ccs-modal.open,[role=dialog][aria-modal=true],[data-state=open][role=dialog]';
 const visible=e=>!!(e&&e.getClientRects().length&&getComputedStyle(e).visibility!=='hidden'&&getComputedStyle(e).display!=='none');
 const networkBad=()=>navigator.onLine===false||['offline','unreachable','server','checking','slow'].includes(window.ccsR63?.state());
 const protectedNow=()=>document.hidden||networkBad()||window.ccsR63?.pauseRefresh()===true||submitting||dirty||Array.from(document.querySelectorAll(dialogs)).some(visible)||!!document.activeElement?.closest?.(editable)||!!Array.from(document.querySelectorAll('#ccsPageContent [aria-invalid=true],#ccsValidationErrors')).find(visible)||performance.now()-lastInteraction<1200||Boolean(window.getSelection?.()?.toString());
 const labels={customers:'Customers',vehicles:'Vehicles',jobs:'Job cards',stock:'Inventory items',stock_units:'Stock / serial units',invoices:'Invoices',invoice_items:'Invoice line items',payments:'Payments / credit & sales',warranties:'Warranties',claims:'Warranty claims',website:'Website requests',website_content:'Website content'};
 const routeModules={'ccs.dashboard':['customers','vehicles','jobs','stock','stock_units','invoices','payments','website','warranties','claims'],'ccs.website.index':['website'],'ccs.vehicles.index':['customers','vehicles'],'ccs.customers':['customers','vehicles','invoices','payments'],'ccs.jobs':['jobs','customers','vehicles'],'ccs.stock':['stock','stock_units'],'ccs.pos':['stock','stock_units'],'ccs.payments.index':['invoices','payments','invoice_items'],'ccs.purchases':['invoices','payments','invoice_items'],'ccs.warranties.index':['warranties','jobs'],'ccs.claims.index':['claims','warranties'],'ccs.serial-records.index':['stock_units','warranties','vehicles'],'ccs.notifications.index':[]};
 const fragmentPages=new Set(['ccs.dashboard','ccs.website.index','ccs.vehicles.index']);
 let timer=0,ticker=0,nextAt=0,last=null,revision=null,renderedRevision=null,lastPage=null,busy=false,dirty=false,submitting=false,stopped=false,failures=0,epoch=0,lastInteraction=0,state='Waiting',active=null,noted=null;
 const scope=document.querySelector('meta[name="ccs-r63-draft-scope"]')?.content||'';
 const syncKey='ccs.r64.last.dashboard.'+scope;
 const settingsScope=document.querySelector('meta[name="ccs-r66-settings-scope"]')?.content||'';
 const intervalKey=settingsScope?'ccs.r66.interval.'+settingsScope:'';
 const deadlineKey=scope?'ccs.r66.next.'+scope:'';
 const countKey=scope?'ccs.r66.counts.'+scope:'';
 const validMinutes=v=>{const n=Number(v);return Number.isInteger(n)&&n>=1&&n<=5?n:1;};
 function readMinutes(){try{return validMinutes(intervalKey?localStorage.getItem(intervalKey):1);}catch(_){return 1;}}
 let minutes=readMinutes();const intervalMs=()=>minutes*60000;
 let counts={};
 const countValid=v=>Number.isSafeInteger(v)&&v>=0;
 function restoreCounts(){try{if(countKey){const saved=JSON.parse(sessionStorage.getItem(countKey)||'null');for(const k of ['unread','website_pending'])if(saved&&countValid(saved[k])&&Number.isFinite(saved[k+'_at'])&&Date.now()-saved[k+'_at']>=0&&Date.now()-saved[k+'_at']<900000&&(saved[k+'_at']>=(counts[k+'_at']||0))){counts[k]=saved[k];counts[k+'_at']=saved[k+'_at'];}}}catch(_){}}
 restoreCounts();
 function rememberCounts(){if(countKey)try{sessionStorage.setItem(countKey,JSON.stringify(counts));}catch(_){}}
 const bellSelector='[data-r66-bell-count]';const websiteSelector='[data-r66-website-count]';
 function readInitialCounts(){for(const [key,selector] of [['unread',bellSelector],['website_pending',websiteSelector]]){const el=document.querySelector(selector);if(!el)continue;const raw=el.dataset.r66Value;if(raw!==undefined&&/^\d+$/.test(raw)&&countValid(Number(raw))){counts[key]=Number(raw);counts[key+'_at']=Date.now();}}}
 readInitialCounts();rememberCounts();
 let lastDashboard=null;try{if(scope){const t=Number(sessionStorage.getItem(syncKey));if(t>0&&t<=Date.now())lastDashboard=t;}}catch(_){}
 function pageUpdated(key){lastPage=Date.now();renderedRevision=key;if(page==='ccs.dashboard'){lastDashboard=lastPage;if(scope)try{sessionStorage.setItem(syncKey,String(lastPage));}catch(_){}}}
 const text=(key,val)=>{if(monitor){for(const e of monitor.querySelectorAll('[data-r64-field="'+key+'"]'))e.textContent=val;}};
 const format=v=>{if(!v)return 'Not observed';const d=new Date(v);if(!Number.isFinite(d.getTime()))return 'Unknown';return d.toLocaleString('en-LK',{timeZone:'Asia/Colombo',month:'short',day:'2-digit',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:true});};
 const tone=s=>['On schedule','Configured','Success','OK'].includes(s)?'ok':/Overdue|missing|failed|error/i.test(s)?'bad':/Review|required|Partial|Ready|running/i.test(s)?'warn':'neutral';
 const create=(tag,content,cls)=>{const e=document.createElement(tag);if(content!==undefined)e.textContent=String(content);if(cls)e.className=cls;return e;};
 const badge=s=>{const e=create('span',undefined,'r64-state');e.dataset.tone=tone(s);e.append(create('i'),document.createTextNode(s));return e;};
 const setState=(s,detail)=>{state=s;text('connection',s);text('activity',detail);if(refresh){refresh.title='Smart Syncing • '+detail;refresh.dataset.refreshState=s==='Checking'?'running':'';refresh.setAttribute('data-busy',s==='Checking'?'1':'0');refresh.setAttribute('aria-busy',String(s==='Checking'));r67Indicator(s);}};
 const markInteraction=()=>{lastInteraction=performance.now();epoch++;};
 ['pointerdown','keydown','touchstart'].forEach(t=>document.addEventListener(t,markInteraction,{capture:true,passive:true}));
 ['input','change'].forEach(t=>document.addEventListener(t,e=>{if(e.isTrusted&&e.target.closest?.(editable)){markInteraction();const form=e.target.closest('form');if(!form||!['get','dialog'].includes((form.method||'get').toLowerCase()))dirty=true;}},true));
 document.addEventListener('submit',e=>{if(!['get','dialog'].includes((e.target.method||'get').toLowerCase())){submitting=true;dirty=true;}markInteraction();},true);
 window.addEventListener('ccs-cart-changed',markInteraction);
 // Read-only display regions only. Never clone a form, button handler or executable markup.
 function safeRegion(el){if(!el||el.querySelector('script,iframe,object,embed,base,meta,link,form,input,textarea,select,dialog,[contenteditable],[srcdoc]'))return false;for(const node of [el,...el.querySelectorAll('*')]){if(node.tagName.toLowerCase()==='button'&&!node.disabled)return false;for(const a of node.attributes){if(/^on/i.test(a.name))return false;if(/^(href|src|xlink:href)$/i.test(a.name)){try{const u=new URL(a.value,location.href);if(!['http:','https:'].includes(u.protocol)||u.origin!==location.origin)return false;}catch(_){return false;}}}}return true;}
 function paintRegions(html){
  const template=document.createElement('template');template.innerHTML=html;const fresh=template.content;
  const current=Array.from(document.querySelectorAll('#ccsPageContent [data-ccs-r64-region]'));
  if(!current.length)return false;
  const plans=[];for(const old of current){const key=old.getAttribute('data-ccs-r64-region');const matches=Array.from(fresh.querySelectorAll('[data-ccs-r64-region]')).filter(e=>e.getAttribute('data-ccs-r64-region')===key);if(matches.length!==1||!safeRegion(matches[0])||!safeRegion(old))return false;const oldStyles=Array.from(old.querySelectorAll('style')).map(e=>e.textContent);const newStyles=Array.from(matches[0].querySelectorAll('style')).map(e=>e.textContent);if(JSON.stringify(oldStyles)!==JSON.stringify(newStyles))return false;plans.push([old,matches[0]]);}
  for(const [old,newer] of plans){if(old.innerHTML===newer.innerHTML)continue;const opened=Array.from(old.querySelectorAll('details')).map(e=>e.open);const scroll=Array.from(old.querySelectorAll('.tablewrap,.wr25-table-scroll,.ccs-r54-scroll,.ccs-r56-scroll')).map(e=>[e.scrollLeft,e.scrollTop]);old.replaceChildren(...Array.from(newer.childNodes).map(n=>document.importNode(n,true)));Array.from(old.querySelectorAll('details')).forEach((e,i)=>{if(opened[i]!==undefined)e.open=opened[i];});const changed=old.querySelectorAll('.tablewrap,.wr25-table-scroll,.ccs-r54-scroll,.ccs-r56-scroll');scroll.forEach(([x,y],i)=>{if(changed[i]){changed[i].scrollLeft=x;changed[i].scrollTop=y;}});}
  return true;
 }
 function inlineNotice(message,showLink=false){
  const target=document.getElementById('ccsPageContent');if(!target||monitor)return;let el=document.getElementById('ccsR64UpdateNotice');if(!el){el=create('div',undefined,'r64-inline-status');el.id='ccsR64UpdateNotice';el.setAttribute('role','status');target.prepend(el);}if(!message){el.hidden=true;return;}
  el.hidden=false;const messageEl=create('span',message);el.replaceChildren(messageEl);
  if(showLink){const a=create('a','Open latest list');const url=new URL(location.href);url.searchParams.delete('__ccs_r42_refresh');a.href=url.href;el.append(a);}
 }
 function renderMonitor(data){if(!monitor)return;
  const tbody=monitor.querySelector('[data-r64-data]');const rows=[];
  for(const [key,value] of Object.entries(data.data||{})){const tr=create('tr');tr.append(create('td',labels[key]||key),create('td',value?Number(value.count).toLocaleString('en-LK'):'—'),create('td',format(value?.last)));const status=create('td');status.append(badge(value?'OK':'Not observed'));tr.append(status);rows.push(tr);}
  if(rows.length)tbody.replaceChildren(...rows);
  const jobs=monitor.querySelector('[data-r64-jobs]');if(jobs&&Array.isArray(data.jobs)){const jr=[];for(const item of data.jobs){const tr=create('tr'),st=create('td'),interval=create('td',item.key==='website'?'On request + '+minutes+' min browser check':item.interval),detail=create('td');st.append(badge(item.state));interval.append(create('small',item.next?'Next: '+format(item.next):'Next: event driven / unknown'));detail.append(create('span',item.detail||''));if(item.queue){const q=create('div',undefined,'r64-queue');for(const [key,value] of Object.entries(item.queue))q.append(create('span',key+' '+value));detail.append(q);}tr.append(create('td',item.label),st,create('td',format(item.last)),interval,detail);jr.push(tr);}jobs.replaceChildren(...jr);}
 }
 function sidebar(data){
  let fresh=false;for(const key of ['website_pending','unread'])if(countValid(data[key])){counts[key]=data[key];counts[key+'_at']=Date.now();fresh=true;}
  if(fresh)rememberCounts();
  if(countValid(counts.website_pending))document.querySelectorAll(websiteSelector).forEach(e=>{const v=String(counts.website_pending);if(e.textContent!==v)e.textContent=v;e.hidden=counts.website_pending===0;e.dataset.r66Value=v;});
  if(countValid(counts.unread))document.querySelectorAll(bellSelector).forEach(e=>{const v=counts.unread>99?'99+':String(counts.unread);if(e.textContent!==v)e.textContent=v;e.hidden=counts.unread===0;e.dataset.r66Value=String(counts.unread);e.closest('a')?.setAttribute('aria-label','Notifications ('+counts.unread+' unread)');});
 }
 sidebar({});
 function keyFor(data){const keys=routeModules[page];if(!keys)return null;return JSON.stringify([keys.map(k=>data.data?.[k]?.signature??null),page==='ccs.notifications.index'||page==='ccs.dashboard'?data.alerts_revision:null,page==='ccs.dashboard'?data.revision:null]);}
 async function fragment(){
  if(protectedNow())return false;const seq=epoch;const url=new URL(location.href);url.hash='';url.searchParams.set('__ccs_r42_refresh','idle');
  const controller=new AbortController();const deadline=setTimeout(()=>controller.abort(),12000);
  try{const response=await fetch(url.href,{credentials:'same-origin',cache:'no-store',redirect:'error',headers:{Accept:'text/html','X-CCS-R64-Fragment':'1'},signal:controller.signal});if(!response.ok||response.headers.get('X-CCS-Smart-Fragment')!=='r64')return false;const html=await response.text();if(html.length>1000000||epoch!==seq||protectedNow())return false;return paintRegions(html);}finally{clearTimeout(deadline);}
 }
 function schedule(ms,persist=false){clearTimeout(timer);timer=0;nextAt=Date.now()+ms;if(persist&&deadlineKey)try{sessionStorage.setItem(deadlineKey,JSON.stringify({at:nextAt,minutes}));}catch(_){}if(!stopped&&!document.hidden)timer=setTimeout(()=>{timer=0;check(false);},ms);}
 function savedDelay(){try{const d=JSON.parse(sessionStorage.getItem(deadlineKey)||'null');if(d&&d.minutes===minutes&&Number.isFinite(d.at)&&d.at-Date.now()<=intervalMs())return Math.max(0,d.at-Date.now());}catch(_){}return intervalMs();}
 function paintInterval(){text('interval',minutes===1?'1 minute':minutes+' minutes');const select=monitor?.querySelector('[data-r66-interval]');if(select)select.value=String(minutes);}
 function changeInterval(n,persist){minutes=validMinutes(n);let saved=false;if(persist&&intervalKey)try{localStorage.setItem(intervalKey,String(minutes));saved=true;}catch(_){}paintInterval();if(!stopped)schedule(intervalMs(),true);return saved;}
 const intervalSelect=monitor?.querySelector('[data-r66-interval]');paintInterval();
 monitor?.querySelector('[data-r66-save]')?.addEventListener('click',()=>{const raw=Number(intervalSelect?.value);if(!Number.isInteger(raw)||raw<1||raw>5)return;const saved=changeInterval(raw,true);const out=monitor.querySelector('[data-r66-feedback]');if(out)out.textContent=saved?'Saved on this browser. Automatic sync remains on.':'Applied for this page; browser storage is unavailable.';});
 window.addEventListener('storage',e=>{if(intervalKey&&e.key===intervalKey)changeInterval(readMinutes(),false);});
 async function check(manual){
  if(busy||stopped||document.hidden)return;
  if(networkBad()){setState('Waiting','Connection unavailable — background checks will resume automatically');schedule(10000);return;}
  busy=true;const started=performance.now();setState('Checking','Checking live data…');const controller=new AbortController();active=controller;const deadline=setTimeout(()=>controller.abort(),12000);
  try{
   const url=new URL(endpoint.href);url.searchParams.set('__ccs_r42_refresh','idle');if(monitor)url.searchParams.set('monitor','1');
   const response=await fetch(url.href,{credentials:'same-origin',cache:'no-store',redirect:'error',headers:{Accept:'application/json'},signal:controller.signal});
   if(response.status===401||response.status===419||response.status===403){stopped=true;setState('Session ended','Sign in again to resume sync');return;}
   if(!response.ok||response.headers.get('X-CCS-Smart-Sync')!=='r64')throw Error('Sync unavailable');const data=await response.json();if(data.version!=='r64')throw Error('Invalid response');
   last=data.checked_at;failures=0;sidebar(data);renderMonitor(data);text('last',format(last));
   const key=keyFor(data);const initial=revision===null;const change=key!==null&&key!==renderedRevision;revision=key??'none';
   if(fragmentPages.has(page)){
    if((manual||change||!lastPage||Date.now()-lastPage>intervalMs()*2)&&!protectedNow()){
     try{if(await fragment()){pageUpdated(key);inlineNotice('');}else if(change&&!initial)inlineNotice('Fresh data is available. This screen is protected.',true);}catch(_){if(change&&!initial)inlineNotice('Data received; screen update could not complete.',true);}
    }else if(change&&!initial)inlineNotice('New data detected. Sync will apply when you finish editing.');
   }else if(page==='ccs.pos'){
    if((manual||change)&&!protectedNow()&&typeof window.ccsR42RefreshCatalog==='function'){try{if(await window.ccsR42RefreshCatalog()){pageUpdated(key);inlineNotice('');}}catch(_){}}
   }else if(key!==null){if(initial)renderedRevision=key;else if(change&&noted!==key){inlineNotice('New database changes detected. Current edit controls remain untouched.',true);noted=key;}}
   text('page',lastDashboard?format(new Date(lastDashboard).toISOString()):'Not observed in this tab');
   setState('Connected',performance.now()-started>4000?'Data check completed; response was slow':'Data check successful');schedule(intervalMs(),true);
  }catch(e){if(!document.hidden&&!stopped){failures++;setState('Retrying','Background data check failed; checking again');schedule(Math.min(60000,10000*failures));}}
  finally{clearTimeout(deadline);active=null;busy=false;if(refresh?.dataset.r67Sync==='running'){r67Indicator('Idle');refresh.setAttribute('aria-busy','false');refresh.setAttribute('data-busy','0');}if(!stopped&&!document.hidden&&!timer)schedule(1000);}
 }
 function tick(){if(!monitor||monitor.hidden)return;const seconds=nextAt?Math.max(0,Math.ceil((nextAt-Date.now())/1000)):0;text('next',stopped?'Sign in again':busy?'Checking…':nextAt?Math.floor(seconds/60)+'m '+String(seconds%60).padStart(2,'0')+'s':'—');const bar=monitor.querySelector('[data-r64-progress]');if(bar)bar.style.width=busy?'100%':Math.max(0,Math.min(100,(1-seconds/(minutes*60))*100))+'%';}
 if(refresh){refresh.title='Smart Syncing';refresh.setAttribute('aria-label','Check for updated data');refresh.addEventListener('click',()=>{lastInteraction=performance.now()-2000;check(true);});}
 monitor?.querySelector('[data-r64-check]')?.addEventListener('click',()=>check(true));
 document.addEventListener('visibilitychange',()=>{if(document.hidden){clearTimeout(timer);timer=0;active?.abort();}else if(!stopped)schedule(nextAt?Math.max(0,nextAt-Date.now()):savedDelay());});
 window.addEventListener('online',()=>{if(!stopped)schedule(1500);});window.addEventListener('offline',()=>{clearTimeout(timer);active?.abort();setState('Waiting','No internet connection');schedule(10000);});
 window.addEventListener('pageshow',e=>{if(e.persisted){restoreCounts();sidebar({});minutes=readMinutes();paintInterval();submitting=false;dirty=false;if(monitor&&!ticker)ticker=setInterval(tick,500);if(!stopped)schedule(savedDelay());}});
 if(monitor)ticker=setInterval(tick,500);window.addEventListener('pagehide',()=>{clearTimeout(timer);clearInterval(ticker);ticker=0;active?.abort();});
 // Healthy navigation stays silent; never navigate or reload on a timer.
 schedule(monitor?800:savedDelay(),!monitor);window.ccsR64={check:()=>check(true),state:()=>state,interval:()=>minutes};
};
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();
})();
</script>
@endverbatim
