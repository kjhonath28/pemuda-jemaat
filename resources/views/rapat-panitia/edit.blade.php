@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Edit Rapat Panitia</h3>

        <form action="{{ route('rapat.panitia.update', $rapat->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Rapat</label>
                <input type="text" name="judul" class="form-control" value="{{ $rapat->judul }}" required>
            </div>

            <div class="mb-3">
                <label for="waktu" class="form-label">Waktu</label>
                <input type="datetime-local" name="waktu" class="form-control"
                    value="{{ \Carbon\Carbon::parse($rapat->waktu)->format('Y-m-d\TH:i') }}" required>
            </div>

            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" value="{{ $rapat->lokasi }}">
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4">{{ $rapat->deskripsi }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('rapat.panitia.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
