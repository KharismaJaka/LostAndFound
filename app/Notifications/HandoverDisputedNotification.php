<?php

namespace App\Notifications;

use App\Models\Handover;

class HandoverDisputedNotification extends AppDatabaseNotification
{
    public function __construct(public Handover $handover) {}

    protected function payload(): array
    {
        return [
            'title' => 'Laporan Kendala Serah Terima',
            'message' => "{$this->handover->recipient->name} melaporkan kendala pada serah terima \"{$this->handover->item->name}\": {$this->handover->dispute_reason}",
            'url' => route('satpam.handovers.index', [], false),
            'category' => 'handover',
            'handover_id' => $this->handover->id,
        ];
    }
}
