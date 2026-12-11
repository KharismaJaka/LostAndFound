<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ItemType;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Item;
use App\Services\StatisticsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private StatisticsService $statistics) {}

    public function index(): View
    {
        $stats = $this->statistics->adminSummary();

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

        $topLostLocations = $this->statistics->topLostLocations();
        $mappedItemsCount = Item::query()->withCoordinates()->count();

        return view('admin.dashboard', compact(
            'stats',
            'categoryDistribution',
            'trendDays',
            'recentActivities',
            'topLostLocations',
            'mappedItemsCount',
        ));
    }
}
