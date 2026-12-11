<?php

namespace App\Http\Controllers;

use App\Enums\ItemLifecycleStatus;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use Illuminate\View\View;

class MapController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $locations = Location::query()->active()->orderBy('name')->get();

        $publicStatuses = [
            ItemLifecycleStatus::Searching->value => ItemLifecycleStatus::Searching->label(),
            ItemLifecycleStatus::Matched->value => ItemLifecycleStatus::Matched->label(),
            ItemLifecycleStatus::Resolved->value => ItemLifecycleStatus::Resolved->label(),
            ItemLifecycleStatus::Stored->value => ItemLifecycleStatus::Stored->label(),
            ItemLifecycleStatus::AwaitingPickup->value => ItemLifecycleStatus::AwaitingPickup->label(),
            ItemLifecycleStatus::HandedOver->value => ItemLifecycleStatus::HandedOver->label(),
            ItemLifecycleStatus::Returned->value => ItemLifecycleStatus::Returned->label(),
        ];

        $totalPublicCount = Item::query()->publicCatalog()->count();
        $mappedPublicCount = Item::query()->publicCatalog()->withCoordinates()->count();

        return view('map.index', compact(
            'categories',
            'locations',
            'publicStatuses',
            'totalPublicCount',
            'mappedPublicCount',
        ));
    }
}
