{{-- resources/views/keuangan/show.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Transaksi Keuangan</h3>

        <div class="card">
            <div class="card-body">
                <p><strong>Tanggal:</strong> {{ $keuangan->tanggal->format('d M Y') }}</p>
                <p><strong>Jenis:</strong> {{ ucfirst($keuangan->jenis) }}</p>
                <p><strong>Kategori:</strong> {{ $keuangan->kategori }}</p>
                <p><strong>Jumlah:</strong> Rp {{ number_format($keuangan->jumlah, 0, ',', '.') }}</p>
                <p><strong>Keterangan:</strong> {{ $keuangan->keterangan ?? '-' }}</p>
            </div>
        </div>

        <a href="{{ route('keuangan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </div>
@endsection
