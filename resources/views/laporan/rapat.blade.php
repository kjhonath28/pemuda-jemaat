@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Laporan Rapat Panitia</h3>

        <form method="GET" action="{{ route('laporan.rapat') }}" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="bulan" class="form-control">
                    <option value="">-- Pilih Bulan --</option>
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="tahun" class="form-control" placeholder="Tahun"
                    value="{{ request('tahun') }}">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary" type="submit">Tampilkan</button>
                <a href="{{ route('laporan.rapat.pdf', request()->all()) }}" class="btn btn-danger">Cetak PDF</a>
            </div>
        </form>

        <h5>Rekap Jumlah Rapat per Panitia</h5>
        <ul>
            @foreach ($rekap as $p)
                <li>{{ $p->nama }}: {{ $p->rapat_count }} rapat</li>
            @endforeach
        </ul>

        <hr>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Panitia</th>
                    <th>Peserta Hadir</th>
                    <th>Hasil</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $r)
                    <tr>
                        <td>{{ $r->waktu }}</td>
                        <td>{{ $r->lokasi }}</td>
                        <td>{{ $r->kepanitiaan->nama ?? '-' }}</td>
                        <td>{{ $r->absensi->count() }}</td>
                        <td>{{ $r->deskripsi }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
