<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStorageLocationRequest;
use App\Http\Requests\Admin\UpdateStorageLocationRequest;
use App\Models\Location;
use App\Models\StorageLocation;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StorageLocationController extends Controller
{
    public function __construct(private ActivityLogService $activityLog) {}

    public function index(): View
    {
        $storageLocations = StorageLocation::query()
            ->with('location')
            ->withCount(['items', 'handovers'])
            ->orderBy('name')
            ->paginate(15);

        $locations = Location::query()->active()->orderBy('name')->get();

        return view('admin.storage-locations.index', compact('storageLocations', 'locations'));
    }

    public function store(StoreStorageLocationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $storage = StorageLocation::create([
            'name' => $data['name'],
            'location_id' => $data['location_id'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->activityLog->log($request->user(), 'storage_location.created', $storage, "Admin menambah lokasi penyimpanan \"{$storage->name}\".");

        return back()->with('success', 'Lokasi penyimpanan berhasil ditambahkan.');
    }

    public function update(UpdateStorageLocationRequest $request, StorageLocation $storageLocation): RedirectResponse
    {
        $data = $request->validated();
        $storageLocation->update([
            'name' => $data['name'],
            'location_id' => $data['location_id'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->activityLog->log($request->user(), 'storage_location.updated', $storageLocation, "Admin memperbarui lokasi penyimpanan \"{$storageLocation->name}\".");

        return back()->with('success', 'Lokasi penyimpanan berhasil diperbarui.');
    }

    public function destroy(StorageLocation $storageLocation): RedirectResponse
    {
        if ($storageLocation->items()->exists() || $storageLocation->handovers()->exists()) {
            return back()->with('error', 'Lokasi penyimpanan tidak dapat dihapus karena masih memiliki riwayat barang/serah terima.');
        }

        $name = $storageLocation->name;
        $storageLocation->delete();

        $this->activityLog->log(auth()->user(), 'storage_location.deleted', null, "Admin menghapus lokasi penyimpanan \"{$name}\".");

        return back()->with('success', 'Lokasi penyimpanan berhasil dihapus.');
    }
}
