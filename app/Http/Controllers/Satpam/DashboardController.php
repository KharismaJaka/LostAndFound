<?php

namespace App\Http\Controllers\Satpam;

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Claim;
use App\Models\Handover;
use App\Models\Item;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = [
            'pending_verifications' => Item::query()->where('verification_status', VerificationStatus::Pending->value)->count(),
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
            'awaiting_pickup' => Claim::query()->where('status', ClaimStatus::Approved->value)
                ->whereHas('item', fn ($q) => $q->where('lifecycle_status', ItemLifecycleStatus::AwaitingPickup->value))
                ->count(),
            'unconfirmed_handovers' => Handover::query()->whereNull('recipient_confirmed_at')->count(),
        ];

        $pendingVerifications = Item::query()
            ->with(['user', 'category', 'location'])
            ->where('verification_status', VerificationStatus::Pending->value)
            ->latest()
            ->take(5)
            ->get();

        $pendingClaims = Claim::query()
            ->with(['item.storageLocation', 'user'])
            ->where('status', ClaimStatus::Pending->value)
            ->latest()
            ->take(5)
            ->get();

        $awaitingPickups = Claim::query()
            ->with(['item.storageLocation', 'user'])
            ->where('status', ClaimStatus::Approved->value)
            ->whereHas('item', fn ($q) => $q->where('lifecycle_status', ItemLifecycleStatus::AwaitingPickup->value))
            ->latest()
            ->take(5)
            ->get();

        $recentActivities = ActivityLog::query()
            ->with('user')
            ->latest()
            ->take(6)
            ->get();

        return view('satpam.dashboard', compact(
            'counts',
            'pendingVerifications',
            'pendingClaims',
            'awaitingPickups',
            'recentActivities',
        ));
    }
}
