<details class="r9-rules" @if(old('rules_dialog')===$r9Dialog && ($errors->has('phone') || $errors->has('rules_duplicate_phone') || $errors->has('rules_confirm'))) open @endif>
  <summary>{{ __('Validation confirmations / Rules') }}</summary>
  <div class="r9-rule-grid"><label class="r9-check-card"><span><strong>{{ __('Shared phone confirmed') }}</strong><small>{{ __('Use only after reviewing an existing customer who shares this phone number.') }}</small></span><input type="checkbox" name="rules_duplicate_phone" value="1" @checked(old('rules_dialog')===$r9Dialog && old('rules_duplicate_phone'))></label></div>
</details>
@if(isset($r9CustomerId))<label class="r9-check-card r9-confirm"><span><strong>{{ __('Confirm customer changes') }}</strong><small>{{ __('I have reviewed the details before saving.') }}</small></span><input type="checkbox" name="rules_confirm" value="1" required></label>@endif
