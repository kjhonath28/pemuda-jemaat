@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Laporan Inventaris Pemuda</h4>

        <form method="GET" action="{{ route('laporan.inventaris') }}" class="row mb-3">
            <div class="col-md-3">
                <select name="kondisi" class="form-select me-2">
                    <option value="">-- Pilih Kondisi --</option>
                    <option value="Baik" {{ request('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Rusak" {{ request('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="Hilang" {{ request('kondisi') == 'Hilang' ? 'selected' : '' }}>Hilang</option>
                </select>

            </div>
            <div class="col-md-3">
                <select name="tahun" class="form-control">
                    <option value="">-- Pilih Tahun --</option>
                    @for ($y = now()->year; $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>
                            {{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary" type="submit">Filter</button>
            </div>
            <div class="col-md-3 text-end">
                <a href="{{ route('laporan.inventaris.cetak', request()->all()) }}" target="_blank"
                    class="btn btn-danger">Cetak PDF</a>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Kondisi</th>
                    <th>Jumlah</th>
                    <th>Lokasi Penyimpanan</th>
                    <th>Tanggal Input</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inventaris as $item)
                    <tr>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->kondisi }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
