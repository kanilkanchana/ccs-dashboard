<style>
html:not([data-ccs-theme="light"],[data-ccs-theme="skyline"],[data-ccs-theme="desert"],[data-ccs-theme="aqua"]):not(.light) {
    --ccs-feedback-red: #ffb4ab;
    --ccs-feedback-bg: #331d22;
}
[data-ccs-feedback="error"], [data-ccs-required-message],
#ccsValidationErrors, .notice.danger, .ccs-dialog-errors, .invalid-feedback, .customer-edit-errors, .battery-error, .zip-download-error,
[aria-invalid="true"] + .field-error {
    color: var(--ccs-feedback-red, #b42318) !important;
}
#ccsValidationErrors, .notice.danger, .ccs-dialog-errors {
    background: var(--ccs-feedback-bg, #fff1f0) !important;
    border: 1px solid #d64b46 !important;
}
[data-ccs-feedback="error"] {font-weight:700}
#ccsPageContent [data-ccs-invalid]:not([type="checkbox"],[type="radio"]) {
    border-color:#e45c58 !important;
    outline:2px solid #e45c58 !important;
    outline-offset:-1px;
    background-color:var(--ccs-feedback-bg,#fff1f0) !important;
}
#ccsPageContent [data-ccs-invalid][type="checkbox"] {
    width:14px !important;height:14px !important;min-height:0 !important;
    padding:0 !important;outline:none !important;
    box-shadow:0 0 0 1px #e45c58;
}
[data-ccs-required-message] {display:block;margin:5px 0 8px;font-size:.86rem}
[data-ccs-required-tag] {display:inline;font-size:.75em;font-weight:750;margin-inline-end:.45em}
.web-review-title > form.actions:has(input[name="find"]) {
    display:grid;grid-template-columns:minmax(0,1fr) auto auto;
    width:min(100%,540px);gap:8px;align-items:center;
}
.web-review-title > form.actions input[name="find"] {min-width:0;width:100%}
@media(max-width:550px) {
    .web-review-title > form.actions:has(input[name="find"]) {grid-template-columns:auto 1fr}
    .web-review-title > form.actions input[name="find"] {grid-column:1/-1}
}
.web-whatsapp-fields {grid-column:1/-1;min-width:0}
.web-whatsapp-same {display:flex;align-items:center;gap:8px;margin-block:9px 0}
.web-whatsapp-same input {width:auto!important;flex:none}
body:has(.web-intake-head, .web-review-title) .v70-toolbar {
    min-height:0!important;padding-block:6px!important;margin-bottom:8px!important;gap:8px;
}
body:has(.web-intake-head, .web-review-title) .v70-toolbar-title strong {font-size:clamp(16px,1.3vw,22px)!important}
body:has(.web-intake-head, .web-review-title) .v70-toolbar :is(.pm-toggle-form,.ccs-input-switch,#ccsSystemLanguage) {
    padding-block:4px!important;min-height:0!important;
}
.web-intake-head {gap:8px!important}
.web-intake-head p {margin:4px 0 7px}
.web-intake-stats {margin:8px 0!important;gap:7px!important}
.web-intake-stats a {padding:6px 10px!important}
.web-intake-stats strong {font-size:18px!important;line-height:1.2}
.card:has(>.web-intake-filters), .card.web-intake-table {padding:9px 12px!important;margin-bottom:8px}
.web-intake-filters {gap:8px!important}
.web-intake-filters label {margin:0}
.web-intake-table td,.web-intake-table th {padding:7px 9px}
.web-status-actions {display:flex;gap:7px;align-items:center;flex-wrap:wrap;justify-content:space-between}
.web-status-actions .btn {padding:5px 9px;min-height:0;white-space:nowrap}
.web-request-actions {margin-top:8px;gap:8px}
.web-request-actions [hidden] {display:none!important}
.website-request-pending:not(:empty) {margin-inline-start:auto;padding:2px 7px;border-radius:10px;background:#991b1b;color:#fff;font-weight:700}
.web-intake-table .web-status-actions {justify-content:flex-start}
.web-intake-table .web-status-actions td,.web-intake-table .web-status-actions {white-space:normal}
.web-row-details summary {cursor:pointer;font-size:.85rem}
.web-row-details[open] {flex-basis:100%}
.web-row-details p {margin:4px 0;white-space:normal;overflow-wrap:anywhere}
.web-row-review {margin-top:5px}
.web-row-review .btn {padding:4px 9px;min-height:0;white-space:nowrap}
.web-request-split {display:grid;grid-template-columns:minmax(0,1fr) minmax(245px,21%);gap:10px;align-items:start}
.web-request-split .web-request-panel {position:static;width:auto;height:auto;padding:12px}
.web-request-panel h2 {margin:0 0 8px}
.web-request-panel dl {margin:0}
.web-request-panel dt {font-size:.75rem;opacity:.78;margin:8px 0 2px}
.web-request-panel dd {margin:0 0 7px;padding-bottom:7px;border-bottom:1px solid var(--line,#38515b);overflow-wrap:anywhere}
.web-intake-table [aria-current="true"] {outline:1px solid currentColor}
@media(max-width:960px){.web-request-split{grid-template-columns:minmax(0,1fr)}}
</style>
<script>
(() => {
    const boot = () => {
        const page = document.getElementById('ccsPageContent') || document.querySelector('.wrap > main');
        if (!page) return;
        const si = /^si(?:[-_]|$)/i.test(document.documentElement.lang);
        const t = (en, sin) => si ? sin : (window.ccsText?.(en) || en);
        const messages = new WeakMap();
        let sequence = 0;

        function clear(field) {
            const existing = messages.get(field);
            if (!existing) return;
            existing.message.remove();
            existing.tag?.remove();
            field.removeAttribute('data-ccs-invalid');
            if (existing.ariaInvalid === null) field.removeAttribute('aria-invalid');
            else field.setAttribute('aria-invalid', existing.ariaInvalid);
            if (existing.description === null) field.removeAttribute('aria-describedby');
            else field.setAttribute('aria-describedby', existing.description);
            messages.delete(field);
        }

        function show(field, text) {
            clear(field);
            const message = document.createElement('small');
            message.id = 'ccs-field-feedback-' + ++sequence;
            message.setAttribute('data-ccs-required-message', '');
            message.textContent = text;
            const label = field.labels?.[0];
            let tag;
            if (label && field.type !== 'checkbox' && field.type !== 'radio' && field.required && missing(field)) {
                tag = document.createElement('strong');
                tag.setAttribute('data-ccs-required-tag', '');
                tag.setAttribute('data-ccs-feedback', 'error');
                tag.textContent = t('Required', 'අනිවාර්යයි');
                label.insertBefore(tag, label.firstChild);
            }
            if (label?.contains(field)) label.append(message);
            else (field.closest('.ccs-phone-wrap') || field).after(message);
            const description = field.getAttribute('aria-describedby');
            messages.set(field, {message, tag, description, ariaInvalid:field.getAttribute('aria-invalid')});
            field.setAttribute('data-ccs-invalid', '');
            field.setAttribute('aria-invalid', 'true');
            field.setAttribute('aria-describedby', [description, message.id].filter(Boolean).join(' '));
        }

        function missing(field) {
            return field.validity.valueMissing ||
                (field.required && /^(text|search|tel|email)$/.test(field.type) && !field.value.trim());
        }
        const required = t('Required. Fill in this field.', 'අනිවාර්යයි. මෙම කොටුව පුරවන්න.');
        const requiredMessage = field => field.type === 'checkbox'
            ? t('Confirm this before continuing.', 'ඉදිරියට යාමට මෙය තහවුරු කරන්න.')
            : required;
        page.addEventListener('invalid', event => {
            const field = event.target;
            show(field, missing(field) ? requiredMessage(field) : field.validationMessage);
            field.closest('details')?.setAttribute('open', '');
        }, true);
        for (const name of ['input', 'change']) {
            page.addEventListener(name, ({target}) => {
                if (messages.has(target) && (!target.willValidate || (target.validity.valid && !missing(target)))) clear(target);
            });
        }

        const owner = page.querySelector('#web-owner');
        const fresh = page.querySelector('#web-new-owner');
        if (!owner || !fresh) return;
        const form = owner.form;
        const whatsapp = form.elements.namedItem('whatsapp');
        const samePhone = form.elements.namedItem('phone_is_whatsapp');
        const phone = form.elements.namedItem('phone');
        if (whatsapp && samePhone && phone) {
            let separateNumber = samePhone.checked ? '' : whatsapp.value;
            function copyPhone() {
                if (!samePhone.checked) return;
                whatsapp.value = phone.value;
                whatsapp.dispatchEvent(new Event('input', {bubbles:true}));
            }
            samePhone.addEventListener('change', () => {
                if (samePhone.checked) {
                    separateNumber = whatsapp.value;
                    copyPhone();
                } else {
                    whatsapp.value = separateNumber;
                    whatsapp.dispatchEvent(new Event('input', {bubbles:true}));
                }
            });
            phone.addEventListener('input', copyPhone);
            phone.addEventListener('change', copyPhone);
            whatsapp.addEventListener('input', event => {
                if (event.isTrusted && samePhone.checked && whatsapp.value !== phone.value) samePhone.checked = false;
            });
            copyPhone();
        }
        const state = document.createElement('p');
        state.setAttribute('data-ccs-feedback', 'error');
        state.setAttribute('role', 'status');
        owner.after(state);
        const saveCustomer = form.querySelector('[data-web-save-customer]');
        const workflowAction = form.querySelector('[data-ccs-request-action]');
        function updateOwner() {
            const isNew = !owner.value;
            state.hidden = !isNew;
            if (saveCustomer) saveCustomer.hidden = !isNew;
            state.textContent = t('New customer', 'නව පාරිභෝගිකයෙකි');
            for (const field of fresh.querySelectorAll('[name="customer_name"], [name="phone"]')) {
                field.required = isNew;
                field.disabled = !isNew;
                if (!isNew) clear(field);
            }
        }
        owner.addEventListener('change', updateOwner);
        updateOwner();

        page.querySelectorAll('.web-review-grid p').forEach(message => {
            const text = message.textContent.trim();
            if (/^(No matching customer|This customer has no matching vehicle|ගැළපෙන පාරිභෝගිකයෙක් හමු නොවීය)/i.test(text)) {
                message.setAttribute('data-ccs-feedback', 'error');
                message.setAttribute('role', 'status');
            }
        });

        const jobAction = form.action;
        let submitting = false;

        function submitWebsiteRequest(event, button) {
            if (button.form !== form || button.disabled || button.hidden || !workflowAction) return;
            event.preventDefault();
            event.stopImmediatePropagation();
            if (submitting) return;

            const action = button.value;
            const customerOnly = action === 'customer';
            updateOwner();
            if (customerOnly && owner.value) return;
            const fields = customerOnly
                ? [form.elements.namedItem('customer_name'), phone, whatsapp].filter(Boolean)
                : [...form.elements];
            const invalid = fields.filter(field =>
                field.willValidate && (missing(field) || !field.validity.valid));
            if (invalid.length) {
                invalid.forEach(field => {
                    show(field, missing(field) ? requiredMessage(field) : field.validationMessage);
                    field.closest('details')?.setAttribute('open', '');
                });
                invalid[0].focus();
                return;
            }

            workflowAction.value = action;
            form.action = button.hasAttribute('formaction') ? button.formAction : jobAction;
            submitting = true;
            const status = document.createElement('p');
            status.setAttribute('role', 'status');
            status.textContent = t('Saving…', 'සුරකිමින්…');
            button.closest('.web-request-actions').after(status);
            HTMLFormElement.prototype.submit.call(form);
        }

        window.addEventListener('click', event => {
            const button = event.target.closest?.('.web-request-actions button[name="website_action"]');
            if (button) submitWebsiteRequest(event, button);
        }, true);
        form.addEventListener('submit', event => {
            const button = event.submitter || form.querySelector('.web-request-actions button[value="vehicle"]');
            if (!button) {
                event.preventDefault();
                return;
            }
            if (button?.matches('.web-request-actions button[name="website_action"]')) {
                submitWebsiteRequest(event, button);
            }
        }, true);
        window.addEventListener('pageshow', event => {
            if (event.persisted) submitting = false;
        });

        const server = {{ \Illuminate\Support\Js::from($errors->getMessages()) }};
        const previous = {{ \Illuminate\Support\Js::from(old('create_customer') || old('registration_number') !== null ? 'new' : (old('vehicle_id') !== null ? 'existing' : '')) }};
        const previousForm = previous === 'new' ? form : previous === 'existing' ? page.querySelector('select[name="vehicle_id"]')?.form : null;
        if (previousForm) {
            for (const [name, errors] of Object.entries(server)) {
                const field = previousForm.elements.namedItem(name);
                if (field instanceof HTMLElement && field.willValidate) show(field, errors[0]);
            }
        }
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot, {once:true});
    else boot();
})();
</script>
