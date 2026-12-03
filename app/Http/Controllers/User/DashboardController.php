<?php

namespace App\Http\Controllers\User;

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $myReportsCount = Item::query()->where('user_id', $user->id)->count();
        $myActiveLostCount = Item::query()
            ->where('user_id', $user->id)
            ->where('type', ItemType::Lost->value)
            ->whereIn('lifecycle_status', [ItemLifecycleStatus::Searching->value, ItemLifecycleStatus::Matched->value])
            ->count();

        $myClaimsCount = Claim::query()->where('user_id', $user->id)->count();
        $processingClaimsCount = Claim::query()
            ->where('user_id', $user->id)
            ->whereIn('status', [ClaimStatus::Pending->value, ClaimStatus::Approved->value])
            ->count();

        $myLostItems = Item::query()
            ->where('user_id', $user->id)
            ->where('type', ItemType::Lost->value)
            ->where('lifecycle_status', ItemLifecycleStatus::Searching->value)
            ->get(['id', 'category_id', 'location_id']);

        $recommendedFoundItems = collect();
        if ($myLostItems->isNotEmpty()) {
            $categoryIds = $myLostItems->pluck('category_id')->unique()->all();
            $locationIds = $myLostItems->pluck('location_id')->unique()->all();

            $recommendedFoundItems = Item::query()
                ->with(['category', 'location', 'images'])
                ->availableForClaim()
                ->where('user_id', '!=', $user->id)
                ->where(function ($query) use ($categoryIds, $locationIds): void {
                    $query->whereIn('category_id', $categoryIds)
                        ->orWhereIn('location_id', $locationIds);
                })
                ->latest()
                ->take(4)
                ->get();
        }

        if ($recommendedFoundItems->isEmpty()) {
            $recommendedFoundItems = Item::query()
                ->with(['category', 'location', 'images'])
                ->availableForClaim()
                ->where('user_id', '!=', $user->id)
                ->latest()
                ->take(4)
                ->get();
        }

        $recentReports = Item::query()
            ->with(['category', 'location'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(4)
            ->get();

        $recentClaims = Claim::query()
            ->with(['item.category', 'handover'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(4)
            ->get();

        $notifications = $user->notifications()->latest()->take(5)->get();
        $recentActivities = ActivityLog::query()
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'myReportsCount',
            'myActiveLostCount',
            'myClaimsCount',
            'processingClaimsCount',
            'recommendedFoundItems',
            'recentReports',
            'recentClaims',
            'notifications',
            'recentActivities',
        ));
    }
}
