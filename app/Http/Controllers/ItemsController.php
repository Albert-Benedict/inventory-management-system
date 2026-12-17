<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Items;

class ItemsController extends Controller
{
    public function create()
    {
        return view('create');
    }

    public function createItemHandler(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|min:5|max:255|unique:items,name',
            'description' => 'nullable|string',
            'stock'       => 'required|integer|min:0',
        ]);

        Items::create([
            'name'        => $request->name,
            'description' => $request->description,
            'stock'       => $request->stock,
        ]);

        return redirect('/')->with('success', 'Item berhasil ditambahkan!');
    }

    public function update($id)
    {
        $item = Items::findOrFail($id);
        return view('update', compact('item'));
    }

    public function updateItemHandler(Request $request, $id)
    {
        $item = Items::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|min:5|max:255|unique:items,name,' . $item->id,
            'description' => 'nullable|string',
            'stock'       => 'required|integer|min:0',
        ]);

        $item->name        = $request->name;
        $item->description = $request->description;
        $item->stock       = $request->stock;
        $item->save();

        return redirect('/')->with('success', 'Item berhasil diperbarui!');
    }

    public function deleteItemHandler($id)
    {
        $item = Items::findOrFail($id);
        $item->delete();

        return redirect('/')->with('success', 'Item berhasil dihapus!');
    }
}

