<?php

namespace App\Http\Controllers;

use App\Models\Evaluasi;
use Illuminate\Http\Request;

class EvaluasiController extends Controller
{
    public function index()
    {
        $evaluasi = Evaluasi::latest()->get();
        return view('evaluasi.index', compact('evaluasi'));
    }

    public function create()
    {
        return view('evaluasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pelayanan' => 'required|date',
            'jenis_pelayanan' => 'required|string|max:100',
            'nama_pelayan' => 'required|string|max:100',
            'penilai' => 'required|string|max:100',
            'nilai' => 'required|integer|min:1|max:10',
            'komentar' => 'nullable|string',
        ]);

        Evaluasi::create($request->all());

        return redirect()->route('evaluasi.index')->with('success', 'Evaluasi berhasil ditambahkan.');
    }

    public function edit(Evaluasi $evaluasi)
    {
        return view('evaluasi.edit', compact('evaluasi'));
    }

    public function update(Request $request, Evaluasi $evaluasi)
    {
        $request->validate([
            'tanggal_pelayanan' => 'required|date',
            'jenis_pelayanan' => 'required|string|max:100',
            'nama_pelayan' => 'required|string|max:100',
            'penilai' => 'required|string|max:100',
            'nilai' => 'required|integer|min:1|max:10',
            'komentar' => 'nullable|string',
        ]);

        $evaluasi->update($request->all());

        return redirect()->route('evaluasi.index')->with('success', 'Evaluasi berhasil diperbarui.');
    }

    public function destroy(Evaluasi $evaluasi)
    {
        $evaluasi->delete();
        return redirect()->route('evaluasi.index')->with('success', 'Evaluasi berhasil dihapus.');
    }
}
