<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Item\StoreItemRequest;
use App\Http\Requests\Item\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ItemController extends Controller
{
    public function __construct(private ItemService $itemService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Item::query()
            ->with(['category', 'location', 'storageLocation', 'images', 'user'])
            ->publicCatalog();

        if ($search = trim((string) $request->query('q', ''))) {
            $needle = '%'.mb_strtolower($search).'%';
            $query->where(function (Builder $q) use ($needle): void {
                $q->whereRaw('LOWER(items.name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(items.description) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(COALESCE(items.location_detail, \'\')) LIKE ?', [$needle]);
            });
        }

        if ($type = $request->query('type')) {
            if (in_array($type, ['lost', 'found'], true)) {
                $query->where('type', $type);
            }
        }

        if ($categoryId = $request->integer('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($locationId = $request->integer('location_id')) {
            $query->where('location_id', $locationId);
        }

        if ($request->filled('date_from')) {
            $request->validate(['date_from' => ['date_format:Y-m-d']]);
            $query->whereDate('event_date', '>=', $request->query('date_from'));
        }

        if ($request->filled('date_to')) {
            $request->validate(['date_to' => ['date_format:Y-m-d']]);
            $query->whereDate('event_date', '<=', $request->query('date_to'));
        }

        if ($request->filled('lat') || $request->filled('lng') || $request->filled('radius')) {
            $validatedRadius = $request->validate([
                'lat' => ['required', 'numeric', 'between:-90,90'],
                'lng' => ['required', 'numeric', 'between:-180,180'],
                'radius' => ['required', 'integer', 'in:25,50,100,250,500,1000'],
            ]);

            $query->withinRadius(
                (float) $validatedRadius['lat'],
                (float) $validatedRadius['lng'],
                (int) $validatedRadius['radius'],
            );
        }

        $items = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(12);

        return ItemResource::collection($items);
    }

    public function show(Request $request, Item $item): ItemResource
    {
        Gate::forUser($request->user())->authorize('view', $item);

        $item->load(['category', 'location', 'storageLocation', 'images', 'user']);

        return new ItemResource($item);
    }

    public function store(StoreItemRequest $request): JsonResponse
    {
        $item = $this->itemService->createReport(
            $request->user(),
            $request->validated(),
            $request->file('images', []),
        );

        return response()->json([
            'message' => 'Laporan berhasil dibuat.',
            'data' => new ItemResource($item),
        ], 201);
    }

    public function update(UpdateItemRequest $request, Item $item): JsonResponse
    {
        $updated = $this->itemService->updateReport(
            $item,
            $request->user(),
            $request->validated(),
            $request->file('images', []),
            $request->validated('remove_images', []),
        );

        return response()->json([
            'message' => 'Laporan berhasil diperbarui.',
            'data' => new ItemResource($updated),
        ]);
    }

    public function myItems(Request $request): AnonymousResourceCollection
    {
        $items = Item::query()
            ->with(['category', 'location', 'storageLocation', 'images'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12);

        return ItemResource::collection($items);
    }
}
