@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Laporan Keuangan Pemuda</h3>

        <form action="{{ route('laporan.keuangan.filter') }}" method="GET" class="row g-3 mb-4">
            <div class="d-flex align-items-center mb-3 gap-2">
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

                <input type="number" name="tahun" class="form-control" placeholder="Masukkan Tahun"
                    style="max-width: 150px;">

                <button class="btn btn-primary">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>

                {{-- Tombol Cetak PDF --}}
                <a href="{{ route('laporan.keuangan.cetak', ['bulan' => request('bulan'), 'tahun' => request('tahun')]) }}"
                    class="btn btn-outline-primary">
                    <i class="bi bi-printer"></i> Cetak PDF
                </a>
            </div>
        </form>

        @isset($hasil)
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hasil as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d M Y') }}</td>
                            <td>{{ ucfirst($row->jenis) }}</td>
                            <td>Rp{{ number_format($row->jumlah, 0, ',', '.') }}</td>
                            <td>{{ $row->keterangan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endisset
    </div>
@endsection
