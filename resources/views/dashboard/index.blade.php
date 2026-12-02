@extends('layouts.app')

@section('title', 'Dashboard — MotoCare Pro')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h1 style="border-bottom: none; margin-bottom: 4px; padding-bottom: 0;">Dashboard Operasional Bengkel</h1>
            <p style="margin: 0; color: #64748b; font-size: 14px;">
                Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong> &mdash; Ringkasan real-time via REST API.
            </p>
        </div>
        <a href="{{ route('service-orders.create') }}" class="btn">+ Transaksi Servis Baru</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="value">{{ $stats['total_sparepart'] }}</div>
            <div class="label">Jenis Suku Cadang</div>
        </div>
        <div class="stat-card" style="border-left-color: #0284c7;">
            <div class="value">{{ $stats['total_pelanggan'] }}</div>
            <div class="label">Pelanggan Aktif</div>
        </div>
        <div class="stat-card" style="border-left-color: #d97706;">
            <div class="value">{{ $stats['servis_aktif'] }}</div>
            <div class="label">Unit Sedang Dikerjakan</div>
        </div>
        <div class="stat-card" style="border-left-color: #059669;">
            <div class="value" style="font-size: 22px;">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</div>
            <div class="label">Total Pendapatan Servis</div>
        </div>
    </div>

    @if ($lowStockParts->isNotEmpty())
        <div class="alert-error" style="margin-top: 24px;">
            <strong>Perhatian Stok Menipis (&le; 5 unit):</strong>
            @foreach ($lowStockParts as $part)
                {{ $part->nama_part }} (sisa {{ $part->stok }})@if (!$loop->last), @endif
            @endforeach
        </div>
    @endif

    <h3 style="margin-top: 28px;">5 Transaksi Servis Terbaru</h3>
    <table>
        <thead>
            <tr>
                <th>No. Invoice</th>
                <th>Pelanggan &amp; Plat Nomor</th>
                <th>Keluhan</th>
                <th>Total Biaya</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentOrders as $order)
                <tr>
                    <td><strong>{{ $order->no_invoice }}</strong></td>
                    <td>{{ $order->customer->nama }} ({{ $order->customer->plat_nomor }})</td>
                    <td>{{ $order->keluhan }}</td>
                    <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @if ($order->status === 'dikerjakan')
                            <span class="badge badge-warning">Dikerjakan</span>
                        @elseif ($order->status === 'selesai')
                            <span class="badge badge-info">Selesai</span>
                        @else
                            <span class="badge badge-success">Dibayar</span>
                        @endif
                    </td>
                    <td><a href="{{ route('service-orders.show', $order->id) }}">Lihat Nota</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada transaksi servis.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection