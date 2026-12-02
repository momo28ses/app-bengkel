@extends('layouts.app')

@section('title', 'Detail Suku Cadang')

@section('content')
    <h1>Detail Suku Cadang</h1>
    <p><a href="{{ route('spareparts.index') }}">&larr; Kembali ke daftar suku cadang</a></p>

    <table style="max-width: 550px;">
        <tr>
            <th style="width: 180px;">Kode Part</th>
            <td>{{ $sparepart->kode_part }}</td>
        </tr>
        <tr>
            <th>Nama Suku Cadang</th>
            <td>{{ $sparepart->nama_part }}</td>
        </tr>
        <tr>
            <th>Merk</th>
            <td>{{ $sparepart->merk }}</td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $sparepart->category->nama_kategori }}</td>
        </tr>
        <tr>
            <th>Harga Satuan</th>
            <td>Rp {{ number_format($sparepart->harga, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Sisa Stok</th>
            <td>{{ $sparepart->stok }} unit</td>
        </tr>
    </table>
@endsection