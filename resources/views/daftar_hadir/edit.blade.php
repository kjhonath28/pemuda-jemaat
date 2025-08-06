@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Edit Kehadiran</h4>

        <form action="{{ route('daftar-hadir.update', $data->id) }}" method="POST" class="mt-4">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Jemaat</label>
                <input type="text" name="nama_jemaat" class="form-control" value="{{ $data->nama_jemaat }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Kehadiran</label>
                <div>
                    <label class="form-check form-check-inline">
                        <input type="radio" name="status_hadir" value="hadir" class="form-check-input"
                            {{ $data->status_hadir === 'hadir' ? 'checked' : '' }}> Hadir
                    </label>
                    <label class="form-check form-check-inline">
                        <input type="radio" name="status_hadir" value="tidak hadir" class="form-check-input"
                            {{ $data->status_hadir === 'tidak hadir' ? 'checked' : '' }}> Tidak Hadir
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('daftar-hadir.show', $data->jadwal_id) }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
