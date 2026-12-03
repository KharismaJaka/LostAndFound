<?php

namespace App\Policies;

use App\Enums\ClaimStatus;
use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Models\Item;
use App\Models\User;

class ClaimPolicy
{
    public function view(User $user, Claim $claim): bool
    {
        return $user->isActive()
            && ($claim->user_id === $user->id || $user->isSatpam() || $user->isAdmin());
    }

    public function create(User $user, Item $item): bool
    {
        return $user->isActive()
            && $user->isUser()
            && $item->user_id !== $user->id
            && $item->isAvailableForClaim();
    }

    public function review(User $user, Claim $claim): bool
    {
        return $user->isActive()
            && $user->isSatpam()
            && $claim->status === ClaimStatus::Pending;
    }

    public function cancel(User $user, Claim $claim): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isUser()) {
            return $claim->user_id === $user->id && $claim->status === ClaimStatus::Pending;
        }

        return $user->isSatpam() && in_array($claim->status, [ClaimStatus::Pending, ClaimStatus::Approved], true);
    }

    public function handover(User $user, Claim $claim): bool
    {
        return $user->isActive()
            && $user->isSatpam()
            && $claim->status === ClaimStatus::Approved;
    }

    public function confirmReceipt(User $user, Claim $claim): bool
    {
        return $user->isActive()
            && $user->isUser()
            && $claim->user_id === $user->id
            && $claim->status === ClaimStatus::Approved;
    }

    public function downloadEvidence(User $user, ClaimEvidence $evidence): bool
    {
        $evidence->loadMissing('claim');

        return $this->view($user, $evidence->claim);
    }
}
