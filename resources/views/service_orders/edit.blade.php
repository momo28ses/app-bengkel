@extends('layouts.app')

@section('title', 'Edit Transaksi Servis')

@section('content')
    <h1>Edit Transaksi: {{ $order->no_invoice }}</h1>
    <p><a href="{{ route('service-orders.index') }}">&larr; Kembali ke daftar transaksi</a></p>

    <div class="form-group">
        <form action="{{ route('service-orders.update', $order->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Pelanggan</label>
            <input type="text" value="{{ $order->customer->plat_nomor }} - {{ $order->customer->nama }}" disabled>

            <label for="keluhan">Keluhan / Pekerjaan</label>
            <textarea name="keluhan" id="keluhan" rows="3">{{ old('keluhan', $order->keluhan) }}</textarea>
            @error('keluhan')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="biaya_jasa">Biaya Jasa (Rp)</label>
            <input type="number" name="biaya_jasa" id="biaya_jasa" value="{{ old('biaya_jasa', $order->biaya_jasa) }}">
            @error('biaya_jasa')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="status">Status Servis</label>
            <select name="status" id="status">
                <option value="dikerjakan" @selected(old('status', $order->status) == 'dikerjakan')>Dikerjakan</option>
                <option value="selesai" @selected(old('status', $order->status) == 'selesai')>Selesai</option>
                <option value="dibayar" @selected(old('status', $order->status) == 'dibayar')>Dibayar</option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn" style="margin-top: 16px;">Simpan Perubahan</button>
        </form>
    </div>
@endsection