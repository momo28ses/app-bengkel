@extends('layouts.app')

@section('title', 'Laporan Transaksi Servis')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h1 style="border-bottom: none; margin-bottom: 4px; padding-bottom: 0;">Laporan Transaksi Servis (API)</h1>
            <p style="margin: 0; color: #64748b; font-size: 14px;">
                Data dikonsumsi dari endpoint <code>/api/service-orders</code>.
            </p>
        </div>

        <form method="GET" action="{{ route('laporan.index') }}" style="display: flex; gap: 8px; align-items: center;">
            <select name="status" style="margin-top: 0; width: auto;">
                <option value="">Semua Status</option>
                <option value="dikerjakan" @selected($statusFilter === 'dikerjakan')>Dikerjakan</option>
                <option value="selesai" @selected($statusFilter === 'selesai')>Selesai</option>
                <option value="dibayar" @selected($statusFilter === 'dibayar')>Dibayar</option>
            </select>
            <button type="submit" class="btn">Filter</button>
            @if ($statusFilter)
                <a href="{{ route('laporan.index') }}" style="font-size: 13.5px; color: #64748b;">Reset</a>
            @endif
        </form>
    </div>

    <div class="stat-card" style="margin-top: 18px; max-width: 340px; border-left-color: #059669;">
        <div class="value" style="font-size: 22px;">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        <div class="label">Omzet Terfilter (Status Selesai &amp; Dibayar)</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Invoice</th>
                <th>Tanggal Masuk</th>
                <th>Pelanggan</th>
                <th>Kendaraan</th>
                <th>Suku Cadang</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><strong>{{ $order['no_invoice'] ?? '-' }}</strong></td>
                    <td>{{ $order['tanggal_masuk'] ?? '-' }}</td>
                    <td>{{ $order['pelanggan']['nama'] ?? '-' }}</td>
                    <td>
                        {{ $order['pelanggan']['plat_nomor'] ?? '-' }}<br>
                        <small style="color: #64748b;">{{ $order['pelanggan']['merk_motor'] ?? '' }}</small>
                    </td>
                    <td>
                        @if (! empty($order['items']))
                            @foreach ($order['items'] as $item)
                                {{ $item['nama_part'] }} ({{ $item['jumlah'] }}x)@if (!$loop->last), @endif
                            @endforeach
                        @else
                            <em>Hanya jasa</em>
                        @endif
                    </td>
                    <td>Rp {{ number_format($order['total_harga'] ?? 0, 0, ',', '.') }}</td>
                    <td>
                        @php $st = $order['status'] ?? ''; @endphp
                        @if ($st === 'dikerjakan')
                            <span class="badge badge-warning">Dikerjakan</span>
                        @elseif ($st === 'selesai')
                            <span class="badge badge-info">Selesai</span>
                        @else
                            <span class="badge badge-success">Dibayar</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data transaksi pada filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection