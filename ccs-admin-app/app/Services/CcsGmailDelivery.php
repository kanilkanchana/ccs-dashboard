<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Mime\Email;

final class CcsGmailDelivery
{
    public function ready(): bool
    {
        return is_readable(storage_path('app/private/ccs-gmail-token'))
            && (bool) config('ccs_gmail.client_id') && (bool) config('ccs_gmail.client_secret')
            && filter_var(config('ccs_gmail.sender'), FILTER_VALIDATE_EMAIL) !== false;
    }

    public function send(string $recipient, string $subject, string $body, ?string $attachment = null, string $filename = "invoice.pdf", string $mimeType = "application/pdf", ?string $html = null): string
    {
        if (!$this->ready()) {
            throw new \RuntimeException('CCS Gmail is not configured.');
        }

        $refreshToken = Crypt::decryptString(file_get_contents(storage_path('app/private/ccs-gmail-token')));
        $token = Http::asForm()->timeout(10)->post('https://oauth2.googleapis.com/token', [
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
            'client_id' => config('ccs_gmail.client_id'),
            'client_secret' => config('ccs_gmail.client_secret'),
        ])->throw()->json('access_token');

        $message = (new Email())->from(config('ccs_gmail.sender'))->to($recipient)->subject($subject)->text($body);
        if ($html !== null) {
            $message->html($html);
        }
        if ($attachment !== null) {
            $message->attach($attachment, $filename, $mimeType);
        }
        $raw = rtrim(strtr(base64_encode($message->toString()), '+/', '-_'), '=');

        if (!is_string($token) || $token === '') throw new \RuntimeException('No Gmail access token returned.');
        $response = Http::withToken($token)->timeout(10)
            ->post('https://gmail.googleapis.com/gmail/v1/users/me/messages/send', ['raw' => $raw])->throw();
        $id = $response->json('id');
        if (!is_string($id) || !preg_match('/^[A-Za-z0-9_-]{1,250}$/D',$id)) throw new \RuntimeException('Gmail response did not contain a usable message ID. Review delivery history.');
        return $id;
    }
}
