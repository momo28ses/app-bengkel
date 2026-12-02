<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSparepartRequest;
use App\Models\Category;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    public function index()
    {
        $spareparts = Sparepart::with('category')->paginate(10);

        return view('spareparts.index', compact('spareparts'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('spareparts.create', compact('categories'));
    }

    public function store(StoreSparepartRequest $request)
    {
        $validated = $request->validated();

        Sparepart::create($validated);

        return redirect()->route('spareparts.index')
            ->with('success', "Suku cadang \"{$validated['nama_part']}\" berhasil ditambahkan.");
    }

    public function show(string $id)
    {
        $sparepart = Sparepart::with('category')->findOrFail($id);

        return view('spareparts.show', compact('sparepart'));
    }

    public function edit(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        $categories = Category::all();

        return view('spareparts.edit', compact('sparepart', 'categories'));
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
        ], [
            'kode_part.required' => 'Kode suku cadang wajib diisi.',
            'kode_part.unique' => 'Kode suku cadang sudah digunakan.',
            'nama_part.required' => 'Nama suku cadang wajib diisi.',
            'merk.required' => 'Merk wajib diisi.',
            'harga.required' => 'Harga wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
        ]);

        $sparepart->update($validated);

        return redirect()->route('spareparts.index')
            ->with('success', "Suku cadang \"{$validated['nama_part']}\" berhasil diperbarui.");
    }

    public function destroy(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        $sparepart->delete();

        return redirect()->route('spareparts.index')
            ->with('success', 'Suku cadang berhasil dihapus.');
    }
}