/* Only live navigation and input method controls. No localStorage or demo data. */
(() => {
  'use strict';
  const byId=id=>document.getElementById(id);
  const menu=byId('ccsV2Sidebar'), open=byId('ccsV2MenuOpen'), close=byId('ccsV2MenuClose'), overlay=byId('ccsV2Backdrop');
  const mobile=matchMedia('(max-width:800px)');
  const drawer=()=>mobile.matches||document.body.classList.contains('ccs-touch-mode');
  function setOpen(value,focus=true){
    if(!menu||!open||!overlay)return;
    menu.classList.toggle('open',value);open.setAttribute('aria-expanded',String(value));overlay.hidden=!value;
    menu.inert=drawer()&&!value;
    document.body.classList.toggle('v2-drawer-open',drawer()&&value);
    if(focus&&drawer())(value?close:open)?.focus();
  }
  setOpen(false,false);
  document.querySelectorAll("dialog[data-auto-open]").forEach(dialog=>{if(!dialog.open&&dialog.dataset.autoOpen!=="false"&&dialog.dataset.autoOpen!=="0")dialog.showModal();});
  open?.addEventListener('click',()=>setOpen(true));close?.addEventListener('click',()=>setOpen(false));overlay?.addEventListener('click',()=>setOpen(false));
  mobile.addEventListener('change',()=>setOpen(false,false));
  menu?.querySelectorAll('nav a').forEach(link=>link.addEventListener('click',()=>{if(drawer())setOpen(false,false);}));
  document.addEventListener('keydown',event=>{
    if(event.key==='Escape'){if(menu?.classList.contains('open'))setOpen(false);else byId('ccsInputDrop')?.removeAttribute('open');}
    if((event.ctrlKey||event.metaKey)&&event.key.toLowerCase()==='k'){
      const search=byId('ccsV2Search');if(search?.getClientRects().length){event.preventDefault();search.focus();}
    }
  });
  if(new URLSearchParams(location.search).get('new')==='1'){const d=byId('newJobDialog');if(d&&!d.open)d.showModal();}
  const picker=byId('ccsInputMode'), badge=byId('ccsV2InputBadge'), drop=byId('ccsInputDrop');
  function syncInput(){if(picker&&badge)badge.textContent=picker.value==='english'?'EN':'සි';}
  document.addEventListener('ccs-input-mode-changed',syncInput);syncInput();
  document.addEventListener('pointerdown',e=>{if(drop?.open&&!drop.contains(e.target))drop.open=false;});
  document.addEventListener('contextmenu',e=>{const t=e.target instanceof Element?e.target:e.target?.parentElement;if(t&&!t.closest('input,textarea,select,[contenteditable]')&&!window.getSelection()?.toString().trim()&&t.closest('button,a.btn,a[role=button]'))e.preventDefault();});
})();
