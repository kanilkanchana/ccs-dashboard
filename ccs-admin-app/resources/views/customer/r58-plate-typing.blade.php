@verbatim
<script>
(function(){
 'use strict';
 const el=document.getElementById('r58-plate'),mode=document.getElementById('r58-plate-mode'),help=document.getElementById('r58-plate-help');
 const provinces='WP|CP|SP|NP|EP|NW|NC|SG|UP';
 const provinceRe=new RegExp('^('+provinces+')[ -]+(.*)$');
 function format(raw,kind,deleting){
  let upper=raw.toUpperCase().replace(/[\u2010-\u2015\u2212]/g,'-');
  if(kind==='legacy')return upper;
  let prefix='',main=upper;
  if(kind==='province'){
   const p=provinceRe.exec(upper);
   if(!p)return upper;
   prefix=p[1]+' ';main=p[2];
  }
  let m=/^([A-Z]{2,3})([ -]*)([0-9]*)(.*)$/.exec(main);
  if(!m)return prefix+main;
  const letters=m[1],sep=m[2],digits=m[3],tail=m[4];
  // Once a modern plate enters its numeric portion, accept digits only.
  if(sep||digits||(!deleting&&letters.length===3))return prefix+letters+'-'+(digits+tail.replace(/[^0-9]/g,'')).slice(0,4);
  return prefix+letters;
 }
 function update(event){
  if(event&&event.isComposing)return;
  const raw=el.value,del=!!event&&String(event.inputType||'').startsWith('delete');
  if(mode.value==='modern'&&/^(WP|CP|SP|NP|EP|NW|NC|SG|UP)[ -]+[A-Z]{1,3}/i.test(raw))mode.value='province';
  if(mode.value==='modern'&&/^\s*\d/.test(raw))mode.value='legacy';
  const start=el.selectionStart,end=el.selectionEnd;
  const value=format(raw,mode.value,del);
  if(value!==raw){el.value=value;if(start!==null&&end!==null){const adj=n=>n===raw.length?value.length:Math.min(n,value.length);el.setSelectionRange(adj(start),adj(end));}}
  const numeric=/^(?:(?:WP|CP|SP|NP|EP|NW|NC|SG|UP) )?[A-Z]{2,3}-\d*$/.test(value);
  el.setAttribute('inputmode',mode.value!=='legacy'&&numeric?'numeric':'text');
  if(mode.value==='modern')el.pattern='[A-Z]{2,3}\\-[0-9]{4}';
  else if(mode.value==='province')el.pattern='(?:WP|CP|SP|NP|EP|NW|NC|SG|UP) [A-Z]{2,3}\\-[0-9]{4}';
  else el.removeAttribute('pattern');
  el.title=mode.value==='modern'?'Example: ABC-1234 or AB-1234':mode.value==='province'?'Example: WP ABC-1234':'Enter the exact registered plate';
  help.textContent=mode.value==='modern'?'2 or 3 letters, then 4 numbers':mode.value==='province'?'Province, letters, then 4 numbers':'Enter the exact saved registration';
  el.placeholder=mode.value==='province'?'WP ABC-1234':mode.value==='legacy'?'e.g. 19-1234':'ABC-1234';
 }
 el.addEventListener('input',update);el.addEventListener('compositionend',update);mode.addEventListener('change',()=>{el.value='';update();el.focus();});
 update();
})();
</script>
@endverbatim
