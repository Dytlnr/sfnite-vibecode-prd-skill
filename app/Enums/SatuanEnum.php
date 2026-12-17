<?php

namespace App\Enums;

enum SatuanEnum: string
{
    case PCS = 'pcs';
    case LUSIN = 'lusin';
    case KODI = 'kodi';
    case PASANG = 'pasang';
    case DUS = 'dus';
    case METER = 'meter';
    case GULUNG = 'gulung';
    case KILOGRAM = 'kg';

    public function label(): string
    {
        return match ($this) {
            self::PCS => 'Pcs',
            self::LUSIN => 'Lusin',
            self::KODI => 'Kodi',
            self::PASANG => 'Pasang',
            self::DUS => 'Dus',
            self::METER => 'Meter',
            self::GULUNG => 'Gulungan',
            self::KILOGRAM => 'Kg',
        };
    }

    public function batasStokMenipis(): int
    {
        return $this === self::GULUNG ? 1 : 5;
    }
}
