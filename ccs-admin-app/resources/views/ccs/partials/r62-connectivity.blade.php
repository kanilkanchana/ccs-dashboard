@if(request()->routeIs('ccs.*','t.*') && auth('web')->check())
<meta name="ccs-r63-draft-scope" content="{{ hash_hmac('sha256', 'r63-draft:'.session()->getId().':'.auth('web')->id(), (string)config('app.key')) }}">
<meta name="ccs-r63-page-saved" content="{{ session('success') && !$errors->any() ? '1' : '0' }}">
@endif
@verbatim
<style id="ccs-r63-connectivity-css">
#ccs-r63-network[hidden]{display:none!important}
#ccs-r63-network{position:fixed;left:50%;top:calc(12px + env(safe-area-inset-top,0px));transform:translateX(-50%);width:min(640px,calc(100% - 24px));box-sizing:border-box;z-index:2147483000;display:flex;align-items:center;gap:12px;padding:12px 16px;border:1px solid #a54448;border-left:4px solid #f15d66;border-radius:14px;background:#281a1c;color:#fff4f5;box-shadow:0 10px 36px #0006;font:500 13px/1.4 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;letter-spacing:normal;text-align:left;pointer-events:none;isolation:isolate}
#ccs-r63-network:is([data-state=checking],[data-state=slow],[data-state=review]){background:#2b2417;border-color:#916d32;border-left-color:#f3bd55;color:#fff5dc}
#ccs-r63-network[data-state=connected]{background:#152a22;border-color:#397b5d;border-left-color:#53d995;color:#e6fff0}
#ccs-r63-network .r63-icon{width:32px;height:32px;border-radius:10px;display:grid;place-items:center;flex:0 0 32px;background:#ffffff0c;color:#ff8289}
#ccs-r63-network:is([data-state=checking],[data-state=slow],[data-state=review]) .r63-icon{color:#ffd37f}
#ccs-r63-network[data-state=connected] .r63-icon{color:#6ee7a5}
#ccs-r63-network .r63-icon svg{width:20px;height:20px;display:none;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
#ccs-r63-network[data-state=offline] .r63-offline,#ccs-r63-network[data-state=unreachable] .r63-offline,#ccs-r63-network[data-state=server] .r63-server,#ccs-r63-network:is([data-state=checking],[data-state=slow],[data-state=review]) .r63-checking,#ccs-r63-network[data-state=connected] .r63-connected{display:block}
#ccs-r63-network:is([data-state=checking],[data-state=slow]) .r63-checking{animation:r63-network-spin 1s linear infinite}
#ccs-r63-network[data-state=review] .r63-checking{display:none}
#ccs-r63-network[data-state=review] .r63-server{display:block}
#ccs-r63-network .r63-copy{flex:1;min-width:0;overflow-wrap:anywhere}
#ccs-r63-network .r63-title{display:block;font-size:14px;font-weight:750;line-height:1.35;color:inherit;margin:0 0 2px}
#ccs-r63-network .r63-detail{display:block;font-size:12px;opacity:.83;color:inherit;margin:0}
html[data-ccs-theme=light] #ccs-r63-network,html.light #ccs-r63-network{background:#fff2f2;color:#8b212b;border-color:#edb8bf;border-left-color:#d94451;box-shadow:0 8px 26px #45202022}
html[data-ccs-theme=light] #ccs-r63-network:is([data-state=checking],[data-state=slow],[data-state=review]),html.light #ccs-r63-network:is([data-state=checking],[data-state=slow],[data-state=review]){background:#fffae9;color:#76500e;border-color:#eddbac;border-left-color:#c28a21}
html[data-ccs-theme=light] #ccs-r63-network[data-state=connected],html.light #ccs-r63-network[data-state=connected]{background:#eaf9f0;color:#185a39;border-color:#b6dfc6;border-left-color:#25965c}
html[data-ccs-theme=light] #ccs-r63-network .r63-icon,html.light #ccs-r63-network .r63-icon{color:inherit;background:#00000006}
@keyframes r63-network-spin{to{transform:rotate(360deg)}}
@media(max-width:480px){#ccs-r63-network{padding:10px 12px;gap:9px;top:calc(8px + env(safe-area-inset-top,0px));border-radius:12px}.r63-title{font-size:13px!important}}
@media(prefers-reduced-motion:reduce){#ccs-r63-network .r63-checking{animation:none}}
@media print{#ccs-r63-network{display:none!important}}

/* R48 is retired by installer; defensive suppression for cached markup. */
#ccsR48Network,#ccsR48NetworkDot,#ccs-r62-network{display:none!important}
#ccs-r63-network[data-modal=true]{position:sticky;top:0;left:auto;transform:none;width:100%;margin:0 0 10px;flex:0 0 auto;z-index:2147483000;border-radius:12px}
#ccs-r63-network .r63-ack{pointer-events:auto;flex:none;align-self:center;border:1px solid currentColor;background:transparent;color:inherit;border-radius:9px;padding:7px 10px;font:650 12px/1.3 system-ui;cursor:pointer;white-space:normal;max-width:125px}
#ccs-r63-network .r63-ack[hidden]{display:none!important}
.ccs-r63-draft{display:flex;align-items:center;flex-wrap:wrap;gap:8px;border:1px solid #b38743;border-radius:10px;padding:10px 12px;margin:0 0 12px;color:inherit;font:500 12px/1.4 system-ui;background:color-mix(in srgb,currentColor 5%,transparent)}
.ccs-r63-draft span{flex:1 1 220px}.ccs-r63-draft button{font:600 12px/1.2 system-ui;padding:7px 10px;border-radius:8px;min-height:32px}
@media print{.ccs-r63-draft{display:none!important}}
</style>
<script id="ccs-r63-connectivity-js">
(()=>{
'use strict';
if(window.__ccsR63Connectivity)return;
window.__ccsR63Connectivity=true;
const nativeFetch=window.fetch.bind(window);
const start=()=>{
 if(!document.body||document.getElementById('ccs-r63-network'))return;
 const banner=document.createElement('div');
 banner.id='ccs-r63-network';banner.hidden=true;
 banner.setAttribute('role','status');banner.setAttribute('aria-live','polite');banner.setAttribute('aria-atomic','true');
 banner.innerHTML='<span class="r63-icon" aria-hidden="true"><svg class="r63-offline" viewBox="0 0 24 24"><path d="M3 9a14 14 0 0 1 3-2m4-1a14 14 0 0 1 11 3M6 13a9 9 0 0 1 4-2m4 0a9 9 0 0 1 4 2M9 17a4.5 4.5 0 0 1 6 0M3 3l18 18"/><circle cx="12" cy="21" r=".7"/></svg><svg class="r63-server" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="13" width="18" height="7" rx="2"/><path d="M7 7.5h.01M7 16.5h.01M12 7.5h5M12 16.5h5"/></svg><svg class="r63-checking" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-9-9"/></svg><svg class="r63-connected" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.7 2.7L16 9"/></svg></span><span class="r63-copy"><strong class="r63-title"></strong><span class="r63-detail"></span></span><button type="button" class="r63-ack" hidden>I checked records</button>';
 document.body.appendChild(banner);
 const title=banner.querySelector('.r63-title'),detail=banner.querySelector('.r63-detail'),ack=banner.querySelector('.r63-ack');
 const text={offline:['Check your internet connection','Device is offline. Check Wi-Fi or Ethernet. Do not save until connection returns.'],unreachable:["You don't have internet",'CCS cannot be reached. Checking automatically. Do not save yet.'],server:['Dashboard server unavailable','Server response is not ready. Retrying automatically. Do not save yet.'],slow:['Slow connection','Internet connection is slow. You can continue working. Pages and saves may take longer.'],checking:['Connecting…','Rechecking the CCS server. Please wait before saving.'],connected:['Connected','Connection restored. You can continue working.'],review:['Save status not confirmed','An interrupted request may already have saved. Check the records before trying again.']};
 // CCS_FAST_CONNECTIVITY_R3: slow is advisory; a confirmed outage or uncertain save blocks new writes.
 // One same-origin probe at a time. No probing while the page is hidden.
 const POLL_MS=1000,RETRY_MS=750,PROBE_TIMEOUT_MS=8000,SLOW_NOTICE_MS=650,LOSS_NOTICE_MS=3000;
 let state='initial',sequence=0,active=null,next=0,hide=0,slowTimer=0,lossTimer=0,lossSince=null,failures=0,lastCheck=0,stopped=false,uncertain=false,pending=0,pauseUntil=0;
 const clear=t=>{if(t)clearTimeout(t);};
 const trouble=()=>['offline','unreachable','server','slow','checking'].includes(state);
 const hardDown=()=>['offline','unreachable','server','checking'].includes(state);
 const writeBlocked=()=>navigator.onLine===false||hardDown()||uncertain;
 function sync(){window.ccsR48NetworkUnavailable=navigator.onLine===false||hardDown();}
 function place(){
  const dialogs=Array.from(document.querySelectorAll('dialog[open]')).filter(d=>d.getClientRects().length&&getComputedStyle(d).visibility!=='hidden');
  const modal=dialogs.reverse().find(d=>{try{return d.matches(':modal');}catch(_){return true;}})||null;
  const target=modal||document.body;
  if(banner.parentElement!==target){if(modal)target.prepend(banner);else target.appendChild(banner);}
  if(modal)banner.dataset.modal='true';else delete banner.dataset.modal;
 }
 function show(kind,extra=''){
  clear(hide);hide=0;
  banner.dataset.state=kind;
  const line=extra||(kind==='slow'&&uncertain?'Connection is slow. An interrupted save may already have completed. Check records before trying again.':text[kind][1]);
  if(title.textContent!==text[kind][0])title.textContent=text[kind][0];
  if(detail.textContent!==line)detail.textContent=line;
  ack.hidden=kind!=='review'&&!(kind==='slow'&&uncertain);banner.hidden=false;place();
 }
 function dismiss(){banner.hidden=true;banner.removeAttribute('data-state');ack.hidden=true;}
 function warning(kind){state=kind;sync();show(kind);}
 function cancel(){sequence++;clear(next);next=0;clear(slowTimer);slowTimer=0;if(active){active.abort();active=null;}}
 function schedule(ms){clear(next);next=0;if(!stopped&&!document.hidden)next=setTimeout(()=>probe(false),ms);}
 function markUnknown(){uncertain=true;rememberDrafts('interrupted');if(!hardDown())show(state==='slow'?'slow':'review');}
 function clearLoss(){clear(lossTimer);lossTimer=0;lossSince=null;}
 function declareLoss(){
  if(stopped||document.hidden||lossSince===null)return;
  if(navigator.onLine===false){offline();return;}
  if(pending>0)uncertain=true;
  if(state!=='unreachable'){rememberDrafts('interrupted');warning('unreachable');}
 }
 function beginLoss(began){
  if(lossSince===null)lossSince=began;
  const remaining=LOSS_NOTICE_MS-(performance.now()-lossSince);
  clear(lossTimer);lossTimer=0;
  if(remaining<=0)declareLoss();
  else lossTimer=setTimeout(()=>{lossTimer=0;declareLoss();},remaining);
 }
 function offline(){cancel();clearLoss();failures=0;if(pending>0)uncertain=true;if(state!=='offline'){rememberDrafts('interrupted');warning('offline');}schedule(RETRY_MS);}
 function nonce(){const bytes=new Uint8Array(16);if(window.crypto&&crypto.getRandomValues)crypto.getRandomValues(bytes);else for(let i=0;i<bytes.length;i++)bytes[i]=Math.floor(Math.random()*256);return Array.from(bytes,b=>b.toString(16).padStart(2,'0')).join('');}
 async function probe(reconnecting){
  if(stopped||document.hidden)return;
  if(navigator.onLine===false){offline();return;}
  cancel();const id=sequence;lastCheck=Date.now();const controller=new AbortController();active=controller;
  const hadTrouble=trouble();
  // A healthy page stays silent. Retrying a failed probe must not hide the red banner.
  if(state==='offline')warning('checking');
  const began=performance.now();
  slowTimer=setTimeout(()=>{
   if(sequence!==id||active!==controller)return;
   if(navigator.onLine===false){offline();return;}
   if(state==='normal'||state==='initial')warning('slow');
   beginLoss(began);
  },SLOW_NOTICE_MS);
  const token=nonce();const timeout=setTimeout(()=>controller.abort(),PROBE_TIMEOUT_MS);
  let result='unreachable';
  try{
   const url=new URL('/ccs-connectivity/ping',location.origin);url.searchParams.set('n',token);
   const response=await nativeFetch(url.toString(),{method:'GET',credentials:'omit',cache:'no-store',redirect:'error',headers:{Accept:'application/json'},signal:controller.signal});
   if(response.ok&&response.headers.get('X-CCS-Connectivity')==='r62'&&(response.headers.get('content-type')||'').includes('application/json')){
    const data=await response.json();result=data&&data.status==='ok'&&data.nonce===token?'ok':'server';
   }else result='server';
  }catch(_){result='unreachable';}finally{clear(timeout);}
  if(sequence!==id||stopped)return;
  active=null;clear(slowTimer);slowTimer=0;
  if(navigator.onLine===false){offline();return;}
  if(result!=='unreachable')clearLoss();
  if(result==='ok'&&performance.now()-began>=SLOW_NOTICE_MS){failures=0;warning('slow');schedule(RETRY_MS);return;}
  if(result==='ok'){
   const recovered=hadTrouble||trouble();state='normal';failures=0;sync();
   if(recovered){pauseUntil=Date.now()+20000;show('connected',uncertain?'Connection restored. Check any interrupted save before retrying.':'Connection restored. You can continue working.');hide=setTimeout(()=>{if(uncertain)show('review');else dismiss();},2500);}
   else if(uncertain)show('review');else if(banner.dataset.state!=='connected')dismiss();
   schedule(POLL_MS);
  }else{
   failures++;
   if(result==='server'){
    if(pending>0)uncertain=true;
    if(state!=='server')warning('server');
    rememberDrafts('interrupted');
   }else{
    // Fast DNS/socket failures are retried, but the original 3s loss deadline is retained.
    if(state==='normal'||state==='initial')warning('slow');
    beginLoss(began);
   }
   schedule(RETRY_MS);
  }
 }
 function wake(force=false){if(stopped||document.hidden)return;if(navigator.onLine===false){offline();return;}if(active)return;if(force===true||trouble()||state==='initial'||Date.now()-lastCheck>=POLL_MS)probe(trouble());else if(!next)schedule(Math.max(100,POLL_MS-(Date.now()-lastCheck)));}
 function blockedMessage(){if(navigator.onLine===false)offline();else if(uncertain&&!hardDown())show(state==='slow'?'slow':'review');else if(hardDown())show(state);return uncertain?'Save status not confirmed. Check records before retrying.':'Do not save until the connection returns. Your open form has not been submitted.';}
 // Only same-origin mutations are guarded. Read-only rule-context POSTs still use the normal app behavior.
 function mutation(input,init){
  try{const u=new URL(typeof input==='string'||input instanceof URL?String(input):input.url,location.href);const m=String(init?.method||input?.method||'GET').toUpperCase();return u.origin===location.origin&&!['GET','HEAD','OPTIONS'].includes(m)&&!/(?:\/ccs\/pos\/rules\/context|\/t\/pos\/rules\/context)\/?$/.test(u.pathname);}catch(_){return false;}
 }
 window.fetch=async function(input,init){
  if(!mutation(input,init))return nativeFetch(input,init);
  if(writeBlocked()){rememberDrafts('interrupted');throw new Error(blockedMessage());}
  pending++;
  try{const response=await nativeFetch(input,init);if(response.status>=500||response.status===408){markUnknown();if(!active&&!document.hidden)probe(false);}return response;}
  catch(error){markUnknown();if(navigator.onLine===false)offline();else if(!active&&!document.hidden)probe(false);throw new Error('Save status not confirmed. Check records before retrying.',{cause:error});}
  finally{pending--;}
 };
 function isWriteForm(form,submitter){try{if(!(form instanceof HTMLFormElement))return false;const method=submitter?.getAttribute('formmethod')||form.method||'get';const action=submitter?.getAttribute('formaction')||form.action||location.href;return !['get','dialog'].includes(method.toLowerCase())&&new URL(action,location.href).origin===location.origin;}catch(_){return false;}}
 document.addEventListener('submit',event=>{
  if(!isWriteForm(event.target,event.submitter))return;
  if(writeBlocked()){event.preventDefault();event.stopImmediatePropagation();rememberDrafts('interrupted');blockedMessage();return;}
  rememberDraft(event.target,'submission');
 },true);
 const nativeSubmit=HTMLFormElement.prototype.submit;
 HTMLFormElement.prototype.submit=function(){if(isWriteForm(this)&&writeBlocked()){rememberDrafts('interrupted');blockedMessage();return;}rememberDraft(this,'submission');return nativeSubmit.apply(this,arguments);};
 ack.addEventListener('click',()=>{if(hardDown()||navigator.onLine===false)return;uncertain=false;pauseUntil=Date.now()+20000;if(state==='slow')show('slow');else dismiss();});
 // Limited draft recovery: sessionStorage in the same tab, active staff session only.
 // Deliberately excludes customer identifiers/contact, serials, notes, files, prices, passwords and tokens.
 const scope=document.querySelector('meta[name="ccs-r63-draft-scope"]')?.content||'';
 const draftDefs=[['stock','#r7StockForm',['name','sku','barcode','category','condition','quantity','reorder_level','item_year','has_serial','is_battery_module','serial_on_sale']],['job','#ccsIntakeForm',['job_category','service_type','mileage_at_service_km','next_service_date','next_service_km','estimated_minutes']],['vehicle','#vehicleDialog form[data-r9-directory="vehicle-create"]',['make','model','manufacture_year','current_mileage_km','province','plate_kind']]];
 const dirtyForms=new WeakSet(),draftTimers=new WeakMap();
 function draftKey(id){return 'ccs.r63.draft.'+scope+'.'+id;}
 function draftDef(form){return draftDefs.find(d=>form?.matches?.(d[1]));}
 function readDraft(id){if(!scope)return null;try{const key=draftKey(id),row=JSON.parse(sessionStorage.getItem(key)||'null');if(!row||Date.now()-row.at>900000||row.path!==location.pathname){sessionStorage.removeItem(key);return null;}return row;}catch(_){return null;}}
 function removeDraft(id){if(scope)try{sessionStorage.removeItem(draftKey(id));}catch(_){}}
 function rememberDraft(form,reason){
  const def=draftDef(form);if(!scope||!def||!dirtyForms.has(form))return;
  const values={};for(const name of def[2]){const el=form.elements.namedItem(name);if(!el||el.disabled||!['INPUT','SELECT'].includes(el.tagName)||['file','password','hidden'].includes(el.type))continue;values[name]=el.type==='checkbox'?Boolean(el.checked):String(el.value).slice(0,180);}
  try{sessionStorage.setItem(draftKey(def[0]),JSON.stringify({at:Date.now(),path:location.pathname,reason,values}));}catch(_){}
 }
 function rememberDrafts(reason){if(!scope)return;for(const def of draftDefs){const form=document.querySelector(def[1]);if(form)rememberDraft(form,reason);}}
 function track(e){const form=e.target?.form||e.target?.closest?.('form');if(draftDef(form)){dirtyForms.add(form);clear(draftTimers.get(form));if(trouble()||uncertain)rememberDraft(form,'interrupted');else draftTimers.set(form,setTimeout(()=>rememberDraft(form,'editing'),400));}}
 document.addEventListener('input',track,true);document.addEventListener('change',track,true);
 function offerDrafts(){
  if(!scope)return;
  for(const [id,selector,names] of draftDefs){const form=document.querySelector(selector);if(!form||form.querySelector('.ccs-r63-draft')||dirtyForms.has(form))continue;const row=readDraft(id);if(!row)continue;
   if(row.reason==='submission'&&document.querySelector('meta[name="ccs-r63-page-saved"]')?.content==='1'){removeDraft(id);continue;}
   const box=document.createElement('div');box.className='ccs-r63-draft';box.setAttribute('role','group');
   const msg=document.createElement('span');msg.textContent='Temporary draft available. Check that the record was not already saved. Only basic fields can be restored.';
   const restore=document.createElement('button');restore.type='button';restore.textContent='Restore draft';
   const discard=document.createElement('button');discard.type='button';discard.textContent='Discard';
   restore.addEventListener('click',()=>{if(dirtyForms.has(form)){box.remove();return;}for(const name of names){const v=row.values?.[name],el=form.elements.namedItem(name);if(v===undefined||!el||el.disabled||!['INPUT','SELECT'].includes(el.tagName)||['file','password','hidden'].includes(el.type))continue;if(el.type==='checkbox'&&typeof v==='boolean')el.checked=v;else if(typeof v==='string')el.value=v;else continue;el.dispatchEvent(new Event('input',{bubbles:true}));el.dispatchEvent(new Event('change',{bubbles:true}));}dirtyForms.add(form);removeDraft(id);box.remove();});
   discard.addEventListener('click',()=>{removeDraft(id);box.remove();});box.append(msg,restore,discard);form.prepend(box);
  }
 }
 // Modal top-layer placement: one banner, never duplicate notices.
 let placementQueued=false;function queuePlace(){if(placementQueued)return;placementQueued=true;requestAnimationFrame(()=>{placementQueued=false;if(!banner.hidden)place();});}
 const observer=new MutationObserver(records=>{if(records.some(r=>r.type==='attributes'&&r.target.tagName==='DIALOG'||r.type==='childList'&&[...r.addedNodes,...r.removedNodes].some(n=>n.nodeType===1&&(n.tagName==='DIALOG'||n.querySelector?.('dialog[open]')))))queuePlace();});
 observer.observe(document.body,{subtree:true,childList:true,attributes:true,attributeFilter:['open']});
 document.addEventListener('focusin',queuePlace,true);document.addEventListener('close',queuePlace,true);document.addEventListener('click',queuePlace,true);
 window.addEventListener('offline',offline);
 window.addEventListener('online',()=>{if(!document.hidden)wake(true);});
 document.addEventListener('visibilitychange',()=>{if(document.hidden){cancel();clearLoss();}else wake(true);});
 window.addEventListener('focus',wake);
 window.addEventListener('pagehide',()=>{stopped=true;cancel();clearLoss();clear(hide);});
 window.addEventListener('pageshow',event=>{if(event.persisted){stopped=false;if(banner.dataset.state==='connected')dismiss();wake();}});
 if(navigator.connection&&typeof navigator.connection.addEventListener==='function')navigator.connection.addEventListener('change',()=>{if(!document.hidden)wake(true);});
 const api={pauseRefresh:()=>state==='initial'||trouble()||writeBlocked()||pending>0||Date.now()<pauseUntil, state:()=>state};window.ccsR63=api;sync();offerDrafts();probe(false);
};
// Existing topbar uses this compatibility flag; keep refresh paused until initial probe resolves.
window.ccsR48NetworkUnavailable=true;
window.ccsR63={pauseRefresh:()=>true,state:()=> 'initial'};
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();
})();
</script>
@endverbatim
