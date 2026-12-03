<?php

namespace App\Policies;

use App\Enums\ItemLifecycleStatus;
use App\Enums\VerificationStatus;
use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    public function view(?User $user, Item $item): bool
    {
        $isPublic = $item->verification_status === VerificationStatus::Approved
            && (
                ($item->isLost() && in_array($item->lifecycle_status, [ItemLifecycleStatus::Searching, ItemLifecycleStatus::Matched, ItemLifecycleStatus::Resolved], true))
                || ($item->isFound() && in_array($item->lifecycle_status, [ItemLifecycleStatus::Stored, ItemLifecycleStatus::AwaitingPickup, ItemLifecycleStatus::HandedOver, ItemLifecycleStatus::Returned], true))
            );

        if ($isPublic) {
            return true;
        }

        if (! $user || ! $user->isActive()) {
            return false;
        }

        return $user->isSatpam() || $user->isAdmin() || $item->user_id === $user->id;
    }

    public function viewSecretDetails(User $user, Item $item): bool
    {
        return $user->isSatpam() || $user->isAdmin() || $item->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isActive() && ($user->isUser() || $user->isSatpam());
    }

    public function update(User $user, Item $item): bool
    {
        return $user->isActive()
            && $item->user_id === $user->id
            && $item->isEditableByOwner();
    }

    public function cancel(User $user, Item $item): bool
    {
        return $user->isActive()
            && $item->user_id === $user->id
            && $item->isCancellableByOwner();
    }

    public function verify(User $user, Item $item): bool
    {
        return $user->isActive()
            && $user->isSatpam()
            && $item->verification_status === VerificationStatus::Pending
            && ! $item->isCancelled();
    }

    public function receive(User $user, Item $item): bool
    {
        return $user->isActive()
            && $user->isSatpam()
            && $item->isFound()
            && $item->verification_status === VerificationStatus::Approved
            && $item->lifecycle_status === ItemLifecycleStatus::AwaitingDeposit;
    }
}
