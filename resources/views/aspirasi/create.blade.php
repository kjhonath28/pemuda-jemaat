@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Form Tambah Usulan / Aspirasi</h3>

        <form action="{{ route('aspirasi.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Pemuda (boleh Anonim)</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Usulan" {{ old('kategori') == 'Usulan' ? 'selected' : '' }}>Usulan</option>
                    <option value="Aspirasi" {{ old('kategori') == 'Aspirasi' ? 'selected' : '' }}>Aspirasi</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="isi" class="form-label">Isi</label>
                <textarea name="isi" class="form-control" rows="4" required>{{ old('isi') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') ?? date('Y-m-d') }}"
                    required>
            </div>

            <button type="submit" class="btn btn-success">Kirim</button>
            <a href="{{ route('aspirasi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
