<?php

namespace App\Services;

use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use App\Models\Item;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class GeoJsonService
{
    /**
     * Build a spatially and access-scoped query for map visualizations.
     */
    public function filteredItemsQuery(Request $request, bool $allowMonitoringScope = false): Builder
    {
        $query = Item::query()
            ->with(['category', 'location', 'images'])
            ->withCoordinates();

        if (! $allowMonitoringScope) {
            $query->publicCatalog();
        } elseif ($verificationStatus = $request->query('verification_status')) {
            if (VerificationStatus::tryFrom((string) $verificationStatus)) {
                $query->where('verification_status', (string) $verificationStatus);
            }
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $needle = '%'.mb_strtolower($search).'%';
            $query->where(function (Builder $q) use ($needle): void {
                $q->whereRaw('LOWER(items.name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(items.description) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(COALESCE(items.location_detail, \'\')) LIKE ?', [$needle]);
            });
        }

        if ($type = $request->query('type')) {
            if (in_array($type, [ItemType::Lost->value, ItemType::Found->value], true)) {
                $query->where('type', $type);
            }
        }

        if ($categoryId = $request->integer('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($locationId = $request->integer('location_id')) {
            $query->where('location_id', $locationId);
        }

        $status = $request->query('status') ?: $request->query('lifecycle_status');
        if ($status && ItemLifecycleStatus::tryFrom((string) $status)) {
            $query->where('lifecycle_status', (string) $status);
        }

        if ($dateFrom = $this->parseDate($request->query('date_from'))) {
            $query->whereDate('event_date', '>=', $dateFrom);
        }

        if ($dateTo = $this->parseDate($request->query('date_to'))) {
            $query->whereDate('event_date', '<=', $dateTo);
        }

        if ($request->filled('lat') && $request->filled('lng') && $request->filled('radius')) {
            $query->withinRadius(
                (float) $request->query('lat'),
                (float) $request->query('lng'),
                (int) $request->query('radius'),
            );
        }

        return $query;
    }

    /**
     * Format items into an RFC 7946 GeoJSON FeatureCollection ([longitude, latitude]).
     *
     * @param  Collection<int, Item>|iterable<int, Item>  $items
     * @return array{type: string, features: array<int, array<string, mixed>>, meta: array<string, mixed>}
     */
    public function toFeatureCollection(
        iterable $items,
        ?float $centerLat = null,
        ?float $centerLng = null,
        bool $includeMonitoringFields = false,
    ): array {
        $features = [];

        foreach ($items as $item) {
            if (! $item->hasCoordinates()) {
                continue;
            }

            $firstImage = $item->images->first();
            $distance = ($centerLat !== null && $centerLng !== null)
                ? $item->distanceToMeters($centerLat, $centerLng)
                : null;

            $properties = [
                'id' => $item->id,
                'name' => $item->name,
                'type' => $item->type->value,
                'type_label' => $item->type->label(),
                'category' => $item->category?->name ?? '-',
                'category_id' => $item->category_id,
                'location' => $item->location?->name ?? '-',
                'location_id' => $item->location_id,
                'location_detail' => $item->location_detail,
                'lifecycle_status' => $item->lifecycle_status->value,
                'lifecycle_status_label' => $item->lifecycle_status->label(),
                'event_date' => $item->event_date?->toDateString(),
                'event_date_formatted' => $item->event_date?->translatedFormat('d M Y'),
                'photo_url' => $firstImage ? Storage::disk('public')->url($firstImage->image_path) : null,
                'detail_url' => route('items.show', $item),
                'distance_meters' => $distance !== null ? round($distance, 1) : null,
            ];

            if ($includeMonitoringFields) {
                $properties['verification_status'] = $item->verification_status->value;
                $properties['verification_status_label'] = $item->verification_status->label();
            }

            $features[] = [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [
                        (float) $item->longitude,
                        (float) $item->latitude,
                    ],
                ],
                'properties' => $properties,
            ];
        }

        if ($centerLat !== null && $centerLng !== null) {
            usort($features, fn (array $a, array $b): int => ($a['properties']['distance_meters'] ?? 0) <=> ($b['properties']['distance_meters'] ?? 0));
        }

        return [
            'type' => 'FeatureCollection',
            'features' => $features,
            'meta' => [
                'count' => count($features),
            ],
        ];
    }

    private function parseDate(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        $date = \DateTimeImmutable::createFromFormat('Y-m-d', $value);

        return $date && $date->format('Y-m-d') === $value ? $value : null;
    }
}
