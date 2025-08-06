<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;
use App\Models\Inventaris;
use App\Models\Aspirasi;

class KetuaController extends Controller
{


public function LihatJadwalIbadah()
{
    $jadwal = Jadwal::whereDate('tanggal', '>=', now())
                    ->orderBy('tanggal', 'asc')
                    ->paginate(10);

    return view('ketua.jadwal.index', compact('jadwal'));
}

public function lihatInventaris()
{
    $inventaris = Inventaris::orderBy('nama_barang', 'desc')->paginate(10);
    return view('ketua.inventaris.index', compact('inventaris'));
}

public function lihatRapatMendatang()
{
    $rapatMendatang = \App\Models\Rapat::whereDate('tanggal', '>=', now())
                        ->orderBy('tanggal', 'asc')
                        ->paginate(5);

    return view('ketua.rapat.mendatang', compact('rapatMendatang'));
}

public function lihatDaftarHadir()
{
    $absensi = \App\Models\DaftarHadirIbadah::with('jadwal')
                    ->orderBy('created_at', 'desc')
                    ->paginate(15);

    return view('ketua.absensi.index', compact('absensi'));
}

public function lihatAspirasi()
{
    $aspirasi = Aspirasi::orderBy('created_at', 'desc')->get();

    return view('ketua.aspirasi.index', compact('aspirasi'));
}

public function setujui($id)
{
    $aspirasi = \App\Models\Aspirasi::findOrFail($id);
    $aspirasi->status = 'Disetujui';
    $aspirasi->save();

    return redirect()->route('ketua.aspirasi.index')->with('success', 'Aspirasi disetujui.');
}

public function tolak($id)
{
    $aspirasi = \App\Models\Aspirasi::findOrFail($id);
    $aspirasi->status = 'Ditolak';
    $aspirasi->save();

    return redirect()->route('ketua.aspirasi.index')->with('success', 'Aspirasi ditolak.');
}

}
