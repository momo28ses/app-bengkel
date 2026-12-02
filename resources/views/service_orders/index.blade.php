@extends('layouts.app')

@section('title', 'Daftar Transaksi Servis')

@section('content')
    <h1>Daftar Transaksi Servis</h1>

    <p><a href="{{ route('service-orders.create') }}" class="btn">+ Buat Transaksi Servis</a></p>

    <table>
        <thead>
            <tr>
                <th>No. Invoice</th>
                <th>Pelanggan &amp; Motor</th>
                <th>Keluhan</th>
                <th>Suku Cadang</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>
                        <strong>{{ $order->no_invoice }}</strong><br>
                        <small style="color: #6b7280;">Masuk: {{ $order->tanggal_masuk }}</small>
                    </td>
                    <td>
                        {{ $order->customer->nama }}<br>
                        <small style="color: #6b7280;">{{ $order->customer->plat_nomor }} ({{ $order->customer->merk_motor }})</small>
                    </td>
                    <td>{{ $order->keluhan }}</td>
                    <td>
                        @forelse ($order->serviceItems as $item)
                            {{ $item->sparepart->nama_part }} ({{ $item->jumlah }}x)@if (!$loop->last), @endif
                        @empty
                            <em>Hanya jasa servis</em>
                        @endforelse
                    </td>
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
                    <td>
                        <a href="{{ route('service-orders.show', $order->id) }}">Nota</a>
                        |
                        <a href="{{ route('service-orders.edit', $order->id) }}">Edit</a>

                        @if ($order->status === 'dikerjakan')
                            |
                            <form class="inline" action="{{ route('service-orders.selesaikan', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-success btn-sm">Selesaikan</button>
                            </form>
                        @endif

                        |
                        <form class="inline" action="{{ route('service-orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Yakin hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada transaksi servis.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
@endsection