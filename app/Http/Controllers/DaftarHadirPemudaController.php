<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DaftarHadirIbadah;
use App\Models\Jadwal;
use Carbon\Carbon;

class DaftarHadirPemudaController extends Controller
{
    /**
     * Tampilkan form pengisian daftar hadir untuk pemuda.
     */
    public function create()
{
    // Ambil jadwal hari ini dan ke depan saja (>= hari ini)
    $jadwal = Jadwal::whereDate('tanggal', Carbon::today())->get();

    return view('pemuda.daftar_hadir.form', compact('jadwal'));
}

    /**
     * Simpan data daftar hadir dari pemuda.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwal,id',
            'nama_jemaat' => 'required|string|max:100',
            'status_hadir' => 'required|in:hadir,tidak hadir',
        ]);

        DaftarHadirIbadah::create([
            'jadwal_id'    => $request->jadwal_id,
            'nama_jemaat'  => $request->nama_jemaat,
            'status_hadir' => $request->status_hadir,
        ]);

        return redirect()->route('dashboard')->with('success', 'Kehadiran kamu berhasil dicatat.');
    }
}
