(() => {
    'use strict';
    const root = document.querySelector('[data-demo-mode]');
    if (!root) return;

    const vehicles = [
        {account: 'sample-a', whatsapp: '+94 •• ••• 0000', plate: 'DEMO-0001', model: 'Toyota Prius', serial: 'DEMO-BAT-001',
            warranty: 'Hybrid battery, 3 years', expiry: '5 November 2029',
            bill: 'DEMO-I001 · LKR 180,000', repair: 'Hybrid battery inspection complete',
            payments: ['6 November 2026 · LKR 100,000', '9 November 2026 · LKR 80,000']},
        {account: 'sample-a', whatsapp: '+94 •• ••• 0000', plate: 'DEMO-0002', model: 'Toyota Aqua', serial: 'DEMO-BAT-002',
            warranty: 'Hybrid battery, 2 years', expiry: '8 November 2028',
            bill: 'DEMO-I002 · LKR 90,000', repair: 'Battery health check complete',
            payments: ['9 November 2026 · LKR 90,000']},
        {account: 'sample-b', whatsapp: null, plate: 'DEMO-0003', model: 'Honda Fit',
            serial: 'DEMO-BAT-003', warranty: 'Hybrid battery, 1 year', expiry: '12 November 2027',
            bill: 'DEMO-I003 · LKR 75,000', repair: 'Battery inspection complete',
            payments: ['12 November 2026 · LKR 75,000']},
    ];
    const portal = root.dataset.demoMode === 'portal';
    const request = root.querySelector('[data-reference-form]');
    const verify = root.querySelector('[data-code-form]');
    const status = root.querySelector('[data-status]');
    const results = root.querySelector('[data-results]');
    let challenge = null;
    let pendingEmailVehicle = null;
    const emailButton = document.createElement('button');
    emailButton.type = 'button';
    emailButton.textContent = 'Continue with email';
    emailButton.hidden = true;
    status.after(emailButton);

    function showCode(vehicle, destination) {
        const random = new Uint32Array(1);
        crypto.getRandomValues(random);
        challenge = {vehicle, code: String(100000 + random[0] % 900000), expires: Date.now() + 300000, attempts: 0};
        status.textContent = destination + ' · Beta code: ' + challenge.code + '. No message was sent.';
        verify.hidden = false;
        verify.elements.code.focus();
    }

    emailButton.addEventListener('click', () => {
        const vehicle = pendingEmailVehicle;
        pendingEmailVehicle = null;
        emailButton.hidden = true;
        if (vehicle && normalize(request.elements.reference.value) === normalize(vehicle.plate)) {
            showCode(vehicle, 'Demo email: demo@example.com');
        }
    });

    request.elements.reference.addEventListener('input', () => {
        pendingEmailVehicle = null;
        challenge = null;
        emailButton.hidden = true;
        verify.hidden = true;
        results.hidden = true;
        results.replaceChildren();
        status.textContent = '';
    });
    const normalize = value => value.trim().toUpperCase().replace(/[\s-]+/g, '');

    request.addEventListener('submit', event => {
        event.preventDefault();
        pendingEmailVehicle = null;
        emailButton.hidden = true;
        results.hidden = true;
        results.replaceChildren();
        verify.reset();
        verify.hidden = true;
        challenge = null;
        const reference = normalize(request.elements.reference.value);
        const vehicle = vehicles.find(item => normalize(item.plate) === reference
            || (!portal && normalize(item.serial) === reference));
        if (!vehicle) {
            status.textContent = portal ? 'Enter a demo plate listed above.'
                : 'Use a demo plate or demo serial shown above.';
            return;
        }
        if (!vehicle.whatsapp) {
            pendingEmailVehicle = vehicle;
            emailButton.hidden = false;
            status.textContent = 'No WhatsApp number on this demo record. Continue with email.';
            return;
        }
        showCode(vehicle, 'Demo WhatsApp: ' + vehicle.whatsapp);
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
        for (const vehicle of portal ? vehicles.filter(item => item.account === selected.account) : [selected]) {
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