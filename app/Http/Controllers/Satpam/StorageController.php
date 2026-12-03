<?php

namespace App\Http\Controllers\Satpam;

use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Item\ReceiveItemRequest;
use App\Http\Requests\Item\StoreItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\StorageLocation;
use App\Services\ItemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorageController extends Controller
{
    public function __construct(private ItemService $itemService) {}

    public function awaitingDeposit(): View
    {
        $items = Item::query()
            ->with(['user', 'category', 'location', 'images'])
            ->where('type', ItemType::Found->value)
            ->where('verification_status', VerificationStatus::Approved->value)
            ->where('lifecycle_status', ItemLifecycleStatus::AwaitingDeposit->value)
            ->latest('verified_at')
            ->paginate(12);

        $storageLocations = StorageLocation::query()->active()->with('location')->orderBy('name')->get();

        return view('satpam.storage.awaiting', compact('items', 'storageLocations'));
    }

    public function index(Request $request): View
    {
        $storageId = $request->integer('storage_location_id');
        $lifecycle = $request->query('lifecycle_status');

        $query = Item::query()
            ->with(['user', 'category', 'location', 'storageLocation', 'receiver', 'images'])
            ->where('type', ItemType::Found->value)
            ->whereIn('lifecycle_status', [
                ItemLifecycleStatus::Stored->value,
                ItemLifecycleStatus::AwaitingPickup->value,
                ItemLifecycleStatus::HandedOver->value,
            ]);

        if ($storageId) {
            $query->where('storage_location_id', $storageId);
        }

        if (in_array($lifecycle, [ItemLifecycleStatus::Stored->value, ItemLifecycleStatus::AwaitingPickup->value, ItemLifecycleStatus::HandedOver->value], true)) {
            $query->where('lifecycle_status', $lifecycle);
        }

        $items = $query->latest('received_at')->paginate(12)->withQueryString();
        $storageLocations = StorageLocation::query()->active()->orderBy('name')->get();

        return view('satpam.storage.index', compact('items', 'storageLocations', 'storageId', 'lifecycle'));
    }

    public function receive(ReceiveItemRequest $request, Item $item): RedirectResponse
    {
        $this->itemService->receivePhysicalItem(
            $item,
            $request->user(),
            (int) $request->validated('storage_location_id'),
            $request->validated('inventory_code'),
        );

        return redirect()->route('satpam.storage.index')
            ->with('success', 'Penerimaan fisik barang berhasil dicatat. Barang kini tersedia untuk diklaim.');
    }

    public function createFound(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $locations = Location::query()->active()->orderBy('name')->get();
        $storageLocations = StorageLocation::query()->active()->orderBy('name')->get();

        return view('satpam.storage.create-found', compact('categories', 'locations', 'storageLocations'));
    }

    public function storeFound(StoreItemRequest $request): RedirectResponse
    {
        $item = $this->itemService->createReport(
            $request->user(),
            $request->validated(),
            $request->file('images', []),
        );

        return redirect()->route('satpam.storage.index')
            ->with('success', "Laporan penemuan \"{$item->name}\" berhasil dicatat.");
    }
}
