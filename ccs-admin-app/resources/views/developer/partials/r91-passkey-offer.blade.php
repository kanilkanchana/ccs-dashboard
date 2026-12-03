{{-- R91: one optional post-password-login offer; no credential request until the user chooses Save. --}}
@if(session('ccs_r91_passkey_offer')===true)
<style>
#ccs-r91-passkey-offer{box-sizing:border-box;width:min(460px,calc(100vw - 28px));max-height:calc(100dvh - 32px);overflow:auto;border:1px solid var(--r90-line,#48494c);border-radius:18px;background:var(--r90-panel,#18181b);color:var(--r90-ink,#f5f5f6);padding:clamp(18px,4vw,28px);box-shadow:0 24px 80px #0009;font-family:inherit;text-align:center}
#ccs-r91-passkey-offer::backdrop{background:#0009;backdrop-filter:blur(3px)}
#ccs-r91-passkey-offer h2{font-size:24px;margin:12px 0 8px;line-height:1.2}
#ccs-r91-passkey-offer p{font-size:14px;line-height:1.55;margin:8px 0;color:var(--r90-muted,#b9bcc5)}
#ccs-r91-passkey-offer .r91-symbol{display:grid;place-items:center;width:62px;height:62px;margin:0 auto 8px;border-radius:50%;background:var(--r90-active,#33271a);color:var(--r90-accent,#fb852b)}
#ccs-r91-passkey-offer .r91-actions{display:grid;gap:9px;margin:18px 0 10px}
#ccs-r91-passkey-offer .r91-actions button{width:100%;min-height:44px;font-weight:700;font-size:14px;cursor:pointer}
#ccs-r91-passkey-offer .r91-actions button:disabled{opacity:.52;cursor:not-allowed}
#ccs-r91-passkey-offer .r91-status{min-height:20px;overflow-wrap:anywhere;font-size:13px}
#ccs-r91-passkey-offer a{color:var(--r90-accent,#fb852b);text-decoration:underline;font-size:13px}
#ccs-r91-passkey-offer [hidden]{display:none!important}
</style>
<dialog id="ccs-r91-passkey-offer" aria-labelledby="ccs-r91-title" aria-describedby="ccs-r91-description" data-ready="{{ \App\Services\CcsDeveloperPasskeyR89::available()?'1':'0' }}" data-options="{{ route('developer.r89-passkeys.enroll-options') }}" data-finish="{{ route('developer.r89-passkeys.enroll-finish') }}">
 <div class="r91-symbol"><svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12a10 10 0 0 1 20 0M5 12a7 7 0 0 1 14 0c0 4-.5 6-2 9M8 12a4 4 0 0 1 8 0c0 4-1 8-3 10M12 12c0 4-1 7-3 9M5 15c0 2-.5 3-1.5 4M22 15v3"/></svg></div>
 <h2 id="ccs-r91-title">Save a passkey?</h2>
 <p id="ccs-r91-description">Sign in faster next time with Windows Hello, fingerprint, face recognition or your device PIN. Your normal developer password will still work.</p>
 <p>Use only a device you trust. The website never receives your PIN or biometric data.</p>
 <div class="r91-actions">
  <button type="button" id="ccs-r91-save">Create &amp; Save Passkey</button>
  <button type="button" class="dev-secondary" id="ccs-r91-skip">Not now</button>
 </div>
 <p id="ccs-r91-status" class="r91-status" role="status" aria-live="polite">Choose Save to open your device security prompt.</p>
 <a href="{{ route('developer.r89-passkeys.index') }}" id="ccs-r91-manage">Manage devices / use password verification</a>
</dialog>
<script>
(()=>{'use strict';
 const dialog=document.getElementById('ccs-r91-passkey-offer');if(!dialog)return;
 const save=document.getElementById('ccs-r91-save'),skip=document.getElementById('ccs-r91-skip'),status=document.getElementById('ccs-r91-status'),title=document.getElementById('ccs-r91-title'),desc=document.getElementById('ccs-r91-description');
 const csrf={{ \Illuminate\Support\Js::from(csrf_token()) }};
 let busy=false,issued=false,done=false;
 const say=s=>{status.textContent=s;};
 const supported=()=>window.isSecureContext&&!!window.PublicKeyCredential&&!!navigator.credentials&&typeof navigator.credentials.create==='function';
 const enc=b=>{const a=new Uint8Array(b);let out='';for(let i=0;i<a.length;i+=8192)out+=String.fromCharCode(...a.subarray(i,i+8192));return btoa(out).replace(/\+/g,'-').replace(/\//g,'_').replace(/=+$/,'');};
 const dec=s=>{if(typeof s!=='string'||!/^[A-Za-z0-9_-]+$/.test(s))throw Error('Invalid security options. Use Device Sign-in.');const v=s.replace(/-/g,'+').replace(/_/g,'/');return Uint8Array.from(atob(v+'='.repeat((4-v.length%4)%4)),c=>c.charCodeAt(0));};
 function update(){save.disabled=busy||issued||done||dialog.dataset.ready!=='1'||!supported()||navigator.onLine===false;skip.disabled=busy;}
 async function post(url,body){const r=await fetch(url,{method:'POST',credentials:'same-origin',cache:'no-store',redirect:'manual',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify(body)});if(r.status===429){const h=r.headers.get('Retry-After'),n=h&&/^\d+$/.test(h)?Number(h):60;throw Error('Too many attempts. Wait '+Math.max(1,n)+' seconds, then use Device Sign-in.');}if(r.type==='opaqueredirect'||[401,403,419].includes(r.status)||(r.status>=300&&r.status<400))throw Error('Your secure session expired. Sign in again with your developer password.');let j;try{j=await r.json();}catch(_){throw Error('The server did not return a valid response. Use Device Sign-in.');}if(!r.ok)throw Error(Object.values(j.errors||{}).flat()[0]||j.message||'Passkey registration failed.');return j;}
 function prepare(o){const p=o&&o.publicKey;if(!p||!p.user||!p.authenticatorSelection||p.authenticatorSelection.userVerification!=='required')throw Error('Invalid passkey security options.');p.challenge=dec(p.challenge);p.user.id=dec(p.user.id);for(const c of p.excludeCredentials||[])c.id=dec(c.id);return o;}
 function open(){if(typeof dialog.showModal==='function'){try{dialog.showModal();}catch(_){dialog.setAttribute('open','');}}else dialog.setAttribute('open','');update();if(dialog.dataset.ready!=='1')say('Server passkey library is unavailable. Use Device Sign-in to check readiness.');else if(!supported())say('This browser does not support secure passkeys. Continue with your password.');else if(navigator.onLine===false)say('No internet connection. Reconnect before saving a passkey.');}
 skip.addEventListener('click',()=>{if(busy)return;if(typeof dialog.close==='function')dialog.close();else dialog.removeAttribute('open');});
 dialog.addEventListener('cancel',e=>{if(busy)e.preventDefault();});
 window.addEventListener('offline',()=>{if(!busy&&!done)say('No internet connection. Reconnect before saving a passkey.');update();});
 window.addEventListener('online',()=>{if(!busy&&!issued&&!done)say('Choose Save to open your device security prompt.');update();});
 save.addEventListener('click',async()=>{if(save.disabled||busy||issued||done)return;busy=true;update();try{say('Checking your recent password sign-in…');issued=true;const opts=prepare(await post(dialog.dataset.options,{recent_login:true}));say('Confirm Windows Hello or your device security prompt…');const c=await navigator.credentials.create(opts);if(!c)throw Error('Passkey creation cancelled.');say('Verifying and saving your new passkey…');const result=await post(dialog.dataset.finish,{id:enc(c.rawId),clientDataJSON:enc(c.response.clientDataJSON),attestationObject:enc(c.response.attestationObject)});if(!result.ok)throw Error('Passkey registration not confirmed. Check Device Sign-in before retrying.');done=true;title.textContent='Passkey saved';desc.textContent='You can now use your registered passkey on the Developer Login page.';say('Registration completed successfully.');save.hidden=true;skip.textContent='Continue to Dashboard';}catch(e){const message=e.name==='NotAllowedError'?'Device verification was cancelled or timed out. Use Device Sign-in to try again.':e.name==='InvalidStateError'?'A matching passkey may already be registered. Check Device Sign-in.':e.name==='SecurityError'?'The browser rejected the secure origin. Open the CCS admin website directly.':e.message||'Passkey registration failed.';say(message);skip.textContent='Continue to Dashboard';}finally{busy=false;update();}});
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',open,{once:true});else open();
})();
</script>
@endif
