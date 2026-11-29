@php
    $savedEmployee = (string) ($employeeName ?? '');
    $employeeOptions = app(\App\Services\CcsEmployeeNames::class)->all();
    $selectedEmployee = (string) old('technician_name', $savedEmployee);
    $historicalAssignment = $savedEmployee !== '' && !in_array($savedEmployee, $employeeOptions, true);
    if ($selectedEmployee !== '' && !in_array($selectedEmployee, $employeeOptions, true) && $selectedEmployee !== $savedEmployee) {
        $selectedEmployee = $savedEmployee;
    }
@endphp
<select name="technician_name" aria-label="{{ __('Employee / Technician') }}">
    <option value="">{{ __('Unassigned') }}</option>
    @if($historicalAssignment)
        <option value="{{ $savedEmployee }}" @selected($selectedEmployee === $savedEmployee)>{{ __('Keep previous assignment') }}</option>
    @endif
    @foreach($employeeOptions as $employee)
        <option value="{{ $employee }}" @selected($selectedEmployee === $employee)>{{ $employee }}</option>
    @endforeach
</select>
@if($historicalAssignment)
    <small class="sub">{{ __('Previous technician') }}: {{ $savedEmployee }} ({{ __('not in active staff') }}). {{ __('Choose an active technician to reassign.') }}</small>
@endif
@if(!$employeeOptions)
    <small class="sub">{{ __('No active technicians. Ask the owner to add or activate a technician in Staff.') }}</small>
@endif
