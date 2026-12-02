@extends('layouts.app')

@section('title', 'Daftar Suku Cadang')

@section('content')
    <h1>Daftar Suku Cadang</h1>

    <p><a href="{{ route('spareparts.create') }}" class="btn">+ Tambah Suku Cadang</a></p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Suku Cadang</th>
                <th>Merk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($spareparts as $part)
                <tr>
                    <td>{{ $part->kode_part }}</td>
                    <td>{{ $part->nama_part }}</td>
                    <td>{{ $part->merk }}</td>
                    <td>{{ $part->category->nama_kategori }}</td>
                    <td>Rp {{ number_format($part->harga, 0, ',', '.') }}</td>
                    <td>{{ $part->stok }}</td>
                    <td>
                        <a href="{{ route('spareparts.show', $part->id) }}">Detail</a>
                        |
                        <a href="{{ route('spareparts.edit', $part->id) }}">Edit</a>
                        |
                        <form class="inline" action="{{ route('spareparts.destroy', $part->id) }}" method="POST" onsubmit="return confirm('Yakin hapus suku cadang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data suku cadang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $spareparts->links() }}
@endsection