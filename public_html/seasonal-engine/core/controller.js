import {dateKey,pickEvent,validDate,greetingYear} from './calendar.js?v=25';
import {PRESETS,PRESET_IDS} from './presets.js?v=25';
import {obstructed} from './protection.js?v=25';
import {normalizeSanta} from './santa.js?v=25';
const DEFAULT_PROTECT=['.site-header','.mobile-nav','#mobile-nav','#quick-contact','.whatsapp-widget','.whatsapp-toggle','.whatsapp-panel','.scroll-progress','.site-loader','.site-footer','header','nav','dialog[open]','[role="dialog"][aria-modal="true"]','form','button','a','input','textarea','select','label','h1','h2','h3','h4','h5','h6','p','[data-seasonal-protect]'];
const clamp=(v,a,b,d)=>Number.isFinite(v)?Math.max(a,Math.min(b,v)):d;
const PREF='ccs-seasonal-disabled-v1';
const safeGet=(storage,key)=>{try{return window[storage].getItem(key);}catch{return null;}};
const safeSet=(storage,key,value)=>{try{window[storage].setItem(key,value);}catch{}};
export function normalizeSettings(raw){
  if(!raw||raw.version!==1)return {enabled:false,emergencyOff:true};
  const extra=Array.isArray(raw.protectedSelectors)?raw.protectedSelectors.filter(x=>typeof x==='string'&&x.length<150).slice(0,40):[];
  // Invalid custom selectors cannot invalidate the mandatory base protection.
  const selectors=[...new Set([...DEFAULT_PROTECT,...extra.filter(x=>{try{document.querySelector(x);return true;}catch{return false;}})])];
  return {version:1,enabled:raw.enabled===true,emergencyOff:raw.emergencyOff===true,mode:raw.mode,manual:raw.manual,desktop:raw.desktop!==false,mobile:raw.mobile!==false,
    intensity:['low','medium','high'].includes(raw.intensity)?raw.intensity:'medium',particleDensity:clamp(raw.particleDensity,0,1.5,1),animationSpeed:clamp(raw.animationSpeed,.5,1.5,1),
    signatureFrequency:['off','page','session'].includes(raw.signatureFrequency)?raw.signatureFrequency:'session',ambient:raw.ambient!==false,visitorControl:raw.visitorControl!==false,
    santa:normalizeSanta(raw.santa,raw.signatureFrequency),sound:false,approvedFlagAsset:raw.approvedFlagAsset===true,festivals:raw.festivals&&typeof raw.festivals==='object'?raw.festivals:{},protectedSelectors:selectors};
}
export async function getJSON(url,signal){
  const controller=new AbortController();const timer=setTimeout(()=>controller.abort(),8000);const abort=()=>controller.abort();signal?.addEventListener('abort',abort,{once:true});
  try{if(signal?.aborted)controller.abort();const res=await fetch(url,{signal:controller.signal,cache:'no-store',credentials:'omit'});if(!res.ok)throw Error(`Config HTTP ${res.status}`);if((res.headers.get('content-length')||0)>200000)throw Error('Configuration too large');const text=await res.text();if(text.length>200000)throw Error('Configuration too large');return JSON.parse(text);}finally{clearTimeout(timer);signal?.removeEventListener('abort',abort);}
}
export class SeasonalController {
  constructor({base=new URL('../',import.meta.url),preview=null,report=()=>{}}={}){
    this.base=base;this.preview=preview;this.report=report;this.reduced=matchMedia('(prefers-reduced-motion: reduce)');this.listeners=new AbortController();this.generation=0;this.renderer=null;this.button=null;this.dead=false;this.busy=false;this.ready=false;this.visitorDisabled=safeGet('localStorage',PREF)==='1';this.stats={};this.active=null;this.currentKey=null;this.config=null;this.configTime=0;this.calendarTime=0;this.calendarCache=null;
  }
  status(state,extra={}){this.state=state;this.report({state,event:this.active?.id||null,preview:!!this.preview,...this.stats,...extra});}
  async start(){
    if(this.dead)return;
    const sig=this.listeners.signal;const refresh=()=>this.refresh().catch(()=>this.stopEffect('configuration-unavailable'));
    // Existing CCS welcome promotion must resolve before its own loader begins.
    const gate=window.ccsWelcomeGate;this.gateDone=!gate;
    if(gate)Promise.resolve(gate).then(()=>{this.gateDone=true;refresh();},()=>{this.gateDone=true;refresh();});
    document.addEventListener('ccs:motion',refresh,{signal:sig});this.reduced.addEventListener('change',refresh,{signal:sig});
    document.addEventListener('visibilitychange',()=>{if(!document.hidden)refresh();},{signal:sig});
    window.addEventListener('resize',()=>{clearTimeout(this.resizeTimer);this.resizeTimer=setTimeout(refresh,250);},{passive:true,signal:sig});
    this.observer=new MutationObserver(()=>{if(this.motionOff()&&this.renderer)this.stopEffect('reduced-motion');if(!this.busy&&this.motionOff()!==this.previousMotion)refresh();});
    this.observer.observe(document.documentElement,{attributes:true,attributeFilter:['class']});
    // Poll only until initial site readiness, and refresh settings every 10 seconds while visible.
    this.timer=setInterval(()=>{if(!document.hidden)refresh();},1500);
    await this.refresh(true);
  }
  motionOff(){return this.reduced.matches||document.documentElement.classList.contains('motion-off');}
  removeButton(){this.button?.remove();this.button=null;}
  stopEffect(state='inactive',removeControl=true){this.generation++;this.assetAbort?.abort();this.renderer?.destroy();this.renderer=null;this.currentKey=null;this.stats={};if(removeControl)this.removeButton();this.status(state);}
  setVisitorButton(settings){
    if(!settings.visitorControl||this.preview){this.removeButton();return;}
    if(!this.button){
      const b=document.createElement('button');b.type='button';b.dataset.ccsSeasonal='control';
      b.style.cssText='position:fixed;left:12px;bottom:max(12px,env(safe-area-inset-bottom));z-index:49;padding:7px 10px;min-height:34px;border:1px solid #d4d4d4;border-radius:6px;background:#121619;color:#fff;font:500 12px/1.2 system-ui,sans-serif;letter-spacing:0;text-transform:none;box-shadow:0 2px 8px #0003;cursor:pointer;';
      b.addEventListener('click',()=>{this.visitorDisabled=!this.visitorDisabled;safeSet('localStorage',PREF,this.visitorDisabled?'1':'0');this.refresh().catch(()=>this.stopEffect('configuration-unavailable'));});document.body.append(b);this.button=b;
    }
    this.button.textContent=this.visitorDisabled?'Seasonal effects: off':'Seasonal effects: on';this.button.setAttribute('aria-pressed',String(!this.visitorDisabled));
    this.button.setAttribute('aria-label',this.visitorDisabled?'Enable seasonal animations':'Disable seasonal animations');
    this.button.hidden=obstructed();
  }
  async readConfig(force){
    if(this.config&&!force&&Date.now()-this.configTime<10000)return this.config;
    const signal=this.listeners.signal;
    const needCalendar=!this.calendarCache||force||Date.now()-this.calendarTime>=60000;
    const [raw,cal]=await Promise.all([getJSON(new URL('config/seasonal-settings.json?r25='+Math.floor(Date.now()/10000),this.base),signal),needCalendar?getJSON(new URL('config/festival-calendar.json?v=25',this.base),signal):Promise.resolve(this.calendarCache)]);
    if(cal?.version!==1||cal?.timezone!=='Asia/Colombo'||!Array.isArray(cal.events))throw Error('Calendar invalid');
    if(needCalendar){this.calendarCache=cal;this.calendarTime=Date.now();}
    this.config={settings:normalizeSettings(raw),calendar:cal};this.configTime=Date.now();return this.config;
  }
  async refresh(force=false){
    if(this.dead||this.busy||document.hidden)return;
    this.busy=true;try{
      if(!this.gateDone||obstructed()&&!this.ready){this.status('waiting-for-existing-website');return;}
      this.ready=true;this.previousMotion=this.motionOff();
      // Explicitly short-circuit before config/asset loading on reduced-motion devices.
      if(this.motionOff()){this.active=null;this.stopEffect('reduced-motion');return;}
      const {settings:original,calendar}=await this.readConfig(force);if(this.dead)return;
      const settings=normalizeSettings({...original,...(this.preview?.settings||{})});
      const mobile=innerWidth<=700;const today=this.preview?.date&&validDate(this.preview.date)?this.preview.date:dateKey();
      if(settings.enabled!==true||settings.emergencyOff===true){this.active=null;this.stopEffect('disabled');return;}
      const event=this.preview?.event&&PRESET_IDS.has(this.preview.event)?{id:this.preview.event,preset:this.preview.event}:pickEvent(calendar,settings,today,PRESET_IDS);
      if(!event||(mobile&&!settings.mobile)||(!mobile&&!settings.desktop)){this.active=null;this.stopEffect('inactive');return;}
      this.active=event;
      this.setVisitorButton(settings);
      if(this.visitorDisabled&&!this.preview){this.stopEffect('visitor-disabled',false);return;}
      const key=JSON.stringify([event.id,event.preset,today,mobile,settings.intensity,settings.particleDensity,settings.animationSpeed,settings.signatureFrequency,settings.ambient,settings.mobile,settings.desktop,settings.approvedFlagAsset,settings.protectedSelectors]);
      if(this.currentKey===key&&this.renderer){this.renderer.updateSanta(settings.santa);this.status('active');return;}
      this.stopEffect('loading-assets',false);this.currentKey=key;const generation=this.generation;
      const assetAbort=new AbortController();this.assetAbort=assetAbort;
      const {loadAssets}=await import('./assets.js?v=25');const {Renderer}=await import('./renderer.js?v=25');
      const preset=PRESETS[event.preset];const {images,failed}=await loadAssets(import.meta.url,preset,settings,assetAbort.signal);
      if(this.dead||generation!==this.generation||this.motionOff()||(this.visitorDisabled&&!this.preview)){images.clear();return;}
      const sigKey='ccs-seasonal-signature:'+event.id+':'+today;
      const signature=settings.signatureFrequency==='page'||(settings.signatureFrequency==='session'&&(this.preview||safeGet('sessionStorage',sigKey)!=='1'));
      this.renderer=new Renderer({preset,settings,images,signature,year:greetingYear(today),hasSantaSeen:id=>!this.preview&&safeGet('sessionStorage','ccs-santa-flight:'+id)==='1',markSantaSeen:id=>{if(!this.preview)safeSet('sessionStorage','ccs-santa-flight:'+id,'1');},onSignature:()=>{if(!this.preview)safeSet('sessionStorage',sigKey,'1');},onStats:stats=>{this.stats={...stats,missingAssets:failed};this.status('active');}});
      this.status('active',{missingAssets:failed});
    }catch(e){this.config=null;this.active=null;this.stopEffect('configuration-unavailable');this.status('configuration-unavailable',{message:String(e?.message||e).slice(0,120)});}finally{this.busy=false;}
  }
  async setPreview(preview){this.preview=preview;this.stopEffect('preview-change');await this.refresh();}
  destroy(){if(this.dead)return;this.dead=true;this.listeners.abort();clearInterval(this.timer);clearTimeout(this.resizeTimer);this.observer?.disconnect();this.stopEffect('destroyed');}
}
