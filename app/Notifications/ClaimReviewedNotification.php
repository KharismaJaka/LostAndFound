<?php

namespace App\Notifications;

use App\Enums\ClaimStatus;
use App\Models\Claim;

class ClaimReviewedNotification extends AppDatabaseNotification
{
    public function __construct(public Claim $claim) {}

    protected function payload(): array
    {
        if ($this->claim->status === ClaimStatus::Approved) {
            $title = 'Klaim Disetujui — Barang Siap Diambil';
            $message = "Klaim Anda atas \"{$this->claim->item->name}\" disetujui. Info pengambilan: ".($this->claim->pickup_information ?? 'Hubungi Pos Satpam');
        } elseif ($this->claim->status === ClaimStatus::Cancelled) {
            $title = 'Persetujuan Klaim Dibatalkan';
            $message = "Klaim atas \"{$this->claim->item->name}\" telah dibatalkan.";
        } else {
            $title = 'Klaim Ditolak';
            $message = "Klaim Anda atas \"{$this->claim->item->name}\" ditolak. Alasan: ".($this->claim->rejection_reason ?? '-');
        }

        return [
            'title' => $title,
            'message' => $message,
            'url' => route('user.claims.show', $this->claim, false),
            'category' => 'claim',
            'claim_id' => $this->claim->id,
        ];
    }
}
