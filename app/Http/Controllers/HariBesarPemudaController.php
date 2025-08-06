<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HariBesarPemuda;
use Illuminate\Support\Facades\Auth;

class HariBesarPemudaController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $haris = HariBesarPemuda::orderBy('tanggal', 'asc')->get();
        return view('hari_besar.index', compact('haris'));
    }

    // Tampilkan form tambah
    public function create()
    {
        return view('hari_besar.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'tanggal'  => 'required|date',
            'deskripsi'=> 'nullable|string|max:500',
        ]);

        HariBesarPemuda::create([
            'nama'        => $request->nama,
            'tanggal'     => $request->tanggal,
            'deskripsi'   => $request->deskripsi,
        ]);

        return redirect()->route('hari-besar.index')->with('success', 'Hari Besar Pemuda berhasil ditambahkan.');
    }

    // Tampilkan form edit
    public function edit(HariBesarPemuda $hariBesar)
    {
        return view('hari_besar.edit', compact('hariBesar'));
    }

    // Update data
    public function update(Request $request, HariBesarPemuda $hariBesar)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'tanggal'  => 'required|date',
            'deskripsi'=> 'nullable|string|max:500',
        ]);

        $hariBesar->update($request->only('nama', 'tanggal', 'deskripsi'));

        return redirect()->route('hari-besar.index')->with('success', 'Hari Besar Pemuda berhasil diperbarui.');
    }

    // Hapus data
    public function destroy(HariBesarPemuda $hariBesar)
    {
        $hariBesar->delete();

        return redirect()->route('hari-besar.index')->with('success', 'Hari Besar Pemuda berhasil dihapus.');
    }
}
