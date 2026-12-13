<?php

namespace App\Enums;

enum Appreciation: int
{
    case TresFaible = 1;
    case Faible = 2;
    case Moyen = 3;
    case Bien = 4;
    case TresBien = 5;

    public function label(): string
    {
        return match ($this) {
            self::TresFaible => 'Très faible',
            self::Faible => 'Faible',
            self::Moyen => 'Moyen',
            self::Bien => 'Bien',
            self::TresBien => 'Très bien',
        };
    }
}
