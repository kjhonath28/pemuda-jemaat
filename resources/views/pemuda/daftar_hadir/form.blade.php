@extends('layouts.app')

@section('title', 'Isi Daftar Hadir Ibadah')

@section('content')
    <div class="container">
        <h3>Form Daftar Hadir Ibadah</h3>

        <form action="{{ route('daftarhadir.pemuda.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="jadwal_id" class="form-label">Pilih Jadwal Ibadah</label>
                <select name="jadwal_id" class="form-select" required>
                    <option value="">-- Pilih Jadwal --</option>
                    @foreach ($jadwal as $j)
                        <option value="{{ $j->id }}">
                            {{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }} - {{ $j->tema }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="nama_jemaat" class="form-label">Nama Jemaat</label>
                <input type="text" name="nama_jemaat" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="status_hadir" class="form-label">Status</label>
                <select name="status_hadir" class="form-select" required>
                    <option value="hadir">Hadir</option>
                    <option value="tidak hadir">Tidak Hadir</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Kirim</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
