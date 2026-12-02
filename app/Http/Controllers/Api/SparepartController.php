<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SparepartResource;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    public function index()
    {
        $spareparts = Sparepart::with('category')->paginate(10);

        return SparepartResource::collection($spareparts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_part' => 'required|string|max:30|unique:spareparts,kode_part',
            'nama_part' => 'required|string|max:150',
            'merk' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'category_id' => 'required|integer|exists:categories,id',
        ]);

        $sparepart = Sparepart::create($validated);

        return (new SparepartResource($sparepart->load('category')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $sparepart = Sparepart::with('category')->findOrFail($id);

        return new SparepartResource($sparepart);
    }

    public function update(Request $request, string $id)
    {
        $sparepart = Sparepart::findOrFail($id);

        $validated = $request->validate([
            'kode_part' => 'required|string|max:30|unique:spareparts,kode_part,'.$sparepart->id,
            'nama_part' => 'required|string|max:150',
            'merk' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'category_id' => 'required|integer|exists:categories,id',
        ]);

        $sparepart->update($validated);

        return new SparepartResource($sparepart->load('category'));
    }

    public function destroy(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        $sparepart->delete();

        return response()->json([
            'message' => 'Suku cadang berhasil dihapus.',
        ], 200);
    }
}