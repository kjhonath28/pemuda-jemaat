<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DaftarHadirIbadah;
use App\Models\Jadwal;

class DaftarHadirIbadahController extends Controller
{
    // Tampilkan semua jadwal ibadah
    public function index()
    {
        $jadwal = Jadwal::orderBy('tanggal', 'desc')->get();
        return view('daftar_hadir.index', compact('jadwal'));
    }

    // Tampilkan daftar hadir untuk satu jadwal
    public function show($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $hadir = DaftarHadirIbadah::where('jadwal_id', $id)->get();

        return view('daftar_hadir.show', compact('jadwal', 'hadir'));
    }

    // Form input hadir baru
    public function create($jadwal_id)
    {
        $jadwal = Jadwal::findOrFail($jadwal_id);
        return view('daftar_hadir.create', compact('jadwal'));
    }

    // Simpan kehadiran
    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwal,id',
            'nama_jemaat' => 'required|string|max:255',
            'status_hadir' => 'required|in:hadir,tidak hadir',
        ]);

        DaftarHadirIbadah::create($request->only('jadwal_id', 'nama_jemaat', 'status_hadir'));

        return redirect()->route('daftar-hadir.show', $request->jadwal_id)
                         ->with('success', 'Kehadiran berhasil disimpan.');
    }

    // Form edit kehadiran
    public function edit($id)
    {
        $data = DaftarHadirIbadah::findOrFail($id);
        return view('daftar_hadir.edit', compact('data'));
    }

    // Update kehadiran
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jemaat' => 'required|string|max:255',
            'status_hadir' => 'required|in:hadir,tidak hadir',
        ]);

        $data = DaftarHadirIbadah::findOrFail($id);
        $data->update($request->only('nama_jemaat', 'status_hadir'));

        return redirect()->route('daftar-hadir.show', $data->jadwal_id)
                         ->with('success', 'Data kehadiran berhasil diperbarui.');
    }

    // Hapus kehadiran
    public function destroy($id)
    {
        $data = DaftarHadirIbadah::findOrFail($id);
        $jadwalId = $data->jadwal_id;
        $data->delete();

        return redirect()->route('daftar-hadir.show', $jadwalId)
                         ->with('success', 'Data kehadiran berhasil dihapus.');
    }
}
