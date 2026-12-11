<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClaimStatus;
use App\Enums\ItemType;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Claim;
use App\Models\Handover;
use App\Models\Item;
use App\Models\Location;
use App\Models\User;
use App\Services\GeoJsonService;
use App\Services\StatisticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MonitoringController extends Controller
{
    public function items(Request $request): View
    {
        $query = Item::query()->with(['user', 'category', 'location', 'storageLocation', 'verifier']);

        if ($type = $request->query('type')) {
            if (in_array($type, [ItemType::Lost->value, ItemType::Found->value], true)) {
                $query->where('type', $type);
            }
        }

        if ($verStatus = $request->query('verification_status')) {
            if (VerificationStatus::tryFrom($verStatus)) {
                $query->where('verification_status', $verStatus);
            }
        }

        if ($from = $this->parseDateQuery($request->query('date_from'))) {
            $query->whereDate('event_date', '>=', $from);
        }

        if ($to = $this->parseDateQuery($request->query('date_to'))) {
            $query->whereDate('event_date', '<=', $to);
        }

        $items = $query->latest('created_at')->latest('id')->paginate(15)->withQueryString();

        return view('admin.monitoring.items', compact('items'));
    }

    public function claims(Request $request): View
    {
        $query = Claim::query()->with(['item.category', 'user', 'reviewer', 'handover']);

        if ($status = $request->query('status')) {
            if (ClaimStatus::tryFrom($status)) {
                $query->where('status', $status);
            }
        }

        $claims = $query->latest('created_at')->latest('id')->paginate(15)->withQueryString();

        return view('admin.monitoring.claims', compact('claims'));
    }

    public function handovers(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Handover::query()
            ->with(['item.category', 'claim', 'officer', 'recipient', 'disputeResolver', 'storageLocation']);

        if ($status === 'unconfirmed') {
            $query->whereNull('recipient_confirmed_at')->whereNull('disputed_at');
        } elseif ($status === 'disputed') {
            $query->whereNotNull('disputed_at')->whereNull('recipient_confirmed_at');
        } elseif ($status === 'confirmed') {
            $query->whereNotNull('recipient_confirmed_at');
        }

        $handovers = $query->latest('handed_over_at')->paginate(15)->withQueryString();

        return view('admin.monitoring.handovers', compact('handovers', 'status'));
    }

    public function activityLogs(Request $request): View
    {
        $query = ActivityLog::query()->with('user');

        if ($action = trim((string) $request->query('action', ''))) {
            $query->where('action', $action);
        }

        if ($role = $request->query('role')) {
            if (UserRole::tryFrom($role)) {
                $query->whereHas('user', fn ($q) => $q->where('role', $role));
            }
        }

        if ($from = $this->parseDateQuery($request->query('date_from'))) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $this->parseDateQuery($request->query('date_to'))) {
            $query->whereDate('created_at', '<=', $to);
        }

        $logs = $query->latest('created_at')->latest('id')->paginate(25)->withQueryString();

        $satpams = User::query()
            ->role(UserRole::Satpam)
            ->withCount(['verifiedItems', 'receivedItems', 'reviewedClaims', 'handoversAsOfficer'])
            ->orderBy('name')
            ->get();

        return view('admin.monitoring.logs', compact('logs', 'satpams'));
    }

    public function reports(Request $request): View
    {
        $dateFrom = $this->parseDateQuery($request->query('date_from')) ?? now()->startOfMonth()->toDateString();
        $dateTo = $this->parseDateQuery($request->query('date_to')) ?? now()->toDateString();

        $itemsQuery = Item::query()
            ->with(['category', 'location', 'storageLocation', 'user'])
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo);

        $items = (clone $itemsQuery)->latest('created_at')->paginate(15)->withQueryString();

        $summary = [
            'total' => (clone $itemsQuery)->count(),
            'lost' => (clone $itemsQuery)->where('type', ItemType::Lost->value)->count(),
            'found' => (clone $itemsQuery)->where('type', ItemType::Found->value)->count(),
            'returned_found' => (clone $itemsQuery)->where('type', ItemType::Found->value)->where('lifecycle_status', 'returned')->count(),
            'resolved_lost' => (clone $itemsQuery)->where('type', ItemType::Lost->value)->where('lifecycle_status', 'resolved')->count(),
        ];

        return view('admin.monitoring.reports', compact('items', 'summary', 'dateFrom', 'dateTo'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $dateFrom = $this->parseDateQuery($request->query('date_from')) ?? now()->startOfMonth()->toDateString();
        $dateTo = $this->parseDateQuery($request->query('date_to')) ?? now()->toDateString();

        $items = Item::query()
            ->with(['category', 'location', 'storageLocation', 'user', 'verifier'])
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->orderBy('created_at')
            ->get();

        $filename = "rekap-lost-found-{$dateFrom}-sd-{$dateTo}.csv";

        return response()->streamDownload(function () use ($items): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Kode Inventaris',
                'Jenis',
                'Nama Barang',
                'Kategori',
                'Lokasi Kejadian',
                'Lokasi Penyimpanan',
                'Tanggal Kejadian',
                'Pelapor',
                'Status Verifikasi',
                'Status Siklus',
                'Tanggal Dibuat (WIB)',
            ]);

            foreach ($items as $item) {
                fputcsv($handle, [
                    $item->id,
                    $item->inventory_code ?? '-',
                    $item->type->label(),
                    $item->name,
                    $item->category->name,
                    $item->location->name,
                    $item->storageLocation?->name ?? '-',
                    $item->event_date->format('Y-m-d'),
                    $item->user->name,
                    $item->verification_status->label(),
                    $item->lifecycle_status->label(),
                    $item->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function map(StatisticsService $statistics): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $locations = Location::query()->active()->orderBy('name')->get();
        $topLostLocations = $statistics->topLostLocations();

        $totalItems = Item::query()->count();
        $mappedItems = Item::query()->withCoordinates()->count();

        return view('admin.monitoring.map', compact(
            'categories',
            'locations',
            'topLostLocations',
            'totalItems',
            'mappedItems',
        ));
    }

    public function mapGeoJson(Request $request, GeoJsonService $geoJson): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:lost,found'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'status' => ['nullable', 'string', 'max:40'],
            'verification_status' => ['nullable', 'in:pending,approved,rejected'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'lat' => ['nullable', 'required_with:lng,radius', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'required_with:lat,radius', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', 'required_with:lat,lng', 'integer', 'in:25,50,100,250,500,1000'],
        ]);

        $items = $geoJson
            ->filteredItemsQuery($request, allowMonitoringScope: true)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $centerLat = isset($validated['lat']) ? (float) $validated['lat'] : null;
        $centerLng = isset($validated['lng']) ? (float) $validated['lng'] : null;

        return response()->json(
            $geoJson->toFeatureCollection($items, $centerLat, $centerLng, includeMonitoringFields: true)
        );
    }

    private function parseDateQuery(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        $date = \DateTimeImmutable::createFromFormat('Y-m-d', $value);

        return $date && $date->format('Y-m-d') === $value ? $value : null;
    }
}
