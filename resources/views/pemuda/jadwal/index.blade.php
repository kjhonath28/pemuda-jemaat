@extends('layouts.app')

@section('title', 'Jadwal Ibadah')

@section('content')
    <div class="container">
        <h3 class="mb-4">Jadwal Ibadah</h3>

        @if ($jadwal->count())
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Tempat</th>
                        <th>Tema</th>
                        <th>Pelayan Firman</th>
                        <th>Pengantar Pujian</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jadwal as $item)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d M Y') }}</td>
                            <td>{{ $item->waktu }}</td>
                            <td>{{ $item->tempat }}</td>
                            <td>{{ $item->tema }}</td>
                            <td>{{ $item->pelayan_firman }}</td>
                            <td>{{ $item->pengantar_pujian }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-warning">Belum ada jadwal ibadah yang tersedia.</div>
        @endif
    </div>
@endsection
