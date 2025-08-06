@extends('layouts.app')

@section('title', 'Keuangan')

@section('content')
    <div class="container-fluid">
        <h1 class="mb-4 text-3xl fw-bold">Keuangan</h1>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('keuangan.create') }}" class="btn btn-primary">Tambah Keuangan</a>
            <form action="{{ route('keuangan.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2"
                    placeholder="Cari keterangan atau kategori...">
                <select name="jenis" class="form-select me-2">
                    <option value="">Semua</option>
                    <option value="pemasukan" {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="pengeluaran" {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran
                    </option>
                </select>
                <button type="submit" class="btn btn-success">Terapkan</button>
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
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($keuangan as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                <td>{{ ucfirst($item->jenis) }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                <td>{{ $item->keterangan }}</td>
                                <td>
                                    <a href="{{ route('keuangan.edit', $item->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('keuangan.destroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin hapus data?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Data keuangan belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $keuangan->withQueryString()->links() }}
        </div>

        <hr class="my-4">

        <h4 class="mb-3 fw-bold">Rekapitulasi Kas Pemuda</h4>

        <div class="card mb-3">
            <div class="card-body">
                <h5>Saldo Saat Ini: <span class="text-success">Rp {{ number_format($saldo, 0, ',', '.') }}</span></h5>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card border-success mb-3">
                    <div class="card-header bg-success text-white">Total Pemasukan</div>
                    <div class="card-body">
                        <h5>Rp {{ number_format($pemasukan, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-danger mb-3">
                    <div class="card-header bg-danger text-white">Total Pengeluaran</div>
                    <div class="card-body">
                        <h5>Rp {{ number_format($pengeluaran, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
