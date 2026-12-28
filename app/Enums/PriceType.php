<?php

namespace App\Enums;

enum PriceType: string
{
    case Fixed = 'fixed';
    case From = 'from';
    case OnRequest = 'on_request';

    public function label(): string
    {
        return match ($this) {
            self::Fixed => 'Prix fixe',
            self::From => 'À partir de',
            self::OnRequest => 'Prix sur demande',
        };
    }
}
