<?php

namespace App\Support;

final class WhatsAppLink
{
    /** Lien vers une conversation, ou null si aucun numéro valable n'est configuré. */
    public static function for(?string $number, ?string $message = null): ?string
    {
        $digits = preg_replace('/^00/', '', preg_replace('/\D/', '', $number ?? ''));

        // Numéro camerounais saisi sans indicatif : 6XXXXXXXX ou 2XXXXXXXX.
        if (preg_match('/^[26]\d{8}$/', $digits)) {
            $digits = "237$digits";
        }

        if (! preg_match('/^[1-9]\d{9,14}$/', $digits)) {
            return null;
        }

        return "https://wa.me/$digits".($message ? '?text='.rawurlencode($message) : '');
    }
}
