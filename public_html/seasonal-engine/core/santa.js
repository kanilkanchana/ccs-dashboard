/* R2: Christmas flight scheduler. No global state; time advances only on visible, safe frames. */
const num=(v,min,max,def)=>typeof v==='number'&&Number.isFinite(v)?Math.min(max,Math.max(min,v)):def;
export function normalizeSanta(raw,legacyFrequency='session') {
  const s=raw&&typeof raw==='object'?raw:{};
  const t=s.trigger;
  return {enabled:typeof s.enabled==='boolean'?s.enabled:legacyFrequency!=='off',mode:s.mode==='manual'?'manual':'automatic',
    firstDelay:num(s.firstDelay,0,120,4),interval:num(s.interval,5,900,25),duration:num(s.duration,4,30,8),
    trigger:t&&typeof t.id==='string'&&/^[a-f0-9]{32}$/.test(t.id)&&Number.isInteger(t.expiresAt)&&t.expiresAt>0?{id:t.id,expiresAt:t.expiresAt}:null};
}
export class SantaFlight {
  constructor(config,hasSeen=()=>false,markSeen=()=>{}){this.hasSeen=hasSeen;this.markSeen=markSeen;this.lastToken=null;this.completed=0;this.config=null;this.update(config);}
  update(config){
    const s=normalizeSanta(config);const key=JSON.stringify([s.enabled,s.mode,s.firstDelay,s.interval,s.duration]);
    if(key!==this.key){this.active=false;this.elapsed=0;this.wait=s.firstDelay;this.key=key;}
    this.config=s;
  }
  step(dt,canFly,now=Date.now()/1000){
    const s=this.config;if(!s.enabled)return null;
    dt=Math.max(0,Math.min(Number.isFinite(dt)?dt:0,.25));
    if(this.active){
      if(!canFly)return null;
      this.elapsed+=dt;
      if(this.elapsed>=s.duration){this.active=false;this.elapsed=0;this.wait=s.interval;this.completed++;return null;}
      return this.elapsed/s.duration;
    }
    if(s.mode==='automatic'){this.wait=Math.max(0,this.wait-dt);if(this.wait>0||!canFly)return null;}
    else {
      const t=s.trigger;if(!canFly||!t||t.expiresAt<=now||t.id===this.lastToken||this.hasSeen(t.id))return null;
      this.lastToken=t.id;this.markSeen(t.id);
    }
    this.active=true;this.elapsed=0;return 0;
  }
}
