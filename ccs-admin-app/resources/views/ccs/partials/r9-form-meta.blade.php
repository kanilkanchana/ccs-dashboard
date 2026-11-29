@csrf
<input type="hidden" name="rules_dialog" value="{{ $r9Dialog }}">
<input type="hidden" name="rules_dialog_form" value="0">
<input type="hidden" name="rules_submission" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
@if(isset($r9CustomerId))
<input type="hidden" name="rules_version" value="{{ old('rules_dialog')===$r9Dialog && old('rules_version') ? old('rules_version') : app(\App\Services\CcsRuleGuard::class)->version(['customers',(int)$r9CustomerId]) }}">
@endif
