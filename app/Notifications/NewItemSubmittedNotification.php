<?php

namespace App\Notifications;

use App\Models\Item;

class NewItemSubmittedNotification extends AppDatabaseNotification
{
    public function __construct(public Item $item) {}

    protected function payload(): array
    {
        return [
            'title' => 'Laporan Barang Baru Menunggu Verifikasi',
            'message' => "{$this->item->type->label()}: \"{$this->item->name}\" perlu diperiksa.",
            'url' => route('satpam.verifications.index', [], false),
            'category' => 'item',
            'item_id' => $this->item->id,
        ];
    }
}
