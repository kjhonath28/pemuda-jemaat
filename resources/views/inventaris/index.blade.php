@extends('layouts.app')

@section('title', 'Inventaris Pemuda')

@section('content')
    <div class="container-fluid">
        <h1 class="mb-4 text-3xl fw-bold">Inventaris Pemuda</h1>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('inventaris.create') }}" class="btn btn-primary">Tambah Inventaris</a>
            <form action="{{ route('inventaris.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2"
                    placeholder="Cari nama barang atau lokasi...">
                <button type="submit" class="btn btn-success">Cari</button>
            </form>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-striped m-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventaris as $item)
                            <tr>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>{{ $item->lokasi }}</td>
                                <td>{{ ucfirst($item->kondisi) }}</td>
                                <td>
                                    <a href="{{ route('inventaris.edit', $item->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('inventaris.destroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin hapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data inventaris.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $inventaris->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
