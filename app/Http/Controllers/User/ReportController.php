<?php

namespace App\Http\Controllers\User;

use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Item\StoreItemRequest;
use App\Http\Requests\Item\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Services\ItemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private ItemService $itemService) {}

    public function index(Request $request): View
    {
        $query = Item::query()
            ->with(['category', 'location', 'storageLocation', 'images'])
            ->where('user_id', $request->user()->id);

        if ($type = $request->query('type')) {
            if (in_array($type, [ItemType::Lost->value, ItemType::Found->value], true)) {
                $query->where('type', $type);
            }
        }

        $items = $query->latest('created_at')->latest('id')->paginate(10)->withQueryString();

        return view('user.reports.index', compact('items'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Item::class);

        $type = $request->query('type') === ItemType::Found->value
            ? ItemType::Found
            : ItemType::Lost;

        $categories = Category::query()->orderBy('name')->get();
        $locations = Location::query()->active()->orderBy('name')->get();

        return view('user.reports.create', compact('type', 'categories', 'locations'));
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $item = $this->itemService->createReport(
            $request->user(),
            $request->validated(),
            $request->file('images', []),
        );

        return redirect()->route('items.show', $item)
            ->with('success', 'Laporan berhasil dikirim dan menunggu verifikasi Satpam.');
    }

    public function edit(Item $item): View
    {
        Gate::authorize('update', $item);

        $item->load('images');
        $categories = Category::query()->orderBy('name')->get();
        $locations = Location::query()->active()->orderBy('name')->get();

        return view('user.reports.edit', compact('item', 'categories', 'locations'));
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $wasApproved = $item->verification_status === VerificationStatus::Approved;

        $updated = $this->itemService->updateReport(
            $item,
            $request->user(),
            $request->validated(),
            $request->file('images', []),
            $request->validated('remove_images', []),
        );

        $message = $wasApproved && $updated->verification_status === VerificationStatus::Pending
            ? 'Perubahan penting tersimpan. Laporan dikembalikan ke status menunggu verifikasi ulang Satpam.'
            : 'Laporan berhasil diperbarui.';

        return redirect()->route('items.show', $updated)
            ->with('success', $message);
    }

    public function cancel(Request $request, Item $item): RedirectResponse
    {
        Gate::authorize('cancel', $item);

        $this->itemService->cancelReport($item, $request->user());

        return redirect()->route('user.reports.index')
            ->with('success', 'Laporan berhasil dibatalkan.');
    }

    public function resolveSelf(Request $request, Item $item): RedirectResponse
    {
        $this->itemService->resolveLostItemSelf($item, $request->user());

        return redirect()->route('items.show', $item)
            ->with('success', 'Laporan kehilangan ditandai selesai (ditemukan mandiri).');
    }
}
