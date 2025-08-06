@extends('layouts.app')

@section('content')
    <div class="container">
        <h4 class="mb-4">Laporan Daftar Hadir Ibadah</h4>

        <form method="GET" action="{{ route('laporan.ibadah') }}" class="d-flex gap-2">
            <select name="bulan" class="form-select" style="max-width: 200px;">
                <option value="">-- Pilih Bulan --</option>
                @foreach ([
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ] as $num => $nama)
                    <option value="{{ $num }}" {{ request('bulan') == $num ? 'selected' : '' }}>
                        {{ $nama }}
                    </option>
                @endforeach
            </select>

            <input type="text" name="tahun" placeholder="Tahun" class="form-control"
                style="width: 100px;" value="{{ request('tahun') }}">

            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <a href="{{ route('laporan.ibadah.cetak', ['bulan' => request('bulan'), 'tahun' => request('tahun')]) }}"
                target="_blank" class="btn btn-success btn-sm">
                Cetak PDF
            </a>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pengantar Pujian</th>
                    <th>Jumlah Hadir</th>
                    <th>Pelayan Firman</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grouped as $jadwalId => $items)
                    @php
                        $jadwal = optional($items->first()->jadwal);
                        $tanggal = $jadwal->tanggal;
                        $absensi = $items->where('status_hadir', 'hadir')->count();
                    @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</td>
                        <td>{{ $jadwal->pengantar_pujian }}</td>
                        <td>{{ $absensi }} orang</td>
                        <td>{{ $jadwal->pelayan_firman }}</td>
                    </tr>
                @endforeach

            </tbody>
        </table>


        <div class="mt-4">
            <p><strong>Total Ibadah:</strong> {{ $statistik['total_ibadah'] }}</p>
            <p><strong>Total Kehadiran:</strong> {{ $statistik['total_kehadiran'] }} orang</p>
            <p><strong>Rata-rata Kehadiran:</strong> {{ number_format($statistik['rata_rata'], 1) }} orang/ibadah</p>
        </div>
    </div>
@endsection
