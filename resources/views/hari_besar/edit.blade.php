@extends('layouts.app')

@section('title', 'Edit Hari Besar Pemuda')

@section('content')
    <div class="container">
        <h2 class="mb-4">Edit Hari Besar Pemuda</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('hari-besar.update', $hariBesar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Hari Besar</label>
                <input type="text" name="nama" class="form-control" required
                    value="{{ old('nama', $hariBesar->nama) }}">
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required
                    value="{{ old('tanggal', $hariBesar->tanggal) }}">
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $hariBesar->deskripsi) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Perbarui
            </button>
            <a href="{{ route('hari-besar.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle"></i> Batal
            </a>
        </form>
    </div>
@endsection
