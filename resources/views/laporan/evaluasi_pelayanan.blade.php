@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Laporan Evaluasi Pelayanan Pemuda</h3>

        <form method="GET" action="{{ route('laporan.evaluasi') }}" class="mb-4 row g-3">
            <div class="col-md-3">
                <label>Tanggal Mulai</label>
                <input type="date" name="mulai" class="form-control" value="{{ request('mulai') }}">
            </div>
            <div class="col-md-3">
                <label>Tanggal Sampai</label>
                <input type="date" name="sampai" class="form-control" value="{{ request('sampai') }}">
            </div>
            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('laporan.evaluasi.cetak', request()->only(['mulai', 'sampai'])) }}"
                    class="btn btn-success" target="_blank">Cetak PDF</a>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Pelayan</th>
                    <th>Penilai</th>
                    <th>Nilai</th>
                    <th>Komentar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($evaluasi as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pelayanan)->format('d-m-Y') }}</td>
                        <td>{{ $item->jenis_pelayanan }}</td>
                        <td>{{ $item->nama_pelayan }}</td>
                        <td>{{ $item->penilai }}</td>
                        <td>{{ $item->nilai }}</td>
                        <td>{{ $item->komentar ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
