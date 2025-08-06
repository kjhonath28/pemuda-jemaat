@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Daftar Hadir - {{ $jadwal->tema }} ({{ $jadwal->tanggal }})</h3>

        <a href="{{ route('daftar-hadir.create', $jadwal->id) }}" class="btn btn-success mb-3">+ Tambah Kehadiran</a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nama Jemaat</th>
                    <th>Status Hadir</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($hadir as $data)
                    <tr>
                        <td>{{ $data->nama_jemaat }}</td>
                        <td>
                            <span class="badge bg-{{ $data->status_hadir === 'hadir' ? 'success' : 'danger' }}">
                                {{ ucfirst($data->status_hadir) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('daftar-hadir.edit', $data->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('daftar-hadir.destroy', $data->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
