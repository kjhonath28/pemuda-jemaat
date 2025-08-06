@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Daftar Hadir Ibadah Pemuda</h3>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Tanggal Ibadah</th>
                    <th>Waktu</th>
                    <th>Nama Jemaat</th>
                    <th>Status Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($absensi as $absen)
                    <tr>
                        <td>{{ $absen->jadwal->tanggal ?? '-' }}</td>
                        <td>{{ $absen->jadwal->waktu ?? '-' }}</td>
                        <td>{{ $absen->nama_jemaat }}</td>
                        <td>
                            @if ($absen->status_hadir === 'hadir')
                                <span class="badge bg-success">Hadir</span>
                            @else
                                <span class="badge bg-danger">Tidak Hadir</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $absensi->links() }}
    </div>
@endsection
