@once
@verbatim
<script id="ccs-r81-contact-format">
(()=>{'use strict';
if(window.CcsContactFormatR81)return;
function phone(raw){
 const v=String(raw??'').trim();if(!v||!/^\+?[0-9\s().-]+$/.test(v))return null;
 let p=v.replace(/[\s().-]+/g,'');let m=p.match(/^(?:\+?94|0094)0?([1-9][0-9]{8})$/)||p.match(/^0([1-9][0-9]{8})$/)||p.match(/^([1-9][0-9]{8})$/);
 if(m)return '+94'+m[1];if(p.startsWith('00'))p='+'+p.slice(2);if(p.startsWith('+94'))return null;
 return /^\+[1-9][0-9]{7,14}$/.test(p)?p:null;
}
function plate(raw){
 const value=String(raw??'').toUpperCase().replace(/[‐‑‒–—−]/g,'-');
 const m=value.match(/^((?:WP|CP|SP|NP|EP|NW|NC|SG|UP)[ -]+)?([A-Z]{2,3})[ -]*(\d+)$/);
 return m?(m[1]?m[1].trim().replace(/[- ]+$/,'')+' ':'')+m[2]+'-'+m[3]:value;
}
function loginValue(raw,finished=false,deleting=false){
 const v=String(raw??'');if(v.includes('@'))return v;
 if(/[A-Za-z]/.test(v))return deleting&&!finished?v.toUpperCase():plate(v);
 if(finished)return phone(v)||v.trim();
 // Keep partial prefixes intact. Only canonicalize complete, explicit Sri Lankan numbers.
 const p=v.replace(/[\s().-]+/g,'');if(!deleting&&/^(?:0[1-9]\d{8}|(?:\+?94|0094)0?[1-9]\d{8})$/.test(p))return phone(v)||v;
 return v;
}
window.CcsContactFormatR81=Object.freeze({phone,plate,loginValue});
function replace(input,value){if(input.value===value)return;const pos=input.selectionStart,end=input.selectionEnd,oldLen=input.value.length;input.value=value;if(pos!==null&&end!==null&&document.activeElement===input){try{const d=value.length-oldLen;input.setSelectionRange(Math.max(0,pos+d),Math.max(0,end+d));}catch{}}}
function loginField(el){return el instanceof HTMLInputElement&&!!el.closest('.shell .panel')&&['identifier','registration_phone','whatsapp'].includes(el.name);}
function staffForm(form){
 if(!(form instanceof HTMLFormElement))return false;
 if(!form.elements.namedItem('phone')||!form.elements.namedItem('whatsapp'))return false;
 if(['customer-create','customer-edit'].includes(form.dataset.r9Directory))return true;
 try{return /\/(?:ccs|t)\/customers(?:\/\d+)?\/?$/.test(new URL(form.action,location.href).pathname)&&form.method.toLowerCase()==='post';}catch{return false;}
}
const states=new WeakMap();
function state(form){
 let s=states.get(form);if(s)return s;
 const p=form.elements.namedItem('phone'),w=form.elements.namedItem('whatsapp');
 if(!(p instanceof HTMLInputElement)||!(w instanceof HTMLInputElement))return null;
 let marker=form.querySelector('[name="r81_wa_manual"]');if(!marker){marker=document.createElement('input');marker.type='hidden';marker.name='r81_wa_manual';form.append(marker);}
 const pv=phone(p.value),wv=phone(w.value);
 s={p,w,marker,manual:!!w.value.trim()&&(!pv||!wv||pv!==wv),copying:false};states.set(form,s);marker.value=s.manual?'1':'0';return s;
}
function manual(s,v){s.manual=v;s.marker.value=v?'1':'0';}
function sync(s){if(s.manual)return;replace(s.w,phone(s.p.value)||s.p.value);}
function initialize(){document.querySelectorAll('form').forEach(form=>{if(staffForm(form))state(form);});}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',initialize,{once:true});else initialize();
document.addEventListener('focusin',e=>{if(staffForm(e.target.form))state(e.target.form);},true);
document.addEventListener('input',e=>{
 const el=e.target;if(!(el instanceof HTMLInputElement)||e.isComposing)return;
 if(loginField(el)){const v=el.name==='identifier'?loginValue(el.value,false,(e.inputType||'').startsWith('delete')):el.value;replace(el,v);return;}
 const form=el.form;if(!staffForm(form))return;const s=state(form);if(!s)return;
 if(el===s.p)sync(s);else if(el===s.w&&!s.copying)manual(s,true);
},true);
document.addEventListener('blur',e=>{
 const el=e.target;if(!(el instanceof HTMLInputElement))return;
 if(loginField(el)){const v=el.name==='identifier'?loginValue(el.value,true):phone(el.value);if(v!==null)replace(el,v);return;}
 if(!staffForm(el.form))return;const s=state(el.form);if(!s)return;
 if(el===s.p||el===s.w){const p=phone(el.value);if(p)replace(el,p);if(el===s.p)sync(s);}
},true);
document.addEventListener('click',e=>{
 const button=e.target.closest?.('[data-r9-copy-phone]');if(!button||!staffForm(button.form))return;
 const s=state(button.form);if(!s)return;s.copying=true;manual(s,false);const p=phone(s.p.value);if(p)replace(s.p,p);sync(s);queueMicrotask(()=>{s.copying=false;sync(s);});
},true);
document.addEventListener('submit',e=>{
 const form=e.target;if(!(form instanceof HTMLFormElement))return;
 for(const el of form.querySelectorAll('input[name="identifier"],input[name="registration_phone"],input[name="whatsapp"]')){
  if(!loginField(el))continue;const value=el.name==='identifier'?loginValue(el.value,true):phone(el.value);if(value!==null)replace(el,value);
 }
 if(!staffForm(form))return;const s=state(form);if(!s)return;
 const p=phone(s.p.value);if(p)replace(s.p,p);sync(s);const w=phone(s.w.value);if(w)replace(s.w,w);
},true);
})();
</script>
@endverbatim
@endonce
