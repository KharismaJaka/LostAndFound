<?php

namespace App\Notifications;

use App\Models\Handover;

class HandoverDisputeResolvedNotification extends AppDatabaseNotification
{
    public function __construct(public Handover $handover) {}

    protected function payload(): array
    {
        return [
            'title' => 'Kendala Serah Terima Ditindaklanjuti — Mohon Konfirmasi Ulang',
            'message' => "Satpam menindaklanjuti kendala pada barang \"{$this->handover->item->name}\": {$this->handover->dispute_resolution_notes}. Silakan konfirmasi kembali apabila barang sudah diterima.",
            'url' => route('user.claims.show', $this->handover->claim_id, false),
            'category' => 'handover',
            'handover_id' => $this->handover->id,
            'claim_id' => $this->handover->claim_id,
        ];
    }
}
