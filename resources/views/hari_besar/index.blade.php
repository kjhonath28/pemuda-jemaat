@extends('layouts.app')

@section('title', 'Hari Besar Pemuda')

@section('content')
    <div class="container">
        <h2 class="mb-4">Daftar Hari Besar Pemuda</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('hari-besar.create') }}" class="btn btn-primary mb-3">
            <i class="bi bi-plus-circle"></i> Tambah Hari Besar
        </a>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($haris as $index => $hari)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $hari->nama }}</td>
                            <td>{{ \Carbon\Carbon::parse($hari->tanggal)->format('d M Y') }}</td>
                            <td>{{ $hari->deskripsi ?? '-' }}</td>
                            <td>
                                <a href="{{ route('hari-besar.edit', $hari->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('hari-besar.destroy', $hari->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data Hari Besar Pemuda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
