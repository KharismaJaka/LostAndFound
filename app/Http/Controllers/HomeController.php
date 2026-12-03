<?php

namespace App\Http\Controllers;

use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $stats = [
            'lost' => Item::query()
                ->where('type', ItemType::Lost->value)
                ->where('verification_status', VerificationStatus::Approved->value)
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
            'returned' => Item::query()
                ->where(function ($query): void {
                    $query->where(function ($q): void {
                        $q->where('type', ItemType::Found->value)
                            ->where('lifecycle_status', ItemLifecycleStatus::Returned->value);
                    })->orWhere(function ($q): void {
                        $q->where('type', ItemType::Lost->value)
                            ->where('lifecycle_status', ItemLifecycleStatus::Resolved->value);
                    });
                })
                ->count(),
        ];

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
