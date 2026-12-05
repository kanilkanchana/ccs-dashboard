import {getAssetNames} from './presets.js?v=25';
export async function loadAssets(base,preset,settings,signal){
  const result=new Map();const failed=[];
  await Promise.all(getAssetNames(preset,settings).map(async name=>{
    if(signal?.aborted)return;
    try{
      const img=new Image();img.decoding='async';
      const variant=name==='poson-history'&&innerWidth<=700?'poson-history-mobile':name;
      const url=new URL(`../assets/${variant}.webp?v=25`,base);
      if(url.origin!==location.origin)throw Error('Cross-origin media not allowed');
      const res=await fetch(url,{signal,credentials:'omit',cache:'force-cache'});
      if(!res.ok)throw Error('Missing asset');
      const blob=await res.blob();if(blob.size>2_000_000)throw Error('Asset budget exceeded');
      const objectUrl=URL.createObjectURL(blob);
      try{img.src=objectUrl;await img.decode();if(!signal?.aborted)result.set(name,img);}finally{URL.revokeObjectURL(objectUrl);}
    }catch(e){if(!signal?.aborted)failed.push(name);}
  }));
  return {images:result,failed};
}
