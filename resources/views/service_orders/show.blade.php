@extends('layouts.app')

@section('title', 'Nota Transaksi Servis')

@section('content')
    <h1>Nota Servis: {{ $order->no_invoice }}</h1>
    <p><a href="{{ route('service-orders.index') }}">&larr; Kembali ke daftar transaksi</a></p>

    <table style="max-width: 650px;">
        <tr>
            <th style="width: 180px;">No. Invoice</th>
            <td><strong>{{ $order->no_invoice }}</strong></td>
        </tr>
        <tr>
            <th>Pelanggan</th>
            <td>{{ $order->customer->nama }} ({{ $order->customer->no_hp }})</td>
        </tr>
        <tr>
            <th>Kendaraan</th>
            <td>{{ $order->customer->plat_nomor }} &mdash; {{ $order->customer->merk_motor }}</td>
        </tr>
        <tr>
            <th>Tanggal Masuk</th>
            <td>{{ $order->tanggal_masuk }}</td>
        </tr>
        <tr>
            <th>Tanggal Selesai</th>
            <td>{{ $order->tanggal_selesai ?? '-' }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ ucfirst($order->status) }}</td>
        </tr>
        <tr>
            <th>Kasir / Petugas</th>
            <td>{{ $order->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Keluhan</th>
            <td>{{ $order->keluhan }}</td>
        </tr>
    </table>

    <h3 style="margin-top: 24px;">Rincian Biaya &amp; Suku Cadang</h3>
    <table style="max-width: 650px;">
        <thead>
            <tr>
                <th>Item / Keterangan</th>
                <th>Harga Satuan</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->serviceItems as $item)
                <tr>
                    <td>{{ $item->sparepart->nama_part }} ({{ $item->sparepart->kode_part }})</td>
                    <td>Rp {{ number_format($item->sparepart->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3"><strong>Biaya Jasa Servis</strong></td>
                <td>Rp {{ number_format($order->biaya_jasa, 0, ',', '.') }}</td>
            </tr>
            <tr style="background: #f3f4f6;">
                <td colspan="3"><strong>TOTAL PEMBAYARAN</strong></td>
                <td><strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>
@endsection