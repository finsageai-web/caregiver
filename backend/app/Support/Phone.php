<?php

namespace App\Support;

/**
 * Bangladeshi mobile numbers. Accepts 01XXXXXXXXX, 8801XXXXXXXXX or +8801XXXXXXXXX
 * and normalises to E.164 (+8801XXXXXXXXX). Operator prefixes 013-019.
 */
final class Phone
{
    public static function normalize(?string $input): ?string
    {
        if ($input === null) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $input);

        if (preg_match('/^(?:880)?(1[3-9]\d{8})$/', $digits, $m)) {
            return '+880'.$m[1];
        }
        if (preg_match('/^0(1[3-9]\d{8})$/', $digits, $m)) {
            return '+880'.$m[1];
        }

        return null;
    }
}
