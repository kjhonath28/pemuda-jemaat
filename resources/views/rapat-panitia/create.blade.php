@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Tambah Rapat Panitia</h3>

        <form action="{{ route('rapat.panitia.store') }}" method="POST">
            @csrf

            {{-- Kepanitiaan --}}
            <div class="mb-3">
                <label for="kepanitiaan_id" class="form-label">Pilih Kepanitiaan</label>
                <select name="kepanitiaan_id" class="form-select" required>
                    <option value="">-- Pilih Kepanitiaan --</option>
                    @foreach ($kepanitiaan as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Judul --}}
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Rapat</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            {{-- Waktu --}}
            <div class="mb-3">
                <label for="waktu" class="form-label">Waktu</label>
                <input type="datetime-local" name="waktu" class="form-control" required>
            </div>

            {{-- Lokasi --}}
            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control">
            </div>

            {{-- Deskripsi --}}
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"></textarea>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('rapat.panitia.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
