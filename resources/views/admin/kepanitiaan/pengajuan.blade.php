@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Pengajuan Gabung Kepanitiaan</h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Pemuda</th>
                    <th>Nama Kepanitiaan</th>
                    <th>Status</th>
                    <th>Diajukan Pada</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuan as $item)
                    <tr>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->kepanitiaan->nama }}</td>
                        <td>
                            @if ($item->status === 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif ($item->status === 'diterima')
                                <span class="badge bg-success">Diterima</span>
                            @elseif ($item->status === 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                        <td>
                            @if ($item->status === 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>

                                <form action="{{ route('admin.kepanitiaan.setujui', $item->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success"
                                        onclick="return confirm('Setujui pengajuan ini?')">✔</button>
                                </form>

                                <form action="{{ route('admin.kepanitiaan.tolak', $item->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Tolak pengajuan ini?')">✖</button>
                                </form>
                            @elseif ($item->status === 'diterima')
                                <span class="badge bg-success">Diterima</span>
                            @elseif ($item->status === 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada pengajuan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
