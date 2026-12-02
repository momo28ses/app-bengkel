@extends('layouts.app')

@section('title', 'Detail Pelanggan')

@section('content')
    <h1>Detail Pelanggan &amp; Riwayat Servis</h1>
    <p><a href="{{ route('customers.index') }}">&larr; Kembali ke daftar pelanggan</a></p>

    <table style="max-width: 550px;">
        <tr>
            <th style="width: 180px;">Nama</th>
            <td>{{ $customer->nama }}</td>
        </tr>
        <tr>
            <th>No. HP</th>
            <td>{{ $customer->no_hp }}</td>
        </tr>
        <tr>
            <th>Plat Nomor</th>
            <td><strong>{{ $customer->plat_nomor }}</strong></td>
        </tr>
        <tr>
            <th>Merk Motor</th>
            <td>{{ $customer->merk_motor }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ ucfirst($customer->status) }}</td>
        </tr>
    </table>

    <h2 style="margin-top: 28px;">Riwayat Transaksi Servis</h2>
    <table>
        <thead>
            <tr>
                <th>No. Invoice</th>
                <th>Tanggal Masuk</th>
                <th>Keluhan</th>
                <th>Suku Cadang</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customer->serviceOrders as $order)
                <tr>
                    <td>{{ $order->no_invoice }}</td>
                    <td>{{ $order->tanggal_masuk }}</td>
                    <td>{{ $order->keluhan }}</td>
                    <td>
                        @forelse ($order->serviceItems as $item)
                            {{ $item->sparepart->nama_part }} ({{ $item->jumlah }}x)@if (!$loop->last), @endif
                        @empty
                            -
                        @endforelse
                    </td>
                    <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Pelanggan ini belum memiliki riwayat servis.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection