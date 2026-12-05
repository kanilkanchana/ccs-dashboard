// Use geometry of the real page rather than changing any existing layout or style.
export const intersects=(a,b)=>a.x<b.x+b.w&&a.x+a.w>b.x&&a.y<b.y+b.h&&a.y+a.h>b.y;
export function protectedRects(selectors,w,h){
  let nodes=[];try{nodes=document.querySelectorAll(selectors.join(','));}catch{return [{x:0,y:0,w,h}];}
  const boxes=[];
  for(const el of nodes){
    if(el.closest('[data-ccs-seasonal]'))continue;
    const r=el.getBoundingClientRect();
    if(!r.width||!r.height||r.right<0||r.bottom<0||r.left>w||r.top>h)continue;
    const st=getComputedStyle(el);if(st.display==='none'||st.visibility==='hidden'||+st.opacity===0)continue;
    // Individual text line boxes avoid excluding an entire wide text block unnecessarily.
    if(/^(P|H[1-6])$/.test(el.tagName)){
      const range=document.createRange();range.selectNodeContents(el);
      for(const b of range.getClientRects())if(b.width&&b.height&&b.right>0&&b.bottom>0&&b.left<w&&b.top<h)boxes.push({x:b.left-10,y:b.top-8,w:b.width+20,h:b.height+16});
    }else boxes.push({x:r.left-8,y:r.top-8,w:r.width+16,h:r.height+16});
  }
  return boxes;
}
export function obstructed(ignoreIntro=false){
  if(document.body?.classList.contains('is-loading')||document.body?.classList.contains('promo-open'))return true;
  const loader=document.querySelector('#site-loader');
  if(loader&&!loader.hidden&&!loader.classList.contains('is-finished')&&getComputedStyle(loader).display!=='none')return true;
  const intro=document.querySelector('#intro-video');if(!ignoreIntro&&intro&&!intro.paused&&!intro.ended){const r=intro.getBoundingClientRect();if(r.width>innerWidth*.7&&r.height>innerHeight*.5&&r.top<innerHeight&&r.bottom>0)return true;}
  if(document.querySelector('dialog[open],[role="dialog"][aria-modal="true"]'))return true;
  if(document.activeElement?.matches('input,textarea,select,[contenteditable="true"]'))return true;
  const nav=document.querySelector('#mobile-nav,.mobile-nav');
  if(nav&&(nav.classList.contains('is-open')||nav.classList.contains('open')||nav.getAttribute('aria-hidden')==='false'))return true;
  return false;
}
export function freeBand(rects,w,h,height){
  // Find the widest uninterrupted horizontal corridor in the upper/mid viewport.
  let best=null;
  for(let y=Math.max(8,h*.10);y<Math.min(h-height-10,h*.58);y+=24){
    let spans=[[10,w-10]];
    for(const r of rects){if(r.y>=y+height||r.y+r.h<=y)continue;
      const next=[];for(const [a,b] of spans){if(r.x>=b||r.x+r.w<=a)next.push([a,b]);else{if(r.x>a)next.push([a,r.x]);if(r.x+r.w<b)next.push([r.x+r.w,b]);}}spans=next;
    }
    for(const [a,b] of spans){if(b-a>=(best?.width||0))best={x:a,y,width:b-a,height};}
  }
  return best;
}
