@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')
    <h1>Tambah Pelanggan</h1>
    <p><a href="{{ route('customers.index') }}">&larr; Kembali ke daftar pelanggan</a></p>

    <div class="form-group">
        <form action="{{ route('customers.store') }}" method="POST">
            @csrf

            <label for="nama">Nama Pelanggan</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama') }}">
            @error('nama')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="no_hp">Nomor HP</label>
            <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}">
            @error('no_hp')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="plat_nomor">Plat Nomor</label>
            <input type="text" name="plat_nomor" id="plat_nomor" placeholder="Contoh: L 1234 AB" value="{{ old('plat_nomor') }}">
            @error('plat_nomor')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="merk_motor">Merk &amp; Tipe Motor</label>
            <input type="text" name="merk_motor" id="merk_motor" placeholder="Contoh: Honda Vario 160" value="{{ old('merk_motor') }}">
            @error('merk_motor')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="aktif" @selected(old('status', 'aktif') == 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status') == 'nonaktif')>Nonaktif</option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn" style="margin-top: 16px;">Simpan</button>
        </form>
    </div>
@endsection