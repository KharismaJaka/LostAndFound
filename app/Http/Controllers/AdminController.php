<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalItems = Item::count();
        $activeItems = Item::where('status', 'aktif')->count();
        $totalClaims = Claim::count();
        $pendingClaims = Claim::where('status', 'menunggu')->count();
        $totalUsers = User::where('role', 'user')->count();

        return view('admin.dashboard', compact(
            'totalItems',
            'activeItems',
            'totalClaims',
            'pendingClaims',
            'totalUsers',
        ));
    }

    public function claims()
    {
        $claims = Claim::with(['item', 'user'])
            ->latest()
            ->get();

        return view('admin.claims', compact('claims'));
    }

    public function updateClaim(Request $request, Claim $claim)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $claim->update([
            'status' => $request->status,
        ]);

        if ($request->status === 'diterima') {
            $claim->item->update([
                'status' => 'selesai',
            ]);
        }

        return redirect()->route('admin.claims')
            ->with('success', 'Status klaim berhasil diperbarui.');
    }
}
