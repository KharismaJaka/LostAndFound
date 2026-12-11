<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeoJsonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function __construct(private GeoJsonService $geoJson) {}

    public function items(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:lost,found'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'status' => ['nullable', 'string', 'max:40'],
            'lifecycle_status' => ['nullable', 'string', 'max:40'],
            'verification_status' => ['nullable', 'in:pending,approved,rejected'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'lat' => ['nullable', 'required_with:lng,radius', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'required_with:lat,radius', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', 'required_with:lat,lng', 'integer', 'in:25,50,100,250,500,1000'],
            'scope' => ['nullable', 'in:public,monitoring'],
        ]);

        $wantsMonitoring = ($validated['scope'] ?? 'public') === 'monitoring';
        $actor = $request->user('sanctum') ?? $request->user();

        if ($wantsMonitoring) {
            if (! $actor || ! $actor->isActive() || (! $actor->isAdmin() && ! $actor->isSatpam())) {
                return response()->json([
                    'message' => 'Anda tidak memiliki izin mengakses data spasial non-publik.',
                ], 403);
            }
        }

        $items = $this->geoJson
            ->filteredItemsQuery($request, allowMonitoringScope: $wantsMonitoring)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $centerLat = isset($validated['lat']) ? (float) $validated['lat'] : null;
        $centerLng = isset($validated['lng']) ? (float) $validated['lng'] : null;

        return response()->json(
            $this->geoJson->toFeatureCollection($items, $centerLat, $centerLng, $wantsMonitoring)
        );
    }
}
