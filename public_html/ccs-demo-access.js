(() => {
    'use strict';
    const root = document.querySelector('[data-demo-mode]');
    if (!root) return;

    const vehicles = [
        {plate: 'DEMO-0001', model: 'Toyota Prius', serial: 'DEMO-BAT-001',
            warranty: 'Hybrid battery, 3 years', expiry: '5 November 2029',
            bill: 'DEMO-I001 · LKR 180,000', repair: 'Hybrid battery inspection complete',
            payments: ['6 November 2026 · LKR 100,000', '9 November 2026 · LKR 80,000']},
        {plate: 'DEMO-0002', model: 'Toyota Aqua', serial: 'DEMO-BAT-002',
            warranty: 'Hybrid battery, 2 years', expiry: '8 November 2028',
            bill: 'DEMO-I002 · LKR 90,000', repair: 'Battery health check complete',
            payments: ['9 November 2026 · LKR 90,000']},
    ];
    const portal = root.dataset.demoMode === 'portal';
    const request = root.querySelector('[data-reference-form]');
    const verify = root.querySelector('[data-code-form]');
    const status = root.querySelector('[data-status]');
    const results = root.querySelector('[data-results]');
    let challenge = null;
    const normalize = value => value.trim().toUpperCase().replace(/[\s-]+/g, '');

    request.addEventListener('submit', event => {
        event.preventDefault();
        results.hidden = true;
        results.replaceChildren();
        verify.reset();
        verify.hidden = true;
        challenge = null;
        const reference = normalize(request.elements.reference.value);
        const vehicle = vehicles.find(item => normalize(item.plate) === reference
            || (!portal && normalize(item.serial) === reference));
        if (!vehicle) {
            status.textContent = portal ? 'Use one of the demo vehicle plates above.'
                : 'Use a demo plate or demo serial shown above.';
            return;
        }
        const random = new Uint32Array(1);
        crypto.getRandomValues(random);
        challenge = {vehicle, code: String(100000 + random[0] % 900000), expires: Date.now() + 300000, attempts: 0};
        status.textContent = 'Demo WhatsApp destination: +94 •• ••• 0000 (sample). No message sent. DEV OTP: ' + challenge.code;
        verify.hidden = false;
        verify.elements.code.focus();
    });

    function add(parent, tag, value) {
        const element = document.createElement(tag);
        element.textContent = value;
        parent.append(element);
        return element;
    }

    verify.addEventListener('submit', event => {
        event.preventDefault();
        if (!challenge || Date.now() >= challenge.expires) {
            challenge = null;
            verify.hidden = true;
            status.textContent = 'Demo code expired. Request a new code.';
            return;
        }
        if (verify.elements.code.value !== challenge.code) {
            challenge.attempts++;
            if (challenge.attempts >= 5) {
                challenge = null;
                verify.hidden = true;
                status.textContent = 'Too many attempts. Request a new demo code.';
            } else {
                status.textContent = 'Incorrect code. DEV OTP: ' + challenge.code;
            }
            return;
        }
        const selected = challenge.vehicle;
        challenge = null;
        verify.reset();
        verify.hidden = true;
        status.textContent = 'Demo code verified.';
        if (portal) add(results, 'h2', 'Demo Customer • All vehicles');
        for (const vehicle of portal ? vehicles : [selected]) {
            const card = add(results, 'article', '');
            add(card, 'h3', vehicle.model + ' · ' + vehicle.plate);
            add(card, 'p', 'Warranty: ' + vehicle.warranty);
            add(card, 'p', 'Serial: ' + vehicle.serial + ' · Expires: ' + vehicle.expiry);
            if (portal) {
                add(card, 'p', 'Bill: ' + vehicle.bill);
                add(card, 'p', 'Repair: ' + vehicle.repair);
                add(card, 'h4', 'Payment history');
                const payments = add(card, 'ul', '');
                for (const payment of vehicle.payments) add(payments, 'li', payment);
            }
        }
        results.hidden = false;
    });
})();