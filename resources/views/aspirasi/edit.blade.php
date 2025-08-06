@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Edit Usulan / Aspirasi</h3>

        <form action="{{ route('aspirasi.update', $aspirasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Pemuda</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $aspirasi->nama) }}" required>
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="Usulan" {{ $aspirasi->kategori == 'Usulan' ? 'selected' : '' }}>Usulan</option>
                    <option value="Aspirasi" {{ $aspirasi->kategori == 'Aspirasi' ? 'selected' : '' }}>Aspirasi</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="isi" class="form-label">Isi</label>
                <textarea name="isi" class="form-control" rows="4" required>{{ old('isi', $aspirasi->isi) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $aspirasi->tanggal) }}"
                    required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('aspirasi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
