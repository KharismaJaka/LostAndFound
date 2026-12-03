<?php

namespace App\Http\Controllers\Satpam;

use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Item\VerifyItemRequest;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function __construct(private ItemService $itemService) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', VerificationStatus::Pending->value);
        $type = $request->query('type');

        $query = Item::query()->with(['user', 'category', 'location', 'images', 'verifier']);

        if ($status === VerificationStatus::Pending->value) {
            $query->pendingVerification();
        } elseif (in_array($status, [VerificationStatus::Approved->value, VerificationStatus::Rejected->value], true)) {
            $query->where('verification_status', $status);
        } elseif ($status === ItemLifecycleStatus::Cancelled->value) {
            $query->where('lifecycle_status', ItemLifecycleStatus::Cancelled->value);
        }

        if (in_array($type, [ItemType::Lost->value, ItemType::Found->value], true)) {
            $query->where('type', $type);
        }

        $items = $query->latest('created_at')->latest('id')->paginate(12)->withQueryString();

        return view('satpam.verifications.index', compact('items', 'status', 'type'));
    }

    public function show(Item $item): View
    {
        $item->load(['user', 'category', 'location', 'storageLocation', 'images', 'verifier']);

        return view('satpam.verifications.show', compact('item'));
    }

    public function verify(VerifyItemRequest $request, Item $item): RedirectResponse
    {
        $approve = $request->validated('decision') === 'approve';

        $this->itemService->verifyItem(
            $item,
            $request->user(),
            $approve,
            $request->validated('rejection_reason'),
        );

        $msg = $approve ? 'Laporan berhasil disetujui.' : 'Laporan telah ditolak dengan alasan yang dicatat.';

        return redirect()->route('satpam.verifications.index')
            ->with('success', $msg);
    }
}
