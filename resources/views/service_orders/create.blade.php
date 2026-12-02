@extends('layouts.app')

@section('title', 'Buat Transaksi Servis')

@section('content')
    <h1>Buat Transaksi Servis Baru</h1>
    <p><a href="{{ route('service-orders.index') }}">&larr; Kembali ke daftar transaksi</a></p>
    <p style="color: #475569; font-size: 14px;">
        Kasir bertugas: <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }})
    </p>

    <form action="{{ route('service-orders.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="customer_id">Pelanggan &amp; Kendaraan</label>
            <select name="customer_id" id="customer_id">
                <option value="">-- Pilih Pelanggan Aktif --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                        {{ $customer->plat_nomor }} - {{ $customer->nama }} ({{ $customer->merk_motor }})
                    </option>
                @endforeach
            </select>
            @error('customer_id')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="tanggal_masuk">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" id="tanggal_masuk" value="{{ old('tanggal_masuk', date('Y-m-d')) }}">
            @error('tanggal_masuk')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="keluhan">Keluhan / Pekerjaan Servis</label>
            <textarea name="keluhan" id="keluhan" rows="3" placeholder="Contoh: Ganti oli mesin, servis rutin, dan cek kampas rem depan">{{ old('keluhan') }}</textarea>
            @error('keluhan')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="biaya_jasa">Biaya Jasa Mekanik (Rp)</label>
            <input type="number" name="biaya_jasa" id="biaya_jasa" value="{{ old('biaya_jasa', 35000) }}">
            @error('biaya_jasa')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <h3 style="margin-top: 24px;">Pilih Suku Cadang yang Digunakan (Opsional)</h3>
        @error('sparepart_ids')
            <div class="error">{{ $message }}</div>
        @enderror

        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">Pilih</th>
                    <th>Kode</th>
                    <th>Nama Suku Cadang</th>
                    <th>Harga Satuan</th>
                    <th>Stok Tersedia</th>
                    <th style="width: 110px;">Jumlah Pakai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($spareparts as $part)
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" name="sparepart_ids[]" value="{{ $part->id }}"
                                @checked(in_array($part->id, old('sparepart_ids', [])))>
                        </td>
                        <td>{{ $part->kode_part }}</td>
                        <td>{{ $part->nama_part }} ({{ $part->merk }})</td>
                        <td>Rp {{ number_format($part->harga, 0, ',', '.') }}</td>
                        <td>{{ $part->stok }} unit</td>
                        <td>
                            <input type="number" name="quantities[{{ $part->id }}]"
                                value="{{ old('quantities.'.$part->id, 1) }}" min="1" max="{{ $part->stok }}">
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Tidak ada stok suku cadang yang tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <button type="submit" class="btn" style="margin-top: 18px;">Simpan Transaksi Servis</button>
    </form>
@endsection