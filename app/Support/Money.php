<?php

namespace App\Support;

use InvalidArgumentException;

final class Money
{
    public const SCALE = 2;

    public static function normalize(string|int|float|null $value): string
    {
        if ($value === null || $value === '') {
            return '0.00';
        }

        if (is_string($value)) {
            $clean = str_replace([',', ' ', '₹'], '', trim($value));
            if ($clean === '' || ! is_numeric($clean)) {
                throw new InvalidArgumentException("Invalid monetary value: {$value}");
            }
            return bcadd($clean, '0', self::SCALE);
        }

        return bcadd(number_format((float) $value, 6, '.', ''), '0', self::SCALE);
    }

    public static function add(string|int|float|null $a, string|int|float|null $b): string
    {
        return bcadd(self::normalize($a), self::normalize($b), self::SCALE);
    }

    public static function sub(string|int|float|null $a, string|int|float|null $b): string
    {
        return bcsub(self::normalize($a), self::normalize($b), self::SCALE);
    }

    public static function mul(string|int|float|null $a, string|int|float|null $b): string
    {
        return bcmul(self::normalize($a), self::normalize($b), self::SCALE);
    }

    public static function cmp(string|int|float|null $a, string|int|float|null $b): int
    {
        return bccomp(self::normalize($a), self::normalize($b), self::SCALE);
    }

    public static function isZero(string|int|float|null $a): bool
    {
        return self::cmp($a, '0') === 0;
    }

    public static function isPositive(string|int|float|null $a): bool
    {
        return self::cmp($a, '0') === 1;
    }

    public static function equals(string|int|float|null $a, string|int|float|null $b): bool
    {
        return self::cmp($a, $b) === 0;
    }

    public static function format(string|int|float|null $value, bool $withSymbol = true): string
    {
        $num = (float) self::normalize($value);
        $negative = $num < 0;
        $abs = abs($num);

        // Indian numbering format (e.g., 1,23,456.78)
        $parts = explode('.', number_format($abs, 2, '.', ''));
        $intPart = $parts[0];
        $decPart = $parts[1] ?? '00';

        if (strlen($intPart) > 3) {
            $lastThree = substr($intPart, -3);
            $rest = substr($intPart, 0, -3);
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $formatted = $rest . ',' . $lastThree . '.' . $decPart;
        } else {
            $formatted = $intPart . '.' . $decPart;
        }

        $symbol = '';
        if ($withSymbol) {
            $symbol = (function_exists('app') && app()->bound('config'))
                ? config('csc.currency_symbol', '₹')
                : '₹';
        }

        return ($negative ? '-' : '') . $symbol . $formatted;
    }
}
