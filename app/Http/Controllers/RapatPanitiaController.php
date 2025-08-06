<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RapatPanitia;
use App\Models\AnggotaKepanitiaan;
use App\Models\AbsensiRapatPanitia;
use App\Models\Kepanitiaan;

class RapatPanitiaController extends Controller
{
    public function index()
{
    $rapat = RapatPanitia::with('kepanitiaan')->get();
    return view('rapat-panitia.index', compact('rapat'));
}

    public function create()
{
    $kepanitiaan = Kepanitiaan::all(); // pastikan model ini ada
    return view('rapat-panitia.create', compact('kepanitiaan'));
}


    public function store(Request $request) {
        RapatPanitia::create($request->all());
        return redirect()->route('rapat.panitia.index')->with('success', 'Rapat berhasil ditambahkan!');
    }

    public function edit($id) {
        $rapat = RapatPanitia::findOrFail($id);
        return view('rapat-panitia.edit', compact('rapat'));
    }

    public function update(Request $request, $id) {
        $rapat = RapatPanitia::findOrFail($id);
        $rapat->update($request->all());
        return redirect()->route('rapat.panitia.index')->with('success', 'Rapat berhasil diperbarui!');
    }

    public function destroy($id) {
        RapatPanitia::destroy($id);
        return redirect()->route('rapat.panitia.index')->with('success', 'Rapat berhasil dihapus!');
    }

    public function absensi($id)
{
    $rapat = RapatPanitia::findOrFail($id);

    $anggota = AnggotaKepanitiaan::where('kepanitiaan_id', $rapat->kepanitiaan_id)
        ->with('user')
        ->get();

    $absensi = AbsensiRapatPanitia::where('rapat_id', $rapat->id)->pluck('hadir', 'user_id');

    return view('rapat-panitia.absensi', compact('rapat', 'anggota', 'absensi'));
}

public function absensiSubmit(Request $request, $id)
{
    foreach ($request->anggota as $userId => $hadir) {
        AbsensiRapatPanitia::updateOrCreate(
            ['rapat_id' => $id, 'user_id' => $userId],
            ['hadir' => $hadir === '1']
        );
    }

    return redirect()->route('rapat.panitia.index')->with('success', 'Absensi berhasil disimpan!');
}
}
