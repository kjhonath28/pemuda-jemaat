@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Kepanitiaan</h3>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $kepanitiaan->nama }}</h5>
                <p class="card-text"><strong>Deskripsi:</strong> {{ $kepanitiaan->deskripsi }}</p>
                <p class="card-text"><strong>Tanggal Dibuat:</strong> {{ $kepanitiaan->created_at->format('d M Y') }}</p>
                <p class="card-text"><strong>Jumlah Anggota:</strong> {{ $kepanitiaan->users()->count() ?? '0' }}</p>
            </div>
        </div>

        <a href="{{ route('kepanitiaan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </div>
@endsection
