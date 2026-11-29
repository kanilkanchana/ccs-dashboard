@verbatim
<script>
(() => {
    const modelSelector = 'input[name="model"],input[name="vehicle_model"],input[name="model_number"],input[data-ccs-vehicle-model]';
    const selector = 'input[name="registration_number"],input[name="plate"],input[name="plate_number"],input[data-ccs-plate]';

    function format(value, mode, deleting) {
        const upper = value.toUpperCase();
        if (['old', 'special', 'temporary', 'legacy'].includes(mode)) return upper;
        const plate = upper.replace(/[‐‑‒–—−]/g, '-');
        const province = /^(WP|CP|SP|NP|EP|NW|NC|SG|UP)[ -]+(?=[A-Z])/.exec(plate);
        const prefix = province ? province[1] + ' ' : '';
        const main = province ? plate.slice(province[0].length) : plate;
        const match = /^([A-Z]{2,3})([ -]*)(\d{0,4})$/.exec(main);
        if (!match) {
            // On a modern plate, the separator starts the four-digit portion.
            const numeric = /^([A-Z]{2,3})[ -]+(.*)$/.exec(main);
            if (numeric && (mode === 'modern' || (!province && numeric[1].length === 3))) {
                return prefix + numeric[1] + '-' + numeric[2].replace(/[^0-9]/g, '').slice(0, 4);
            }
            return upper;
        }
        const [, letters, separator, digits] = match;
        if (digits || (!deleting && (separator || letters.length === 3))) {
            return prefix + letters + '-' + digits;
        }
        return prefix + letters;
    }

    function update(event) {
        const field = event.target;
        if (!(field instanceof HTMLInputElement) || !field.matches(selector + ',' + modelSelector) ||
            !['text','search','tel'].includes(field.type) || field.readOnly || field.disabled || event.isComposing) return;
        const type = field.form?.elements.namedItem('plate_kind') || field.form?.elements.namedItem('plate_type');
        const mode = (type?.value || field.dataset.plateMode || 'auto').toLowerCase();
        const raw = field.value;
        const start = field.selectionStart;
        const end = field.selectionEnd;
        const deleting = (event.inputType || '').startsWith('delete');
        const isModel = field.matches(modelSelector);
        const value = isModel ? raw.toUpperCase() : format(raw, mode, deleting);
        if (value === raw) return;
        field.value = value;
        if (start === null || end === null) return;
        if (isModel) {
            field.setSelectionRange(raw.slice(0,start).toUpperCase().length, raw.slice(0,end).toUpperCase().length);
            return;
        }
        const adjust = offset => {
            if (offset === raw.length) return value.length;
            const accepted = raw.slice(0, offset).replace(/[ -]/g, '').length;
            let position = 0;
            let kept = 0;
            while (position < value.length && kept < accepted) {
                if (!/[ -]/.test(value[position++])) kept++;
            }
            return position;
        };
        field.setSelectionRange(adjust(start), adjust(end));
    }

    document.addEventListener('input', update, true);
    document.addEventListener('compositionend', update, true);
})();
</script>
@endverbatim
