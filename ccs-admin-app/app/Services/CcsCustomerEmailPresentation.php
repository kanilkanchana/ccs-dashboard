<?php

namespace App\Services;

final class CcsCustomerEmailPresentation
{
    public static function sendJob(
        CcsGmailDelivery $delivery, string $recipient, string $subject, string $body,
        ?string $attachment = null, string $filename = "invoice.pdf",
        string $mimeType = "application/pdf", ?string $html = null
    ): void {
        // Keep existing attachment arguments and original message details.
        $rows = [];
        $statuses = [
            'new enquiry' => 'නව විමසීම', 'vehicle received' => 'වාහනය භාර ගත්තා',
            'vehicle for assessment' => 'ඇගයීමට නියමිතයි', 'inspection booked' => 'පරීක්ෂාව වෙන් කළා',
            'repair in progress' => 'අලුත්වැඩියාව සිදුවෙමින් පවතී', 'in progress' => 'අලුත්වැඩියාව සිදුවෙමින් පවතී',
            'awaiting parts' => 'අමතර කොටස් ලැබෙන තුරු', 'awaiting approval' => 'අනුමැතිය ලැබෙන තුරු',
            'testing' => 'පරීක්ෂා කරමින් පවතී', 'ready' => 'භාර ගැනීමට සූදානම්',
            'delivered' => 'වාහනය භාර දුන්නා', 'completed' => 'අවසාන කළා', 'closed' => 'වසා ඇත',
        ];
        $isInvoice = stripos($subject, 'invoice') !== false;
        $isRepair = stripos($subject, 'repair update') !== false;
        if ($isInvoice && preg_match('/\binvoice\s+([A-Z0-9-]+)\s+has been finalized\./i', $body, $match)) {
            $rows[] = ['Invoice number', 'බිල්පත් අංකය', $match[1], null];
        }
        $lines = preg_split('/\R/u', $body) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') continue;
            if ($isInvoice && preg_match('/^Your invoice\s+[A-Z0-9-]+\s+has been finalized\.$/i', $line)) continue;
            if ($isInvoice && preg_match('/^Total:\s*(.+)$/i', $line, $match)) {
                $rows[] = ['Invoice total', 'බිල්පතේ මුළු මුදල', $match[1], null];
            } elseif ($isRepair && preg_match('/^Repair\s+([A-Z0-9-]+)$/i', $line, $match)) {
                $rows[] = ['Repair job number', 'වැඩ කාඩ්පත් අංකය', $match[1], null];
            } elseif ($isRepair && preg_match('/^Status:\s*(.+)$/i', $line, $match)) {
                $rows[] = ['Status', 'තත්ත්වය', $match[1], $statuses[strtolower(str_replace('_', ' ', $match[1]))] ?? null];
            } else {
                $rows[] = ['Details', 'විස්තර', $line, null];
            }
        }
        self::send(
            $delivery, $recipient, $subject,
            $isInvoice ? 'Invoice finalized' : ($isRepair ? 'Repair update' : 'Customer notification'),
            $isInvoice ? 'බිල්පත අවසන් කළා' : ($isRepair ? 'අලුත්වැඩියා යාවත්කාලීනය' : 'පාරිභෝගික දැනුම්දීම'),
            'Your CCS Solutions update is below.', 'ඔබගේ CCS Solutions යාවත්කාලීනය පහතින් බලන්න.',
            $rows, $attachment, $filename, $mimeType
        );
    }

    public static function send(
        CcsGmailDelivery $delivery,
        string $recipient,
        string $subject,
        string $title,
        string $titleSi,
        string $description,
        string $descriptionSi,
        array $rows,
        ?string $attachment = null,
        string $filename = "invoice.pdf",
        string $mimeType = "application/pdf"
    ): void {
        $contact = 'https://ccssolutions.lk/contact.html';
        $support = 'Questions? Contact our team through the website.';
        $supportSi = 'ප්‍රශ්නයක් තිබේ නම්, වෙබ් අඩවිය හරහා අප අමතන්න.';
        $notice = 'This is an automated email. Please do not reply.';
        $noticeSi = 'මෙය ස්වයංක්‍රීයව යවන ලද ඊමේල් පණිවිඩයකි. කරුණාකර මෙයට පිළිතුරු නොයවන්න.';

        $lines = [$title, $titleSi, '', $description, $descriptionSi, ''];
        foreach ($rows as [$label, $labelSi, $value, $valueSi]) {
            $lines[] = $label.' / '.$labelSi.': '.$value.($valueSi === null ? '' : ' / '.$valueSi);
        }
        array_push($lines, '', $support, $supportSi, $contact, '', $notice, $noticeSi);

        $html = view('ccs.emails.customer-notification', compact(
            'title', 'titleSi', 'description', 'descriptionSi', 'rows',
            'contact', 'support', 'supportSi', 'notice', 'noticeSi'
        ))->render();

        $delivery->send($recipient, $subject, implode("\n", $lines), attachment: $attachment, filename: $filename, mimeType: $mimeType, html: $html);
    }
}
