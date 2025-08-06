@extends('layouts.app')

@section('title', 'Isi Usulan & Aspirasi')

@section('content')
    <div class="container">
        <h3>Isi Usulan / Aspirasi</h3>

        <form action="{{ route('aspirasi.storepemuda') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Pemuda (boleh tulis "Anonim")</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Usulan">Usulan</option>
                    <option value="Aspirasi">Aspirasi</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="isi" class="form-label">Isi Usulan / Aspirasi</label>
                <textarea name="isi" class="form-control" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <button type="submit" class="btn btn-success">Kirim</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
