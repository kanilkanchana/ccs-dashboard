<script>
(() => {
    const form = document.getElementById('ccsIntakeForm');
    const dialog = form.closest('dialog');
    const panels = [...form.querySelectorAll('[data-intake-panel]')];
    const steps = [...form.querySelectorAll('[data-intake-step]')];
    const back = document.getElementById('ccsIntakeBack');
    const next = document.getElementById('ccsIntakeNext');
    const submit = document.getElementById('ccsIntakeSubmit');
    const draftStatus = document.getElementById('ccsDraftStatus');
    const vehicle = form.elements.vehicle_id;
    const vehicleQuery = document.getElementById('rj_vehicle_query');
    const vehicleInfo = document.getElementById('ccsIntakeVehicle');
    const draftKey = {{ Illuminate\Support\Js::from('ccs-job-draft-v1:'.auth()->id().':'.url('/')) }};
    const draftFields = [...form.elements].filter(field => field.name && !['_token','create_job'].includes(field.name));
    let current = 0;

    function updateVehicle() {
        vehicleInfo.textContent = vehicle.selectedOptions[0]?.textContent || 'Select a customer vehicle to begin.';
        document.getElementById('r4IntakeMeta').textContent = vehicle.selectedOptions[0]?.textContent || '—';
    }

    function renderSummary() {
        const summary = document.getElementById('ccsIntakeSummary');
        const lines = [['Customer and vehicle',vehicle.selectedOptions[0]?.textContent]];
        for (const [label,name] of Object.entries({
            Odometer:'mileage_at_service_km', Technician:'technician_name', Complaint:'complaint',
            Category:'job_category', Service:'service_type', 'Fault codes':'fault_codes',
            Diagnosis:'diagnosis', 'Recommended work':'recommended_work', 'Approved work':'approved_work',
            'Parts notes':'parts_notes', 'Estimated minutes':'estimated_minutes',
            'Next service date':'next_service_date', 'Next service mileage':'next_service_km'
        })) {
            const field = form.elements.namedItem(name);
            lines.push([label, field instanceof HTMLSelectElement ? field.selectedOptions[0]?.textContent : field?.value]);
        }
        const batteryStatus=form.querySelector('[data-r32-status]');
        if(batteryStatus)lines.push(['Battery Module & Service Records',batteryStatus.textContent]);
        summary.replaceChildren();
        for (const [label,value] of lines) {
            const term = document.createElement('dt');
            const detail = document.createElement('dd');
            term.textContent = label;
            detail.textContent = value?.trim() || '—';
            summary.append(term,detail);
        }
    }

    function reveal(index) {
        current = index;
        panels.forEach((panel, position) => { panel.hidden = position !== index; });
        steps.forEach((step, position) => {
            step.classList.toggle('active',position===index);step.classList.toggle('done',position<index);
            if (position === index) step.setAttribute('aria-current','step');
            else step.removeAttribute('aria-current');
        });
        back.textContent = index ? '← Back' : 'Cancel';
        next.hidden = index === panels.length - 1;
        submit.hidden = !next.hidden;
        form.querySelector('.ccs-intake-body').scrollTop = 0;
        if (next.hidden) renderSummary();
    }

    function restoreDraft() {
        if (vehicle.value || form.elements.complaint.value) return;
        try {
            const draft = JSON.parse(sessionStorage.getItem(draftKey) || 'null');
            if (!draft) return;
            if (draft.vehicle?.value) {
                vehicle.add(new Option(draft.vehicle.label,draft.vehicle.value));
                vehicleQuery.value = draft.vehicle.query;
                document.getElementById('rj_vehicle_selected').textContent = draft.vehicle.label;
            }
            for (const field of draftFields) {
                if (!(field.name in draft.fields)) continue;
                if (field.type === 'checkbox') field.checked = draft.fields[field.name];
                else field.value = draft.fields[field.name];
            }
            draftStatus.textContent = 'Draft restored';
        } catch { draftStatus.textContent = 'Draft unavailable'; }
    }

    document.getElementById('ccsDraftSave').addEventListener('click', () => {
        const fields = Object.fromEntries(draftFields.map(field => [field.name,field.type === 'checkbox' ? field.checked : field.value]));
        try {
            sessionStorage.setItem(draftKey, JSON.stringify({fields,vehicle:{
                value:vehicle.value,label:vehicle.selectedOptions[0]?.textContent,query:vehicleQuery.value
            }}));
            draftStatus.textContent = 'Draft saved in this tab';
        } catch { draftStatus.textContent = 'Draft could not be saved'; }
    });
    form.addEventListener('ccs:intake-saved', () => {
        try { sessionStorage.removeItem(draftKey); } catch {}
    });
    panels.forEach((panel,index) => panel.addEventListener('ccs:intake-reveal', () => reveal(index)));
    steps.forEach((step,index) => step.addEventListener('click', () => reveal(index)));
    back.addEventListener('click', () => current ? reveal(current - 1) : dialog.close());
    next.addEventListener('click', () => reveal(current + 1));
    form.addEventListener('keydown', event => {
        if (event.key === 'Enter' && event.target instanceof HTMLInputElement && !event.isComposing) event.preventDefault();
    });
    new MutationObserver(updateVehicle).observe(document.getElementById('rj_vehicle_selected'), {childList:true});
    restoreDraft();
    updateVehicle();
    reveal(0);

    const board = document.querySelector('.ccs-pipeline');
    const lanes = [...board.querySelectorAll('[data-lane]')];
    board.addEventListener('click',event=>{const tile=event.target.closest('[data-r4-job-link]');if(tile&&!event.target.closest('a,button'))location.assign(tile.dataset.r4JobLink);});
    board.addEventListener('keydown',event=>{const tile=event.target.closest('[data-r4-job-link]');if(tile===event.target&&['Enter',' '].includes(event.key)){event.preventDefault();location.assign(tile.dataset.r4JobLink);}});
    let dragged = null;
    board.addEventListener('dragstart', event => {
        dragged = event.target.closest('[data-review-url]');
        if (!dragged) return;
        event.dataTransfer.setData('text/plain',dragged.querySelector('a').textContent.trim());
        event.dataTransfer.effectAllowed = 'move';
    });
    board.addEventListener('dragend', () => {
        dragged = null;
        lanes.forEach(lane => lane.classList.remove('drag-over'));
    });
    for (const lane of lanes) {
        lane.addEventListener('dragover', event => {
            if (!dragged || dragged.closest('[data-lane]') === lane) return;
            event.preventDefault();
            lanes.forEach(item => item.classList.toggle('drag-over',item === lane));
        });
        lane.addEventListener('drop', event => {
            if (!dragged || dragged.closest('[data-lane]') === lane) return;
            event.preventDefault();
            const url = new URL(dragged.dataset.reviewUrl,location.href);
            url.searchParams.set('move_to',lane.dataset.lane);
            url.hash = 'jobWorkspaceDetail';
            location.assign(url.href);
        });
    }
    const statusForm = document.querySelector('[data-ccs-repair-save="status"]');
    const target = new URLSearchParams(location.search).get('move_to');
    const status = statusForm?.elements.status;
    if (target && status && [...status.options].some(option => option.value === target)) {
        status.value = target;
        status.dispatchEvent(new Event('change'));
    }
    status?.addEventListener('change', () => {
        if (['ready','completed','delivered','closed'].includes(statusForm.dataset.ccsInitialStatus)) {
            statusForm.querySelector('[data-ccs-completion]').open = true;
        }
    });
})();
</script>
