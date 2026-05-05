<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        return Item::with('category')->get();
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'petugas', 403);
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'petugas', 403);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'code' => 'required|string|max:50|unique:items,code',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,dipinjam,rusak',
            'description' => 'nullable|string',
        ]);

        $item = Item::create($data);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'action' => 'created',
            'description' => "Barang '{$item->name}' ditambahkan dengan kode '{$item->code}'"
        ]);

        if ($request->wantsJson()) {
            return $item;
        }

        return redirect()->route('web.dashboard')->with('success', 'Barang berhasil ditambahkan');
    }

    public function show($id)
    {
        return Item::findOrFail($id);
    }

    public function edit($id)
    {
        abort_unless(auth()->user()->role === 'petugas', 403);

        $item = Item::findOrFail($id);
        $categories = Category::all();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'petugas', 403);

        $item = Item::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'code' => 'required|string|max:50|unique:items,code,' . $item->id,
            'quantity' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,dipinjam,rusak',
            'description' => 'nullable|string',
        ]);

        $item->update($data);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'action' => 'updated',
            'description' => "Barang '{$item->name}' diperbarui"
        ]);

        if ($request->wantsJson()) {
            return $item;
        }

        return redirect()->route('web.dashboard')->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'petugas', 403);

        $item = Item::findOrFail($id);
        $item->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'action' => 'deleted',
            'description' => "Barang '{$item->name}' dihapus"
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'deleted']);
        }

        return redirect()->route('web.dashboard')->with('success', 'Barang berhasil dihapus');
    }
}
