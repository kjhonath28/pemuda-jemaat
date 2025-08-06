@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Daftar Rapat</h2>
        <a href="{{ route('rapat.create') }}" class="btn btn-primary mb-3">Tambah Rapat</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Tempat</th>
                    <th>Peserta</th>
                    <th>Hasil</th>
                    <th>Lampiran</th>
                    <th>Aksi</th>
                    <th>Status Keputusan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rapat as $rapat)
                    <tr>
                        <td>{{ $rapat->judul }}</td>
                        <td>{{ $rapat->tanggal }}</td>
                        <td>{{ $rapat->waktu }}</td>
                        <td>{{ $rapat->tempat }}</td>
                        <td>{{ $rapat->peserta }}</td>
                        <td>{{ $rapat->hasil }}</td>
                        <td>
                            @if ($rapat->lampiran)
                                <a href="{{ Storage::url($rapat->lampiran) }}" target="_blank">Lihat</a>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('rapat.edit', $rapat->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('rapat.destroy', $rapat->id) }}" method="POST"
                                style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus rapat ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                        <td>
                            @if (auth()->user() && auth()->user()->role === 'ketua' && $rapat->status_keputusan === 'menunggu')
                                <form action="{{ route('rapat.keputusan', $rapat->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="aksi" value="disetujui">
                                    <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                </form>
                                <form action="{{ route('rapat.keputusan', $rapat->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="aksi" value="ditolak">
                                    <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                                <form action="{{ route('rapat.keputusan', $rapat->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="aksi" value="ditunda">
                                    <button type="submit" class="btn btn-secondary btn-sm">Tunda</button>
                                </form>
                            @else
                                <span class="text-muted">{{ ucfirst($rapat->status_keputusan) }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
