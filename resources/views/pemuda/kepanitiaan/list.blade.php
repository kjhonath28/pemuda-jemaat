@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Daftar Kepanitiaan</h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">
            @foreach ($kepanitiaan as $item)
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>{{ $item->nama }}</h5>
                        <p>Tanggal Mulai: {{ $item->tanggal_mulai }}</p>

                        @php
                            $status = null;
                            foreach ($item->anggota as $anggota) {
                                if ($anggota->user_id === Auth::id()) {
                                    $status = $anggota->status;
                                    break;
                                }
                            }
                        @endphp

                        @if ($status === 'menunggu')
                            <button class="btn btn-warning btn-sm" disabled>Menunggu</button>
                        @elseif ($status === 'diterima')
                            <span class="badge bg-success">Sudah Bergabung</span>
                        @elseif ($status === 'ditolak')
                            <form action="{{ route('kepanitiaan.gabung', $item->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-primary btn-sm">Ajukan Ulang</button>
                            </form>
                        @else
                            <form action="{{ route('kepanitiaan.gabung', $item->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-primary btn-sm">Gabung</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
