<?php

namespace App\Support;

final class PhoneNumber
{
    /**
     * Strip all non-digit characters.
     */
    public static function digits(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? '';
    }

    /**
     * Canonical local mobile key: last 10 significant digits.
     * Handles common Pakistan formats (+92 / 92 / leading 0).
     */
    public static function normalize(string $phone): ?string
    {
        $digits = self::digits($phone);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '92') && strlen($digits) >= 12) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0') && strlen($digits) >= 11) {
            $digits = ltrim($digits, '0');
        }

        if (strlen($digits) < 10) {
            return null;
        }

        return substr($digits, -10);
    }

    public static function isComplete(string $phone): bool
    {
        return self::normalize($phone) !== null;
    }

    public static function matches(string $stored, string $input): bool
    {
        $a = self::normalize($stored);
        $b = self::normalize($input);

        return $a !== null && $b !== null && hash_equals($a, $b);
    }
}
