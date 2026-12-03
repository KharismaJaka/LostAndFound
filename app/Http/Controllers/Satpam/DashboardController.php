<?php

namespace App\Http\Controllers\Satpam;

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Claim;
use App\Models\Item;
use App\Services\StatisticsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private StatisticsService $statistics) {}

    public function index(): View
    {
        $counts = $this->statistics->satpamSummary();

        $pendingVerifications = Item::query()
            ->with(['user', 'category', 'location'])
            ->pendingVerification()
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
