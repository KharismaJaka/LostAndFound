<?php

namespace App\Notifications;

use App\Models\Item;

class ItemReceivedNotification extends AppDatabaseNotification
{
    public function __construct(public Item $item) {}

    protected function payload(): array
    {
        $storageName = $this->item->storageLocation?->name ?? 'Pos Satpam';

        return [
            'title' => 'Barang Temuan Telah Diterima Satpam',
            'message' => "Barang \"{$this->item->name}\" ({$this->item->inventory_code}) telah diterima dan disimpan di {$storageName}.",
            'url' => route('items.show', $this->item, false),
            'category' => 'item',
            'item_id' => $this->item->id,
        ];
    }
}
