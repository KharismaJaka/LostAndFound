<?php

namespace App\Notifications;

use App\Enums\AccountStatus;

class AccountStatusNotification extends AppDatabaseNotification
{
    public function __construct(
        public AccountStatus $status,
        public ?string $reason = null,
    ) {}

    protected function payload(): array
    {
        $title = match ($this->status) {
            AccountStatus::Active => 'Akun Disetujui',
            AccountStatus::Rejected => 'Pendaftaran Akun Ditolak',
            AccountStatus::Inactive => 'Akun Dinonaktifkan',
            AccountStatus::Pending => 'Status Akun Menunggu Verifikasi',
        };

        $message = match ($this->status) {
            AccountStatus::Active => 'Akun Anda telah diverifikasi oleh Admin dan kini aktif digunakan.',
            AccountStatus::Rejected => 'Pendaftaran akun Anda ditolak. Alasan: '.($this->reason ?? '-'),
            AccountStatus::Inactive => 'Akun Anda dinonaktifkan sementara oleh Admin.',
            AccountStatus::Pending => 'Akun Anda sedang menunggu verifikasi Admin.',
        };

        return [
            'title' => $title,
            'message' => $message,
            'url' => $this->status === AccountStatus::Active
                ? route('user.dashboard', [], false)
                : route('account.status', [], false),
            'category' => 'account',
        ];
    }
}
