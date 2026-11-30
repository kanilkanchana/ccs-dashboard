<?php
namespace App\Services;

use Illuminate\Support\Facades\{Crypt,Http};
use RuntimeException;

final class CcsNotificationGmail
{
    // Never output provider response bodies, credentials or token values.
    public function check(): string
    {
        if (!app(CcsGmailDelivery::class)->ready()) {
            throw new RuntimeException('Gmail configuration or saved authorization is missing. Open Invoice email settings.');
        }
        try {
            $encrypted=file_get_contents(storage_path('app/private/ccs-gmail-token'));
            if (!is_string($encrypted) || $encrypted==='') throw new RuntimeException();
            $refresh=Crypt::decryptString($encrypted);
            if ($refresh==='') throw new RuntimeException();
        } catch (\Throwable $e) {
            throw new RuntimeException('Saved Gmail authorization cannot be read or decrypted. Reconnect the configured sender.');
        }
        try {
            $res=Http::asForm()->connectTimeout(5)->timeout(12)->withoutRedirecting()->post('https://oauth2.googleapis.com/token',[
                'refresh_token'=>$refresh,'grant_type'=>'refresh_token','client_id'=>config('ccs_gmail.client_id'),'client_secret'=>config('ccs_gmail.client_secret')]);
        } catch (\Throwable $e) {
            throw new RuntimeException('Google OAuth endpoint could not be reached. Check hosting network or TLS and try later.');
        }
        if (!$res->successful()) {
            $status=$res->status(); $code=$res->json('error');
            if ($status===429) throw new RuntimeException('Google OAuth rate limit (HTTP 429). Try again later.');
            if ($status>=500) throw new RuntimeException('Google OAuth temporarily unavailable (HTTP '.$status.').');
            $reason=match($code) {
                'invalid_grant'=>'Google rejected the refresh token (invalid_grant). It may be expired or revoked. Reconnect Gmail.',
                'invalid_client'=>'Google OAuth client credentials were rejected (invalid_client). Check the configured client ID and secret privately.',
                'unauthorized_client'=>'Google OAuth client is not authorized for this grant (unauthorized_client). Check OAuth client configuration.',
                'invalid_scope'=>'Google OAuth scopes rejected (invalid_scope). Check Gmail send and identity permissions.',
                'access_denied'=>'Google denied authorization (access_denied). Check consent and account policy.',
                default=>'Google OAuth refresh rejected (HTTP '.$status.'). Reconnect Gmail or check the OAuth configuration.',
            };
            throw new RuntimeException($reason);
        }
        $token=$res->json('access_token');
        if (!is_string($token)||$token==='') throw new RuntimeException('Google OAuth response did not include an access token.');
        $scope=$res->json('scope');
        if(is_string($scope)&&!in_array('https://www.googleapis.com/auth/gmail.send',preg_split('/\s+/',trim($scope)),true)) {
            throw new RuntimeException('Gmail send permission is missing. Reconnect Gmail and grant the requested permission.');
        }
        try {
            $who=Http::withToken($token)->connectTimeout(5)->timeout(12)->withoutRedirecting()->get('https://openidconnect.googleapis.com/v1/userinfo');
        } catch (\Throwable $e) {
            throw new RuntimeException('Google identity endpoint could not be reached. Try again later.');
        }
        if (!$who->successful()) throw new RuntimeException('Google sender identity check failed (HTTP '.$who->status().'). Check identity scopes or reconnect Gmail.');
        if ($who->json('email_verified')!==true) throw new RuntimeException('Google did not confirm a verified sender email address. Reconnect the configured sender.');
        if (strcasecmp((string)$who->json('email'),(string)config('ccs_gmail.sender'))!==0) throw new RuntimeException('Authorized Google account does not match the configured sender. Reconnect the correct account.');
        return 'Google OAuth refresh and sender identity verified. Actual email delivery not tested.';
    }
}
