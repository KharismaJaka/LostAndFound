<?php

namespace App\Enums;

enum UserRole: string
{
    case User = 'user';
    case Satpam = 'satpam';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::User => 'Pengguna',
            self::Satpam => 'Satpam',
            self::Admin => 'Administrator',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::User => 'info',
            self::Satpam => 'warning',
            self::Admin => 'navy',
        };
    }
}
