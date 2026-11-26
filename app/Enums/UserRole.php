<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case PEMILIH = 'pemilih';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrator',
            self::PEMILIH => 'Pemilih',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
