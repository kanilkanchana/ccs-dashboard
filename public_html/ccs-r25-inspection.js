/* CCS R2.5: vehicle cards select the real inspection form; no auto-submit. */
(()=>{
 'use strict';
 const grid=document.getElementById('catalog-grid');
 const form=document.getElementById('inspection-form');
 const field=form?.querySelector('#inspection-vehicle,[name="vehicle"]');
 const reduce=matchMedia('(prefers-reduced-motion: reduce)');
 const labelOf=card=>{
   const button=card.querySelector('[data-catalog-inspect]');
   if(button?.dataset.catalogInspect)return button.dataset.catalogInspect;
   const action=card.querySelector('.catalog-card-action a[href]');
   if(action){try{const u=new URL(action.getAttribute('href'),location.href);if(u.origin===location.origin)return u.searchParams.get('vehicle')||'';}catch{}}
   return '';
 };
 const destination=label=>{const u=new URL('contact.html',location.href);u.searchParams.set('vehicle',label);/* CCS_NAV_SI_R1 */u.searchParams.set('lang',document.documentElement.lang.toLowerCase().startsWith('si')?'si':'en');u.hash='inspection';return u.href;};
 function selectVehicle(label,scroll=true){
   if(!form||!field||!label||field.disabled)return false;
   const filter=document.getElementById('inspection-model-filter');if(filter)filter.value='';
   field.dispatchEvent(new CustomEvent('ccs:inspection-vehicle',{detail:label}));
   if(field instanceof HTMLSelectElement&&![...field.options].some(o=>o.value===label))field.add(new Option(label,label));
   field.value=label;
   field.dispatchEvent(new Event('input',{bubbles:true}));field.dispatchEvent(new Event('change',{bubbles:true}));
   const choice=document.getElementById('inspection-model-choice');if(choice){choice.textContent=label;choice.hidden=false;}
   const result=document.getElementById('inspection-result');if(result)result.hidden=true;
   if(scroll){
     const panel=form.closest('.inspection-form-panel')||document.getElementById('inspection')||form;
     const header=document.querySelector('.site-header');const h=header?.getBoundingClientRect().height||0;
     const offset=Math.min(160,Math.max(16,h+12));
     window.scrollTo({top:Math.max(0,panel.getBoundingClientRect().top+window.scrollY-offset),behavior:reduce.matches?'instant':'smooth'});
   }
   return true;
 }
 function prepare(card){
   const label=labelOf(card);if(!label)return;
   const old=card.querySelector('.catalog-card-photo');if(!old)return;
   let photo=old;
   if(!(photo instanceof HTMLAnchorElement)){
     photo=document.createElement('a');photo.className=old.className;while(old.firstChild)photo.append(old.firstChild);old.replaceWith(photo);
   }
   photo.href=destination(label);photo.removeAttribute('target');photo.removeAttribute('rel');photo.setAttribute('aria-label','Request an inspection for '+label);photo.dataset.ccsR25Inspection='1';
   card.dataset.ccsR25Vehicle=label;card.style.cursor='pointer';
 }
 if(grid){
   const prepareAll=()=>{for(const card of grid.querySelectorAll('.catalog-card'))prepare(card);};
   prepareAll();new MutationObserver(prepareAll).observe(grid,{childList:true,subtree:true});
   grid.addEventListener('click',event=>{
     if(event.defaultPrevented||event.button!==0||event.ctrlKey||event.metaKey||event.shiftKey||event.altKey)return;
     const card=event.target.closest('.catalog-card');if(!card||!grid.contains(card))return;
     const label=labelOf(card);if(!label)return;
     const control=event.target.closest('a,button,input,select,textarea,summary,label,details');
     if(control&&!control.matches('.catalog-card-photo,.catalog-card-action a,.catalog-card-action button'))return;
     // On the homepage preserve the current page; the model directory uses the real contact URL.
     if(!form&&control instanceof HTMLAnchorElement&&control.href===destination(label))return;
     event.preventDefault();event.stopImmediatePropagation();
     if(!selectVehicle(label))location.assign(destination(label));
   },true);
 }
 // Runs after existing CMS picker population. Reapply the query only on initial navigation,
 // never after a visitor manually selects a different model.
 const fromQuery=new URLSearchParams(location.search).get('vehicle');
 if(form&&fromQuery){
   const initial=()=>{selectVehicle(fromQuery,true);};
   if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',initial,{once:true});else initial();
 }
})();
