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
        if (!preg_match('/^([+-]?)(\d*)(?:\.(\d{0,2}))?$/D', $s, $m) || !preg_match('/\d/', $s) || strlen(ltrim($m[2], '0')) > 10) {
            throw new InvalidArgumentException('Enter a valid amount with at most two decimal places.');
        }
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

    public static function tax(int $netCents, int $rateBps): int
    {
        if ($netCents < 0 || $netCents > self::MAX_CENTS || $rateBps < 0 || $rateBps > 10000) {
            throw new InvalidArgumentException('Invalid invoice tax base or tax rate.');
        }
        return intdiv($netCents * $rateBps + 5000, 10000);
    }

    public static function totals(int $subtotal, int $oldLine, int $newLine, int $discount, int $tax, int $oldTotal, int $paid, ?int $rateBps = null): array
    {
        if ($rateBps === null && $tax !== 0) throw new InvalidArgumentException('This historical invoice has no recorded tax rate. Owner reconciliation is required.');
        if (min($subtotal,$oldLine,$newLine,$discount,$oldTotal,$paid) < 0 || $oldLine > $subtotal || $discount > $subtotal
            || $oldTotal !== $subtotal - $discount + $tax || $paid > $oldTotal
            || $tax !== self::tax($subtotal - $discount, $rateBps ?? 0)) throw new InvalidArgumentException('Invoice totals or payments are inconsistent. Owner reconciliation required.');
        $newSubtotal = $subtotal - $oldLine + $newLine;
        if ($newSubtotal < $discount || $newSubtotal > self::MAX_CENTS) throw new InvalidArgumentException('The corrected subtotal cannot be below the existing discount or above the invoice limit.');
        $newTax = self::tax($newSubtotal - $discount, $rateBps ?? 0);
        $total = $newSubtotal - $discount + $newTax;
        if ($total > self::MAX_CENTS) throw new InvalidArgumentException('The corrected total exceeds the invoice limit.');
        $refund = max(0, $paid - $total);
        $newPaid = $paid - $refund;
        return ['subtotal'=>$newSubtotal,'tax'=>$newTax,'total'=>$total,'difference'=>$total-$oldTotal,'refund'=>$refund,'paid'=>$newPaid,'due'=>$total-$newPaid,'status'=>$newPaid >= $total ? 'paid' : ($newPaid > 0 ? 'partially_paid' : 'issued')];
    }
}
