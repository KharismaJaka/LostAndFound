<?php

namespace App\Enums;

enum ItemType: string
{
    case Lost = 'lost';
    case Found = 'found';

    public function label(): string
    {
        return match ($this) {
            self::Lost => 'Barang Hilang',
            self::Found => 'Barang Temuan',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Lost => 'warning',
            self::Found => 'info',
        };
    }
}
