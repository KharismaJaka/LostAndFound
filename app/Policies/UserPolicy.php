<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function manage(User $user): bool
    {
        return $user->isActive() && $user->isAdmin();
    }

    public function verify(User $user, User $target): bool
    {
        return $user->isActive() && $user->isAdmin() && $target->isUser();
    }
}
