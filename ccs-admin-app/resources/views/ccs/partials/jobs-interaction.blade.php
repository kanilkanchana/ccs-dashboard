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
    const repeatJobId = {{ Illuminate\Support\Js::from($repeatJob?->id) }};
    const hasOldIntakeInput = {{ Illuminate\Support\Js::from((bool)old('create_job')) }};
    const draftKey = {{ Illuminate\Support\Js::from('ccs-job-draft-v1:'.auth()->id().':'.url('/').($repeatJob ? ':repeat:'.$repeatJob->id : '')) }};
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
            Category:'job_category', Service:'service_type', 'Fault codes / diagnosis / findings':'diagnosis',
            'Recommended work':'recommended_work', 'Customer approved work':'approved_work',
            'Parts notes':'parts_notes', 'Estimated minutes':'estimated_minutes',
            'Next service date':'next_service_date', 'Next service mileage':'next_service_km'
        })) {
            const field = form.elements.namedItem(name);
            lines.push([label, field instanceof HTMLSelectElement ? (field.value ? field.selectedOptions[0]?.textContent : '') : field?.value]);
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
        if (repeatJobId ? hasOldIntakeInput : (vehicle.value || form.elements.complaint.value)) return;
        try {
            const draft = JSON.parse(sessionStorage.getItem(draftKey) || 'null');
            if (!draft) return;
            if (draft.vehicle?.value) {
                if (![...vehicle.options].some(option => option.value === String(draft.vehicle.value))) vehicle.add(new Option(draft.vehicle.label,draft.vehicle.value));
                vehicleQuery.value = draft.vehicle.query;
                document.getElementById('rj_vehicle_selected').textContent = draft.vehicle.label;
            }
            for (const field of draftFields) {
                if (!(field.name in draft.fields)) continue;
                if (field.type === 'checkbox') field.checked = draft.fields[field.name];
                else field.value = draft.fields[field.name];
            }
            // Migrate only old browser-tab drafts. Do not rewrite existing database jobs.
            const diagnosis = form.elements.namedItem('diagnosis');
            const codes = typeof draft.fields?.fault_codes === 'string' ? draft.fields.fault_codes.trim() : '';
            if (codes && diagnosis) {
                const extra = 'Fault / warning codes: ' + codes;
                if (!diagnosis.value.includes(extra)) diagnosis.value = [diagnosis.value.trim(), extra].filter(Boolean).join('\n\n');
            }
            if (diagnosis && diagnosis.value.length > diagnosis.maxLength) diagnosis.setCustomValidity('The restored diagnosis and fault codes exceed 5000 characters. Review and shorten before saving.');
            const approval = form.elements.namedItem('approved_work');
            const approvalText = typeof draft.fields?.approved_work === 'string' ? draft.fields.approved_work.trim() : '';
            if (approval) approval.value = /^yes$/i.test(approvalText) ? 'Yes' : (/^no$/i.test(approvalText) ? 'No' : '');
            const note = typeof draft.legacyApproval === 'string' ? draft.legacyApproval : (approvalText && !/^(yes|no)$/i.test(approvalText) ? approvalText : '');
            const noteField = form.querySelector('[data-ccs-intake-legacy-note]');
            if (noteField && note) {
                noteField.textContent = note;
                noteField.closest('[data-ccs-intake-legacy-approval]').hidden = false;
            }
            draftStatus.textContent = 'Draft restored';
        } catch { draftStatus.textContent = 'Draft unavailable'; }
    }

    const intakeDiagnosis = form.elements.namedItem('diagnosis');
    function checkDiagnosisLength() {
        if (intakeDiagnosis) intakeDiagnosis.setCustomValidity(intakeDiagnosis.value.length > intakeDiagnosis.maxLength ? 'Diagnosis must be 5000 characters or fewer.' : '');
    }
    intakeDiagnosis?.addEventListener('input', checkDiagnosisLength);
    checkDiagnosisLength();
    document.getElementById('ccsDraftSave').addEventListener('click', () => {
        const fields = Object.fromEntries(draftFields.map(field => [field.name,field.type === 'checkbox' ? field.checked : field.value]));
        try {
            const legacyApproval = form.querySelector('[data-ccs-intake-legacy-note]')?.textContent || '';
            sessionStorage.setItem(draftKey, JSON.stringify({fields,legacyApproval,vehicle:{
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
        if (dragged.getAttribute('draggable') !== 'true') {
            dragged = null;
            event.preventDefault();
            return;
        }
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
