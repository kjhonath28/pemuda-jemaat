@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Daftar Jadwal Ibadah</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('jadwal.create') }}" class="btn btn-primary mb-3">+ Tambah Jadwal</a>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Tempat</th>
                    <th>Tema</th>
                    <th>Pelayan Firman</th>
                    <th>Pengantar Pujian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jadwal as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                        <td>{{ $item->waktu }}</td>
                        <td>{{ $item->tempat }}</td>
                        <td>{{ $item->tema }}</td>
                        <td>{{ $item->pelayan_firman }}</td>
                        <td>{{ $item->pengantar_pujian }}</td>
                        <td>
                            <a href="{{ route('jadwal.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('jadwal.destroy', $item->id) }}" method="POST"
                                style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada jadwal ibadah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $jadwal->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
