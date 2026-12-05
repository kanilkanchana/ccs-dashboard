/* CCS Seasonal Engine R2.5: public entry point. No backend or existing CSS mutations. */
(()=>{
 'use strict';
 const source=document.currentScript;if(!source||document.querySelector('script[data-ccs-seasonal-runtime]'))return;
 source.dataset.ccsSeasonalRuntime='1';const base=new URL('./',source.src);let controller=null,disposed=false;
 async function boot(){
  if(disposed||controller)return;
  try{const {SeasonalController}=await import(new URL('core/controller.js?v=25',base));if(disposed||controller)return;controller=new SeasonalController({base});await controller.start();}catch{controller?.destroy();controller=null;}
 }
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',boot,{once:true});else boot();
 addEventListener('pagehide',()=>{disposed=true;controller?.destroy();controller=null;});
 addEventListener('pageshow',event=>{if(event.persisted){disposed=false;boot();}});
})();
