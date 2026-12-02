@extends('layouts.app')

@section('title', 'Edit Suku Cadang')

@section('content')
    <h1>Edit Suku Cadang</h1>
    <p><a href="{{ route('spareparts.index') }}">&larr; Kembali ke daftar suku cadang</a></p>

    <div class="form-group">
        <form action="{{ route('spareparts.update', $sparepart->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="kode_part">Kode Part</label>
            <input type="text" name="kode_part" id="kode_part" value="{{ old('kode_part', $sparepart->kode_part) }}">
            @error('kode_part')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="nama_part">Nama Suku Cadang</label>
            <input type="text" name="nama_part" id="nama_part" value="{{ old('nama_part', $sparepart->nama_part) }}">
            @error('nama_part')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="merk">Merk</label>
            <input type="text" name="merk" id="merk" value="{{ old('merk', $sparepart->merk) }}">
            @error('merk')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="category_id">Kategori</label>
            <select name="category_id" id="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $sparepart->category_id) == $category->id)>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="harga">Harga Satuan (Rp)</label>
            <input type="number" name="harga" id="harga" value="{{ old('harga', $sparepart->harga) }}">
            @error('harga')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" value="{{ old('stok', $sparepart->stok) }}">
            @error('stok')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn" style="margin-top: 16px;">Perbarui</button>
        </form>
    </div>
@endsection