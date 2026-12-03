<?php

namespace App\Http\Controllers\Api;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Claim\ReviewClaimRequest;
use App\Http\Requests\Handover\StoreHandoverRequest;
use App\Http\Requests\Item\ReceiveItemRequest;
use App\Http\Requests\Item\VerifyItemRequest;
use App\Http\Resources\ClaimResource;
use App\Http\Resources\ItemResource;
use App\Models\Claim;
use App\Models\Item;
use App\Services\ClaimService;
use App\Services\HandoverService;
use App\Services\ItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SatpamController extends Controller
{
    public function __construct(
        private ItemService $itemService,
        private ClaimService $claimService,
        private HandoverService $handoverService,
    ) {}

    public function pendingItems(): AnonymousResourceCollection
    {
        $items = Item::query()
            ->with(['category', 'location', 'user', 'images'])
            ->where('verification_status', VerificationStatus::Pending->value)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12);

        return ItemResource::collection($items);
    }

    public function verifyItem(VerifyItemRequest $request, Item $item): JsonResponse
    {
        $approve = $request->validated('decision') === 'approve';

        $updated = $this->itemService->verifyItem(
            $item,
            $request->user(),
            $approve,
            $request->validated('rejection_reason'),
        );

        return response()->json([
            'message' => $approve ? 'Laporan disetujui.' : 'Laporan ditolak.',
            'data' => new ItemResource($updated),
        ]);
    }

    public function receiveItem(ReceiveItemRequest $request, Item $item): JsonResponse
    {
        $updated = $this->itemService->receivePhysicalItem(
            $item,
            $request->user(),
            (int) $request->validated('storage_location_id'),
            $request->validated('inventory_code'),
        );

        return response()->json([
            'message' => 'Penerimaan fisik barang berhasil dicatat.',
            'data' => new ItemResource($updated),
        ]);
    }

    public function claims(Request $request): AnonymousResourceCollection
    {
        $query = Claim::query()->with(['item.storageLocation', 'user', 'evidences', 'handover']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $claims = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(12);

        return ClaimResource::collection($claims);
    }

    public function reviewClaim(ReviewClaimRequest $request, Claim $claim): JsonResponse
    {
        $approve = $request->validated('decision') === 'approve';

        $updated = $this->claimService->reviewClaim(
            $claim,
            $request->user(),
            $approve,
            $request->validated('pickup_information'),
            $request->validated('rejection_reason'),
        );

        return response()->json([
            'message' => $approve ? 'Klaim disetujui.' : 'Klaim ditolak.',
            'data' => new ClaimResource($updated),
        ]);
    }

    public function handover(StoreHandoverRequest $request, Claim $claim): JsonResponse
    {
        $handover = $this->handoverService->recordHandover(
            $claim,
            $request->user(),
            $request->validated('notes'),
        );

        return response()->json([
            'message' => 'Serah terima barang berhasil dicatat.',
            'data' => new ClaimResource($claim->fresh(['item', 'user', 'handover'])),
            'handed_over_at' => $handover->handed_over_at?->toIso8601String(),
        ], 201);
    }
}
