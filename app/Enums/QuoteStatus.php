<?php

namespace App\Enums;

enum QuoteStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case QuoteSent = 'quote_sent';
    case Completed = 'completed';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Nouvelle',
            self::InProgress => 'En cours de traitement',
            self::QuoteSent => 'Devis envoyé',
            self::Completed => 'Terminée',
            self::Archived => 'Archivée',
        };
    }

    /** Ton du composant ui/badge. */
    public function tone(): string
    {
        return match ($this) {
            self::New => 'new',
            self::InProgress => 'dark',
            self::QuoteSent => 'info',
            self::Completed => 'success',
            self::Archived => 'neutral',
        };
    }
}
