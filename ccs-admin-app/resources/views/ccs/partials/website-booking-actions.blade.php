<div class="actions" data-booking-actions style="display:flex;gap:10px;flex-wrap:wrap">
    <button type="button" class="secondary" data-booking-action="review">Save review</button>
    <button type="button" class="danger" data-booking-action="cancel_no_response">Cancel — no customer response</button>
</div>
<p data-booking-action-error role="alert" hidden></p>

@foreach(['booking_action','booking_notify','booking_email','version','status','internal_notes','confirmed_date','confirmed_time'] as $field)
    @error($field)
        <p role="alert">{{ $message }}</p>
    @enderror
@endforeach

<script>
(() => {
    const script = document.currentScript;
    const panel = script.closest('section');
    const actions = panel?.querySelector('[data-booking-actions]');
    const error = panel?.querySelector('[data-booking-action-error]');
    if (!actions || !error) return;

    actions.addEventListener('click', (event) => {
        const button = event.target.closest('[data-booking-action]');
        if (!button) return;

        const form = actions.closest('form')
            || Array.from(panel.querySelectorAll('form')).find((candidate) =>
                candidate.elements.namedItem('version') && candidate.elements.namedItem('status')
            );

        if (!form || !form.elements.namedItem('_token')) {
            error.textContent = 'The review form could not be found. Reload the page and try again.';
            error.hidden = false;
            return;
        }

        error.hidden = true;
        if (!form.reportValidity()) return;

        let action = form.querySelector('input[name="booking_action"]');
        if (!action) {
            action = document.createElement('input');
            action.type = 'hidden';
            action.name = 'booking_action';
            form.appendChild(action);
        }
        action.value = button.dataset.bookingAction;

        HTMLFormElement.prototype.submit.call(form);
        actions.querySelectorAll('button').forEach((control) => {
            control.disabled = true;
        });
    });
})();
</script>