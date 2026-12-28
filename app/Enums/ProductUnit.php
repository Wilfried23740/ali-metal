<?php

namespace App\Enums;

enum ProductUnit: string
{
    case Piece = 'piece';
    case Bar = 'bar';
    case Metre = 'metre';
    case SquareMetre = 'm2';
    case Sheet = 'sheet';
    case Roll = 'roll';
    case Box = 'box';
    case Cartridge = 'cartridge';
    case Kilogram = 'kg';

    public function label(): string
    {
        return match ($this) {
            self::Piece => 'pièce',
            self::Bar => 'barre',
            self::Metre => 'mètre',
            self::SquareMetre => 'm²',
            self::Sheet => 'feuille',
            self::Roll => 'rouleau',
            self::Box => 'boîte',
            self::Cartridge => 'cartouche',
            self::Kilogram => 'kg',
        };
    }

    /** Vendu au détail : la quantité peut avoir des décimales. */
    public function isDivisible(): bool
    {
        return in_array($this, [self::Metre, self::SquareMetre, self::Kilogram], true);
    }
}
