@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Edit Jadwal Ibadah</h2>

        <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $jadwal->tanggal }}" required>
            </div>

            <div class="mb-3">
                <label for="waktu" class="form-label">Waktu</label>
                <input type="text" name="waktu" class="form-control" value="{{ $jadwal->waktu }}" required>
            </div>

            <div class="mb-3">
                <label for="tempat" class="form-label">Tempat</label>
                <input type="text" name="tempat" class="form-control" value="{{ $jadwal->tempat }}" required>
            </div>

            <div class="mb-3">
                <label for="tema" class="form-label">Tema</label>
                <input type="text" name="tema" class="form-control" value="{{ $jadwal->tema }}" required>
            </div>

            <div class="mb-3">
                <label for="pelayan_firman" class="form-label">Pelayan Firman</label>
                <input type="text" name="pelayan_firman" class="form-control" value="{{ $jadwal->pelayan_firman }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="pengantar_pujian" class="form-label">Pengantar Pujian</label>
                <input type="text" name="pengantar_pujian" class="form-control" value="{{ $jadwal->pengantar_pujian }}"
                    required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('jadwal.list') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
