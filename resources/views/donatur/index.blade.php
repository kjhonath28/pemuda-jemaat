@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Daftar Donatur</h3>

        <a href="{{ route('donatur.create') }}" class="btn btn-primary mb-3">+ Tambah Donatur</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Nominal</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donatur as $d)
                            <tr>
                                <td>{{ $donatur->firstItem() + $loop->index }}</td>
                                <td>{{ $d->nama }}</td>
                                <td>Rp {{ number_format($d->nominal, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}</td>
                                <td>
                                    <form action="{{ route('donatur.destroy', $d->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin nonaktifkan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Nonaktifkan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data donatur.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $donatur->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
