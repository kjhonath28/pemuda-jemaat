<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donatur;

class DonaturController extends Controller
{
    public function index()
    {
        $donatur = Donatur::where('aktif', '1')->latest()->paginate(10);
        return view('donatur.index', compact('donatur'));
    }

    public function create()
    {
        return view('donatur.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nominal' => 'required|integer',
            'tanggal' => 'required|date',
        ]);

        Donatur::create([
            'nama' => $request->nama,
            'nominal' => $request->nominal,
            'tanggal' => $request->tanggal,
            'aktif' => '1',
        ]);

        return redirect()->route('donatur.index')->with('success', 'Data donatur berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $donatur = Donatur::findOrFail($id);
        $donatur->update(['aktif' => '0']);
        return back()->with('success', 'Donatur berhasil di-nonaktifkan.');
    }
}
