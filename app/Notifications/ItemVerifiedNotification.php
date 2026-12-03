<?php

namespace App\Notifications;

use App\Enums\VerificationStatus;
use App\Models\Item;

class ItemVerifiedNotification extends AppDatabaseNotification
{
    public function __construct(public Item $item) {}

    protected function payload(): array
    {
        if ($this->item->verification_status === VerificationStatus::Approved) {
            $title = $this->item->isFound()
                ? 'Laporan Temuan Disetujui — Serahkan Barang ke Pos Satpam'
                : 'Laporan Kehilangan Disetujui';

            $message = $this->item->isFound()
                ? "Laporan temuan \"{$this->item->name}\" disetujui. Silakan serahkan barang ke Pos Satpam terdekat agar dapat disimpan dan diklaim pemiliknya."
                : "Laporan kehilangan \"{$this->item->name}\" telah diverifikasi dan dipublikasikan.";
        } else {
            $title = 'Laporan Barang Ditolak';
            $message = "Laporan \"{$this->item->name}\" ditolak. Alasan: ".($this->item->rejection_reason ?? '-');
        }

        return [
            'title' => $title,
            'message' => $message,
            'url' => route('items.show', $this->item, false),
            'category' => 'item',
            'item_id' => $this->item->id,
        ];
    }
}
