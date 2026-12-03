<?php

namespace App\Http\Controllers\User;

use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Claim\StoreClaimRequest;
use App\Http\Requests\Handover\ReportDisputeRequest;
use App\Models\Claim;
use App\Models\Item;
use App\Services\ClaimService;
use App\Services\HandoverService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ClaimController extends Controller
{
    public function __construct(
        private ClaimService $claimService,
        private HandoverService $handoverService,
    ) {}

    public function index(Request $request): View
    {
        $claims = Claim::query()
            ->with(['item.category', 'item.location', 'item.storageLocation', 'handover'])
            ->where('user_id', $request->user()->id)
            ->latest('created_at')
            ->latest('id')
            ->paginate(10);

        return view('user.claims.index', compact('claims'));
    }

    public function create(Request $request, Item $item): View|RedirectResponse
    {
        if ($item->user_id === $request->user()->id) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Anda tidak dapat mengklaim barang temuan yang Anda laporkan sendiri.');
        }

        if (! $item->isAvailableForClaim()) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Barang ini belum atau tidak lagi tersedia untuk diklaim.');
        }

        Gate::authorize('create', [Claim::class, $item]);

        $item->load(['category', 'location', 'storageLocation', 'images']);

        $myLostItems = Item::query()
            ->where('user_id', $request->user()->id)
            ->where('type', ItemType::Lost->value)
            ->where('verification_status', VerificationStatus::Approved->value)
            ->where('lifecycle_status', ItemLifecycleStatus::Searching->value)
            ->orderByDesc('created_at')
            ->get();

        return view('user.claims.create', compact('item', 'myLostItems'));
    }

    public function store(StoreClaimRequest $request, Item $item): RedirectResponse
    {
        $claim = $this->claimService->submitClaim(
            $item,
            $request->user(),
            $request->validated(),
            $request->file('evidences', []),
        );

        return redirect()->route('user.claims.show', $claim)
            ->with('success', 'Pengajuan klaim berhasil dikirim dan menunggu verifikasi Satpam.');
    }

    public function show(Request $request, Claim $claim): View
    {
        Gate::authorize('view', $claim);

        $claim->load([
            'item.category',
            'item.location',
            'item.storageLocation',
            'item.images',
            'lostItem',
            'evidences',
            'reviewer',
            'handover.officer',
            'handover.storageLocation',
        ]);

        return view('user.claims.show', compact('claim'));
    }

    public function cancel(Request $request, Claim $claim): RedirectResponse
    {
        $this->claimService->cancelClaim($claim, $request->user());

        return redirect()->route('user.claims.index')
            ->with('success', 'Pengajuan klaim berhasil dibatalkan.');
    }

    public function confirmReceipt(Request $request, Claim $claim): RedirectResponse
    {
        Gate::authorize('confirmReceipt', $claim);

        $this->handoverService->confirmReceipt($claim, $request->user());

        return redirect()->route('user.claims.show', $claim)
            ->with('success', 'Penerimaan barang telah dikonfirmasi. Terima kasih!');
    }

    public function reportDispute(ReportDisputeRequest $request, Claim $claim): RedirectResponse
    {
        $this->handoverService->reportDispute($claim, $request->user(), $request->validated('dispute_reason'));

        return redirect()->route('user.claims.show', $claim)
            ->with('success', 'Kendala serah terima telah dilaporkan ke Satpam dan Admin.');
    }
}
