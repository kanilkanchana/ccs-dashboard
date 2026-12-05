// Only these local asset names are accepted. No remotely hosted animation media.
export const PRESETS = Object.freeze({
  christmas:{name:'Christmas',glow:'snow-glow',accent:'gold-glow',particle:'snow',colors:['#cce5ff','#ffe5ae','#ffffff'],fly:'sleigh',corner:null,fireworks:false,lights:true},
  avurudu:{name:'Sinhala and Tamil New Year',glow:'gold-glow',accent:'gold-glow',particle:'erabadu-petal',particles:['erabadu-petal','kokis','kevum'],firecrackers:true,colors:['#ffbb63','#fa683d','#ffe5b0'],fly:'koha',repeatBird:true,corner:'brass-lamp',fireworks:true},
  vesak:{name:'Vesak',glow:'white-glow',accent:'gold-glow',particle:'lotus-petal',particles:['lotus-petal','lotus-white','lotus-pink'],colors:['#fff8dc','#ffdeec','#ffffff'],corner:'vesak-lantern',hanging:true,moon:true,lanterns:true},
  deepavali:{name:'Deepavali',glow:'gold-glow',accent:'gold-glow',particle:'marigold-petal',colors:['#ffdc8e','#ffb945','#fff1c5'],corner:'diya',fireworks:true,pattern:true},
  'new-year':{name:'International New Year',glow:'gold-glow',accent:'white-glow',particle:'confetti',colors:['#ffdb83','#fff4de','#e8be68','#ff6b82','#86c9ff','#b5a5ff'],fireworks:true,greeting:true,repeatFireworks:true},
  independence:{name:'Sri Lankan Independence Day',glow:'gold-glow',accent:'green-glow',particle:'confetti',colors:['#e4b04f','#ad5366','#d98a44','#479963'],optionalFlag:true},
  ramadan:{name:'Ramadan',glow:'gold-glow',accent:'white-glow',particle:'glow',colors:['#f8d790','#fff4cd'],corner:'fanous',hanging:true,moon:true,pattern:true},
  eid:{name:'Eid al-Fitr',glow:'gold-glow',accent:'white-glow',particle:'glow',colors:['#ffe9ae','#f0d6a3','#fff'],corner:'fanous',hanging:true,moon:true,pattern:true},
  poson:{name:'Poson Poya',glow:'white-glow',accent:'white-glow',particle:'lotus-petal',particles:['lotus-petal','lotus-white','lotus-pink'],art:'poson-history',colors:['#fff','#f4f5ef'],corner:'vesak-lantern',hanging:true,moon:true,lanterns:true},
  valentines:{name:"Valentine's Day",glow:'rose-glow',accent:'white-glow',particle:'heart',colors:['#ff9bbb','#db5269','#ffd8e2']},
  halloween:{name:'Halloween',glow:'purple-glow',accent:'gold-glow',particle:'glow',colors:['#f0a654','#a28bdb'],corner:'pumpkin'},
  thaipongal:{name:'Thai Pongal',glow:'gold-glow',accent:'gold-glow',particle:'marigold-petal',colors:['#f5c75b','#ffeed0','#88ba77'],corner:'pongal',pattern:true},
  'custom-event':{name:'Custom celebration',glow:'gold-glow',accent:'white-glow',particle:'confetti',colors:['#f9d782','#fff4d5','#d7e2e7'],fireworks:true}
});
export const PRESET_IDS=new Set(Object.keys(PRESETS));
export function getAssetNames(p,settings){
  const names=new Set([p.glow,p.accent]);
  for(const kind of (p.particles||[p.particle]))if(!['snow','confetti','glow','heart'].includes(kind))names.add(kind);
  if(p.art)names.add(p.art);
  if(p.lanterns)names.add('gold-glow');
  if(p.fly&&(p.fly==='sleigh'||settings.signatureFrequency!=='off'))names.add(p.fly);
  if(p.corner)names.add(p.corner);
  if(p.optionalFlag&&settings.approvedFlagAsset===true)names.add('sri-lanka-flag');
  return [...names];
}
