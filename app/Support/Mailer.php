<?php

namespace App\Support;

final class Mailer
{
    /** Faux tant que les emails sont seulement écrits dans un journal. */
    public static function isConfigured(): bool
    {
        return ! in_array(config('mail.default'), [null, 'log', 'array'], true);
    }
}
