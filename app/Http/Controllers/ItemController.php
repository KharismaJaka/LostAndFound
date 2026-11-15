<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $myItemsCount = Item::where('user_id', $user->id)->count();
        $myClaimsCount = Claim::where('user_id', $user->id)->count();
        $activeItemsCount = Item::where('status', 'aktif')->count();
        $pendingClaimsCount = Claim::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->count();

        return view('dashboard', compact(
            'myItemsCount',
            'myClaimsCount',
            'activeItemsCount',
            'pendingClaimsCount',
        ));
    }

    public function index()
    {
        $items = Item::with(['user', 'category'])
            ->where('status', 'aktif')
            ->latest()
            ->get();

        return view('items.index', compact('items'));
    }

    public function show(Item $item)
    {
        $item->load(['user', 'category', 'claims.user']);

        return view('items.show', compact('item'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'description' => 'required',
            'location' => 'required',
            'type' => 'required|in:hilang,ditemukan',
        ]);

        Item::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
            'type' => $request->type,
            'status' => 'aktif',
        ]);

        return redirect()->route('items.index')->with('success', 'Laporan berhasil dibuat.');
    }
}
