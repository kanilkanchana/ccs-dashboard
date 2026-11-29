<?php

namespace App\Http\Controllers;

use App\Models\CustomerPortalAccount;
use App\Services\CcsCustomerEmailOtp;
use App\Services\CcsSqliteBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class CcsPlateAccountController extends Controller
{
    private function customerId(string $plate): ?int
    {
        $key = strtoupper(preg_replace('/[ -]+/', '', trim($plate)));
        if (!preg_match('/^[A-Z0-9]+$/D', $key)) return null;

        $matches = DB::table('vehicles as v')->join('customers as c', 'c.id', '=', 'v.customer_id')
            ->whereNull('v.deleted_at')->whereNull('c.deleted_at')
            ->where('v.is_system_walkin', false)->where('c.is_system_walkin', false)
            ->whereRaw("UPPER(REPLACE(REPLACE(v.registration_number, ' ', ''), '-', '')) = ?", [$key])
            ->limit(2)->pluck('v.customer_id');

        return $matches->count() === 1 ? (int) $matches->first() : null;
    }

    public function login(Request $request)
    {
        $data = $request->validate(['plate' => 'required|string|max:80', 'password' => 'required|string|max:200']);
        $account = CustomerPortalAccount::where('customer_id', $this->customerId($data['plate']))
            ->where('active', true)->first();
        if (!$account || !Hash::check($data['password'], $account->password)) {
            throw ValidationException::withMessages(['plate' => 'The plate number or password is incorrect.']);
        }
        Auth::guard('customer_portal')->login($account);
        $request->session()->regenerate();
        $request->session()->put('customer_portal_version', $account->access_version);
        $request->session()->put('customer_restore_epoch', app(CcsSqliteBackup::class)->epoch());
        return redirect()->route('customer.home');
    }

    public function requestCode(Request $request, CcsCustomerEmailOtp $otp)
    {
        $confirmed = $request->boolean('confirm_email') && $request->input('purpose') === 'signup';
        if ($confirmed) {
            $pending = $request->session()->pull('ccs_signup_email_choice');
            if (!is_array($pending) || $pending['expires'] < time()) {
                return redirect()->route('customer.login', ['method' => 'signup'])
                    ->withErrors(['plate' => 'Enter your plate number again.']);
            }
            $request->merge(['plate' => $pending['plate']]);
        }
        $data = $request->validate(['plate' => 'required|string|max:80', 'purpose' => 'required|in:signup,reset']);
        if ($data['purpose'] === 'signup' && !$confirmed) {
            $request->session()->forget(['ccs_plate_challenge', 'ccs_plate_password', 'ccs_email_challenge']);
            $customerId = $this->customerId($data['plate']);
            if ($customerId === null) {
                $request->session()->forget('ccs_signup_email_choice');
                return redirect()->route('customer.login', ['method' => 'signup'])
                    ->withErrors(['plate' => 'Vehicle number is not registered. Check the number and try again.'])
                    ->withInput(['plate' => $data['plate']]);
            }
            $whatsapp = $customerId === null ? '' : trim((string) DB::table('customers')->where('id', $customerId)->value('whatsapp'));
            $digits = preg_replace('/[^0-9]/', '', $whatsapp);
            $missingWhatsApp = $customerId !== null && strlen($digits) < 7;
            $whatsappHint = strlen($digits) >= 7 ? '•••• '.substr($digits, -4) : null;
            $request->session()->put('ccs_signup_email_choice', [
                'plate' => $data['plate'],
                'expires' => time() + 600,
                'missing_whatsapp' => $missingWhatsApp,
                'whatsapp_hint' => $whatsappHint,
            ]);
            return redirect()->route('customer.login', ['method' => 'signup', 'step' => 'email']);
        }
        $request->session()->forget(['ccs_plate_challenge','ccs_plate_password']);
        $id = $this->customerId($data['plate']);
        $account = $id ? CustomerPortalAccount::where('customer_id', $id)->first() : null;
        $eligible = $id && ($data['purpose'] === 'signup'
            ? (!$account || ($account->active && str_starts_with($account->username, 'otp-')))
            : ($account && $account->active));
        if ($eligible) {
            $email = DB::table('customers')->where('id', $id)->value('email');
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $request->merge(['email' => $email, 'reference' => $data['plate']]);
                $result = $otp->issue($request);
                $request->session()->put('ccs_plate_challenge', [
                    'id' => $result['challenge'], 'customer' => $id, 'purpose' => $data['purpose'],
                    'account' => $account?->id,
                ]);
            }
        }
        return redirect()->route('customer.login', ['method' => $data['purpose'], 'step' => 'code'])
            ->with('otp_status', 'If this plate is eligible, a code was sent to the verified email on file. Contact CCS if you have no verified email.');
    }

    public function verifyCode(Request $request, CcsCustomerEmailOtp $otp)
    {
        $challenge = $request->session()->get('ccs_plate_challenge');
        abort_unless(is_array($challenge) && $challenge['id'] === $request->session()->get('ccs_email_challenge'), 422, 'Request a fresh code.');
        $id = $otp->verify($request);
        $account = CustomerPortalAccount::findOrFail($id);
        abort_unless((int) $account->customer_id === $challenge['customer']
            && (!$challenge['account'] || (int) $challenge['account'] === $id), 422);
        $request->session()->forget(['ccs_plate_challenge','ccs_email_challenge','ccs_email_address','ccs_email_reference']);
        $request->session()->regenerate();
        $request->session()->put('ccs_plate_password', $challenge + [
            'account_id' => $id, 'version' => $account->access_version, 'expires' => time() + 600,
        ]);
        return redirect()->route('customer.login', ['method' => $challenge['purpose'], 'step' => 'password']);
    }

    public function setPassword(Request $request)
    {
        $data = $request->validate(['password' => 'required|string|min:12|max:72|confirmed']);
        if (strlen($data['password']) > 72) {
            throw ValidationException::withMessages(['password' => 'Use a password no longer than 72 bytes.']);
        }
        $grant = $request->session()->pull('ccs_plate_password');
        abort_unless(is_array($grant) && $grant['expires'] >= time(), 422, 'Request a fresh code.');
        $updated = DB::transaction(function () use ($data, $grant) {
            $account = CustomerPortalAccount::whereKey($grant['account_id'])->lockForUpdate()->first();
            if (!$account || !$account->active || $account->access_version !== $grant['version']
                || ($grant['purpose'] === 'signup' && !str_starts_with($account->username, 'otp-'))) {
                return false;
            }
            if (str_starts_with($account->username, 'otp-')) {
                $account->username = 'plate-'.Str::uuid();
            }
            $account->password = Hash::make($data['password']);
            $account->access_version++;
            $account->save();
            if ($whatsapp !== null) {
                DB::table('customers')->where('id', $account->customer_id)->whereNull('deleted_at')
                    ->whereRaw("TRIM(COALESCE(whatsapp, '')) = ?", [''])
                    ->update(['whatsapp' => $whatsapp]);
            }
            return true;
        });
        abort_unless($updated, 422, 'Account changed. Request a fresh code.');
        return redirect()->route('customer.login')->with('otp_status', 'Password saved. Log in with your vehicle plate and password.');
    }
}
