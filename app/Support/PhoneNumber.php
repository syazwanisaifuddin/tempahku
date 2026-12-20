<?php

namespace App\Support;

/**
 * Small helper for Malaysian phone numbers.
 *
 * Numbers are stored as digits in international format (e.g. "60123456789")
 * so that "012-345 6789", "+60 12-345 6789" and "60123456789" all match.
 */
final class PhoneNumber
{
    public static function normalize(string $input): string
    {
        $digits = preg_replace('/\D+/', '', $input) ?? '';

        if (str_starts_with($digits, '0')) {
            return '6'.$digits;
        }

        return $digits;
    }

    /**
     * A loose sanity check for Malaysian mobile and landline numbers.
     */
    public static function isValid(string $input): bool
    {
        return (bool) preg_match('/^60\d{8,10}$/', self::normalize($input));
    }

    /**
     * Human friendly local format, e.g. "012-345 6789".
     */
    public static function format(string $normalized): string
    {
        $local = str_starts_with($normalized, '60') ? '0'.substr($normalized, 2) : $normalized;

        if (preg_match('/^(01\d)(\d{3,4})(\d{4})$/', $local, $m)) {
            return "{$m[1]}-{$m[2]} {$m[3]}";
        }

        return $local;
    }
}
