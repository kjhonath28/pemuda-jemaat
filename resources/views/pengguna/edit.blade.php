@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Pengguna</h2>

        <form action="{{ route('pengguna.update', $pengguna->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" id="name" class="form-control"
                    value="{{ old('name', $pengguna->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control"
                    value="{{ old('email', $pengguna->email) }}" required>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="" disabled>Pilih role</option>
                    <option value="admin" {{ $pengguna->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="ketua" {{ $pengguna->role == 'ketua' ? 'selected' : '' }}>Ketua</option>
                    <option value="pengurus" {{ $pengguna->role == 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                    <option value="pemuda" {{ $pengguna->role == 'pemuda' ? 'selected' : '' }}>Pemuda</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
