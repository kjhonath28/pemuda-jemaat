@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Evaluasi Pelayanan Pemuda</h3>

        <a href="{{ route('evaluasi.create') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus-circle"></i> Tambah Evaluasi
        </a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Nama Pelayan</th>
                        <th>Penilai</th>
                        <th>Nilai</th>
                        <th>Komentar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($evaluasi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pelayanan)->format('d M Y') }}</td>
                            <td>{{ $item->jenis_pelayanan }}</td>
                            <td>{{ $item->nama_pelayan }}</td>
                            <td>{{ $item->penilai }}</td>
                            <td>{{ $item->nilai }}</td>
                            <td>{{ $item->komentar }}</td>
                            <td>
                                <a href="{{ route('evaluasi.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('evaluasi.destroy', $item->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    @if ($evaluasi->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada data evaluasi.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
