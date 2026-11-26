<?php

namespace App\Enums;

enum KategoriKontestan: string
{
    case KAKANG = 'Kakang';
    case SENDUK = 'Senduk';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
