<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function create(Item $item)
    {
        if ($item->type !== 'ditemukan' || $item->status !== 'aktif') {
            return redirect()->route('items.index')
                ->with('error', 'Barang ini tidak dapat diklaim.');
        }

        if ($item->user_id === auth()->id()) {
            return redirect()->route('items.index')
                ->with('error', 'Anda tidak dapat mengklaim barang milik sendiri.');
        }

        $existingClaim = Claim::where('item_id', $item->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($existingClaim) {
            return redirect()->route('items.index')
                ->with('error', 'Anda sudah pernah mengajukan klaim untuk barang ini.');
        }

        $item->load('category');

        return view('claims.create', compact('item'));
    }

    public function store(Request $request, Item $item)
    {
        if ($item->type !== 'ditemukan' || $item->status !== 'aktif') {
            return redirect()->route('items.index')
                ->with('error', 'Barang ini tidak dapat diklaim.');
        }

        if ($item->user_id === auth()->id()) {
            return redirect()->route('items.index')
                ->with('error', 'Anda tidak dapat mengklaim barang milik sendiri.');
        }

        $existingClaim = Claim::where('item_id', $item->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($existingClaim) {
            return redirect()->route('items.index')
                ->with('error', 'Anda sudah pernah mengajukan klaim untuk barang ini.');
        }

        $request->validate([
            'description' => 'required',
        ]);

        Claim::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'description' => $request->description,
            'status' => 'menunggu',
        ]);

        return redirect()->route('items.index')->with(
            'success',
            'Klaim berhasil diajukan.'
        );
    }
}
