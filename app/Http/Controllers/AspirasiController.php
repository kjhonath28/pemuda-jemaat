<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function index()
    {
        $aspirasi = Aspirasi::orderBy('created_at', 'desc')->get();
        return view('aspirasi.index', compact('aspirasi'));
    }

    public function create()
    {
        return view('aspirasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'kategori' => 'required|in:Usulan,Aspirasi',
            'isi' => 'required|string',
            'tanggal' => 'required|date'
        ]);

        Aspirasi::create($request->all());
        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil dikirim!');
    }

    public function edit(Aspirasi $aspirasi)
    {
        return view('aspirasi.edit', compact('aspirasi'));
    }

    public function update(Request $request, Aspirasi $aspirasi)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'kategori' => 'required|in:Usulan,Aspirasi',
            'isi' => 'required|string',
            'tanggal' => 'required|date'
        ]);

        $aspirasi->update($request->all());
        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil diperbarui!');
    }

    public function destroy(Aspirasi $aspirasi)
    {
        $aspirasi->delete();
        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil dihapus!');
    }

    public function formPemuda()
{
    return view('aspirasi.form_pemuda');
}

// Simpan aspirasi dari pemuda
public function storePemuda(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:100',
        'kategori' => 'required|in:Usulan,Aspirasi',
        'isi' => 'required|string',
        'tanggal' => 'required|date'
    ]);

    \App\Models\Aspirasi::create($request->all());

    // Langsung redirect ke dashboard dan kirim session flash
    return redirect()->route('dashboard')->with('success', 'Aspirasi/Usulan kamu sudah dikirim. Terima kasih!');
}

    public function indexKetua()
{
    $aspirasi = Aspirasi::orderBy('created_at', 'desc')->get();
    return view('ketua.aspirasi.index', compact('aspirasi'));
}

public function setujui($id)
{
    $aspirasi = Aspirasi::findOrFail($id);
    $aspirasi->status = 'Disetujui';
    $aspirasi->save();

    return redirect()->back()->with('success', 'Aspirasi disetujui.');
}

public function tolak($id)
{
    $aspirasi = Aspirasi::findOrFail($id);
    $aspirasi->status = 'Ditolak';
    $aspirasi->save();

    return redirect()->back()->with('success', 'Aspirasi ditolak.');
}

public function tunda($id)
{
    $aspirasi = Aspirasi::findOrFail($id);
    $aspirasi->status = 'Ditunda';
    $aspirasi->save();

    return redirect()->back()->with('success', 'Aspirasi ditunda.');
}
}

