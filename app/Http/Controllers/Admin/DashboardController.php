<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountStatus;
use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::query()->role(UserRole::User)->count(),
            'total_satpam' => User::query()->role(UserRole::Satpam)->count(),
            'pending_users' => User::query()->role(UserRole::User)->where('status', AccountStatus::Pending->value)->count(),
            'total_items' => Item::query()->count(),
            'lost_items' => Item::query()->where('type', ItemType::Lost->value)->count(),
            'found_items' => Item::query()->where('type', ItemType::Found->value)->count(),
            'active_claims' => Claim::query()->whereIn('status', [ClaimStatus::Pending->value, ClaimStatus::Approved->value])->count(),
            'returned_items' => Item::query()
                ->whereIn('lifecycle_status', [ItemLifecycleStatus::Returned->value, ItemLifecycleStatus::Resolved->value])
                ->count(),
        ];

        $resolutionRate = $stats['total_items'] > 0
            ? round(($stats['returned_items'] / $stats['total_items']) * 100, 1)
            : 0.0;

        $categoryDistribution = Category::query()
            ->withCount('items')
            ->orderByDesc('items_count')
            ->get();

        // Group last 14 days in PHP for clean cross-database (PostgreSQL & SQLite) compatibility
        $startDate = now()->subDays(13)->startOfDay();
        $recentItemsForTrend = Item::query()
            ->where('created_at', '>=', $startDate)
            ->get(['id', 'type', 'created_at']);

        $trendDays = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayItems = $recentItemsForTrend->filter(fn (Item $item) => $item->created_at->format('Y-m-d') === $date);

            $trendDays[] = [
                'date' => now()->subDays($i)->format('d M'),
                'lost' => $dayItems->where('type', ItemType::Lost)->count(),
                'found' => $dayItems->where('type', ItemType::Found)->count(),
            ];
        }

        $recentActivities = ActivityLog::query()
            ->with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'resolutionRate',
            'categoryDistribution',
            'trendDays',
            'recentActivities',
        ));
    }
}
