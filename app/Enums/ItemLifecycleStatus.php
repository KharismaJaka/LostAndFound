<?php

namespace App\Enums;

enum ItemLifecycleStatus: string
{
    case Searching = 'searching';
    case Matched = 'matched';
    case Resolved = 'resolved';
    case AwaitingDeposit = 'awaiting_deposit';
    case Stored = 'stored';
    case AwaitingPickup = 'awaiting_pickup';
    case HandedOver = 'handed_over';
    case Returned = 'returned';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Searching => 'Sedang Dicari',
            self::Matched => 'Cocok dengan Temuan',
            self::Resolved => 'Selesai / Ditemukan',
            self::AwaitingDeposit => 'Menunggu Penyerahan ke Pos',
            self::Stored => 'Tersedia untuk Diklaim',
            self::AwaitingPickup => 'Menunggu Pengambilan',
            self::HandedOver => 'Telah Diserahkan (Menunggu Konfirmasi)',
            self::Returned => 'Telah Dikembalikan',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Searching => 'info',
            self::Matched => 'warning',
            self::Resolved => 'success',
            self::AwaitingDeposit => 'warning',
            self::Stored => 'info',
            self::AwaitingPickup => 'warning',
            self::HandedOver => 'warning',
            self::Returned => 'success',
            self::Cancelled => 'neutral',
        };
    }

    /**
     * @return array<int, self>
     */
    public static function forLost(): array
    {
        return [
            self::Searching,
            self::Matched,
            self::Resolved,
            self::Cancelled,
        ];
    }

    /**
     * @return array<int, self>
     */
    public static function forFound(): array
    {
        return [
            self::AwaitingDeposit,
            self::Stored,
            self::AwaitingPickup,
            self::HandedOver,
            self::Returned,
            self::Cancelled,
        ];
    }
}
