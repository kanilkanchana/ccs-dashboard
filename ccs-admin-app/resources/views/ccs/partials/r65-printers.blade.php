<div id="r65PrinterControls" data-user="{{ (int) auth()->id() }}">
    <p class="muted">{{ __('Import the printers installed on this computer, then select a preferred printer. The browser print dialog still controls the actual print destination.') }}</p>
    <label for="r45PrinterName">{{ __('Preferred printer') }}</label>
    <select id="r45PrinterName"><option value="">{{ __('Browser default / choose when printing') }}</option></select>
    <p class="muted" id="r65PrinterListStatus" role="status" aria-live="polite"></p>
    <div class="r65-printer-tools">
        <button type="button" class="btn" id="r65ImportPrinters">{{ __('Import Windows printer list') }}</button>
        <button type="button" class="btn primary" id="r45SavePrinter">{{ __('Save preferred printer') }}</button>
        <button type="button" class="btn" id="r65ClearPrinters">{{ __('Clear imported list') }}</button>
    </div>
    <input type="file" id="r65PrinterFile" accept=".json,application/json" hidden aria-label="{{ __('Choose printer list JSON file') }}">
    <p class="muted" id="r45PrintStatus" role="status" aria-live="polite"></p>
    <details class="r65-printer-help" id="r65PrinterHelp">
        <summary>{{ __('How to detect installed Windows printers') }}</summary>
        <p>{{ __('Run the command below in Windows PowerShell on this computer, not the SSH server. It creates CCS-Printers.json in Downloads. Then use Import Windows printer list. Repeat whenever printers are added or removed.') }}</p>
        <pre class="r65-command" id="r65PrinterCommand">$names = @(Get-Printer -ErrorAction Stop | Select-Object -ExpandProperty Name | Sort-Object -Unique); ConvertTo-Json -InputObject $names | Set-Content -LiteralPath "$env:USERPROFILE\Downloads\CCS-Printers.json" -Encoding UTF8</pre>
        <div class="r65-printer-tools"><button type="button" class="btn" id="r65CopyPrinterCommand">{{ __('Copy PowerShell command') }}</button></div>
        <p class="muted">{{ __('The file contains printer names only. It is read locally in your browser, never uploaded to CCS. Imported queues may include virtual printers and queues which are currently offline.') }}</p>
    </details>
</div>
@verbatim
<script id="ccs-r65-printer-script">
(()=>{'use strict';
 const init=()=>{
  const $=id=>document.getElementById(id),host=$('r65PrinterControls'),select=$('r45PrinterName'),file=$('r65PrinterFile');
  if(!host||!select||!file||host.dataset.ready)return;host.dataset.ready='1';
  const api=window.ccsR45,key='ccs.r65.printer-list.'+host.dataset.user,preferenceKey='ccs.r65.preferred-printer.'+host.dataset.user;
  const tr=s=>typeof window.ccsText==='function'?window.ccsText(s):s;
  const message=(id,s)=>{$(id).textContent=tr(s);};
  const sanitize=values=>{
   if(!Array.isArray(values)||values.length>500||values.some(v=>typeof v!=='string'||v.length>250||/[\u0000-\u001f\u007f]/.test(v)||!v.trim()))throw Error('Invalid printer list.');
   const unique=new Map();for(const v of values){const n=v.trim(),k=n.toLowerCase();if(!unique.has(k))unique.set(k,n);}
   return [...unique.values()].sort((a,b)=>a.localeCompare(b));
  };
  const read=()=>{try{const saved=JSON.parse(localStorage.getItem(key)||'null');if(!saved)return {names:[],at:null};return {names:sanitize(saved.names),at:Number.isFinite(Date.parse(saved.at))?saved.at:null};}catch{return {names:[],at:null};}};
  const preferred=()=>{try{return String(api?.read().printer??localStorage.getItem(preferenceKey)??'').slice(0,250);}catch{return '';}};
  let state=read();
  function render(chosen=preferred()){
   select.replaceChildren(new Option(tr('Browser default / choose when printing'),''));
   for(const name of state.names)select.add(new Option(name,name));
   if(chosen&&!state.names.includes(chosen))select.add(new Option(chosen+' ('+tr('not in imported list')+')',chosen));
   select.value=chosen;
   const stamp=state.at?new Date(state.at).toLocaleString():'';
   message('r65PrinterListStatus',state.at?state.names.length+' '+tr('installed printer queues imported')+' · '+stamp:tr('No printer list imported. Detect installed printers using the Windows steps below.'));
  }
  function persist(next){try{localStorage.setItem(key,JSON.stringify(next));state=next;return true;}catch{state=next;return false;}}
  $('r65ImportPrinters').addEventListener('click',()=>file.click());
  file.addEventListener('change',async()=>{
   const f=file.files?.[0];if(!f)return;
   try{if(f.size>160000)throw Error('File too large');const names=sanitize(JSON.parse((await f.text()).replace(/^\uFEFF/,'')));const ok=persist({names,at:new Date().toISOString()});render();message('r45PrintStatus',ok?'Printer list imported on this browser.':'List imported for this page only; browser storage unavailable.');}
   catch{message('r45PrintStatus','Invalid printer list. Run the Windows detection command again and select CCS-Printers.json. Existing list unchanged.');}finally{file.value='';}
  });
  $('r45SavePrinter').addEventListener('click',()=>{
   const value=select.value;let ok=false;try{if(api)ok=api.save({printer:value});else{localStorage.setItem(preferenceKey,value);ok=true;}}catch{}
   message('r45PrintStatus',ok?'Preferred printer saved on this browser. Select it in the print dialog when printing.':'Unable to save in this browser.');
  });
  $('r65ClearPrinters').addEventListener('click',()=>{try{localStorage.removeItem(key);}catch{}state={names:[],at:null};render();message('r45PrintStatus','Imported list cleared. Saved preferred printer retained.');});
  $('r65CopyPrinterCommand').addEventListener('click',async()=>{try{await navigator.clipboard.writeText($('r65PrinterCommand').textContent);message('r45PrintStatus','Command copied. Paste it into Windows PowerShell.');}catch{message('r45PrintStatus','Copy is unavailable. Select and copy the command manually.');}});
  window.addEventListener('storage',e=>{if(e.key===key){state=read();render();}else if(e.key===window.ccsR45Key||e.key===preferenceKey){render();}});
  render();
 };
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
})();
</script>
@endverbatim
