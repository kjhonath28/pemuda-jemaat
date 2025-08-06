@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Tambah Kehadiran - {{ $jadwal->tema }} ({{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }})</h4>

        <form action="{{ route('daftar-hadir.store') }}" method="POST" class="mt-4">
            @csrf

            <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">

            <div class="mb-3">
                <label for="nama_jemaat" class="form-label">Nama Jemaat</label>
                <input type="text" name="nama_jemaat" class="form-control" required placeholder="Masukkan nama jemaat">
            </div>

            <div class="mb-3">
                <label class="form-label">Status Kehadiran</label>
                <div>
                    <label class="form-check form-check-inline">
                        <input type="radio" name="status_hadir" value="hadir" class="form-check-input" checked>
                        Hadir
                    </label>
                    <label class="form-check form-check-inline">
                        <input type="radio" name="status_hadir" value="tidak hadir" class="form-check-input">
                        Tidak Hadir
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('daftar-hadir.show', $jadwal->id) }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
