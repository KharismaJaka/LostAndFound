<?php

namespace App\Notifications;

use App\Models\Claim;

class NewClaimSubmittedNotification extends AppDatabaseNotification
{
    public function __construct(public Claim $claim) {}

    protected function payload(): array
    {
        return [
            'title' => 'Pengajuan Klaim Baru',
            'message' => "{$this->claim->user->name} mengajukan klaim untuk barang \"{$this->claim->item->name}\".",
            'url' => route('satpam.claims.index', [], false),
            'category' => 'claim',
            'claim_id' => $this->claim->id,
        ];
    }
}
