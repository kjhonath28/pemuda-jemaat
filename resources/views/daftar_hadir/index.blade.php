@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Daftar Jadwal Ibadah</h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Tema</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($jadwal as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                        <td>{{ $item->tema }}</td>
                        <td>
                            <a href="{{ route('daftar-hadir.show', $item->id) }}" class="btn btn-primary btn-sm">Lihat
                                Hadir</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
