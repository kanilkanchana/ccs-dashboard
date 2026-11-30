(()=>{'use strict';
const by=id=>document.getElementById(id);
// Full address appears only while hovering/focusing; touch can tap to toggle.
let tip=null,active=null;function close(){tip?.remove();tip=null;active=null;}
function show(el){close();active=el;tip=document.createElement('div');tip.className='r7-location-tooltip';tip.setAttribute('role','tooltip');tip.textContent=el.dataset.r7Location;document.body.append(tip);const r=el.getBoundingClientRect(),box=tip.getBoundingClientRect();tip.style.left=Math.max(8,Math.min(r.left,innerWidth-box.width-8))+'px';tip.style.top=(r.bottom+8+box.height<=innerHeight?r.bottom+8:Math.max(8,r.top-box.height-8))+'px';}
for(const el of document.querySelectorAll('[data-r7-location]')){el.addEventListener('pointerenter',e=>{if(e.pointerType!=='touch')show(el)});el.addEventListener('pointerleave',()=>{if(active===el)close()});el.addEventListener('focus',()=>show(el));el.addEventListener('blur',()=>{if(active===el)close()});el.addEventListener('click',e=>{if(e.pointerType==='touch'||!matchMedia('(hover: hover)').matches){if(active===el)close();else show(el)}});}
document.addEventListener('keydown',e=>{if(e.key==='Escape')close()});document.addEventListener('pointerdown',e=>{if(active&&!active.contains(e.target))close()});addEventListener('resize',close);addEventListener('scroll',close,true);
for(const row of document.querySelectorAll('#ccsPageContent tr[data-barcode]'))row.addEventListener('click',()=>{if(by('v2SpBarcode'))by('v2SpBarcode').textContent=row.dataset.barcode;if(by('v2SpCondition'))by('v2SpCondition').textContent=row.dataset.condition;});
})();
