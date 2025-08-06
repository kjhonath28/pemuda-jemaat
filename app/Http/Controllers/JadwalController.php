<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;

class JadwalController extends Controller
{
    // Untuk dashboard (3 terdekat)
    public function index()
    {
        $jadwal = Jadwal::orderBy('tanggal')->take(3)->get();
        return view('dashboard', compact('jadwal'));
    }

    // Semua jadwal untuk halaman manajemen
    public function list()
{
    $jadwal = Jadwal::orderBy('tanggal', 'asc')->paginate(10)->withQueryString();
    return view('jadwal.index', compact('jadwal'));
}

    public function create()
    {
        return view('jadwal.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'waktu' => 'required',
        'tempat' => 'required|string|max:255',
        'tema' => 'required|string|max:255',
        'pelayan_firman' => 'required|string|max:255',
        'pengantar_pujian' => 'required|string|max:255',
    ]);

    Jadwal::create($request->all());

    return redirect()->route('jadwal.list')->with('success', 'Jadwal berhasil ditambahkan.');
}
    public function edit(Jadwal $jadwal)
    {
        return view('jadwal.edit', compact('jadwal'));
    }

public function update(Request $request, Jadwal $jadwal)
{
    $request->validate([
        'tanggal' => 'required|date',
        'waktu' => 'required|string|max:255',
        'tempat' => 'required|string|max:255',
        'tema' => 'required|string|max:255',
        'pelayan_firman' => 'required|string|max:255',
        'pengantar_pujian' => 'required|string|max:255',
    ]);

    $jadwal->update([
        'tanggal' => $request->tanggal,
        'waktu' => $request->waktu,
        'tempat' => $request->tempat,
        'tema' => $request->tema,
        'pelayan_firman' => $request->pelayan_firman,
        'pengantar_pujian' => $request->pengantar_pujian,
    ]);

    return redirect()->route('jadwal.list')->with('success', 'Jadwal berhasil diperbarui.');
}


    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.list')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function jadwalPemuda()
{
    $jadwal = Jadwal::orderBy('tanggal', 'asc')->get();
    return view('pemuda.jadwal.index', compact('jadwal'));
}
}

