<dialog class="warranty-dialog editor-window" id="newPackageDialog">
    <div class="dialog-head"><h2>{{ __('+ Add New Package') }}</h2><button type="button" data-close="newPackageDialog">{{ __('Close') }}</button></div>
    <style>
        #newPackageDialog .r94-draft-form label{display:block;margin:12px 0 5px;font-weight:650}
        #newPackageDialog .r94-draft-form .r94-required{color:var(--v2-accent,var(--accent,#f97316))}
        #newPackageDialog .r94-draft-form :is(input,select,textarea){width:100%;min-width:0;box-sizing:border-box}
        #newPackageDialog .r94-draft-form.r94-attempted :is(input,select,textarea):invalid{border:2px solid #ef4444!important;outline-offset:2px}
        #newPackageDialog .r94-draft-feedback{padding:10px 12px;border:1px solid #e05b55;border-radius:8px;color:var(--v2-ink,var(--ink));margin:10px 0}
        #newPackageDialog .r94-draft-feedback[hidden]{display:none!important}
        #newPackageDialog .editor-footer{position:sticky;bottom:0;background:var(--v2-panel,var(--panel));padding:12px 0;z-index:1}
    </style>
    <form method="POST" action="{{ route('ccs.warranties.rules.store') }}" class="r94-draft-form" data-ccs-native-submit>
        @csrf
        <input type="hidden" name="r94_package_draft" value="1">
        <input type="hidden" name="rules_dialog" value="newPackageDialog">
        <input type="hidden" name="rules_dialog_form" value="0">
        <input type="hidden" name="rules_submission" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
        @php($r94DraftOld=(bool)old('r94_package_draft'))
        <p class="muted">{{ __('Save a draft for owner approval. Fields marked * are required.') }}</p>
        <div class="r94-draft-feedback" data-r94-feedback role="alert" hidden></div>
        @if($r94DraftOld && $errors->any())
            <div class="notice danger" role="alert"><strong>{{ __('Package not saved. Please correct the following:') }}</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>
        @endif
        <label for="r94-package-name">{{ __('Package Name') }} <span class="r94-required">*</span></label>
        <input id="r94-package-name" name="name" required maxlength="255" value="{{ $r94DraftOld ? old('name') : '' }}" placeholder="e.g. Hybrid Battery - 12 Months">
        <label for="r94-package-category">{{ __('Category') }}</label>
        <select id="r94-package-category" name="category" required>
            @foreach(['hybrid_battery'=>'Hybrid Battery','abs'=>'ABS','other'=>'Other Service'] as $value=>$label)
                <option value="{{ $value }}" @selected(($r94DraftOld?old('category','hybrid_battery'):'hybrid_battery')===$value)>{{ __($label) }}</option>
            @endforeach
        </select>
        <label for="r94-package-coverage">{{ __('Coverage Type') }}</label>
        <select id="r94-package-coverage" name="coverage_kind">
            @foreach(['standard'=>'Other','reconditioned_battery'=>'Reconditioned battery','new_battery'=>'Brand-new battery','module'=>'Module','abs'=>'ABS','no_warranty'=>'No warranty'] as $value=>$label)
                <option value="{{ $value }}" @selected(($r94DraftOld?old('coverage_kind','standard'):'standard')===$value)>{{ __($label) }}</option>
            @endforeach
        </select>
        <div class="warranty-row">
            <div><label for="r94-package-months">{{ __('Duration (months)') }}</label><input id="r94-package-months" name="duration_months" type="number" min="0" max="120" step="1" value="{{ $r94DraftOld?old('duration_months'):'' }}"></div>
            <div><label for="r94-package-distance">{{ __('Distance (km)') }}</label><input id="r94-package-distance" name="distance_km" type="number" min="0" max="1000000" step="1" value="{{ $r94DraftOld?old('distance_km'):'' }}"></div>
        </div>
        <label for="r94-package-services">{{ __('Included Free Services') }}</label>
        <input id="r94-package-services" name="free_service_count" type="number" min="0" max="20" step="1" value="{{ $r94DraftOld?old('free_service_count',0):0 }}">
        <label for="r94-package-basis">{{ __('Warranty Limit Basis') }} <span class="r94-required">*</span></label>
        <select id="r94-package-basis" name="limit_basis" required>
            <option value="">{{ __('Choose confirmed rule') }}</option>
            @foreach(['time_first'=>'Time based','distance_first'=>'Distance based','whichever_first'=>'Whichever comes first','custom'=>'Custom - explain in conditions'] as $value=>$label)
                <option value="{{ $value }}" @selected($r94DraftOld && old('limit_basis')===$value)>{{ __($label) }}</option>
            @endforeach
        </select>
        <label for="r94-package-terms">{{ __('Conditions / Exclusions') }} <span class="r94-required">*</span></label>
        <textarea id="r94-package-terms" name="terms" required maxlength="5000" placeholder="{{ __('Enter the actual warranty conditions and exclusions') }}">{{ $r94DraftOld?old('terms'):'' }}</textarea>
        <div class="editor-footer"><button type="submit" class="btn primary">{{ __('Save Package Draft') }}</button></div>
    </form>
</dialog>
<script>
(()=>{
    const form=document.querySelector('#newPackageDialog .r94-draft-form');if(!form)return;
    const message=form.querySelector('[data-r94-feedback]');let busy=false;
    form.addEventListener('invalid',()=>{
        form.classList.add('r94-attempted');
        const fields=Array.from(form.elements).filter(el=>el.willValidate&&!el.validity.valid);
        message.textContent='Please correct: '+fields.map(el=>el.labels?.[0]?.textContent.trim()||el.name).join(', ')+'.';message.hidden=false;
    },true);
    form.addEventListener('input',()=>{if(!form.querySelector(':invalid'))message.hidden=true;});
    form.addEventListener('submit',event=>{if(busy){event.preventDefault();return;}busy=true;event.submitter?.setAttribute('aria-busy','true');});
    window.addEventListener('pageshow',()=>{busy=false;form.querySelector('[aria-busy=true]')?.removeAttribute('aria-busy');});
})();
</script>
