<?php

namespace App\Http\Controllers\Satpam;

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Handover\ResolveDisputeRequest;
use App\Http\Requests\Handover\StoreHandoverRequest;
use App\Models\Claim;
use App\Models\Handover;
use App\Services\HandoverService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HandoverController extends Controller
{
    public function __construct(private HandoverService $handoverService) {}

    public function index(Request $request): View
    {
        $readyClaims = Claim::query()
            ->with(['item.storageLocation', 'item.category', 'user'])
            ->where('status', ClaimStatus::Approved->value)
            ->whereHas('item', fn ($q) => $q->where('lifecycle_status', ItemLifecycleStatus::AwaitingPickup->value))
            ->latest('reviewed_at')
            ->get();

        $handovers = Handover::query()
            ->with(['item.category', 'claim', 'officer', 'recipient', 'disputeResolver', 'storageLocation'])
            ->latest('handed_over_at')
            ->paginate(12);

        return view('satpam.handovers.index', compact('readyClaims', 'handovers'));
    }

    public function store(StoreHandoverRequest $request, Claim $claim): RedirectResponse
    {
        $this->handoverService->recordHandover(
            $claim,
            $request->user(),
            $request->validated('notes'),
        );

        return redirect()->route('satpam.handovers.index')
            ->with('success', 'Serah terima barang berhasil dicatat. Menunggu konfirmasi penerimaan dari pemilik.');
    }

    public function resolveDispute(ResolveDisputeRequest $request, Handover $handover): RedirectResponse
    {
        $this->handoverService->resolveDispute(
            $handover,
            $request->user(),
            $request->validated('resolution_notes'),
        );

        return redirect()->route('satpam.handovers.index')
            ->with('success', 'Tindak lanjut sengketa dicatat. Notifikasi permintaan konfirmasi ulang telah dikirim kepada penerima.');
    }
}
