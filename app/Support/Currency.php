<?php

namespace App\Support;

class Currency
{
    public static function format(int|float|null $amount, string $symbol = '€'): string
    {
        $value = $amount ?? 0;

        return $symbol . number_format($value / 100, 2, '.', ',');
    }
}
