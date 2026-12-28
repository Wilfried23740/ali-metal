<?php

namespace App\Enums;

enum Availability: string
{
    case InStock = 'in_stock';
    case OnOrder = 'on_order';

    public function label(): string
    {
        return match ($this) {
            self::InStock => 'En stock',
            self::OnOrder => 'Sur commande',
        };
    }

    /** Ton du composant ui/badge. */
    public function tone(): string
    {
        return $this === self::InStock ? 'success' : 'info';
    }
}
