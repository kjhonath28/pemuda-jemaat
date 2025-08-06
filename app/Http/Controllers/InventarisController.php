<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index()
{
    $query = Inventaris::query();

    if (request()->filled('search')) {
        $query->where('nama_barang', 'like', '%' . request('search') . '%')
                ->orWhere('lokasi', 'like', '%' . request('search') . '%');
    }

    $inventaris = $query->orderBy('nama_barang')->paginate(10);

    return view('inventaris.index', compact('inventaris'));
}

    public function create()
    {
        return view('inventaris.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah'      => 'required|integer|min:1',
            'kondisi'     => 'required|string|max:100',
            'lokasi'      => 'required|string|max:255',
        ]);

        Inventaris::create($validated);

        return redirect()->route('inventaris.index')->with('success', 'Inventaris berhasil ditambahkan.');
    }

    public function edit(Inventaris $inventaris)
    {
        return view('inventaris.edit', compact('inventaris'));
    }

    public function update(Request $request, Inventaris $inventaris)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah'      => 'required|integer|min:1',
            'kondisi'     => 'required|string|max:100',
            'lokasi'      => 'required|string|max:255',
        ]);

        $inventaris->update($validated);

        return redirect()->route('inventaris.index')->with('success', 'Inventaris berhasil diperbarui.');
    }

    public function destroy(Inventaris $inventaris)
    {
        $inventaris->delete();

        return redirect()->route('inventaris.index')->with('success', 'Inventaris berhasil dihapus.');
    }
}



