@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Laporan Kegiatan Pemuda</h3>

        <form method="GET" action="{{ route('laporan.kegiatan') }}" class="row mb-3">
            <div class="col-md-3">
                <label>Bulan</label>
                <select name="bulan" class="form-select" required>
                    <option value="">-- Pilih Bulan --</option>
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->locale('id')->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label>Tahun</label>
                <select name="tahun" class="form-select" required>
                    <option value="">-- Pilih Tahun --</option>
                    @for ($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3 align-self-end">
                <button class="btn btn-primary">Tampilkan</button>
            </div>
        </form>

        @if (count($data))
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Tempat</th>
                        <th>Penanggung Jawab</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $i => $k)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $k->nama_kegiatan }}</td>
                            <td>{{ \Carbon\Carbon::parse($k->tanggal)->format('d M Y') }}</td>
                            <td>{{ $k->waktu }}</td>
                            <td>{{ $k->tempat }}</td>
                            <td>{{ $k->penanggung_jawab }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <form action="{{ route('laporan.kegiatan.cetak') }}" method="GET" target="_blank">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <button class="btn btn-success mt-2">Cetak PDF</button>
            </form>
        @endif
    </div>
@endsection
