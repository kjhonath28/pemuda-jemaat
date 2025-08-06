@extends('layouts.app')

@section('content')
    <div class="container px-3">
        <h3>Usulan & Aspirasi</h3>

        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'pengurus')
            <a href="{{ route('aspirasi.create') }}" class="btn btn-primary mb-3">+ Tambah Aspirasi</a>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 20px;">No</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Isi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aspirasi as $aspirasi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $aspirasi->nama }}</td>
                            <td>{{ $aspirasi->kategori }}</td>
                            <td>{{ $aspirasi->isi }}</td>
                            <td>{{ \Carbon\Carbon::parse($aspirasi->tanggal)->format('d-m-Y') }}</td>
                            <td>
                                @if (auth()->user()->role === 'Ketua')
                                    <form action="{{ route('aspirasi.setujui', $aspirasi->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button class="btn btn-success btn-sm">Setujui</button>
                                    </form>
                                    <form action="{{ route('aspirasi.tolak', $aspirasi->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button class="btn btn-warning btn-sm">Tolak</button>
                                    </form>
                                    <form action="{{ route('aspirasi.tunda', $aspirasi->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button class="btn btn-secondary btn-sm">Tunda</button>
                                    </form>
                                @elseif(auth()->user()->role === 'admin' || auth()->user()->role === 'pengurus')
                                    <a href="{{ route('aspirasi.edit', $aspirasi->id) }}" class="btn btn-sm btn-warning"
                                        class="d-flex gap-1">Edit</a>
                                    <form action="{{ route('aspirasi.destroy', $aspirasi->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endsection
