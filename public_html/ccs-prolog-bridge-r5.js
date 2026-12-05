/* One worker per page; only allowlisted features, no raw text, sent to the interpreter. */
(function(root){'use strict';
class CCSPrologBridge {
 constructor(url){this.url=url;this.worker=null;this.seq=0;this.waiters=new Map();}
 stop(error){if(this.worker)this.worker.terminate();this.worker=null;for(const finish of this.waiters.values())finish(error);this.waiters.clear();}
 resolve(evidence,signal){return new Promise((resolve,reject)=>{
  if(signal?.aborted){reject(Error('Cancelled'));return;}
  try{if(!this.worker){const worker=new Worker(this.url);this.worker=worker;worker.onmessage=({data})=>{if(this.worker!==worker)return;const f=this.waiters.get(data.id);if(f)f(data.error?Error(data.error):null,data.result);};worker.onerror=()=>{if(this.worker===worker)this.stop(Error('SWI-Prolog worker unavailable'));};worker.onmessageerror=()=>{if(this.worker===worker)this.stop(Error('Worker response invalid'));};}}
  catch(e){reject(e);return;}
  const id=++this.seq;let done=false;const abort=()=>{if(!done)this.stop(Error('Cancelled'));};
  const finish=(err,value)=>{if(done)return;done=true;clearTimeout(timer);signal?.removeEventListener('abort',abort);this.waiters.delete(id);err?reject(err):resolve(value);};
  const timer=setTimeout(()=>this.stop(Error('SWI-Prolog initialization/query timed out')),42000);
  this.waiters.set(id,finish);signal?.addEventListener('abort',abort,{once:true});try{this.worker.postMessage({id,evidence});}catch(e){finish(e);}
 });}
}
root.CCSPrologBridge=CCSPrologBridge;
})(typeof window!=='undefined'?window:globalThis);
