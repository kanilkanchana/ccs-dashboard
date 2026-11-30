<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CcsEmployeeNames
{
    // Staff is the only source of new workshop assignments. Legacy settings
    // and job history are deliberately not used as an employee directory.
    public function all(): array
    {
        $names = [];
        $seen = [];
        $staff = DB::table('users')->where('ccs_role', 'technician')
            ->where('ccs_active', true)->whereNull('ccs_archived_at')
            ->orderBy('id')->pluck('name');
        foreach ($staff as $name) {
            if (!is_string($name) || trim($name) === '') continue;
            $key = mb_strtolower(trim($name));
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $names[] = $name;
        }
        natcasesort($names);
        return array_values($names);
    }

    public function add(string $value, int $ownerId): void
    {
        // The obsolete settings endpoint must not create invisible legacy names.
        throw ValidationException::withMessages([
            'employee_names' => 'Add or activate technicians in Staff > Technicians.',
        ]);
    }

    public function validateSelection(?string $name, ?string $current): void
    {
        // A saved historical assignment may be retained when editing that job.
        // It is never offered as a new assignment on a different job.
        if ($name !== null && $name !== '' && $name !== $current && !in_array($name, $this->all(), true)) {
            throw ValidationException::withMessages([
                'technician_name' => 'Select an active technician from Staff, or leave Unassigned.',
            ]);
        }
    }
}
