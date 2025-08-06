@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Jadwal Ibadah Mendatang</h3>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Tempat</th>
                            <th>Tema</th>
                            <th>Pelayan Firman</th>
                            <th>Pengantar Pujian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwal as $j)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</td>
                                <td>{{ $j->waktu }}</td>
                                <td>{{ $j->tempat }}</td>
                                <td>{{ $j->tema }}</td>
                                <td>{{ $j->pelayan_firman }}</td>
                                <td>{{ $j->pengantar_pujian }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada jadwal ibadah mendatang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $jadwal->links() }}
            </div>
        </div>
    </div>
@endsection
