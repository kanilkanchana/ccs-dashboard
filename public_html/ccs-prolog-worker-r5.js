/* Local, official SWI-Prolog WASM worker; no external API or raw query input. */
'use strict';
const allowedFlags=new Set(['empty','hazard','private','unsafe','greeting','thanks','identity','contextual','follow','part_order','slot_only','dtc','vehicle']);
const allowedTopics=new Set('unknown safety order contact location hours human services battery rapid_charge fan economy reconditioning abs sensor brake_noise battery12 electrical diagnostics booking pricing stock parts delivery payment compatibility models duration warranty claim offers login feedback maintenance definition'.split(' '));
const outputTopics=new Set([...allowedTopics,'hv_safety','greeting','thanks','identity','private']);
const ruleIds=new Set('pl_empty pl_emergency pl_private_record pl_high_voltage pl_greeting pl_thanks pl_identity pl_safety_context pl_order_context pl_order_request pl_diagnostic_code pl_vehicle_context pl_commercial_priority pl_service_match pl_vehicle_directory pl_topic_context pl_no_confirmed_match'.split(' '));
let ready=null;let queue=Promise.resolve();
function validEvidence(e){if(!e||!Array.isArray(e.flags)||e.flags.length>allowedFlags.size||!e.flags.every(f=>allowedFlags.has(f))||![e.best,e.commercial,e.old].every(t=>allowedTopics.has(t)))throw Error('Invalid structured reasoning facts');return e;}
async function init(){
 importScripts('ccs-swipl-bundle-r5.js?v=8.0.4');
 if(typeof SWIPL!=='function')throw Error('Official SWI-Prolog loader unavailable');
 const mod=await SWIPL({arguments:['-q']});const p=mod.prolog;
 if(!p||typeof p.query!=='function'||typeof p.load_string!=='function')throw Error('SWI-Prolog API missing');
 const response=await fetch('ccs-rules-r5.pl?v=5',{credentials:'same-origin',cache:'no-cache'});if(!response.ok)throw Error('Rules file unavailable');const source=await response.text();if(source.length>20000||!source.includes('ccs_self_test'))throw Error('Rules file invalid');
 await p.load_string(source,'ccs-rules-r5.pl');
 const v=p.query('current_prolog_flag(version,Version), ccs_self_test.').once();if(!v||!Number.isInteger(v.Version)||v.Version<90000)throw Error('SWI-Prolog self-test failed');
 return {p,version:v.Version};
}
async function resolve(ev){const e=validEvidence(ev);if(!ready)ready=init();const {p,version}=await ready;
 // Every interpolated atom is validated against a fixed allowlist above.
 const q=`ccs_route([${e.flags.join(',')}],${e.best},${e.commercial},${e.old},Topic,Rule,Follow).`;
 const r=p.query(q).once();if(!r||!outputTopics.has(r.Topic)||!ruleIds.has(r.Rule)||![0,1].includes(r.Follow))throw Error('Invalid Prolog route result');return {topic:r.Topic,rule:r.Rule,orderFollow:r.Follow===1,version};}
self.onmessage=({data})=>{if(!data||!Number.isSafeInteger(data.id))return;const id=data.id;queue=queue.then(async()=>{try{self.postMessage({id,result:await resolve(data.evidence)});}catch(error){self.postMessage({id,error:String(error?.message||'SWI-Prolog unavailable').slice(0,200)});}});};
