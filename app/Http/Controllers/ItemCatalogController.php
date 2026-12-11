<?php

namespace App\Http\Controllers;

use App\Enums\ClaimStatus;
use App\Models\Category;
use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ItemCatalogController extends Controller
{
    public function index(Request $request): View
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

        if ($dateFrom = $this->parseDateQuery($request->query('date_from'))) {
            $query->whereDate('event_date', '>=', $dateFrom);
        }

        if ($dateTo = $this->parseDateQuery($request->query('date_to'))) {
            $query->whereDate('event_date', '<=', $dateTo);
        }

        $radius = $request->integer('radius');
        if ($request->filled('lat') && $request->filled('lng') && in_array($radius, [25, 50, 100, 250, 500, 1000], true)) {
            $lat = filter_var($request->query('lat'), FILTER_VALIDATE_FLOAT);
            $lng = filter_var($request->query('lng'), FILTER_VALIDATE_FLOAT);
            if ($lat !== false && $lng !== false && $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                $query->withinRadius($lat, $lng, $radius);
            }
        }

        $items = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();
        $locations = Location::query()->active()->orderBy('name')->get();

        return view('items.index', compact('items', 'categories', 'locations'));
    }

    private function parseDateQuery(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        $date = \DateTimeImmutable::createFromFormat('Y-m-d', $value);

        return $date && $date->format('Y-m-d') === $value ? $value : null;
    }

    public function show(Request $request, Item $item): View
    {
        $user = $request->user();
        Gate::forUser($user)->authorize('view', $item);

        $item->load(['user', 'category', 'location', 'storageLocation', 'images', 'verifier', 'receiver', 'handover.officer']);

        $canViewSecret = $user ? Gate::forUser($user)->allows('viewSecretDetails', $item) : false;

        $myActiveClaim = null;
        if ($user && $user->isUser()) {
            $myActiveClaim = Claim::query()
                ->where('item_id', $item->id)
                ->where('user_id', $user->id)
                ->latest()
                ->first();
        }

        $claimsForViewer = collect();
        if ($user && ($user->isSatpam() || $user->isAdmin())) {
            $claimsForViewer = $item->claims()->with(['user', 'evidences'])->latest()->get();
        }

        $unavailableReason = null;
        if ($item->isFound() && ! $item->isAvailableForClaim()) {
            $unavailableReason = match ($item->lifecycle_status->value) {
                'awaiting_deposit' => 'Barang temuan masih menunggu diserahkan ke Pos Satpam sebelum dapat diklaim.',
                'awaiting_pickup' => 'Barang ini sudah memiliki klaim yang disetujui dan sedang menunggu pengambilan.',
                'handed_over' => 'Barang telah diserahkan kepada penerima dan menunggu konfirmasi.',
                'returned' => 'Barang telah dikembalikan kepada pemiliknya.',
                'cancelled' => 'Laporan barang temuan ini telah dibatalkan.',
                default => 'Barang ini saat ini tidak tersedia untuk diklaim.',
            };
        } elseif ($user && $item->user_id === $user->id && $item->isFound()) {
            $unavailableReason = 'Anda tidak dapat mengklaim barang temuan yang Anda laporkan sendiri.';
        } elseif ($myActiveClaim && in_array($myActiveClaim->status, [ClaimStatus::Pending, ClaimStatus::Approved], true)) {
            $unavailableReason = 'Anda sudah memiliki pengajuan klaim aktif untuk barang ini.';
        }

        return view('items.show', compact(
            'item',
            'canViewSecret',
            'myActiveClaim',
            'claimsForViewer',
            'unavailableReason',
        ));
    }

    public function downloadEvidence(Request $request, ClaimEvidence $evidence): StreamedResponse
    {
        Gate::authorize('download-claim-evidence', $evidence);

        if (! Storage::disk('local')->exists($evidence->file_path)) {
            abort(404, 'File bukti kepemilikan tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $evidence->file_path,
            $evidence->original_name ?? basename($evidence->file_path),
        );
    }
}
