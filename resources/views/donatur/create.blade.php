@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Tambah Donatur</h3>

        <form action="{{ route('donatur.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Donatur</label>
                <input type="text" class="form-control" name="nama" required>
            </div>
            <div class="mb-3">
                <label for="nominal" class="form-label">Nominal (Rp)</label>
                <input type="number" class="form-control" name="nominal" required>
            </div>
            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('donatur.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
