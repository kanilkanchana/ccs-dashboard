<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

final class CcsWebsiteBookingConfirmation
{
    public function recipient(object $booking): string
    {
        $number = trim((string) ($booking->whatsapp ?? '')) ?: (string) $booking->phone;
        $number = app(CcsWebsiteIntake::class)->phone($number);

        return preg_match('/^[1-9][0-9]{7,14}$/D', $number) ? $number : '';
    }

    public function notify(object $booking, string $recipient, ?string $email): array
    {
        $confirmed = $booking->status === 'confirmed';
        $reviewed = $booking->status === 'reviewing';
        $cancelled = $booking->status === 'cancelled';
        $title = $confirmed ? 'Your workshop visit is confirmed' : ($reviewed ? 'We reviewed your workshop request' : ($cancelled ? 'Your workshop request is closed' : 'We received your request'));
        $details = array_filter([
            'Request reference' => $booking->public_reference,
            'Vehicle' => $booking->vehicle ?? null,
            'Service' => $booking->service ?? null,
            'Agreed date' => $confirmed ? $booking->confirmed_date : null,
            'Agreed time (Sri Lanka)' => $confirmed ? substr($booking->confirmed_time, 0, 5) : null,
        ]);
        $description = $confirmed
            ? 'Your workshop visit with C.C.S. Solutions has been booked for the date and time below.'
            : ($reviewed
                ? 'Our team has reviewed your request. Please reply to this message so we can confirm the vehicle details and arrange the next step.'
                : ($cancelled
                    ? 'We could not reach you after following up, so we have closed this request. Reply to this message if you still need help and our team can review it again.'
                    : 'C.C.S. Solutions has received your website request. Our team will contact you to arrange the next step.'));
        $lines = ["Hi {$booking->name},", '', $description, ''];
        foreach ($details as $label => $value) {
            $lines[] = "$label: $value";
        }
        $lines[] = '';
        $lines[] = 'C.C.S. Solutions';
        $body = implode("\n", $lines);

        $result = ['messages' => [], 'whatsapp_url' => null];
        if ($recipient !== '') {
            $template = config('ccs_booking_confirmation.'.($confirmed ? 'confirmed_template' : 'received_template'));
            $sender = (string) config('ccs_booking_confirmation.sender');
            $key = (string) config('ccs_booking_confirmation.ycloud_key');
            if (!$reviewed && !$cancelled && $key && $template && preg_match('/^\+[1-9][0-9]{7,14}$/D', $sender)) {
                $result['messages'][] = $this->whatsapp($booking, $recipient, $sender, $key, $template, $confirmed);
            } else {
                $result['whatsapp_url'] = "https://wa.me/$recipient?text=".rawurlencode($body);
                $result['messages'][] = ($reviewed || $cancelled)
                    ? 'WhatsApp message is ready. Open WhatsApp and press Send to contact the customer.'
                    : 'WhatsApp message is ready to send manually. Automatic delivery needs a YCloud API key, sender and approved template.';
            }
        }
        if ($email !== null) {
            try {
                if (!class_exists(CcsGmailDelivery::class) || !app(CcsGmailDelivery::class)->ready()) {
                    $result['messages'][] = 'Email was not sent. Connect the CCS Gmail sender first.';
                } else {
                    $html = view('ccs.mail.website-booking-confirmation', [
                        'name' => $booking->name,
                        'title' => $title,
                        'description' => $description,
                        'details' => $details,
                    ])->render();
                    app(CcsGmailDelivery::class)->send($email, "$title | {$booking->public_reference}", $body, $html);
                    $result['messages'][] = 'Gmail accepted the confirmation email.';
                }
            } catch (Throwable $error) {
                Log::warning('Website booking email failed.', ['request_id' => $booking->id, 'exception_type' => $error::class]);
                $result['messages'][] = 'Email delivery could not be confirmed. Check sent mail before trying again.';
            }
        }

        return $result;
    }

    private function whatsapp(
        object $booking,
        string $recipient,
        string $sender,
        string $key,
        string $template,
        bool $confirmed
    ): string {
        $values = [$booking->public_reference, $booking->vehicle ?: 'Vehicle details supplied'];
        if ($confirmed) {
            $values[] = $booking->confirmed_date;
            $values[] = substr($booking->confirmed_time, 0, 5);
        }
        $parameters = array_map(
            fn (string $value) => ['type' => 'text', 'text' => mb_substr(trim(preg_replace('/\s+/u', ' ', $value)), 0, 150)],
            $values
        );

        try {
            $response = Http::acceptJson()->withHeaders(['X-API-Key' => $key])->connectTimeout(4)->timeout(10)
                ->post('https://api.ycloud.com/v2/whatsapp/messages/sendDirectly', [
                    'from' => $sender,
                    'to' => '+'.$recipient,
                    'type' => 'template',
                    'template' => [
                        'name' => $template,
                        'language' => ['code' => config('ccs_booking_confirmation.language')],
                        'components' => [['type' => 'body', 'parameters' => $parameters]],
                    ],
                ]);
            if ($response->successful() && $response->json('id')) {
                return 'YCloud accepted the WhatsApp message for delivery.';
            }
            Log::warning('Website booking WhatsApp failed.', ['request_id' => $booking->id, 'http_status' => $response->status()]);

            return 'WhatsApp delivery could not be confirmed. Check YCloud before trying again.';
        } catch (Throwable $error) {
            Log::warning('Website booking WhatsApp request failed.', ['request_id' => $booking->id, 'exception_type' => $error::class]);

            return 'WhatsApp delivery could not be confirmed. Check YCloud before trying again.';
        }
    }
}
