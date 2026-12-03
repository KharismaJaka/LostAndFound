<?php

namespace App\Notifications;

use App\Models\Item;

class NewItemSubmittedNotification extends AppDatabaseNotification
{
    public function __construct(
        public Item $item,
        public bool $isRevision = false,
    ) {}

    protected function payload(): array
    {
        $title = $this->isRevision
            ? 'Laporan Diperbarui — Memerlukan Verifikasi Ulang'
            : 'Laporan Barang Baru Menunggu Verifikasi';

        $message = $this->isRevision
            ? "{$this->item->type->label()} \"{$this->item->name}\" diubah oleh pelapor dan perlu diperiksa kembali."
            : "{$this->item->type->label()}: \"{$this->item->name}\" perlu diperiksa.";

        return [
            'title' => $title,
            'message' => $message,
            'url' => route('satpam.verifications.show', $this->item, false),
            'category' => 'item',
            'item_id' => $this->item->id,
        ];
    }
}
