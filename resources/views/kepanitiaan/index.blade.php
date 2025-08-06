@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Daftar Kepanitiaan</h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('kepanitiaan.create') }}" class="btn btn-primary mb-3">+ Tambah Kepanitiaan</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Kepanitiaan</th>
                    <th>Deskripsi</th>
                    <th>Periode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kepanitiaan as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->deskripsi ?? '-' }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }} -
                            {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') : 'Sekarang' }}
                        </td>
                        <td>
                            <a href="{{ route('kepanitiaan.show', $item->id) }}" class="btn btn-sm btn-info">Lihat</a>
                            <a href="{{ route('kepanitiaan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('kepanitiaan.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kepanitiaan ini?')" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data kepanitiaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
