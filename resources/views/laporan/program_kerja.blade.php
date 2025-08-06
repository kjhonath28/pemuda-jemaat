@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Laporan Program Kerja</h4>

        <form method="GET" action="{{ route('laporan.program-kerja') }}" class="mb-3">
            <div class="row">
                <div class="col-md-3">
                    <input type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Tahun"
                        class="form-control">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                </div>
                @if (request('tahun'))
                    <div class="col-md-3">
                        <a href="{{ route('laporan.program-kerja.cetak', request()->all()) }}" target="_blank"
                            class="btn btn-danger">Cetak PDF</a>
                    </div>
                @endif
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Penanggung Jawab</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($programKerja as $item)
                    <tr>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td>{{ $item->tanggal_mulai }}</td>
                        <td>{{ $item->tanggal_selesai }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                        <td>{{ $item->penanggung_jawab }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
