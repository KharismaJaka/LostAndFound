<?php

namespace App\Http\Controllers\Satpam;

use App\Enums\ClaimStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Claim\ReviewClaimRequest;
use App\Models\Claim;
use App\Services\ClaimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClaimReviewController extends Controller
{
    public function __construct(private ClaimService $claimService) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', ClaimStatus::Pending->value);

        $query = Claim::query()->with(['item.storageLocation', 'item.category', 'user', 'evidences']);

        if ($status !== 'all' && ClaimStatus::tryFrom($status)) {
            $query->where('status', $status);
        }

        $claims = $query->latest('created_at')->latest('id')->paginate(12)->withQueryString();

        return view('satpam.claims.index', compact('claims', 'status'));
    }

    public function show(Claim $claim): View
    {
        $claim->load([
            'item.category',
            'item.location',
            'item.storageLocation',
            'item.images',
            'item.user',
            'lostItem.category',
            'lostItem.location',
            'user',
            'evidences',
            'reviewer',
            'handover',
        ]);

        return view('satpam.claims.show', compact('claim'));
    }

    public function review(ReviewClaimRequest $request, Claim $claim): RedirectResponse
    {
        $approve = $request->validated('decision') === 'approve';

        $this->claimService->reviewClaim(
            $claim,
            $request->user(),
            $approve,
            $request->validated('pickup_information'),
            $request->validated('rejection_reason'),
        );

        $msg = $approve
            ? 'Klaim disetujui. Pemilik telah diberitahu informasi pengambilan barang.'
            : 'Klaim ditolak dengan alasan yang telah disimpan.';

        return redirect()->route('satpam.claims.show', $claim)
            ->with('success', $msg);
    }

    public function cancel(Request $request, Claim $claim): RedirectResponse
    {
        $this->claimService->cancelClaim($claim, $request->user());

        return redirect()->route('satpam.claims.show', $claim)
            ->with('success', 'Persetujuan klaim dibatalkan. Barang kembali tersedia untuk diklaim.');
    }
}
