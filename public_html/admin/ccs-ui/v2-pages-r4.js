/* R4 edit wizard. Data stays in the existing validated Laravel form. */
(()=>{'use strict';
 const root=document.getElementById('r4EditWizard');if(!root)return;
 const form=root.querySelector('form'), panes=[...root.querySelectorAll('[data-r4-edit-panel]')], steps=[...root.querySelectorAll('[data-r4-edit-step]')];
 const back=document.getElementById('r4EditBack'),next=document.getElementById('r4EditNext'),save=document.getElementById('r4EditSave'),summary=document.getElementById('r4EditSummary');let current=0;
 function renderSummary(){summary.replaceChildren();for(const [key,label] of Object.entries({technician_name:'Lead technician',mileage_at_service_km:'Mileage (km)',complaint:'Customer complaint',diagnosis:'Diagnosis',job_category:'Category',service_type:'Service type',fault_codes:'Fault codes',recommended_work:'Recommended work',approved_work:'Approved work',parts_notes:'Parts notes',warranty_notes:'Warranty notes',estimated_minutes:'Estimated minutes',next_service_date:'Next service date',next_service_km:'Next service mileage'})){const field=form.elements.namedItem(key),dt=document.createElement('dt'),dd=document.createElement('dd');dt.textContent=window.ccsText?.(label)||label;dd.textContent=field instanceof HTMLSelectElement?field.selectedOptions[0]?.textContent||'—':field?.value?.trim()||'—';summary.append(dt,dd);}}
 function reveal(index){current=Math.max(0,Math.min(panes.length-1,index));panes.forEach((p,i)=>p.hidden=i!==current);steps.forEach((s,i)=>{s.classList.toggle('active',i===current);s.classList.toggle('done',i<current);if(i===current)s.setAttribute('aria-current','step');else s.removeAttribute('aria-current');});back.disabled=current===0;next.hidden=current===panes.length-1;save.hidden=!next.hidden;root.querySelector('.wizardbody').scrollTop=0;if(next.hidden)renderSummary();}
 steps.forEach((s,i)=>s.addEventListener('click',()=>reveal(i)));panes.forEach((p,i)=>p.addEventListener('r4:reveal',()=>reveal(i)));back.addEventListener('click',()=>reveal(current-1));next.addEventListener('click',()=>reveal(current+1));
 form.addEventListener('keydown',e=>{if(e.key==='Enter'&&e.target instanceof HTMLInputElement&&!e.isComposing)e.preventDefault();});
 form.addEventListener('invalid',e=>{const i=panes.findIndex(p=>p.contains(e.target));if(i>=0)reveal(i);},true);
 reveal(0);
})();
