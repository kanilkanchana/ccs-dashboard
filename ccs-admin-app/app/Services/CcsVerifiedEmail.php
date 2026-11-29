<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class CcsVerifiedEmail
{
    public static function normalize(?string $email): string
    {
        return mb_strtolower(trim((string) $email));
    }

    public static function fingerprint(string $email): string
    {
        return hash_hmac('sha256', 'ccs-verified-email:'.$email, config('app.key'));
    }

    public static function address(object $customer): ?string
    {
        $email = self::normalize($customer->email);
        if ($customer->is_system_walkin || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !hash_equals((string) $customer->ccs_verified_email_hash, self::fingerprint($email))) {
            return null;
        }
        $unique = DB::table('customers')->whereNull('deleted_at')
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email])->count() === 1;
        return $unique ? $email : null;
    }

    public function invoice(int $invoiceId): void
    {
        $this->notify(function () use ($invoiceId) {
            $invoice = DB::table('invoices')->where('id', $invoiceId)->first();
            if (!$invoice || !in_array($invoice->status, ['issued', 'paid'], true)) {
                return;
            }
            $this->sendForJob($invoice->repair_job_id, 'CCS Solutions — invoice '.$invoice->invoice_number,
                "Your invoice {$invoice->invoice_number} has been finalized.\nTotal: LKR ".number_format($invoice->total_lkr, 2));
        });
    }

    public function repair(int $jobId, string $status): void
    {
        $this->notify(function () use ($jobId, $status) {
            $job = DB::table('repair_jobs')->where('id', $jobId)->whereNull('deleted_at')->first();
            if (!$job || $job->status !== $status) {
                return;
            }
            $this->sendForJob($jobId, 'CCS Solutions — repair update',
                "Repair {$job->job_number}\nStatus: ".ucfirst(str_replace('_', ' ', $status)));
        });
    }

    private function sendForJob(int $jobId, string $subject, string $body): void
    {
        $customer = DB::table('repair_jobs as j')->join('vehicles as v', 'v.id', '=', 'j.vehicle_id')
            ->join('customers as c', 'c.id', '=', 'v.customer_id')->where('j.id', $jobId)
            ->where('j.is_system_walkin', false)->whereNull('j.deleted_at')->whereNull('v.deleted_at')
            ->whereNull('c.deleted_at')->first(['c.email', 'c.ccs_verified_email_hash', 'c.is_system_walkin']);
        if ($customer && ($email = self::address($customer))) {
            CcsCustomerEmailPresentation::sendJob(app(CcsGmailDelivery::class), $email, $subject, $body);
        }
    }

    private function notify(callable $send): void
    {
        if (!config('ccs_customer_email.enabled')) {
            return;
        }
        try {
            // R13 takes ownership of invoice/job emails only after the owner saves its settings.
            if (DB::table('ccs_system_settings')->where('key', 'ccs_auto_v1:email')->exists()) return;
            $send();
        } catch (\Throwable $error) {
            Log::warning('CCS customer Gmail notification failed.', ['type' => get_class($error)]);
        }
    }
}
