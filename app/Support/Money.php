<?php

namespace App\Support;

final class Money
{
    /** Montant en francs CFA, avec des espaces insécables. */
    public static function format(int $amount): string
    {
        return number_format($amount, 0, ',', "\u{202F}")."\u{00A0}FCFA";
    }

    /** Quantité sans zéros inutiles : 2 ou 2,5. */
    public static function quantity(float|int $quantity): string
    {
        return rtrim(rtrim(number_format($quantity, 2, ',', "\u{202F}"), '0'), ',');
    }
}
