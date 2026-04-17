<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;

class InventoryController extends Controller
{
    public function index()
    {
        return Inventory::all();
    }

    public function store(Request $request)
    {
        return Inventory::create([
            'user_id' => 1,
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'kategori' => $request->kategori,
            'kondisi' => $request->kondisi
        ]);
    }

    public function show ($id)
    {
        return Inventory::findOrFail($id);
    }

    public function update (Request $request, $id)
    {
        $data = Inventory::findOrFail($id);
        $data->update($request->all());
        return $data;
    }

    public function destory ($id)
    {
        Inventory::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
