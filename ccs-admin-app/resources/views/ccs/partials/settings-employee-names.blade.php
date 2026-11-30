<section class="card" id="settings-employee-names" data-settings-pane>
    <h2>{{ __('Employee Names') }}</h2>
    <p>{{ __('Add a name to the Job Card dropdown.') }}</p>
    <form id="ccsEmployeeNameAdd" method="POST" action="{{ route('ccs.settings.employee-names') }}"
          style="display:flex;align-items:end;gap:8px;flex-wrap:wrap">
        @csrf
        <div style="flex:1 1 180px;min-width:0">
            <label for="ccsEmployeeName">{{ __('Employee name') }}</label>
            <input id="ccsEmployeeName" name="employee_names" type="text" maxlength="150"
                   value="{{ old('employee_names') }}" autocomplete="off" required>
        </div>
        <button type="submit">{{ __('+ Add') }}</button>
    </form>
    @error('employee_names')
        <p class="notice danger" role="alert">{{ $message }}</p>
    @enderror
    @if(session('employee_name_added'))
        <p class="notice" role="status">{{ __(session('employee_name_added')) }}</p>
    @endif
    <ul>
        @forelse(app(\App\Services\CcsEmployeeNames::class)->all() as $employee)
            <li>{{ $employee }}</li>
        @empty
            <li>{{ __('No employee names yet.') }}</li>
        @endforelse
    </ul>
</section>
<script>
(() => {
    const form = document.getElementById('ccsEmployeeNameAdd');
    const input = form.querySelector('input[name="employee_names"]');
    const button = form.querySelector('button');

    function submit(event) {
        event.preventDefault();
        event.stopImmediatePropagation();
        if (button.disabled) return;

        input.value = input.value.trim();
        if (!form.reportValidity()) return;

        button.disabled = true;
        HTMLFormElement.prototype.submit.call(form);
    }

    window.addEventListener('click', event => {
        if (button.contains(event.target)) submit(event);
    }, true);
    window.addEventListener('submit', event => {
        if (event.target === form) submit(event);
    }, true);
    window.addEventListener('pageshow', () => { button.disabled = false; });
})();
</script>
