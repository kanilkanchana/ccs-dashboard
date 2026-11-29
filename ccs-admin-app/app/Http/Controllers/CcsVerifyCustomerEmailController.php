<?php

namespace App\Http\Controllers;

use App\Services\CcsAdministration;
use App\Services\CcsGmailDelivery;
use App\Services\CcsVerifiedEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

final class CcsVerifyCustomerEmailController extends Controller
{
    public function issue(Request $request, CcsGmailDelivery $gmail)
    {
        $this->owner($request);
        $data = $request->validate(['customer_code' => 'required|string|max:100']);
        $request->session()->forget('ccs_email_enrollment');
        $customer = DB::table('customers')->where('customer_code', $data['customer_code'])
            ->whereNull('deleted_at')->where('is_system_walkin', false)->first();
        $email = CcsVerifiedEmail::normalize($customer?->email);
        if (!$customer || !filter_var($email, FILTER_VALIDATE_EMAIL) || $this->count($email) !== 1) {
            return back()->with('gmail_result', 'Save a unique email on the customer record first.');
        }
        $code = (string) random_int(100000, 999999);
        try {
                        \App\Services\CcsCustomerEmailPresentation::send($gmail, $email, 'CCS Solutions — confirm your email',
                'Confirm your email', 'ඔබගේ ඊමේල් ලිපිනය තහවුරු කරන්න',
                'This code expires in 10 minutes. Provide it to the CCS staff member helping you.',
                'මෙම කේතය මිනිත්තු 10කින් කල් ඉකුත් වේ. ඔබට සහාය දෙන CCS කාර්ය මණ්ඩල සාමාජිකයාට කේතය ලබා දෙන්න.',
                [['Confirmation code', 'තහවුරු කිරීමේ කේතය', $code, null]]);
        } catch (\Throwable $error) {
            return back()->with('gmail_result', 'Email could not be sent. Check the Gmail connection.');
        }
        $request->session()->put('ccs_email_enrollment', [
            'customer' => $customer->id,
            'email' => $email,
            'code' => Hash::make($code),
            'expires' => time() + 600,
        ]);
        return back()->with('gmail_result', 'Verification code sent to the saved customer email.');
    }

    public function verify(Request $request)
    {
        $this->owner($request);
        $data = $request->validate(['code' => 'required|digits:6']);
        $challenge = $request->session()->pull('ccs_email_enrollment');
        if (!$challenge || $challenge['expires'] < time() || !Hash::check((string) $data['code'], $challenge['code'])) {
            return back()->with('gmail_result', 'Code invalid or expired. Request a fresh code.');
        }
        $updated = DB::transaction(function () use ($challenge) {
            $customer = DB::table('customers')->where('id', $challenge['customer'])->whereNull('deleted_at')
                ->where('is_system_walkin', false)->lockForUpdate()->first();
            if (!$customer || CcsVerifiedEmail::normalize($customer->email) !== $challenge['email']
                || $this->count($challenge['email']) !== 1) {
                return false;
            }
            DB::table('customers')->where('id', $customer->id)->where('email', $customer->email)->update([
                'ccs_verified_email_hash' => CcsVerifiedEmail::fingerprint($challenge['email']),
            ]);
            return true;
        });
        return back()->with('gmail_result', $updated ? 'Customer email verified.' : 'Customer email changed. Request a fresh code.');
    }

    private function owner(Request $request): void
    {
        abort_unless(app(CcsAdministration::class)->owner($request->user('web')), 403);
    }

    private function count(string $email): int
    {
        return DB::table('customers')->whereNull('deleted_at')->whereRaw('LOWER(TRIM(email)) = ?', [$email])->count();
    }
}
