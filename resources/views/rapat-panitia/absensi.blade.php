@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Absensi - {{ $rapat->judul }}</h3>

        <form action="{{ route('rapat.panitia.absen.submit', $rapat->id) }}" method="POST">
            @csrf
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Hadir?</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($anggota as $anggotaItem)
                        <tr>
                            <td>{{ $anggotaItem->user->name }}</td>
                            <td>
                                <input type="checkbox" name="anggota[{{ $anggotaItem->user->id }}]" value="1"
                                    {{ isset($absensi[$anggotaItem->user->id]) && $absensi[$anggotaItem->user->id] ? 'checked' : '' }}>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" class="btn btn-success">Simpan Absensi</button>
        </form>
    </div>
@endsection
