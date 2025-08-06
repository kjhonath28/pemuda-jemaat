@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Edit Program Kerja</h4>
        <form action="{{ route('program-kerja.update', $data->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label>Judul Program</label>
                <input type="text" name="judul" value="{{ $data->judul }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ $data->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $data->tanggal_mulai }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ $data->tanggal_selesai }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Penanggung Jawab</label>
                <input type="text" name="penanggung_jawab" value="{{ $data->penanggung_jawab }}" class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select" required>
                    <option value="direncanakan" {{ $data->status == 'direncanakan' ? 'selected' : '' }}>Direncanakan
                    </option>
                    <option value="berjalan" {{ $data->status == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                    <option value="selesai" {{ $data->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <button class="btn btn-success">Update</button>
            <a href="{{ route('program-kerja.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
