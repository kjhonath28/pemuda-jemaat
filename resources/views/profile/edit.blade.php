@extends('layouts.app')

@section('content')
    <div class="py-3 px-2">
        <h2 class="mb-4">Edit Profil</h2>

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success">
                Profil berhasil diperbarui.
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" class="form-control" id="email" name="email"
                    value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                    <div class="alert alert-warning mt-2">
                        Alamat email belum diverifikasi.
                        <form id="send-verification" method="POST" action="{{ route('verification.send') }}"
                            class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link p-0 m-0 align-baseline">
                                Klik di sini untuk kirim ulang verifikasi
                            </button>
                        </form>
                    </div>
                    @if (session('status') === 'verification-link-sent')
                        <div class="alert alert-success mt-2">
                            Tautan verifikasi baru telah dikirim ke email Anda.
                        </div>
                    @endif
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
@endsection
