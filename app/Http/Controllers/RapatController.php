<?php

namespace App\Http\Controllers;

use App\Models\Rapat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class RapatController extends Controller
{
    public function index()
    {
        $rapat = Rapat::orderBy('tanggal', 'desc')->paginate(10)->withQueryString();
        return view('rapat.index', compact('rapat'));
    }

    public function create()
    {
        return view('rapat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu' => 'nullable',
            'tempat' => 'nullable|string|max:255',
            'peserta' => 'nullable|string',
            'hasil' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,txt|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('lampiran-rapat', 'public');
        }

        Rapat::create($data);

        return redirect()->route('rapat.index')->with('success', 'Rapat berhasil ditambahkan.');
    }

    public function edit(Rapat $rapat)
    {
        return view('rapat.edit', compact('rapat'));
    }

    public function update(Request $request, Rapat $rapat)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu' => 'nullable',
            'tempat' => 'nullable|string|max:255',
            'peserta' => 'nullable|string',
            'hasil' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,txt|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('lampiran')) {
            // Hapus lampiran lama jika ada
            if ($rapat->lampiran && Storage::disk('public')->exists($rapat->lampiran)) {
                Storage::disk('public')->delete($rapat->lampiran);
            }

            $data['lampiran'] = $request->file('lampiran')->store('lampiran-rapat', 'public');
        }

        $rapat->update($data);

        return redirect()->route('rapat.index')->with('success', 'Rapat berhasil diperbarui.');
    }

    public function destroy(Rapat $rapat)
    {
    // Hapus file lampiran jika ada
    if ($rapat->lampiran && Storage::exists($rapat->lampiran)) {
        Storage::delete($rapat->lampiran);
    }

    $rapat->delete();

    return redirect()->route('rapat.index')->with('success', 'Rapat berhasil dihapus.');
    }

    public function keputusan(Request $request, $id)
{
    $request->validate([
        'aksi' => 'required|in:disetujui,ditolak,ditunda',
    ]);

    $rapat = Rapat::findOrFail($id);
    $rapat->status_keputusan = $request->aksi;
    $rapat->save();

    return redirect()->back()->with('success', 'Keputusan berhasil disimpan.');
}
}
