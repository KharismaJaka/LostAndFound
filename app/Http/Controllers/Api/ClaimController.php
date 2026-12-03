<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Claim\StoreClaimRequest;
use App\Http\Resources\ClaimResource;
use App\Models\Claim;
use App\Models\Item;
use App\Services\ClaimService;
use App\Services\HandoverService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ClaimController extends Controller
{
    public function __construct(
        private ClaimService $claimService,
        private HandoverService $handoverService,
    ) {}

    public function store(StoreClaimRequest $request, Item $item): JsonResponse
    {
        $claim = $this->claimService->submitClaim(
            $item,
            $request->user(),
            $request->validated(),
            $request->file('evidences', []),
        );

        return response()->json([
            'message' => 'Klaim berhasil diajukan.',
            'data' => new ClaimResource($claim),
        ], 201);
    }

    public function myClaims(Request $request): AnonymousResourceCollection
    {
        $claims = Claim::query()
            ->with(['item.category', 'item.location', 'item.storageLocation', 'handover', 'evidences'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12);

        return ClaimResource::collection($claims);
    }

    public function show(Claim $claim): ClaimResource
    {
        Gate::authorize('view', $claim);

        $claim->load(['item.category', 'item.location', 'item.storageLocation', 'handover', 'evidences']);

        return new ClaimResource($claim);
    }

    public function confirmReceipt(Request $request, Claim $claim): JsonResponse
    {
        $handover = $this->handoverService->confirmReceipt($claim, $request->user());

        return response()->json([
            'message' => 'Penerimaan barang berhasil dikonfirmasi.',
            'data' => new ClaimResource($claim->fresh(['item', 'handover'])),
            'confirmed_at' => $handover->recipient_confirmed_at?->toIso8601String(),
        ]);
    }
}
