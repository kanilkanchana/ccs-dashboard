<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

final class CcsCustomerCode
{
    /** Call inside the existing registration transaction after inserting the customer. */
    public function assign(int $id, ?string $requested): void
    {
        $code = strtoupper(trim((string) $requested));
        $used = static fn(string $value): bool => DB::table('customers')
            ->whereRaw('UPPER(customer_code) = ?', [$value])->where('id', '<>', $id)->exists();
        if ($code !== '') {
            if (!preg_match('/\A[A-Z0-9][A-Z0-9._-]{0,31}\z/', $code) || preg_match('/^CCS-C[0-9]+$/D', $code) || $code === 'CCS-WALKIN' || str_starts_with($code, 'PENDING-')) {
                throw ValidationException::withMessages(['customer_code' => 'Enter a valid customer ID (up to 32 letters, numbers, hyphens, underscores or dots). System IDs are reserved.']);
            }
            if ($used($code)) {
                throw ValidationException::withMessages(['customer_code' => 'This customer ID is already in use. Enter a different ID or leave it blank.']);
            }
        } else {
            // Skip any occupied legacy code,
            // including archived customers, without reusing or modifying their records.
            $sequence = $id;
            do { $code = sprintf('CCS-C%06d', $sequence++); } while ($used($code));
        }
        try {
            DB::table('customers')->where('id', $id)->update(['customer_code' => $code]);
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages(['customer_code' => 'This customer ID is already in use. Please try another ID or leave it blank.']);
        }
    }
}
