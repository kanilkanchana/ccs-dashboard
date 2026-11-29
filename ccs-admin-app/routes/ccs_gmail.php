<?php

use App\Services\CcsAdministration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

$tokenFile = storage_path('app/private/ccs-gmail-token');
$ownerOnly = static function (Request $request): void {
    abort_unless(app(CcsAdministration::class)->owner($request->user('web')), 403);
};
$tokenRequest = static function (array $fields) {
    return Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', $fields + [
        'client_id' => config('ccs_gmail.client_id'),
        'client_secret' => config('ccs_gmail.client_secret'),
    ]);
};

Route::middleware([
    \App\Http\Middleware\CcsDatabaseLock::class,
    'auth:web',
    \App\Http\Middleware\CcsStaffGuard::class,
    \App\Http\Middleware\CcsLanguage::class,
])->prefix('ccs/settings/gmail')->name('ccs.gmail.')->group(
    function () use ($ownerOnly, $tokenFile, $tokenRequest) {
        Route::get('/', function (Request $request) use ($ownerOnly, $tokenFile) {
            $ownerOnly($request);
            $sender = (string) config('ccs_gmail.sender');
            $status = is_file($tokenFile) ? 'Connected' : 'Not connected';
            $message = (string) session('gmail_result');
            return response()->view('ccs.gmail-settings',compact('sender','status','message'))->header('Cache-Control','no-store, private');
        })->name('index');

        Route::post('/connect', function (Request $request) use ($ownerOnly) {
            $ownerOnly($request);
            foreach (['client_id', 'client_secret', 'redirect_uri', 'sender'] as $key) {
                abort_unless(config("ccs_gmail.$key"), 503, 'Gmail configuration is incomplete.');
            }

            $state = bin2hex(random_bytes(32));
            $request->session()->put('ccs_gmail_oauth', [
                'state' => $state,
                'expires' => time() + 600,
            ]);

            return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
                'client_id' => config('ccs_gmail.client_id'),
                'redirect_uri' => config('ccs_gmail.redirect_uri'),
                'response_type' => 'code',
                'scope' => 'openid email https://www.googleapis.com/auth/gmail.send',
                'access_type' => 'offline',
                'prompt' => 'consent',
                'login_hint' => config('ccs_gmail.sender'),
                'state' => $state,
            ]));
        })->middleware('throttle:5,1,ccs-gmail-r14-connect:')->name('connect');

        Route::get('/callback', function (Request $request) use ($ownerOnly, $tokenFile, $tokenRequest) {
            $ownerOnly($request);
            $saved = $request->session()->pull('ccs_gmail_oauth');
            $state = $request->query('state');
            abort_unless(is_array($saved) && is_string($state)
                && $saved['expires'] >= time() && hash_equals($saved['state'], $state), 403);

            $code = $request->query('code');
            $result = 'Google authorization did not complete. Try Connect Gmail again.';
            if (is_string($code) && $code !== '') {
                try {
                    $token = $tokenRequest([
                        'code' => $code,
                        'redirect_uri' => config('ccs_gmail.redirect_uri'),
                        'grant_type' => 'authorization_code',
                    ])->throw()->json();

                    $identity = Http::withToken($token['access_token'])->timeout(15)
                        ->get('https://openidconnect.googleapis.com/v1/userinfo')->throw()->json();

                    if (($identity['email_verified'] ?? false) !== true
                        || strcasecmp($identity['email'] ?? '', config('ccs_gmail.sender')) !== 0) {
                        $result = 'Select the configured CCS sender Gmail account.';
                    } elseif (empty($token['refresh_token'])) {
                        $result = 'Google did not return a refresh token. Try Connect Gmail again.';
                    } else {
                        $directory = dirname($tokenFile);
                        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
                            throw new \RuntimeException('Token directory unavailable');
                        }
                        $temporary = tempnam($directory, 'gmail-');
                        if ($temporary === false) {
                            throw new \RuntimeException('Token file unavailable');
                        }
                        try {
                            if (!chmod($temporary, 0600)
                                || file_put_contents($temporary, Crypt::encryptString($token['refresh_token'])) === false
                                || !rename($temporary, $tokenFile)) {
                                throw new \RuntimeException('Token storage failed');
                            }
                        } finally {
                            if (is_file($temporary)) {
                                unlink($temporary);
                            }
                        }
                        $result = 'CCS Gmail account connected.';
                    }
                } catch (\Throwable $exception) {
                    $result = 'Could not connect Gmail. Check the OAuth client settings and try again.';
                }
            }

            return redirect()->route('ccs.gmail.index')->with('gmail_result', $result);
        })->middleware('throttle:10,1,ccs-gmail-r14-callback:')->name('callback');

        Route::post('/customer-email', [\App\Http\Controllers\CcsVerifyCustomerEmailController::class, 'issue'])
            ->middleware('throttle:3,1,ccs-email-enrollment')->name('enroll');
        Route::post('/customer-email/verify', [\App\Http\Controllers\CcsVerifyCustomerEmailController::class, 'verify'])
            ->middleware('throttle:5,1,ccs-email-verify')->name('verify-customer');

        Route::post('/test', function (Request $request) use ($ownerOnly, $tokenFile, $tokenRequest) {
            $ownerOnly($request);
            $result = 'Connect Gmail before sending a test.';
            if (is_file($tokenFile)) {
                try {
                    $token = $tokenRequest([
                        'refresh_token' => Crypt::decryptString(file_get_contents($tokenFile)),
                        'grant_type' => 'refresh_token',
                    ])->throw()->json();

                    $sender = (string) config('ccs_gmail.sender');
                    if (!filter_var($sender, FILTER_VALIDATE_EMAIL)) {
                        throw new \RuntimeException('Invalid sender email');
                    }
                    $message = implode("\r\n", [
                        "From: {$sender}",
                        "To: {$sender}",
                        'Subject: CCS Store Gmail test',
                        'MIME-Version: 1.0',
                        'Content-Type: text/plain; charset=UTF-8',
                        '',
                        'CCS Store sent this test email through the Gmail API.',
                    ]);
                    $raw = rtrim(strtr(base64_encode($message), '+/', '-_'), '=');

                    Http::withToken($token['access_token'])->timeout(15)
                        ->post('https://gmail.googleapis.com/gmail/v1/users/me/messages/send', ['raw' => $raw])
                        ->throw();

                    $result = 'Google accepted the test email. Check the sender inbox or Sent folder.';
                } catch (\Throwable $exception) {
                    $result = 'Test email failed. Reconnect Gmail and try again.';
                }
            }

            return redirect()->route('ccs.gmail.index')->with('gmail_result', $result);
        })->middleware('throttle:2,1,ccs-gmail-r14-test:')->name('test');
    }
);
