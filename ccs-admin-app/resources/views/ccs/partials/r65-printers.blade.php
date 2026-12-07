<div id="r65PrinterControls" data-user="{{ (int) auth()->id() }}">
    <p class="muted">{{ __('Browser printing works without installing the CCS connector. Optional printer detection requires a supported local connector and browser permission. The actual print destination is always selected in the browser print dialog.') }}</p>
    <p id="r65BridgeStatus" role="status" aria-live="polite">Browser printing ready. No connector required.</p>
    <p class="muted" id="r65DefaultPrinter">Windows default printer: available in system print settings; not readable by this website.</p>
    <div class="r65-printer-tools">
        <button type="button" class="btn primary" id="r65BrowserMode">Use Browser Printing</button>
        <button type="button" class="btn" id="r65OpenPrintTest">Open System Print Test</button>
    </div>
    <p class="muted" id="r45PrintStatus" role="status" aria-live="polite"></p>
    <details class="r65-printer-help" id="r65OptionalDetection">
    <summary>Optional: detect Windows printer queues</summary>
    <label for="r45PrinterName">{{ __('Preferred printer') }}</label>
    <select id="r45PrinterName"><option value="">{{ __('Browser default / choose when printing') }}</option></select>
    <p class="muted" id="r65PrinterListStatus" role="status" aria-live="polite"></p>
    <div class="r65-printer-tools">
        <button type="button" class="btn primary" id="r65DetectPrinters">{{ __('Detect Printers') }}</button>
        <button type="button" class="btn" id="r45SavePrinter">{{ __('Save preferred printer name') }}</button>
        <button type="button" class="btn" id="r65StopAuto">{{ __('Stop auto detection') }}</button>
    </div>
    <p class="muted">Optional detection refreshes every 10 seconds after a successful connection. A saved name is a reference only, not the browser print destination. An installed queue does not guarantee a printer is online.</p>
    <details class="r65-printer-help" id="r65PrinterHelp">
        <summary>{{ __('Manual import / connection help') }}</summary>
        <p>Run CCS-Printer-Bridge.ps1 on this Windows computer, not the hosting server. Click Detect Printers and allow local/loopback access if your browser asks. Keep the bridge running.</p>
        <div class="r65-printer-tools">
            <button type="button" class="btn" id="r65ImportPrinters">{{ __('Import Windows printer list') }}</button>
            <button type="button" class="btn" id="r65ClearPrinters">{{ __('Clear imported list') }}</button>
        </div>
        <input type="file" id="r65PrinterFile" accept=".json,application/json" hidden aria-label="{{ __('Choose printer list JSON file') }}">
        <p>{{ __('Alternatively, run this command in Windows PowerShell, then import CCS-Printers.json from Downloads.') }}</p>
        <pre class="r65-command" id="r65PrinterCommand">$p = @(Get-CimInstance -ClassName Win32_Printer); $names = @($p | Select-Object -ExpandProperty Name | Sort-Object -Unique); $default = [string]($p | Where-Object Default | Select-Object -First 1 -ExpandProperty Name); ConvertTo-Json -InputObject @{version=1;names=$names;defaultName=$default} -Compress | Set-Content -LiteralPath "$env:USERPROFILE\Downloads\CCS-Printers.json" -Encoding UTF8</pre>
        <button type="button" class="btn" id="r65CopyPrinterCommand">{{ __('Copy PowerShell command') }}</button>
        <p class="muted">Printer names and default selection stay in this browser. No print jobs or printer settings are sent to the bridge.</p>
    </details>
    </details>
</div>
@verbatim
<script id="ccs-r65-printer-script">
(()=>{'use strict';
 const init=()=>{
  const $=id=>document.getElementById(id),host=$('r65PrinterControls'),select=$('r45PrinterName'),file=$('r65PrinterFile');
  if(!host||!select||!file||host.dataset.ready)return;host.dataset.ready='1';
  const key='ccs.r65.printer-list.'+host.dataset.user,preferenceKey='ccs.r65.preferred-printer.'+host.dataset.user,autoKey='ccs.r65.auto-printer.'+host.dataset.user;
  const tr=s=>typeof window.ccsText==='function'?window.ccsText(s):s;
  const message=(id,s)=>{const el=$(id);if(el)el.textContent=tr(s);};
  const get=k=>{try{return localStorage.getItem(k)}catch{return null}};
  const put=(k,v)=>{try{localStorage.setItem(k,v);return true}catch{return false}};
  const remove=k=>{try{localStorage.removeItem(k)}catch{}};
  const sanitize=values=>{
   if(!Array.isArray(values)||values.length>500||values.some(v=>typeof v!=='string'||v.length>250||/[\u0000-\u001f\u007f]/.test(v)||!v.trim()))throw Error('Invalid printer list.');
   const unique=new Map();for(const v of values){const n=v.trim(),k=n.toLowerCase();if(!unique.has(k))unique.set(k,n);}
   return [...unique.values()].sort((a,b)=>a.localeCompare(b));
  };
  const snapshot=(raw,source)=>{
   const data=Array.isArray(raw)?{names:raw,defaultName:''}:raw;
   if(!data||typeof data!=='object'||(!Array.isArray(raw)&&data.version!==1&&source==='bridge'))throw Error('Invalid printer response');
   const names=sanitize(data.names),d=typeof data.defaultName==='string'?data.defaultName.trim().toLowerCase():'';
   return {version:1,names,defaultName:names.find(n=>n.toLowerCase()===d)||'',at:new Date().toISOString(),source};
  };
  const read=()=>{try{const raw=JSON.parse(get(key)||'null');if(raw){const next=snapshot({...raw,version:1},raw.source==='bridge'?'bridge':'manual');next.at=Number.isFinite(Date.parse(raw.at))?raw.at:null;return next;}}catch{}return {names:[],defaultName:'',at:null,source:'manual'};};
  const preferred=()=>{try{return String(window.ccsR45?.read().printer??get(preferenceKey)??'').slice(0,250);}catch{return '';}};
  let state=read(),pending=preferred(),auto=false,busy=false,connected=false,generation=0,abort=null,timer=null;
  function render(){
   if(!host.isConnected)return;
   const defaultText=state.defaultName?'No saved preference (last Windows default: '+state.defaultName+')':'Browser default / choose when printing';
   select.replaceChildren(new Option(tr(defaultText),''));
   for(const n of state.names)select.add(new Option(n+(n===state.defaultName?' — Windows Default':''),n));
   if(pending&&!state.names.includes(pending))select.add(new Option(pending+' ('+tr('not in detected list')+')',pending));
   select.value=pending;
   const stamp=state.at?new Date(state.at).toLocaleString():'';
   message('r65DefaultPrinter','Windows default printer: '+(state.defaultName?(state.defaultName+(connected?'':' (last snapshot)')):'not readable in browser-only mode'));
   message('r65PrinterListStatus',state.at?state.names.length+' installed printer queues · '+(connected?'Live':state.source==='bridge'?'Last detected list':'Imported list')+' · '+stamp:'No local list available. Standard browser printing is still available.');
   $('r65StopAuto').disabled=!auto;
  }
  function persist(next){state=next;return put(key,JSON.stringify(next));}
  function stop(messageText){auto=false;connected=false;generation++;abort?.abort();remove(autoKey);message('r65BridgeStatus',messageText);render();}
  const visible=()=>host.isConnected&&!document.hidden&&!host.closest('[hidden]')&&host.getClientRects().length>0;
  async function detect(userClick=false){
   if(!host.isConnected||busy||(!userClick&&(!auto||!visible())))return;
   if(location.origin!=='https://admin.ccssolutions.lk'){message('r65BridgeStatus','Open the official HTTPS admin.ccssolutions.lk dashboard to detect printers.');return;}
   const run=++generation;busy=true;const ctrl=new AbortController();abort=ctrl;const timeout=setTimeout(()=>ctrl.abort(),12000);
   $('r65DetectPrinters').disabled=true;if(userClick)message('r65BridgeStatus','Detecting Windows printers… Allow local network access if asked.');
   try{
    const response=await fetch('http://127.0.0.1:18766/printers',{method:'GET',mode:'cors',credentials:'omit',cache:'no-store',targetAddressSpace:'loopback',signal:ctrl.signal});
    if(!response.ok)throw Error('Bridge HTTP '+response.status);
    const raw=await response.text();if(raw.length>160000)throw Error('Response too large');
    const next=snapshot(JSON.parse(raw),'bridge');if(run!==generation||!host.isConnected)return;
    connected=true;auto=true;put(autoKey,'1');persist(next);render();
    message('r65BridgeStatus','Printer Bridge connected · automatic detection ON');
    if(userClick)message('r45PrintStatus','Printer list detected. Select your preferred printer and save.');
   }catch(e){if(run!==generation||!host.isConnected)return;auto=false;connected=false;remove(autoKey);render();message('r65BridgeStatus','Optional detection unavailable or browser permission denied. Browser printing is ready; use the system print dialog.');}
   finally{clearTimeout(timeout);busy=false;if(abort===ctrl)abort=null;if(host.isConnected)$('r65DetectPrinters').disabled=false;}
  }
  $('r65BrowserMode').addEventListener('click',()=>{stop('Browser printing ready. No connector required.');$('r65OptionalDetection').open=false;message('r45PrintStatus','Select your installed printer in the browser print dialog.');});
  $('r65OpenPrintTest').addEventListener('click',()=>{const b=$('r45PrintInvoice');if(b){b.click();}else message('r65BridgeStatus','Open the Invoice Preview below and select Print Invoice Sample.');});
  $('r65DetectPrinters').addEventListener('click',()=>detect(true));
  $('r65StopAuto').addEventListener('click',()=>stop('Automatic detection stopped. Last list retained.'));
  select.addEventListener('change',()=>{pending=select.value;});
  $('r45SavePrinter').addEventListener('click',()=>{
   pending=select.value;let ok=false;try{const api=window.ccsR45;ok=api?api.save({printer:pending}):put(preferenceKey,pending);}catch{}
   message('r45PrintStatus',ok?'Preferred printer name saved on this browser as a reference. Choose the actual printer in the print dialog.':'Unable to save in this browser.');
  });
  $('r65ImportPrinters').addEventListener('click',()=>file.click());
  file.addEventListener('change',async()=>{
   const f=file.files?.[0];if(!f)return;
   try{if(f.size>160000)throw Error('File too large');const next=snapshot(JSON.parse((await f.text()).replace(/^\uFEFF/,'')),'manual');stop('Manual import mode.');persist(next);render();message('r45PrintStatus','Printer list imported on this browser.');}
   catch{message('r45PrintStatus','Invalid printer list. Existing list unchanged.');}finally{file.value='';}
  });
  $('r65ClearPrinters').addEventListener('click',()=>{stop('Printer list cleared.');remove(key);state={names:[],defaultName:'',at:null,source:'manual'};pending=preferred();render();});
  $('r65CopyPrinterCommand').addEventListener('click',async()=>{try{await navigator.clipboard.writeText($('r65PrinterCommand').textContent);message('r45PrintStatus','Command copied. Paste it into Windows PowerShell.');}catch{message('r45PrintStatus','Copy unavailable. Copy the command manually.');}});
  function storage(e){if(!host.isConnected)return;if(e.key===key&&!connected){state=read();render();}else if(e.key===window.ccsR45Key||e.key===preferenceKey){pending=preferred();render();}}
  function wake(){if(visible())detect();}
  window.addEventListener('storage',storage);document.addEventListener('visibilitychange',wake);
  timer=setInterval(()=>{if(!host.isConnected){clearInterval(timer);generation++;abort?.abort();window.removeEventListener('storage',storage);document.removeEventListener('visibilitychange',wake);return;}wake();},10000);
  render();
  // Browser printing is the default; no localhost requests until the user explicitly clicks Detect Printers.
  remove(autoKey);
 };
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
})();
</script>
@endverbatim
