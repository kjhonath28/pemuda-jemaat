@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Tambah Program Kerja</h4>
        <form action="{{ route('program-kerja.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Judul Program</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control">
            </div>

            <div class="mb-3">
                <label>Penanggung Jawab</label>
                <input type="text" name="penanggung_jawab" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select" required>
                    <option value="direncanakan">Direncanakan</option>
                    <option value="berjalan">Berjalan</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('program-kerja.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
