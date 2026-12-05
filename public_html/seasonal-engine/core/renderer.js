import {protectedRects,intersects,obstructed} from './protection.js?v=25';
import {SantaFlight} from './santa.js?v=25';
const clamp=(v,a,b)=>Math.max(a,Math.min(b,v));
const lerp=(a,b,t)=>a+(b-a)*t;
const smooth=x=>{x=clamp(x,0,1);return x*x*(3-2*x);};
const range=(a,b)=>lerp(a,b,Math.random());
const qualityScale={low:.5,medium:1,high:1.45};
export class Renderer {
  constructor({preset,settings,images,signature,onSignature,onStats,hasSantaSeen,markSantaSeen,year}){
    this.preset=preset;this.year=year||new Date().getFullYear();this.opacity=new Map();this.settings=settings;this.images=images;this.signature=signature;this.onSignature=onSignature;this.onStats=onStats;this.santa=preset.fly==='sleigh'?new SantaFlight(settings.santa,hasSantaSeen,markSantaSeen):null;
    this.root=document.createElement('div');this.root.dataset.ccsSeasonal='overlay';this.root.setAttribute('aria-hidden','true');this.root.inert=true;
    this.canvas=document.createElement('canvas');this.root.append(this.canvas);this.ctx=this.canvas.getContext('2d',{alpha:true});if(!this.ctx)throw Error('Canvas unavailable');
    this.root.style.cssText='position:fixed;inset:0;z-index:40;pointer-events:none;overflow:hidden;contain:strict;isolation:isolate;';
    this.canvas.style.cssText='position:absolute;inset:0;display:block;width:100%;height:100%;pointer-events:none;';
    this.decor=document.createElement('canvas');this.decor.dataset.ccsSeasonalLayer='fixed-decor';this.decor.style.cssText=this.canvas.style.cssText;this.root.append(this.decor);this.decorCtx=this.decor.getContext('2d',{alpha:true});if(!this.decorCtx)throw Error('Canvas unavailable');
    this.particles=[];this.sparks=[];this.trail=[];this.elapsed=0;this.last=0;this.lastGeometry=-Infinity;this.lastStats=0;this.slow=0;this.frames=0;this.frameMs=0;this.quality=1;this.nextBurst=4.7;this.newYearBurstIndex=0;this.nextCracker=5.2;this.didSignature=false;this.raf=0;this.dead=false;this.paused=false;this.dirty=true;this.listeners=new AbortController();
    this.resize=()=>{this.dirty=true;};this.scroll=()=>{this.geometryDirty=true;};this.tick=this.tick.bind(this);this.onVisibility=()=>{if(document.hidden){cancelAnimationFrame(this.raf);this.raf=0;this.last=0;}else if(!this.dead&&!this.raf){this.last=0;this.raf=requestAnimationFrame(this.tick);}};
    document.body.append(this.root);this.measure();
    window.addEventListener('resize',this.resize,{passive:true,signal:this.listeners.signal});window.addEventListener('scroll',this.scroll,{passive:true,signal:this.listeners.signal,capture:true});document.addEventListener('visibilitychange',this.onVisibility,{signal:this.listeners.signal});
    this.raf=requestAnimationFrame(this.tick);
  }
  updateSanta(settings){if(this.santa){this.settings.santa=settings;this.santa.update(settings);if(!settings.enabled)this.trail.length=0;}}
  measure(){
    // Only actual viewport width changes update object anchors. Scrolling (including mobile address-bar height changes) cannot resize/reposition them.
    const w=Math.max(1,document.documentElement.clientWidth||innerWidth),h=Math.max(1,innerHeight);this.mobile=w<=700;
    const widthChanged=this.w!==w;
    if(this.w!==w||this.h!==h||this.dpr!==this.targetDpr()){
      this.w=w;this.h=h;this.dpr=this.targetDpr();for(const canvas of [this.canvas,this.decor]){canvas.width=Math.max(1,Math.round(w*this.dpr));canvas.height=Math.max(1,Math.round(h*this.dpr));}
      for(const ctx of [this.ctx,this.decorCtx])ctx.setTransform(this.dpr,0,0,this.dpr,0,0);
      if(widthChanged){this.particles=[];this.trail=[];this.opacity.clear();}
    }
    if(widthChanged||!this.layout){this.layout=this.fixedLayout();}
    this.rects=protectedRects(this.settings.protectedSelectors,w,h);
    this.band=this.layout.band;this.corner=this.layout.corners[0]||null;this.dirty=false;this.geometryDirty=false;
  }
  targetDpr(){return Math.min(devicePixelRatio||1,this.mobile?1:1.75,this.quality<.75?.85:2);}
  fixedLayout(){
    const w=this.w,m=this.mobile,p=this.preset,top=m?86:118,edge=m?8:24;
    const box=(name,maxW,maxH,side,y=top)=>{const img=this.images.get(name);if(!img)return null;const scale=Math.min(maxW/img.naturalWidth,maxH/img.naturalHeight),iw=img.naturalWidth*scale,ih=img.naturalHeight*scale;return {name,x:side==='right'?w-edge-iw:edge,y,w:iw,h:ih,side};};
    const name=p.corner||(p.optionalFlag?'sri-lanka-flag':null),corners=[];
    if(name){const sides=p.optionalFlag?['right']:['left','right'];for(const side of sides){const b=box(name,p.optionalFlag?(m?96:190):(m?66:132),p.optionalFlag?(m?48:95):(m?116:188),side,top);if(b)corners.push(b);}}
    const img=p.fly&&this.images.get(p.fly);let flight=null;
    if(img){const scale=Math.min((m?Math.min(182,w*.48):Math.min(365,w*.33))/img.naturalWidth,(m?90:150)/img.naturalHeight);flight={iw:img.naturalWidth*scale,ih:img.naturalHeight*scale,x0:-img.naturalWidth*scale,x1:w+8,y:top};}
    const art=p.art?box(p.art,m?Math.min(w*.67,270):Math.min(w*.33,400),m?175:245,'right',top+(m?96:105)):null;
    return {corners,flight,art,band:{x:12,y:top,width:Math.max(0,w-24),height:m?90:150}};
  }
  wholeAlpha(key,b,dt){
    // Never clear rectangles out of a character or lantern. When passing across protected text, gently dim the entire object instead.
    const hit=this.rects.some(r=>intersects(r,b));const target=hit?.46:1;let a=this.opacity.get(key)??target;a+=(target-a)*Math.min(1,dt*4);this.opacity.set(key,a);return a;
  }
  drawHeart(p,a){const c=this.ctx,s=p.size;c.save();c.translate(p.x,p.y);c.rotate(p.angle*.35);c.scale(s/22,s/22);c.globalAlpha=a*.7;const g=c.createLinearGradient(-8,-10,8,10);g.addColorStop(0,'#ffd1dc');g.addColorStop(.48,'#ef467c');g.addColorStop(1,'#ad1e4f');c.fillStyle=g;c.beginPath();c.moveTo(0,9);c.bezierCurveTo(-21,-3,-7,-14,0,-5);c.bezierCurveTo(7,-14,21,-3,0,9);c.fill();c.restore();}
  bucket(x,y,w,h,alpha,phase){
    const c=this.ctx;c.save();c.globalAlpha=alpha;c.strokeStyle='#c9b99e';c.lineWidth=.8;c.beginPath();c.moveTo(x+w/2,y-16);c.lineTo(x+w/2,y);c.stroke();
    const g=c.createLinearGradient(x,y,x+w,y);g.addColorStop(0,'#c88b43');g.addColorStop(.18,'#fff0bf');g.addColorStop(.48,'#fff9e0');g.addColorStop(.8,'#f9d294');g.addColorStop(1,'#9f6434');c.fillStyle=g;c.beginPath();c.moveTo(x,y);c.lineTo(x+w,y);c.lineTo(x+w*.85,y+h*.78);c.quadraticCurveTo(x+w*.5,y+h,x+w*.15,y+h*.78);c.closePath();c.fill();c.strokeStyle='#b47b43';c.stroke();c.strokeStyle='#c5a078';for(let i=1;i<5;i++){c.beginPath();c.moveTo(x+w*i/5,y+1);c.lineTo(x+w*(.15+.7*i/5),y+h*.79);c.stroke();}c.restore();this.glint(x+w/2,y+h*.48,w*2,alpha*(.32+.07*Math.sin(phase)),'gold-glow');
  }
  lanternGroup(b,a,t,dt){
    const c=this.ctx,m=this.mobile,side=b.side==='left'?1:-1,anchor=b.x+b.w/2,top=b.y-12,span=m?56:110;
    c.save();c.globalAlpha=a*.75;c.strokeStyle='#bca783';c.lineWidth=1;c.beginPath();c.moveTo(anchor-side*span*.5,top-9);c.quadraticCurveTo(anchor,top+15,anchor+side*span*.5,top-9);c.stroke();c.restore();
    for(let i=0;i<7;i++){const u=i/6,x=anchor-side*span*.5+side*span*u,y=top-9+24*2*u*(1-u);const glow=.75+.12*Math.sin(t*2+i);this.glint(x,y+3,m?13:18,a*.72*glow,'gold-glow');c.save();c.globalAlpha=a*glow;c.fillStyle=['#fff2b7','#fca8b7','#bde4ff','#fff8da'][i%4];c.beginPath();c.ellipse(x,y+3,2.2,3.6,0,0,Math.PI*2);c.fill();c.restore();}
    const bw=m?18:30,bh=m?24:38,bx=b.side==='left'?b.x+b.w+6:b.x-bw-6;this.bucket(bx,b.y+14,bw,bh,a*.9,t);
    if(!m)this.bucket(bx+side*(bw+6),b.y+36,bw*.8,bh*.8,a*.82,t+1);
  }
  waveFlag(b,a,t){
    const img=this.images.get(b.name);if(!img)return;const c=this.ctx,n=48,sw=img.naturalWidth/n,dw=b.w/n;
    c.save();c.globalAlpha=a;c.strokeStyle='#d4bc88';c.lineWidth=this.mobile?2:3;c.beginPath();c.moveTo(b.x-3,b.y-5);c.lineTo(b.x-3,b.y+b.h+15);c.stroke();
    for(let i=0;i<n;i++){const u=i/n,phase=u*7-t*3,dy=Math.sin(phase)*b.h*.065*u;c.drawImage(img,i*sw,0,sw,img.naturalHeight,b.x+i*dw,b.y+dy,dw+.45,b.h);const shade=Math.sin(phase+.8)*.075;if(Math.abs(shade)>.01){c.fillStyle=shade>0?'rgba(255,255,255,'+shade+')':'rgba(0,0,0,'+(-shade)+')';c.fillRect(b.x+i*dw,b.y+dy,dw+.4,b.h);}}
    c.restore();
  }
  greeting(alpha,dt){
    const c=this.ctx,w=Math.min(this.mobile?280:350,this.w-24),h=this.mobile?52:64,x=(this.w-w)/2,y=this.mobile?90:120;const a=alpha*this.wholeAlpha('greeting',{x,y,w,h},dt);
    c.save();c.globalAlpha=a;c.textAlign='center';c.textBaseline='middle';c.shadowColor='#4a2607';c.shadowBlur=9;const g=c.createLinearGradient(0,y,0,y+h);g.addColorStop(0,'#fff3ce');g.addColorStop(.55,'#e7b964');g.addColorStop(1,'#fff6de');c.fillStyle=g;c.font=`600 ${this.mobile?15:22}px system-ui, sans-serif`;c.fillText('HAPPY NEW YEAR',this.w/2,y+12);c.font=`700 ${this.mobile?24:34}px system-ui, sans-serif`;c.fillText(String(this.year),this.w/2,y+h-13);c.restore();
  }
  makeParticle(initial=false,kind=this.preset.particle){
    const mobile=this.mobile;const z=range(.25,1);let x=range(0,this.w); // Mostly edge particles, fewer over image areas.
    if(Math.random()<.68)x=Math.random()<.5?range(0,this.w*.19):range(this.w*.81,this.w);
    return{kind,x,y:initial?range(-20,this.h):-range(8,70),z,vx:range(-12,12),vy:(kind==='snow'?range(17,42):kind==='glow'?range(7,19):range(20,53))*z,angle:range(0,Math.PI*2),spin:range(-.8,.8),phase:range(0,Math.PI*2),size:(kind==='snow'?range(3,12):kind==='glow'?range(5,15):kind==='confetti'?range(5,10):['kokis','kevum','lotus-white','lotus-pink'].includes(kind)?range(24,44):range(13,24))*Math.max(.48,z)*(mobile?.85:1),color:this.preset.colors[Math.floor(Math.random()*this.preset.colors.length)],age:range(0,20)};
  }
  drawImage(name,x,y,w,h,alpha=1,angle=0,sx=1){
    const img=this.images.get(name);if(!img||w<=0||h<=0||alpha<=0)return;const ctx=this.ctx;ctx.save();ctx.globalAlpha=clamp(alpha,0,1);ctx.translate(x+w/2,y+h/2);ctx.rotate(angle);ctx.scale(sx,1);ctx.drawImage(img,-w/2,-h/2,w,h);ctx.restore();
  }
  glint(x,y,s,alpha,name=this.preset.glow){this.drawImage(name,x-s/2,y-s/2,s,s,alpha);}
  // Depth layers are simulated by scale, velocity and radial softness; no full-page filter.
  drawParticle(p,dt,alpha){
    const kind=p.kind||this.preset.particle,ctx=this.ctx,speed=this.settings.animationSpeed;p.age+=dt;p.y+=p.vy*dt*speed;p.x+=(p.vx+Math.sin(p.age*.75+p.phase)*11*p.z)*dt*speed;p.angle+=p.spin*dt*speed;
    if(p.y>this.h+40||p.x<-70||p.x>this.w+70)Object.assign(p,this.makeParticle(false,kind));
    const a=alpha*(.32+.5*p.z)*(.78+.22*Math.sin(p.age*1.2+p.phase));
    if(kind==='snow'){
      this.glint(p.x,p.y,p.size*2.4,a*.65);ctx.globalAlpha=a*.75;ctx.fillStyle='#f5fbff';ctx.beginPath();ctx.arc(p.x,p.y,Math.max(.6,p.size*.16),0,Math.PI*2);ctx.fill();ctx.globalAlpha=1;
      if(p.z>.88&&p.size>7){ctx.save();ctx.translate(p.x,p.y);ctx.rotate(p.angle);ctx.globalAlpha=a*.65;ctx.strokeStyle='#edf7ff';ctx.lineWidth=.7;const r=p.size*.45;ctx.beginPath();for(let i=0;i<6;i++){const t=i*Math.PI/3;ctx.moveTo(0,0);ctx.lineTo(Math.cos(t)*r,Math.sin(t)*r);ctx.moveTo(Math.cos(t)*r*.55,Math.sin(t)*r*.55);ctx.lineTo(Math.cos(t)*r*.55+Math.cos(t+.75)*r*.35,Math.sin(t)*r*.55+Math.sin(t+.75)*r*.35);}ctx.stroke();ctx.restore();}
    }else if(kind==='glow')this.glint(p.x,p.y,p.size*1.6,a*.82);
    else if(kind==='confetti'){
      ctx.save();ctx.translate(p.x,p.y);ctx.rotate(p.angle);ctx.scale(Math.max(.12,Math.abs(Math.cos(p.age*3+p.phase))),1);ctx.globalAlpha=a;const gr=ctx.createLinearGradient(-p.size,0,p.size,0);gr.addColorStop(0,'#9e7634');gr.addColorStop(.38,p.color);gr.addColorStop(.63,'#fff8d5');gr.addColorStop(1,p.color);ctx.fillStyle=gr;ctx.fillRect(-p.size*.25,-p.size*.55,p.size*.5,p.size*1.1);ctx.restore();
    }else if(kind==='heart')this.drawHeart(p,a);else {const img=this.images.get(kind),height=img?p.size*img.naturalHeight/img.naturalWidth:p.size;this.drawImage(kind,p.x-p.size/2,p.y-height/2,p.size,height,a,p.angle,Math.max(.4,Math.abs(Math.cos(p.age*1.25+p.phase))));}
  }
  spawnBurst(x,y,alpha=1,celebration=false){
    const n=Math.max(8,Math.round((celebration?(this.mobile?36:96):(this.mobile?18:62))*this.quality));for(let i=0;i<n;i++){const a=i*Math.PI*2/n+range(-.1,.1);const v=range(30,celebration?(this.mobile?94:168):(this.mobile?78:135));this.sparks.push({x,y,px:x,py:y,vx:Math.cos(a)*v,vy:Math.sin(a)*v,life:range(.9,celebration?2.3:1.8),age:0,alpha,celebration,color:this.preset.colors[i%this.preset.colors.length]});}
  }
  drawCrackerString(x,y,alpha,t){
    const c=this.ctx,n=this.mobile?4:6,scale=this.mobile?.8:1;
    c.save();c.translate(x,y);c.scale(scale,scale);c.globalAlpha=alpha;c.strokeStyle='#bd9760';c.lineWidth=.8;c.beginPath();c.moveTo(0,-8);c.lineTo(0,n*8+6);c.stroke();
    for(let i=0;i<n;i++){c.save();c.translate(0,i*8);c.rotate(i%2?-.56:.56);const g=c.createLinearGradient(-9,0,9,0);g.addColorStop(0,'#9e2331');g.addColorStop(.5,'#e35045');g.addColorStop(1,'#8b1823');c.fillStyle=g;c.fillRect(-9,-2.5,18,5);c.fillStyle='#e6b66d';c.fillRect(-9,-2.5,2,5);c.fillRect(7,-2.5,2,5);c.restore();}c.restore();
    this.glint(x,y+(n*8+3)*scale,12,alpha*(.25+.15*Math.sin(t*3)),this.preset.accent);
  }
  drawSparks(dt){const ctx=this.ctx;for(let i=this.sparks.length-1;i>=0;i--){const p=this.sparks[i];p.age+=dt;if(p.age>=p.life){this.sparks.splice(i,1);continue;}p.px=p.x;p.py=p.y;p.vy+=dt*50;p.vx*=Math.pow(.6,dt);p.vy*=Math.pow(.7,dt);p.x+=p.vx*dt;p.y+=p.vy*dt;const a=(1-p.age/p.life)**1.2*(p.alpha??1);ctx.globalAlpha=a*(p.celebration?.9:.64);ctx.strokeStyle=p.color;ctx.lineWidth=p.celebration?1.35:.8;ctx.beginPath();ctx.moveTo(p.px,p.py);ctx.lineTo(p.x,p.y);ctx.stroke();ctx.globalAlpha=1;if(p.celebration){ctx.globalAlpha=a;ctx.fillStyle=p.color;ctx.beginPath();ctx.arc(p.x,p.y,this.mobile?1.1:1.6,0,Math.PI*2);ctx.fill();ctx.globalAlpha=1;}this.glint(p.x,p.y,p.celebration?12:7,a*.65,this.preset.accent);} }
  drawPattern(x,y,r,alpha){const ctx=this.ctx;ctx.save();ctx.translate(x,y);ctx.globalAlpha=alpha;ctx.lineWidth=.8;ctx.strokeStyle=this.preset.colors[0];for(let ring=1;ring<=3;ring++){ctx.beginPath();ctx.arc(0,0,r*ring/3,0,Math.PI*2);ctx.stroke();}for(let i=0;i<12;i++){ctx.save();ctx.rotate(i*Math.PI/6);ctx.beginPath();ctx.moveTo(0,r*.20);ctx.bezierCurveTo(r*.32,r*.36,r*.21,r*.68,0,r*.95);ctx.bezierCurveTo(-r*.21,r*.68,-r*.32,r*.36,0,r*.20);ctx.stroke();ctx.restore();}ctx.restore();}
  drawMoon(x,y,r,alpha){const c=this.ctx;c.save();c.globalAlpha=alpha;const g=c.createRadialGradient(x-r*.2,y-r*.3,r*.08,x,y,r);g.addColorStop(0,'#fffdf3');g.addColorStop(.75,'#f4f0dd');g.addColorStop(1,'#bfc4c8');c.fillStyle=g;c.beginPath();c.arc(x,y,r,0,Math.PI*2);c.fill();c.restore();}
  drawLights(alpha){const c=this.ctx;const w=this.w,h=this.h;for(const sign of [1,-1]){for(let i=0;i<(this.mobile?5:9);i++){let x=sign===1?12+i*15:w-12-i*15,y=(this.mobile?70:104)+5*Math.sin(i*.8)+i*1.8;if(y>h-8)continue;const a=alpha*(.45+.3*Math.sin(this.elapsed*.8+i*1.25));this.glint(x,y,20,a,this.preset.accent);c.globalAlpha=a*.65;c.fillStyle='#ffe7ad';c.beginPath();c.ellipse(x,y,1.5,2.7,.12,0,Math.PI*2);c.fill();c.globalAlpha=1;}}}
  render(dt,flightDt=dt){
    const c=this.ctx,w=this.w,h=this.h,t=this.elapsed,p=this.preset,setting=this.settings;const entry=smooth((t-1.6)/2.2),ambientAlpha=entry*(setting.ambient===false?(1-smooth((t-10)/2)):1);const activeSignature=this.signature&&setting.signatureFrequency!=='off';
    c.clearRect(0,0,w,h);this.decorCtx.clearRect(0,0,w,h);if(this.mobile&&!setting.mobile||!this.mobile&&!setting.desktop)return;
    // Rendering is constrained to free regions; original content is not modified.
    const kinds=p.particles||[p.particle];const count=setting.particleDensity>0?Math.max(kinds.length*2,Math.round((this.mobile?22:67)*(qualityScale[setting.intensity]||1)*setting.particleDensity*this.quality)):0;
    while(this.particles.length<count)this.particles.push(this.makeParticle(true,kinds[this.particles.length%kinds.length]));if(this.particles.length>count)this.particles.length=count;
    for(const particle of this.particles)this.drawParticle(particle,dt,ambientAlpha);
    if(p.lights)this.drawLights(ambientAlpha*.68);
    // Ambient canvas is masked; fixed decorations and flights use their own canvas.
    const ambientContext=this.ctx;this.ctx=this.decorCtx;this.ctx.clearRect(0,0,w,h);
    for(const b of this.layout.corners){const reveal=smooth((t-3.3)/2.8),a=ambientAlpha*reveal*.9*this.wholeAlpha('corner:'+b.side,{x:b.x-6,y:b.y-12,w:b.w+12,h:b.h+24},dt);
      if(p.optionalFlag){this.waveFlag(b,a,t);continue;}
      if(p.pattern)this.drawPattern(b.x+b.w/2,b.y+b.h+24,Math.min(36,b.w*.5),a*.32);
      this.glint(b.x+b.w/2,b.y+b.h*.42,Math.max(b.w,b.h)*1.3,a*.25,p.accent);
      if(p.lanterns)this.lanternGroup(b,a,t,dt);
      this.drawImage(b.name,b.x,b.y,b.w,b.h,a*(p.hanging?1:.96+.04*Math.sin(t*3)),p.hanging?Math.sin(t*1.25)*.018:0);
      if(p.moon&&!p.lanterns)this.drawMoon(b.x+b.w*.5,b.y-14,Math.min(12,b.w*.15),a*.38);
    }
    const art=this.layout.art;
    if(art){const a=ambientAlpha*smooth((t-2.8)/2.0)*this.wholeAlpha('poson-art',art,dt);this.drawImage(art.name,art.x,art.y,art.w,art.h,a*.98);}
    if(p.firecrackers){for(const side of [-1,1]){const x=side===-1?18:w-18,y=this.layout.band.y+105;this.drawCrackerString(x,y,ambientAlpha*.83*this.wholeAlpha('crackers:'+side,{x:x-12,y:y-8,w:24,h:60},dt),t);}}
    if(p.greeting)this.greeting(ambientAlpha,dt);
    const flight=this.layout.flight;
    const birdCycle=t>=4?(t-4)%53:-1;
    const birdAllowed=p.repeatBird&&setting.signatureFrequency!=='off'&&(setting.ambient!==false||activeSignature);
    const flightProgress=this.santa?this.santa.step(flightDt,!!flight):(birdAllowed?(birdCycle>=0&&birdCycle<=8?birdCycle/8:null):(activeSignature&&t>=4&&t<=10.4?clamp((t-4)/6.4,0,1):null));
    if(flight&&flightProgress!==null){
      const {iw,ih,x0,x1,y}=flight,progress=flightProgress;const x=lerp(x0,x1,progress);const a=smooth(progress*10)*(1-smooth((progress-.9)*10))*this.wholeAlpha('flight',{x,y,w:iw,h:ih},dt);
      this.drawImage(p.fly,x,y,iw,ih,a*.97,p.repeatBird?Math.sin(progress*Math.PI*2)*.035:0,1);
      if(this.santa&&this.quality>.4&&a>.05){this.trail.push({x:x+iw*.1,y:y+ih*.73,age:0,offset:range(-4,4)});if(this.trail.length>55)this.trail.shift();}
      if(a>.4&&!this.didSignature){this.didSignature=true;this.onSignature?.();}
    }
    for(let i=this.trail.length-1;i>=0;i--){const e=this.trail[i];e.age+=dt;if(e.age>1.2){this.trail.splice(i,1);continue;}this.glint(e.x-e.age*19,e.y+e.offset+e.age*7,14*(1-e.age*.4),(1-e.age/1.2)*.48,p.accent);}
    // New Year fireworks repeat on a separate, non-interactive decoration layer.
    // They are not erased by text-mask rectangles; dim whole bursts near protected content.
    if(p.repeatFireworks){
      if(setting.signatureFrequency!=='off'&&(setting.ambient!==false||activeSignature)&&t>=this.nextBurst&&ambientAlpha>.08){
        const side=this.newYearBurstIndex++%2;const x=w*(side?.79:.21),y=this.layout.band.y+(this.mobile?104:125);
        const radius=this.mobile?55:95;const hit=this.rects.some(r=>intersects(r,{x:x-radius,y:y-radius,w:radius*2,h:radius*2}));
        this.spawnBurst(x,y,hit?.64:.95,true);this.nextBurst=t+(this.mobile?6.5:5.5);
        if(!this.didSignature){this.didSignature=true;this.onSignature?.();}
      }
      this.drawSparks(dt);
    }
    this.ctx=ambientContext;
    if(!p.repeatFireworks&&activeSignature&&p.fireworks&&!p.firecrackers&&t>=this.nextBurst&&t<10){const b=this.band;if(b&&b.width>150){const x=b.x+b.width*range(.35,.65),y=b.y+b.height*.5;this.spawnBurst(x,y);if(!this.didSignature){this.didSignature=true;this.onSignature?.();}}this.nextBurst=t+2.5;}
    if(activeSignature&&!p.fly&&!p.fireworks&&this.corner&&t>=4.5&&!this.didSignature){this.didSignature=true;this.onSignature?.();}
    if(p.firecrackers&&t>=this.nextCracker&&ambientAlpha>.08){const side=Math.floor(t/9)%2;this.spawnBurst(side?w-22:22,this.layout.band.y+155);this.nextCracker=t+9;}
    if(!p.repeatFireworks)this.drawSparks(dt);
    // Erase all protected text, interactive controls and navigation rectangles.
    for(const r of this.rects)c.clearRect(r.x,r.y,r.w,r.h);
  }
  tick(now){
    this.raf=0;if(this.dead||document.hidden)return;
    if(!this.root.isConnected){this.destroy();return;}
    if(this.mobile&&this.last&&now-this.last<30){this.raf=requestAnimationFrame(this.tick);return;}
    const raw=this.last?now-this.last:16;this.last=now;const dt=Math.min(raw/1000,.045);
    if(this.dirty||(this.geometryDirty&&now-this.lastGeometry>=100)||now-this.lastGeometry>=450){this.measure();this.lastGeometry=now;this.paused=obstructed(true);}
    if(this.paused||obstructed(true)){this.root.style.visibility='hidden';this.ctx.clearRect(0,0,this.w,this.h);this.decorCtx.clearRect(0,0,this.w,this.h);}else{
      this.root.style.visibility='visible';this.elapsed+=dt*this.settings.animationSpeed;this.render(dt,Math.min(raw/1000,.25));this.frames++;this.frameMs+=Math.min(raw,200);
      if(raw>(this.mobile?52:28))this.slow++;if(this.frames>=90){if(this.slow>28&&this.quality>.38){this.quality=Math.max(.38,this.quality*.72);this.dirty=true;}this.lastFps=Math.round(this.frames*1000/this.frameMs);this.frames=0;this.frameMs=0;this.slow=0;}
      if(now-this.lastStats>1000){this.lastStats=now;this.onStats?.({elapsed:this.elapsed,quality:this.quality,particles:this.particles.length,fps:this.lastFps||null,band:!!this.band,signaturePlayed:this.didSignature,santaFlights:this.santa?.completed??0,santaFlying:this.santa?.active??false});}
    }
    // Ambient disabled: finish once the signature is over; keep visitor preference control separate.
    if(this.elapsed>=12.2&&this.settings.ambient===false&&!this.santa){this.ctx.clearRect(0,0,this.w,this.h);this.decorCtx.clearRect(0,0,this.w,this.h);this.root.style.visibility='hidden';return;}
    this.raf=requestAnimationFrame(this.tick);
  }
  destroy(){if(this.dead)return;this.dead=true;cancelAnimationFrame(this.raf);this.listeners.abort();this.particles.length=this.sparks.length=this.trail.length=0;this.canvas.width=this.canvas.height=this.decor.width=this.decor.height=1;this.root.remove();this.images.clear();}
}
