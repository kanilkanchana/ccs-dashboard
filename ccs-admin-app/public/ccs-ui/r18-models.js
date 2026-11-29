(()=>{'use strict';
const normalize=value=>String(value??'').trim().replace(/\s+/g,' ');
const key=value=>normalize(value).toLocaleLowerCase();
const compact=value=>key(value).replace(/[^\p{L}\p{N}]/gu,'');
const matches=(value,query)=>key(value).includes(key(query))||(compact(query)!==''&&compact(value).includes(compact(query)));
const starts=(value,query)=>key(value).startsWith(key(query))||(compact(query)!==''&&compact(value).startsWith(compact(query)));
const text=value=>typeof window.ccsText==='function'?window.ccsText(value):value;
const emit=input=>{input.dispatchEvent(new Event('input',{bubbles:true}));input.dispatchEvent(new Event('change',{bubbles:true}));};
const writable=input=>input instanceof HTMLInputElement&&['text','search'].includes(input.type)&&!input.disabled&&!input.readOnly;
function readCatalog(){const rows=[],seen=new Set();for(const item of (Array.isArray(window.CCS_CONTENT?.models)?window.CCS_CONTENT.models:[])){if(!item||item._ccs_deleted||[false,0,'0'].includes(item.active))continue;const row={make:normalize(item.make),model:normalize(item.model),code:normalize(item.code)};if(!row.make||!row.model)continue;const id=[row.make,row.model,row.code].map(key).join('\u001f');if(seen.has(id))continue;seen.add(id);rows.push(row);}return rows.sort((a,b)=>a.make.localeCompare(b.make)||a.model.localeCompare(b.model)||a.code.localeCompare(b.code));}
let serial=0;const attached=new WeakSet();
function combo(input,{search,choose,empty,placeholder,accessibleName}){
 const id=`ccs-r18-list-${++serial}`;
 const wrap=document.createElement('span');wrap.className='ccs-r18-combo';
 input.before(wrap);wrap.append(input);input.removeAttribute('list');input.setAttribute('autocomplete','off');input.setAttribute('role','combobox');input.setAttribute('aria-autocomplete','list');input.setAttribute('aria-controls',id);input.setAttribute('aria-expanded','false');input.setAttribute('aria-label',text(accessibleName));input.placeholder=text(placeholder);input.classList.add('ccs-r18-input');
 const panel=document.createElement('span');panel.className='ccs-r18-panel';panel.hidden=true;
 const list=document.createElement('span');list.id=id;list.className='ccs-r18-options';list.setAttribute('role','listbox');list.setAttribute('aria-label',text(accessibleName));
 const status=document.createElement('span');status.className='ccs-r18-status';status.setAttribute('role','status');panel.append(list,status);wrap.append(panel);
 let options=[],active=-1,committing=false;
 function close(){panel.hidden=true;input.setAttribute('aria-expanded','false');input.removeAttribute('aria-activedescendant');active=-1;}
 function setActive(index){active=index;for(const [i,el] of [...list.children].entries())el.setAttribute('aria-selected',String(i===index));if(index>=0&&list.children[index]){const el=list.children[index];input.setAttribute('aria-activedescendant',el.id);el.scrollIntoView({block:'nearest'});}else input.removeAttribute('aria-activedescendant');}
 function commit(index){const row=options[index];if(!row)return;committing=true;try{choose(row);close();}finally{committing=false;}}
 function render(){if(committing||!writable(input))return;const query=normalize(input.value);options=search(query);list.replaceChildren();active=-1;input.removeAttribute('aria-activedescendant');
  options.forEach((row,i)=>{const el=document.createElement('span');el.className='ccs-r18-option';el.id=`${id}-${i}`;el.setAttribute('role','option');el.setAttribute('aria-selected','false');const primary=document.createElement('strong');primary.textContent=row.label;el.append(primary);if(row.sub){const secondary=document.createElement('small');secondary.textContent=row.sub;el.append(secondary);}el.addEventListener('mousedown',event=>event.preventDefault());el.addEventListener('click',event=>{event.preventDefault();event.stopPropagation();commit(i);});list.append(el);});
  status.textContent=options.length?`${options.length} ${text('matching results')}`:empty();panel.hidden=false;input.setAttribute('aria-expanded','true');list.scrollTop=0;
 }
 input.addEventListener('input',event=>{if(!event.isComposing)render();});input.addEventListener('compositionend',render);input.addEventListener('focus',render);input.addEventListener('blur',close);input.addEventListener('keydown',event=>{if(event.isComposing)return;if(event.key==='Escape'&&!panel.hidden){event.preventDefault();event.stopPropagation();close();return;}if(event.key==='ArrowDown'||event.key==='ArrowUp'){event.preventDefault();if(panel.hidden)render();if(options.length)setActive(active===-1?(event.key==='ArrowDown'?0:options.length-1):(active+(event.key==='ArrowDown'?1:-1)+options.length)%options.length);return;}if(event.key==='Enter'&&!panel.hidden&&active>=0){event.preventDefault();commit(active);}});
 input.form?.addEventListener('reset',close);input.form?.addEventListener('submit',close);input.closest('dialog')?.addEventListener('close',close);
 return {close,render,focus(){input.focus();render();}};
}
function attach(form,rows){if(attached.has(form)||form.closest('.cms-form'))return;const make=form.elements.namedItem('make'),model=form.elements.namedItem('model');if(!writable(make)||!writable(model)||!form.elements.namedItem('registration_number')||model.id==='cms-model')return;attached.add(form);
 const makes=[...new Map(rows.map(row=>[key(row.make),row.make])).values()];let brandCommitted=key(make.value),selectedBrand=null,changing=false,modelCombo;
 const brandCombo=combo(make,{accessibleName:'Brand / Make',placeholder:'Type a brand (e.g. Nissan)',search:q=>makes.filter(m=>matches(m,q)).sort((a,b)=>Number(starts(b,q))-Number(starts(a,q))||a.localeCompare(b)).map(m=>({label:m,value:m})),empty:()=>text('No matching brand. You can enter a new brand manually.'),choose:row=>{changing=true;try{const previous=brandCommitted;make.value=row.value;brandCommitted=key(row.value);if(previous!==brandCommitted&&model.value){model.value='';selectedBrand=null;emit(model);}emit(make);}finally{changing=false;}brandCombo.close();modelCombo.focus();}});
 const available=()=>rows.filter(r=>key(r.make)===key(make.value));
 modelCombo=combo(model,{accessibleName:'Model / Model Number',placeholder:'Type model name or number',search:q=>available().filter(r=>matches(r.model,q)||matches(r.code,q)||matches(`${r.model} ${r.code}`,q)).sort((a,b)=>Number(starts(b.model,q)||starts(b.code,q))-Number(starts(a.model,q)||starts(a.code,q))||a.model.localeCompare(b.model)||a.code.localeCompare(b.code)).map(r=>({label:r.model,sub:r.code,record:r})),empty:()=>!normalize(make.value)?text('Choose or enter a brand first.'):!available().length?text('No catalog models for this brand. Enter a model manually.'):text('No matching model. Enter a model manually.'),choose:row=>{const r=row.record;const full=r.model+(r.code?' — '+r.code:'');const max=model.maxLength>0?model.maxLength:100;const value=full.length<=max?full:r.code&&r.code.length<=max?r.code:r.model.length<=max?r.model:null;if(value===null){model.setCustomValidity(text('This catalog label exceeds the model field limit. Enter a shorter model number.'));model.reportValidity();model.setCustomValidity('');return;}model.value=value;selectedBrand=key(r.make);emit(model);}});
 make.addEventListener('input',()=>{if(changing)return;modelCombo.close();if(selectedBrand&&key(make.value)!==selectedBrand){model.value='';selectedBrand=null;emit(model);modelCombo.close();}});
 make.addEventListener('blur',()=>{brandCommitted=key(make.value);});model.addEventListener('input',()=>{if(selectedBrand&&key(make.value)!==selectedBrand)selectedBrand=null;});
 form.addEventListener('reset',()=>queueMicrotask(()=>{brandCommitted=key(make.value);selectedBrand=null;}));
}
function start(){const rows=readCatalog();if(!rows.length)return;const scan=()=>{for(const f of document.forms)attach(f,rows);};scan();const watch=new MutationObserver(records=>{if(records.some(r=>[...r.addedNodes].some(n=>n.nodeType===1&&(n.matches?.('form,input')||n.querySelector?.('form,input')))))scan();});watch.observe(document.body,{childList:true,subtree:true});}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();
})();
