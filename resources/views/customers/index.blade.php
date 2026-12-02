@extends('layouts.app')

@section('title', 'Daftar Pelanggan')

@section('content')
    <h1>Daftar Pelanggan</h1>

    <p><a href="{{ route('customers.create') }}" class="btn">+ Tambah Pelanggan</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>No. HP</th>
                <th>Plat Nomor</th>
                <th>Merk Motor</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td>{{ $customer->id }}</td>
                    <td>{{ $customer->nama }}</td>
                    <td>{{ $customer->no_hp }}</td>
                    <td><strong>{{ $customer->plat_nomor }}</strong></td>
                    <td>{{ $customer->merk_motor }}</td>
                    <td>
                        <span class="badge {{ $customer->status === 'aktif' ? 'badge-success' : 'badge-danger' }}">
                            {{ ucfirst($customer->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('customers.show', $customer->id) }}">Detail</a>
                        |
                        <a href="{{ route('customers.edit', $customer->id) }}">Edit</a>
                        |
                        <form class="inline" action="{{ route('customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Yakin hapus pelanggan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data pelanggan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $customers->links() }}
@endsection