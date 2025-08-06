<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $kegiatan = Kegiatan::latest()->get();
    return view('kegiatan.index', compact('kegiatan'));
}

public function create()
{
    return view('kegiatan.create');
}

public function store(Request $request)
{
    $request->validate([
        'nama_kegiatan' => 'required',
        'tanggal' => 'required|date',
        'waktu' => 'required',
        'tempat' => 'required',
        'penanggung_jawab' => 'required',
    ]);

    Kegiatan::create($request->all());

    return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
}

public function edit(Kegiatan $kegiatan)
{
    return view('kegiatan.edit', compact('kegiatan'));
}

public function update(Request $request, Kegiatan $kegiatan)
{
    $request->validate([
        'nama_kegiatan' => 'required',
        'tanggal' => 'required|date',
        'waktu' => 'required',
        'tempat' => 'required',
        'penanggung_jawab' => 'required',
    ]);

    $kegiatan->update($request->all());

    return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil diupdate.');
}

public function destroy(Kegiatan $kegiatan)
{
    $kegiatan->delete();

    return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
}

}
