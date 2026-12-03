<?php

namespace App\Notifications;

use App\Models\Handover;

class HandoverRecordedNotification extends AppDatabaseNotification
{
    public function __construct(public Handover $handover) {}

    protected function payload(): array
    {
        return [
            'title' => 'Barang Telah Diserahkan — Konfirmasi Penerimaan Diperlukan',
            'message' => "Satpam telah menyerahkan \"{$this->handover->item->name}\". Silakan konfirmasi bahwa barang sudah Anda terima.",
            'url' => route('user.claims.show', $this->handover->claim_id, false),
            'category' => 'handover',
            'claim_id' => $this->handover->claim_id,
        ];
    }
}
