<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Services\StatisticsService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private StatisticsService $statistics) {}

    public function index(): View
    {
        $stats = $this->statistics->publicSummary();

        $recentItems = Item::query()
            ->with(['category', 'location', 'images'])
            ->publicCatalog()
            ->latest('created_at')
            ->latest('id')
            ->take(6)
            ->get();

        $categories = Category::query()->orderBy('name')->get();
        $locations = Location::query()->active()->orderBy('name')->get();

        return view('welcome', compact('stats', 'recentItems', 'categories', 'locations'));
    }
}
