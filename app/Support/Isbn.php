<?php

namespace App\Support;

final class Isbn
{
    public static function normalize(?string $isbn): ?string
    {
        if ($isbn === null) {
            return null;
        }

        $normalized = strtoupper(preg_replace('/[^0-9X]/i', '', trim($isbn)) ?? '');

        return $normalized === '' ? null : $normalized;
    }

    public static function isValid(?string $isbn): bool
    {
        $isbn = self::normalize($isbn);

        if ($isbn === null) {
            return false;
        }

        if (strlen($isbn) === 10) {
            if (! preg_match('/^\d{9}[\dX]$/', $isbn)) {
                return false;
            }

            $sum = 0;
            for ($i = 0; $i < 10; $i++) {
                $digit = $isbn[$i] === 'X' ? 10 : (int) $isbn[$i];
                $sum += (10 - $i) * $digit;
            }

            return $sum % 11 === 0;
        }

        if (strlen($isbn) === 13 && ctype_digit($isbn)) {
            $sum = 0;
            for ($i = 0; $i < 13; $i++) {
                $sum += ($i % 2 === 0 ? 1 : 3) * (int) $isbn[$i];
            }

            return $sum % 10 === 0;
        }

        return false;
    }
}
