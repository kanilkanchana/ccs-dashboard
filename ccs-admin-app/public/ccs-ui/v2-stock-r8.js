/* R8 new-stock native submit + one-at-a-time serial entry. No API or data replacement. */
(()=>{'use strict';
const by=id=>document.getElementById(id),form=by('r7StockForm');if(!form||!form.hasAttribute('data-r8-stock-create'))return;
const f=form.elements,serials=by('r7Serials'),section=by('r7SerialField'),editor=by('r8SerialEditor'),input=by('r8SerialInput'),list=by('r8SerialList'),count=by('r8SerialCount'),empty=by('r8SerialEmpty'),msg=by('r8SerialMessage'),banner=by('r8StockMessage'),mode=by('r8SerialMode'),priceWarning=by('r8PriceWarning'),save=by('r8SaveStock');
const t=s=>typeof window.ccsText==='function'?window.ccsText(s):s;
const items=serials.value.split(/\r\n|[\n\r\u0085\u2028\u2029]/).map(s=>s.trim()).filter(Boolean);
let submitting=false,originalSave=save.textContent.trim();
// The pre-existing textarea remains the submitted field and no-JS fallback.
editor.hidden=false;serials.hidden=true;by('r8SerialFallbackLabel').hidden=true;serials.required=false;
function serialNow(){return f.has_serial.checked&&!f.serial_on_sale.checked;}
function serialMessage(text){msg.textContent=text? t(text):'';msg.hidden=!text;}
function clearBanner(){banner.hidden=true;banner.textContent='';}
function warn(text,target){banner.textContent=t(text);banner.hidden=false;if(target){target.scrollIntoView({block:'nearest',behavior:'auto'});target.focus({preventScroll:true});}else{banner.scrollIntoView({block:'nearest',behavior:'auto'});banner.focus({preventScroll:true});}}
function updateCount(){count.textContent=items.length+' / '+(f.quantity.value||'0')+' '+t('serials');}
function render(){list.replaceChildren();for(let i=0;i<items.length;i++){const li=document.createElement('li'),num=document.createElement('span'),label=document.createElement('span'),remove=document.createElement('button');num.className='muted';num.textContent=String(i+1).padStart(2,'0');label.textContent=items[i];remove.type='button';remove.className='btn secondary';remove.textContent=t('Delete');remove.setAttribute('aria-label',t('Delete serial')+' '+items[i]);remove.addEventListener('click',()=>{items.splice(i,1);render();serialMessage('');clearBanner();input.focus();});li.append(num,label,remove);list.append(li);}empty.hidden=items.length!==0;serials.value=items.join('\n');updateCount();}
function sync(changed){if(changed==='has_serial'&&!f.has_serial.checked){f.is_battery_module.checked=false;f.serial_on_sale.checked=false;}else if(f.is_battery_module.checked||f.serial_on_sale.checked){f.has_serial.checked=true;}
const now=serialNow();section.hidden=!now;serials.disabled=!now;input.disabled=!now;by('r8AddSerial').disabled=!now;serialMessage('');updateCount();
mode.textContent=t(now?'Enter the serial for every available unit now.':f.serial_on_sale.checked?'Sealed packs: save quantity now and enter the real serial at POS.':'Serial tracking is off. Enter quantity only.')+(items.length&&!now?' '+t('Unsaved serials are retained in this popup but will not be saved in this mode.'):'');}
function add(){const value=input.value.trim();if(!value){serialMessage('Enter a serial number first.');input.focus();return false;}if(value.length>100||/[\r\n\u0085\u2028\u2029]/.test(value)){serialMessage('Enter one serial, up to 100 characters.');input.focus();return false;}if(items.some(s=>s.toUpperCase()===value.toUpperCase())){serialMessage('This serial is already in the list.');input.focus();return false;}if(items.length>=200){serialMessage('A maximum of 200 serials can be added per save.');input.focus();return false;}items.push(value);input.value='';serialMessage('');clearBanner();render();input.focus();return true;}
function priceNeedsConfirmation(){const sale=f.selling_price_lkr.value,cost=f.purchase_price_lkr.value;return sale!==''&&(Number(sale)===0||Number(sale)<Number(cost||0));}
function priceSync(){const needed=priceNeedsConfirmation();priceWarning.hidden=!needed;f.rules_price_confirm.disabled=!needed;if(!needed)f.rules_price_confirm.checked=false;}
for(const name of ['has_serial','is_battery_module','serial_on_sale'])f[name].addEventListener('change',()=>{sync(name);clearBanner();});
f.quantity.addEventListener('input',()=>{updateCount();clearBanner();});for(const name of ['selling_price_lkr','purchase_price_lkr'])f[name].addEventListener('input',priceSync);
by('r8AddSerial').addEventListener('click',add);input.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();add();}});input.addEventListener('input',()=>serialMessage(''));
form.addEventListener('input',clearBanner);
form.addEventListener('keydown',e=>{if(e.key==='Enter'&&e.target===f.barcode){e.preventDefault();f.name.focus();}});
// Invalid native fields can be above the visible scroll position. Show and focus the first.
let invalidPending=false;form.addEventListener('invalid',e=>{if(invalidPending)return;invalidPending=true;const target=e.target;requestAnimationFrame(()=>{invalidPending=false;warn(target.validationMessage||'Complete the required fields.',target);});},true);
form.addEventListener('submit',e=>{if(submitting){e.preventDefault();return;}clearBanner();
if(serialNow()&&input.value.trim()){e.preventDefault();warn('Add the typed serial to the list before saving.',input);return;}
if(serialNow()&&items.length!==Number(f.quantity.value)){e.preventDefault();warn('Serial count must match Available Quantity. Add or delete serials, or change the quantity.',input);return;}
if(priceNeedsConfirmation()&&!f.rules_price_confirm.checked){e.preventDefault();warn('Confirm the price warning only if zero price or selling below cost is intentional.',f.rules_price_confirm);return;}
// Native protected POST: no asynchronous re-submit or hidden required serial textbox.
submitting=true;save.disabled=true;save.textContent=t('Saving…');form.setAttribute('aria-busy','true');
});
addEventListener('pageshow',()=>{submitting=false;save.disabled=false;save.textContent=originalSave;form.removeAttribute('aria-busy');});
render();sync();priceSync();
// The existing Laravel dialog-error script restores old form values and opens the dialog.
// Move its error banner into the visible scrolling body, rather than above it.
const recovered=form.querySelector('#ccsValidationErrors');if(recovered&&!by('newStock').querySelector('.r8-stock-body').contains(recovered)){by('newStock').querySelector('.r8-stock-body').prepend(recovered);}
})();
