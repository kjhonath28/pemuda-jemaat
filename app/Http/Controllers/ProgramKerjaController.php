<?php

namespace App\Http\Controllers;

use App\Models\ProgramKerja;
use Illuminate\Http\Request;

class ProgramKerjaController extends Controller
{
    public function index()
    {
        $data = ProgramKerja::latest()->get();
        return view('program_kerja.index', compact('data'));
    }

    public function create()
    {
        return view('program_kerja.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'penanggung_jawab' => 'required|string|max:255',
            'status' => 'required|in:direncanakan,berjalan,selesai',
        ]);

        ProgramKerja::create($request->all());

        return redirect()->route('program-kerja.index')->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = ProgramKerja::findOrFail($id);
        return view('program_kerja.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'penanggung_jawab' => 'required|string|max:255',
            'status' => 'required|in:direncanakan,berjalan,selesai',
        ]);

        $data = ProgramKerja::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('program-kerja.index')->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = ProgramKerja::findOrFail($id);
        $data->delete();

        return redirect()->route('program-kerja.index')->with('success', 'Program kerja berhasil dihapus.');
    }
}
