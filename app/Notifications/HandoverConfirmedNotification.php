<?php

namespace App\Notifications;

use App\Models\Handover;

class HandoverConfirmedNotification extends AppDatabaseNotification
{
    public function __construct(public Handover $handover) {}

    protected function payload(): array
    {
        return [
            'title' => 'Penerimaan Barang Dikonfirmasi — Proses Selesai',
            'message' => "{$this->handover->recipient->name} mengonfirmasi penerimaan barang \"{$this->handover->item->name}\".",
            'url' => route('satpam.handovers.index', [], false),
            'category' => 'handover',
            'handover_id' => $this->handover->id,
        ];
    }
}
