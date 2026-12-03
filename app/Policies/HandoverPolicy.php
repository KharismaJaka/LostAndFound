<?php

namespace App\Policies;

use App\Models\Handover;
use App\Models\User;

class HandoverPolicy
{
    public function resolveDispute(User $user, Handover $handover): bool
    {
        return $user->isActive()
            && $user->isSatpam()
            && $handover->isDisputed();
    }
}
