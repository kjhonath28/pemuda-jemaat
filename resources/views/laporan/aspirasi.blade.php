@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Laporan Aspirasi & Usulan</h4>

        <form method="GET" action="{{ route('laporan.aspirasi') }}" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="nama" class="form-control" placeholder="Cari nama pengusul"
                    value="{{ request('nama') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Status --</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">Filter</button>
            </div>
            <div class="col-md-3">
                <a href="{{ route('laporan.aspirasi.cetak') }}" class="btn btn-danger w-100" target="_blank">Cetak PDF</a>
            </div>
        </form>

        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Isi</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aspirasi ?? [] as $i => $a)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $a->nama }}</td>
                        <td>{{ $a->kategori }}</td>
                        <td>{{ $a->isi }}</td>
                        <td>{{ $a->status }}</td>
                        <td>{{ $a->respon ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
