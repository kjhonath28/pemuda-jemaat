@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card shadow p-4" style="background-color: rgba(255, 255, 255, 0.95); border-radius: 10px;">
            <h2>Menu Utama</h2>
            <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong> di Halaman Utama Pemuda Jemaat!</p>

            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card text-bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Pemuda</h5>
                            <p class="card-text">{{ $jumlahPemuda }} orang</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-bg-success">
                        <div class="card-body">
                            <h5 class="card-title">Pengurus</h5>
                            <p class="card-text">{{ $jumlahPengurus }} orang</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-bg-warning">
                        <div class="card-body">
                            <h5 class="card-title">Inventaris</h5>
                            <p class="card-text">{{ $jumlahInventaris }} item</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-bg-danger">
                        <div class="card-body">
                            <h5 class="card-title">Donatur</h5>
                            <p class="card-text">{{ $jumlahDonatur }} orang</p>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <h5>Jadwal Ibadah Mendatang</h5>
            <ul class="list-group">
                @forelse($jadwal as $j)
                    <li class="list-group-item">
                        {{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }} - {{ $j->tema ?? '-' }}
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada jadwal ibadah.</li>
                @endforelse
            </ul>
        </div>

        <!-- Visi & Misi -->
        <div class="card mt-4 mb-4">
            <div class="card-header bg-dark text-white">
                Visi & Misi
            </div>
            <div class="card-body">
                <h5><strong>Visi:</strong></h5>
                <p>Menjadi pemuda yang beriman, berilmu, dan berdampak bagi gereja serta masyarakat.</p>

                <h5><strong>Misi:</strong></h5>
                <ul>
                    <li>Meningkatkan kualitas iman melalui pembinaan rohani.</li>
                    <li>Mendorong keterlibatan aktif dalam pelayanan.</li>
                    <li>Menumbuhkan solidaritas dan kepedulian sosial.</li>
                    <li>Menjadi teladan dalam kehidupan sehari-hari.</li>
                </ul>
            </div>
        </div>

        <!-- Struktur Organisasi -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Struktur Organisasi Pemuda GKE Eppata
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <li class="list-group-item"><strong>Ketua:</strong> Hernando Fria Alvani</li>
                    <li class="list-group-item"><strong>Wakil Ketua:</strong> [Nama Wakil]</li>
                    <li class="list-group-item"><strong>Sekretaris:</strong> [Nama Sekretaris]</li>
                    <li class="list-group-item"><strong>Bendahara:</strong> [Nama Bendahara]</li>
                    <li class="list-group-item"><strong>Seksi Kegiatan:</strong> [Nama Seksi]</li>
                </ul>
            </div>
        </div>

        <!-- Pendeta Pembina -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                Pembina Rohani
            </div>
            <div class="card-body">
                <p><strong>Nama Pendeta Pemuda:</strong> Pdt. Asri Romi, S.Th</p>
            </div>
        </div>

    </div>
@endsection
