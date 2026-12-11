<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Claim;
use App\Models\Handover;
use App\Models\Item;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Collection;

class StatisticsService
{
    /**
     * Public landing page statistics (no double counting).
     *
     * @return array<string, int>
     */
    public function publicSummary(): array
    {
        return [
            'lost' => Item::query()
                ->where('type', ItemType::Lost->value)
                ->where('verification_status', VerificationStatus::Approved->value)
                ->where('lifecycle_status', '!=', ItemLifecycleStatus::Cancelled->value)
                ->count(),
            'found' => Item::query()
                ->where('type', ItemType::Found->value)
                ->where('verification_status', VerificationStatus::Approved->value)
                ->whereIn('lifecycle_status', [
                    ItemLifecycleStatus::Stored->value,
                    ItemLifecycleStatus::AwaitingPickup->value,
                    ItemLifecycleStatus::HandedOver->value,
                    ItemLifecycleStatus::Returned->value,
                ])
                ->count(),
            'returned_found_items' => Item::query()
                ->where('type', ItemType::Found->value)
                ->where('lifecycle_status', ItemLifecycleStatus::Returned->value)
                ->count(),
            'resolved_lost_items' => Item::query()
                ->where('type', ItemType::Lost->value)
                ->where('lifecycle_status', ItemLifecycleStatus::Resolved->value)
                ->count(),
        ];
    }

    /**
     * Admin overview statistics with separated resolution metrics.
     *
     * @return array<string, int|float>
     */
    public function adminSummary(): array
    {
        $foundItems = Item::query()->where('type', ItemType::Found->value)->count();
        $returnedFoundItems = Item::query()
            ->where('type', ItemType::Found->value)
            ->where('lifecycle_status', ItemLifecycleStatus::Returned->value)
            ->count();

        $resolvedLostItems = Item::query()
            ->where('type', ItemType::Lost->value)
            ->where('lifecycle_status', ItemLifecycleStatus::Resolved->value)
            ->count();

        $selfResolvedLostItems = Item::query()
            ->where('type', ItemType::Lost->value)
            ->where('lifecycle_status', ItemLifecycleStatus::Resolved->value)
            ->whereDoesntHave('linkedClaims', fn ($q) => $q->where('status', ClaimStatus::Completed->value))
            ->count();

        $completedClaims = Claim::query()
            ->where('status', ClaimStatus::Completed->value)
            ->count();

        return [
            'total_users' => User::query()->role(UserRole::User)->count(),
            'total_satpam' => User::query()->role(UserRole::Satpam)->count(),
            'pending_users' => User::query()->role(UserRole::User)->where('status', AccountStatus::Pending->value)->count(),
            'total_items' => Item::query()->count(),
            'lost_items' => Item::query()->where('type', ItemType::Lost->value)->count(),
            'found_items' => $foundItems,
            'active_claims' => Claim::query()->whereIn('status', [ClaimStatus::Pending->value, ClaimStatus::Approved->value])->count(),
            'completed_claims' => $completedClaims,
            'returned_found_items' => $returnedFoundItems,
            'resolved_lost_items' => $resolvedLostItems,
            'self_resolved_lost_items' => $selfResolvedLostItems,
            'matched_resolved_lost_items' => max(0, $resolvedLostItems - $selfResolvedLostItems),
            'disputed_handovers' => Handover::query()
                ->whereNotNull('disputed_at')
                ->whereNull('dispute_resolved_at')
                ->whereNull('recipient_confirmed_at')
                ->count(),
            'found_return_rate' => $foundItems > 0 ? round(($returnedFoundItems / $foundItems) * 100, 1) : 0.0,
        ];
    }

    /**
     * Satpam operational queue counts.
     *
     * @return array<string, int>
     */
    public function satpamSummary(): array
    {
        return [
            'pending_verifications' => Item::query()->pendingVerification()->count(),
            'awaiting_deposit' => Item::query()
                ->where('type', ItemType::Found->value)
                ->where('verification_status', VerificationStatus::Approved->value)
                ->where('lifecycle_status', ItemLifecycleStatus::AwaitingDeposit->value)
                ->count(),
            'stored_items' => Item::query()
                ->where('type', ItemType::Found->value)
                ->where('lifecycle_status', ItemLifecycleStatus::Stored->value)
                ->count(),
            'pending_claims' => Claim::query()->where('status', ClaimStatus::Pending->value)->count(),
            'awaiting_pickup' => Claim::query()
                ->where('status', ClaimStatus::Approved->value)
                ->whereHas('item', fn ($q) => $q->where('lifecycle_status', ItemLifecycleStatus::AwaitingPickup->value))
                ->count(),
            'unconfirmed_handovers' => Handover::query()->whereNull('recipient_confirmed_at')->count(),
            'disputed_handovers' => Handover::query()
                ->whereNotNull('disputed_at')
                ->whereNull('dispute_resolved_at')
                ->whereNull('recipient_confirmed_at')
                ->count(),
            'returned_found_items' => Item::query()
                ->where('type', ItemType::Found->value)
                ->where('lifecycle_status', ItemLifecycleStatus::Returned->value)
                ->count(),
            'completed_claims' => Claim::query()
                ->where('status', ClaimStatus::Completed->value)
                ->count(),
        ];
    }

    /**
     * Locations ordered by lost item frequency for Admin GIS analytics.
     *
     * @return Collection<int, array<string, int|string>>
     */
    public function topLostLocations(int $limit = 6): Collection
    {
        return Location::query()
            ->withCount([
                'items as lost_items_count' => fn ($q) => $q
                    ->where('type', ItemType::Lost->value)
                    ->where('lifecycle_status', '!=', ItemLifecycleStatus::Cancelled->value),
                'items as active_lost_count' => fn ($q) => $q
                    ->where('type', ItemType::Lost->value)
                    ->where('lifecycle_status', ItemLifecycleStatus::Searching->value),
                'items as found_items_count' => fn ($q) => $q
                    ->where('type', ItemType::Found->value)
                    ->where('lifecycle_status', '!=', ItemLifecycleStatus::Cancelled->value),
            ])
            ->get()
            ->filter(fn ($loc) => $loc->lost_items_count > 0 || $loc->found_items_count > 0)
            ->sortByDesc('lost_items_count')
            ->take($limit)
            ->values()
            ->map(fn ($loc) => [
                'id' => $loc->id,
                'name' => $loc->name,
                'lost_items_count' => (int) $loc->lost_items_count,
                'active_lost_count' => (int) $loc->active_lost_count,
                'found_items_count' => (int) $loc->found_items_count,
            ]);
    }
}
