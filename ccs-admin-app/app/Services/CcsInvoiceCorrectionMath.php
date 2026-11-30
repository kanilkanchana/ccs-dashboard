<?php
namespace App\Services;

use InvalidArgumentException;

/** Fixed-point invoice corrections. Quantity is stored to two decimal places. */
final class CcsInvoiceCorrectionMath
{
    public const MAX_CENTS = 999999999999;

    public static function cents($value): int
    {
        if (!is_string($value) && !is_int($value) && !is_float($value)) throw new InvalidArgumentException('Invalid amount.');
        $s = (string)$value;
        if (!preg_match('/^(-?)(\d{1,10})(?:\.(\d{1,2}))?$/D', $s, $m)) throw new InvalidArgumentException('Enter a valid amount with at most two decimal places.');
        $n = (int)$m[2] * 100 + (int)str_pad($m[3] ?? '', 2, '0');
        if ($n > self::MAX_CENTS) throw new InvalidArgumentException('Amount is too large.');
        return $m[1] === '-' ? -$n : $n;
    }

    public static function decimal(int $cents): string
    {
        $n = abs($cents);
        return ($cents < 0 ? '-' : '').intdiv($n, 100).'.'.str_pad((string)($n % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function lineTotal(int $quantityHundredths, int $unitPrice): int
    {
        if ($quantityHundredths <= 0 || $unitPrice < 0 || $unitPrice > self::MAX_CENTS) throw new InvalidArgumentException('Invalid quantity or unit price.');
        // Prevent overflow before multiplication and enforce the DECIMAL(12,2) limit.
        if ($unitPrice && $quantityHundredths > intdiv(self::MAX_CENTS * 100, $unitPrice)) throw new InvalidArgumentException('Line total is too large.');
        return intdiv($quantityHundredths * $unitPrice + 50, 100);
    }

    public static function totals(int $subtotal, int $oldLine, int $newLine, int $discount, int $tax, int $oldTotal, int $paid): array
    {
        if ($tax !== 0) throw new InvalidArgumentException('Tax-bearing invoices require a separate accounting correction.');
        if (min($subtotal,$oldLine,$newLine,$discount,$oldTotal,$paid) < 0 || $oldLine > $subtotal || $discount > $subtotal || $oldTotal !== $subtotal - $discount || $paid > $oldTotal) throw new InvalidArgumentException('Invoice totals or payments are inconsistent. Owner reconciliation required.');
        $newSubtotal = $subtotal - $oldLine + $newLine;
        if ($newSubtotal < $discount || $newSubtotal > self::MAX_CENTS) throw new InvalidArgumentException('The corrected subtotal cannot be below the existing discount or above the invoice limit.');
        $total = $newSubtotal - $discount;
        $refund = max(0, $paid - $total);
        $newPaid = $paid - $refund;
        return ['subtotal'=>$newSubtotal,'total'=>$total,'difference'=>$total-$oldTotal,'refund'=>$refund,'paid'=>$newPaid,'due'=>$total-$newPaid,'status'=>$newPaid >= $total ? 'paid' : ($newPaid > 0 ? 'partially_paid' : 'issued')];
    }
}
