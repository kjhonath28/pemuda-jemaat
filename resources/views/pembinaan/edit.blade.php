@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Edit Pembinaan / Pengkaderan</h2>

        <form action="{{ route('pembinaan.update', $pembinaan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="judul" class="form-label">Judul Kegiatan</label>
                <input type="text" name="judul" id="judul" class="form-control" required
                    value="{{ old('judul', $pembinaan->judul) }}">
                @error('judul')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" required
                    value="{{ old('tanggal', $pembinaan->tanggal) }}">
                @error('tanggal')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="pemateri" class="form-label">Pemateri</label>
                <input type="text" name="pemateri" id="pemateri" class="form-control"
                    value="{{ old('pemateri', $pembinaan->pemateri) }}">
                @error('pemateri')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi / Catatan</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $pembinaan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Perbarui
            </button>
            <a href="{{ route('pembinaan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
