<?php

namespace App\Notifications;

use App\Models\User;

class NewRegistrationNotification extends AppDatabaseNotification
{
    public function __construct(public User $registeredUser) {}

    protected function payload(): array
    {
        return [
            'title' => 'Pendaftaran Pengguna Baru',
            'message' => "{$this->registeredUser->name} ({$this->registeredUser->email}) menunggu verifikasi akun.",
            'url' => route('admin.users.verifications', [], false),
            'category' => 'account',
            'user_id' => $this->registeredUser->id,
        ];
    }
}
