/* CCS R100 - portrait Facebook player, muted autoplay and real SDK sound controls. */
(() => {
  'use strict';
  const root = document.getElementById('ccs-r99-reels');
  if (!root || root.dataset.initialized === '1') return;
  const tabs = [...root.querySelectorAll('.r99-tab')], panels = [...root.querySelectorAll('.r99-panel')];
  const ids = ['2347343722336136','953994443804207','1699164144923507'];
  if(tabs.length !== 3 || panels.length !== 3 || panels.some((p,i)=>p.dataset.reelId!==ids[i]))return;
  root.dataset.initialized='1';root.classList.add('r99-js','r100-js');root.querySelector('.r99-tabs').setAttribute('role','tablist');
  const reduce=matchMedia('(prefers-reduced-motion: reduce)');
  const motionOff=()=>{try{return reduce.matches||localStorage.getItem('ccs-motion-off')==='yes';}catch{return reduce.matches;}};
  const label={muted:'\u0dc1\u0db6\u0dca\u0daf\u0dba \u0d9a\u0dca\u0dbb\u0dd2\u0dba\u0dcf\u0dad\u0dca\u0db8\u0d9a \u0d9a\u0dbb\u0db1\u0dca\u0db1',sound:'\u0dc1\u0db6\u0dca\u0daf\u0dba \u0d85\u0d9a\u0dca\u0dbb\u0dd2\u0dba \u0d9a\u0dbb\u0db1\u0dca\u0db1',loading:'Connecting to Facebook player...',native:'Use the speaker icon inside the Facebook video to enable sound.',blocked:'Facebook player unavailable. Open the Reel on Facebook.',ready:'Muted autoplay when permitted. Tap Unmute to enable sound.',paused:'Tap Play inside the video if autoplay is blocked.'};
  let active=0, host=null, player=null, seq=0, pendingTimer=null, resizeTimer=null, soundPoll=null, subscribed=false, subs=[], widthBefore=0, visible=false, sdkPromise=null, sdkBroken=false;
  function control(){return panels[active].querySelector('.r100-sound');}
  function note(text){panels[active].querySelector('.r100-state').textContent=text;}
  function displaySound(muted){const b=control();b.disabled=false;b.setAttribute('aria-pressed',String(!muted));b.textContent=muted?'\uD83D\uDD07 Unmute / '+label.muted:'\uD83D\uDD0A Mute / '+label.sound;}
  function unavailable(){const b=control();b.disabled=true;b.setAttribute('aria-pressed','false');b.textContent='\uD83D\uDD07 Unmute';}
  function cleanup(){seq++;clearTimeout(pendingTimer);clearInterval(soundPoll);for(const s of subs){try{s.release();}catch{}}subs=[];if(player){try{player.pause();}catch{}}player=null;if(host)host.remove();host=null;widthBefore=0;}
  function sdkReady(){return window.FB && FB.XFBML && typeof FB.XFBML.parse==='function' && FB.Event && typeof FB.Event.subscribe==='function';}
  function ensureSdk(){
    if(sdkReady())return Promise.resolve(true);
    if(sdkPromise)return sdkPromise;
    sdkPromise=new Promise(resolve=>{
      let attempts=0;const start=()=>{if(sdkReady()){clearInterval(check);resolve(true);}else if(++attempts>=32){clearInterval(check);resolve(false);}};
      const check=setInterval(start,250);
      if(!document.getElementById('fb-root')){const el=document.createElement('div');el.id='fb-root';document.body.prepend(el);}
      if(!document.querySelector('script[src*="connect.facebook.net/"][src*="sdk.js"]')){
        const script=document.createElement('script');script.id='ccs-r100-fb-sdk';script.async=true;script.defer=true;script.src='https://connect.facebook.net/en_US/sdk.js#xfbml=0&version=v24.0';script.onerror=()=>{clearInterval(check);resolve(false);};document.head.append(script);
      }
      start();
    });return sdkPromise;
  }
  function directFrame(panel,slot,width,token){
    if(token!==seq)return;
    clearTimeout(pendingTimer);if(host)host.remove();host=null;player=null;unavailable();
    const href='https://www.facebook.com/reel/'+panel.dataset.reelId+'/';
    const url=new URL('https://www.facebook.com/plugins/video.php');
    url.searchParams.set('href',href);url.searchParams.set('show_text','false');url.searchParams.set('width',String(width));url.searchParams.set('height',String(Math.round(width*16/9)));url.searchParams.set('autoplay',motionOff()?'false':'true');url.searchParams.set('mute','true');
    const iframe=document.createElement('iframe');iframe.title=panel.querySelector('.r99-title').textContent.trim()+' | Facebook Reel';iframe.width=String(width);iframe.height=String(Math.round(width*16/9));iframe.loading='eager';iframe.referrerPolicy='strict-origin-when-cross-origin';iframe.allow='autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share; fullscreen';iframe.allowFullscreen=true;iframe.src=url.href;host=iframe;slot.append(iframe);
    const b=control();b.disabled=false;b.textContent='\uD83D\uDD0A Sound in player';b.setAttribute('aria-label','Use sound control inside the Facebook video');note(label.native);
    iframe.addEventListener('error',()=>{if(token===seq)note(label.blocked);});
  }
  function onReady(msg){
    if(!host||msg.type!=='video'||msg.id!==host.id||!msg.instance)return;
    const token=seq;clearTimeout(pendingTimer);player=msg.instance;
    if(!['mute','unmute','isMuted','play','pause'].every(m=>typeof player[m]==='function')){const slot=panels[active].querySelector('.r99-portrait');directFrame(panels[active],slot,widthBefore,token);return;}
    try{player.mute();if(visible&&!motionOff())player.play();displaySound(!!player.isMuted());note(motionOff()?label.paused:label.ready);}catch{note(label.paused);}
    if(typeof player.subscribe==='function'){
      for(const name of ['startedPlaying','paused','finishedPlaying','error']){try{subs.push(player.subscribe(name,()=>{if(token!==seq)return;if(name==='error')note(label.blocked);else if(name==='startedPlaying')note(label.ready);else if(name==='paused')note(label.paused);else if(name==='finishedPlaying')note('Video finished. Select another Reel or replay.');}));}catch{}}
    }
    soundPoll=setInterval(()=>{if(token===seq&&player)try{displaySound(!!player.isMuted());}catch{}},500);
  }
  function makeFrame(panel,force=false){
    if(!visible)return;const slot=panel.querySelector('.r99-portrait');const width=Math.floor(slot.getBoundingClientRect().width);
    if(width<220){cleanup();unavailable();note(label.blocked);return;}
    if(host&&host.parentElement===slot&&!force&&Math.abs(widthBefore-width)<8)return;
    cleanup();widthBefore=width;const token=seq;unavailable();note(label.loading);
    if(sdkBroken){directFrame(panel,slot,width,token);return;}
    ensureSdk().then(ok=>{
      if(token!==seq)return;
      if(!ok){sdkBroken=true;directFrame(panel,slot,width,token);return;}
      try{
        if(!subscribed){FB.Event.subscribe('xfbml.ready',onReady);subscribed=true;}
        const el=document.createElement('div');el.id='ccs-r100-fb-'+token;el.className='fb-video';el.dataset.href='https://www.facebook.com/reel/'+panel.dataset.reelId+'/';el.dataset.width=String(width);el.dataset.showText='false';el.dataset.allowfullscreen='true';el.dataset.autoplay=motionOff()?'false':'true';el.dataset.lazy='false';host=el;slot.append(el);
        pendingTimer=setTimeout(()=>{if(token===seq&&!player){sdkBroken=true;directFrame(panel,slot,width,token);}},9000);
        FB.XFBML.parse(slot);
      }catch{sdkBroken=true;directFrame(panel,slot,width,token);}
    });
  }
  function select(index,focus=false){const next=(index+tabs.length)%tabs.length;if(next!==active)cleanup();active=next;tabs.forEach((tab,i)=>{const yes=i===active;tab.classList.toggle('is-active',yes);tab.setAttribute('role','tab');tab.setAttribute('aria-selected',String(yes));tab.setAttribute('aria-controls',panels[i].id);tab.tabIndex=yes?0:-1;panels[i].hidden=!yes;panels[i].setAttribute('role','tabpanel');panels[i].setAttribute('aria-labelledby',tab.id);});makeFrame(panels[active]);if(focus)tabs[active].focus();}
  tabs.forEach((tab,i)=>{tab.addEventListener('click',e=>{if(e.button!==0||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;e.preventDefault();visible=true;select(i);});tab.addEventListener('keydown',e=>{if(!['ArrowLeft','ArrowRight','Home','End',' '].includes(e.key))return;e.preventDefault();visible=true;select(e.key==='Home'?0:e.key==='End'?2:e.key==='ArrowLeft'?i-1:e.key==='ArrowRight'?i+1:i,true);});});
  panels.forEach(panel=>{
    const area=document.createElement('div');area.className='r100-controls';const b=document.createElement('button');b.type='button';b.className='r100-sound';b.textContent='\uD83D\uDD07 Unmute';b.disabled=true;b.setAttribute('aria-pressed','false');const status=document.createElement('p');status.className='r100-state';status.setAttribute('role','status');status.textContent='Video loads when visible.';area.append(b,status);panel.querySelector('.r99-portrait').after(area);
    b.addEventListener('click',()=>{if(!player){if(host){host.focus();host.scrollIntoView({block:'nearest',behavior:'auto'});}note(label.native);return;}try{if(player.isMuted()){player.unmute();player.play();}else player.mute();displaySound(!!player.isMuted());}catch{note(label.native);}});
    panel.querySelector('[data-r99-prev]').addEventListener('click',()=>select(active-1,true));panel.querySelector('[data-r99-next]').addEventListener('click',()=>select(active+1,true));panel.querySelector('[data-r99-reload]').addEventListener('click',()=>{visible=true;makeFrame(panels[active],true);});
  });
  const resize=()=>{clearTimeout(resizeTimer);resizeTimer=setTimeout(()=>makeFrame(panels[active]),300);};
  if('ResizeObserver'in window){const ob=new ResizeObserver(resize);panels.forEach(p=>ob.observe(p.querySelector('.r99-portrait')));}else window.addEventListener('resize',resize);
  if('IntersectionObserver'in window){const ob=new IntersectionObserver(entries=>{const entry=entries[0];if(entry.isIntersecting){visible=true;makeFrame(panels[active]);ob.disconnect();}},{rootMargin:'150px'});ob.observe(root);}else visible=true;
  select(0);
})();
