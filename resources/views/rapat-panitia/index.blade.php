@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Daftar Rapat Panitia</h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('rapat.panitia.create') }}" class="btn btn-primary mb-3">+ Tambah Rapat</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Jenis Kepanitiaan</th>
                    <th>Judul</th>
                    <th>Waktu</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rapat as $item)
                    <tr>
                        <td>{{ $item->kepanitiaan->nama ?? '-' }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->waktu)->translatedFormat('d F Y - H:i') }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>
                            <a href="{{ route('rapat.panitia.absen', $item->id) }}" class="btn btn-sm btn-info">Lihat</a>
                            <a href="{{ route('rapat.panitia.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('rapat.panitia.destroy', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus rapat ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if ($rapat->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data rapat.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
