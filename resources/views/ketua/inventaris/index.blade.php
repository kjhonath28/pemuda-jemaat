@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Inventaris Pemuda</h3>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventaris as $item)
                            <tr>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>{{ $item->lokasi }}</td>
                                <td>{{ ucfirst($item->kondisi) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data inventaris.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $inventaris->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
