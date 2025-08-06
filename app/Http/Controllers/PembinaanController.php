<?php

namespace App\Http\Controllers;

use App\Models\Pembinaan;
use Illuminate\Http\Request;

class PembinaanController extends Controller
{
    public function index()
    {
        $pembinaan = Pembinaan::orderBy('tanggal', 'desc')->paginate(10);
        return view('pembinaan.index', compact('pembinaan'));
    }

    public function create()
    {
        return view('pembinaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'pemateri' => 'nullable|string|max:255',
        ]);

        Pembinaan::create($request->all());

        return redirect()->route('pembinaan.index')->with('success', 'Kegiatan pembinaan berhasil ditambahkan.');
    }

    public function edit(Pembinaan $pembinaan)
    {
        return view('pembinaan.edit', compact('pembinaan'));
    }

    public function update(Request $request, Pembinaan $pembinaan)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'pemateri' => 'nullable|string|max:255',
        ]);

        $pembinaan->update($request->all());

        return redirect()->route('pembinaan.index')->with('success', 'Kegiatan pembinaan berhasil diperbarui.');
    }

    public function destroy(Pembinaan $pembinaan)
    {
        $pembinaan->delete();

        return back()->with('success', 'Kegiatan pembinaan berhasil dihapus.');
    }
}
