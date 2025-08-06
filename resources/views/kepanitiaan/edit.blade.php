@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Edit Kepanitiaan</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kepanitiaan.update', $kepanitiaan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Kepanitiaan</label>
                <input type="text" name="nama" class="form-control" value="{{ $kepanitiaan->nama }}" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ $kepanitiaan->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $kepanitiaan->tanggal_mulai }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control"
                    value="{{ $kepanitiaan->tanggal_selesai }}">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('kepanitiaan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
