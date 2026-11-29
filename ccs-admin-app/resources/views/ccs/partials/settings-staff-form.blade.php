<header class="dialog-head"><h2>{{ $staff ? __('Edit User / Reset Password') : __('Add Staff User') }}</h2><button type="button" class="secondary" data-close-staff>{{ __('Close') }}</button></header>
<form method="POST" action="{{ route('ccs.settings.user-save') }}" data-ccs-staff-post="save">@csrf
<input type="hidden" name="settings_staff_dialog" value="{{ $dialogName }}">
@if($staff)
<input type="hidden" name="id" value="{{ $staff->id }}">
@endif
@if($errors->any() && old('settings_staff_dialog')===$dialogName)
<div class="notice danger" role="alert"><strong>{{ __('Please correct:') }}</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<div class="stock-fields"><label>{{ __('Name') }}<input name="name" maxlength="150" required value="{{ old('settings_staff_dialog')===$dialogName ? old('name',$staff->name ?? '') : ($staff->name ?? '') }}"></label><label>Email<input name="email" type="email" required maxlength="255" value="{{ old('settings_staff_dialog')===$dialogName ? old('email',$staff->email ?? '') : ($staff->email ?? '') }}"></label><label>{{ __('Role') }}<select name="role">
@foreach(['cashier','technician','owner'] as $role)
<option value="{{ $role }}" @selected((old('settings_staff_dialog')===$dialogName ? old('role',$staff ? app(\App\Services\CcsAdministration::class)->role($staff) : 'cashier') : ($staff ? app(\App\Services\CcsAdministration::class)->role($staff) : 'cashier'))===$role)>{{ __($role==='cashier'?'Staff / Cashier':ucfirst($role)) }}</option>
@endforeach
</select></label><label><input name="active" value="1" type="checkbox" @checked(old('settings_staff_dialog')===$dialogName ? old('active') : ($staff ? $staff->ccs_active : true))> {{ __('Active') }}</label><label>{{ $staff ? __('New Password (leave blank to keep)') : __('Password') }}<input name="password" type="password" @if(!$staff) required @endif minlength="12" maxlength="128" autocomplete="new-password"></label><label>{{ __('Confirm Password') }}<input name="password_confirmation" type="password" @if(!$staff) required @endif minlength="12" maxlength="128" autocomplete="new-password"></label></div>
<p id="{{ $dialogName }}-password-help" class="muted">{{ __('Use at least 12 characters. Enter the same password in both password fields.') }}</p>
<p class="notice danger" role="alert" data-staff-post-error hidden></p>
<p class="muted">{{ __('Staff / Cashier includes stock management. Technician has a separate jobs and available-parts view.') }}</p>
<div class="editor-footer"><button type="button" class="secondary" data-close-staff>{{ __('Close') }}</button><button type="submit" data-staff-post-button>{{ __('Save User') }}</button></div>
</form>
@if($staff && !app(\App\Services\CcsAdministration::class)->owner($staff) && (int)$staff->id !== (int)auth()->id())
<details class="settings-staff-removal" @if($errors->any() && old('settings_staff_dialog')===$dialogName && old('staff_action')==='remove') open @endif>
    <summary>{{ __('Remove staff account') }}</summary>
    <p>{{ __('Removing this account revokes sign-in access and keeps its job and audit history.') }}</p>
    <form method="POST" action="{{ route('ccs.settings.user-save') }}" data-ccs-staff-post="remove">
        @csrf
        <input type="hidden" name="staff_action" value="remove">
        <input type="hidden" name="id" value="{{ $staff->id }}">
        <input type="hidden" name="settings_staff_dialog" value="{{ $dialogName }}">
        <label><input type="checkbox" name="confirm_remove" value="1" required> {{ __('Confirm removal') }}</label>
        <p class="notice danger" role="alert" data-staff-post-error hidden></p>
        <button type="submit" class="danger" data-staff-post-button>{{ __('Remove account') }}</button>
    </form>
</details>
@endif
@once
<style>[data-staff-post-error][hidden]{display:none!important}</style>
<script>
(() => {
    const formSelector = 'form[data-ccs-staff-post]';
    const matchMessage = {{ Illuminate\Support\Js::from(__('Enter the same password in Confirm Password.')) }};
    const lengthMessage = {{ Illuminate\Support\Js::from(__('Use at least 12 characters for the password.')) }};
    const genericMessage = {{ Illuminate\Support\Js::from(__('Check the highlighted fields before continuing.')) }};

    function validate(form) {
        if (form.dataset.ccsStaffPost === 'save') {
            const password = form.elements.namedItem('password');
            const confirmation = form.elements.namedItem('password_confirmation');
            const length = [...password.value].length;
            password.setCustomValidity(length && length < 12 ? lengthMessage : '');
            confirmation.required = password.required || password.value !== '';
            confirmation.setCustomValidity(password.value !== confirmation.value ? matchMessage : '');
        }
        const error = form.querySelector('[data-staff-post-error]');
        const invalid = form.querySelector('input:invalid, select:invalid');
        error.textContent = invalid ? (invalid.validationMessage || genericMessage) : '';
        error.hidden = !invalid;
        return !invalid;
    }

    function submit(form) {
        const button = form.querySelector('[data-staff-post-button]');
        if (button.disabled) return;
        if (!validate(form) || !form.checkValidity()) {
            form.reportValidity();
            return;
        }
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        // These forms use Laravel's regular POST and redirect, with native validation checked above.
        HTMLFormElement.prototype.submit.call(form);
    }

    function handlePost(event, form) {
        event.preventDefault();
        event.stopImmediatePropagation();
        submit(form);
    }
    window.addEventListener('click', event => {
        const button = event.target instanceof Element ? event.target.closest('[data-staff-post-button]') : null;
        if (button?.form?.matches(formSelector)) handlePost(event, button.form);
    }, true);
    window.addEventListener('submit', event => {
        if (event.target.matches?.(formSelector)) handlePost(event, event.target);
    }, true);
    window.addEventListener('input', event => {
        if (event.target.form?.matches(formSelector)) validate(event.target.form);
    });
    window.addEventListener('pageshow', event => {
        if (!event.persisted) return;
        document.querySelectorAll(formSelector + ' [data-staff-post-button]').forEach(button => {
            button.disabled = false;
            button.removeAttribute('aria-busy');
        });
    });
})();
</script>
@endonce
