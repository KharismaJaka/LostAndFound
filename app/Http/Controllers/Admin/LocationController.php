<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLocationRequest;
use App\Http\Requests\Admin\UpdateLocationRequest;
use App\Models\Location;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(private ActivityLogService $activityLog) {}

    public function index(): View
    {
        $locations = Location::query()
            ->withCount(['items', 'storageLocations'])
            ->orderBy('name')
            ->paginate(15);

        return view('admin.locations.index', compact('locations'));
    }

    public function store(StoreLocationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $location = Location::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->activityLog->log($request->user(), 'location.created', $location, "Admin menambah lokasi kampus \"{$location->name}\".");

        return back()->with('success', 'Lokasi kampus berhasil ditambahkan.');
    }

    public function update(UpdateLocationRequest $request, Location $location): RedirectResponse
    {
        $data = $request->validated();
        $location->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->activityLog->log($request->user(), 'location.updated', $location, "Admin memperbarui lokasi kampus \"{$location->name}\".");

        return back()->with('success', 'Lokasi kampus berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->items()->exists() || $location->storageLocations()->exists()) {
            return back()->with('error', 'Lokasi tidak dapat dihapus karena masih terkait dengan laporan atau pos penyimpanan.');
        }

        $name = $location->name;
        $location->delete();

        $this->activityLog->log(auth()->user(), 'location.deleted', null, "Admin menghapus lokasi kampus \"{$name}\".");

        return back()->with('success', 'Lokasi kampus berhasil dihapus.');
    }
}
