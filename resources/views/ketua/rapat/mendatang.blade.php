@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Rapat Mendatang</h3>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Tempat</th>
                    <th>Peserta</th>
                    <th>Status Keputusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rapatMendatang as $rapat)
                    <tr>
                        <td>{{ $rapat->judul }}</td>
                        <td>{{ $rapat->tanggal }}</td>
                        <td>{{ $rapat->waktu }}</td>
                        <td>{{ $rapat->tempat }}</td>
                        <td>{{ $rapat->peserta }}</td>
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
                @empty
                    <tr>
                        <td colspan="5">Tidak ada rapat mendatang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $rapatMendatang->links() }}
    </div>
@endsection
