<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemApiController extends Controller
{
    public function index()
    {
        $items = Item::with('category:id,name')->latest()->get();

        return response()->json([
            'status' => 'success',
            'data'   => $items,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'code'        => 'required|string|unique:items,code',
            'name'        => 'required|string|max:255',
            'stock'       => 'required|integer|min:0',
            'condition'   => 'required|in:baik,rusak_ringan,rusak_berat',
        ]);

        $item = Item::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang berhasil disimpan via API',
            'data'    => $item,
        ], 201);
    }
}