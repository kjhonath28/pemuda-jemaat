<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    /**
     * Tampilkan daftar keuangan dengan filter & pagination.
     */
    public function index(Request $req)
    {
        $query = Keuangan::query();

        // search keterangan/kategori
        if ($req->filled('search')) {
            $query->where(function ($q) use ($req) {
                $q->where('keterangan', 'like', '%' . $req->search . '%')
                    ->orWhere('kategori',   'like', '%' . $req->search . '%');
            });
        }

        // filter jenis
        if (in_array($req->jenis, ['pemasukan', 'pengeluaran'])) {
            $query->where('jenis', $req->jenis);
        }

        $keuangan = $query->orderBy('tanggal', 'desc')
                            ->paginate(10);

        // hitung saldo
        $pemasukan = Keuangan::where('jenis', 'pemasukan')->sum('jumlah');
        $pengeluaran = Keuangan::where('jenis', 'pengeluaran')->sum('jumlah');
        $saldo = $pemasukan - $pengeluaran;

        return view('keuangan.index', compact('keuangan', 'pemasukan', 'pengeluaran', 'saldo'));

    }

    /**
     * Form input transaksi keuangan.
     */
    public function create()
    {
        return view('keuangan.create');
    }

    /**
     * Simpan transaksi baru.
     */
    public function store(Request $req)
    {
        $validated = $req->validate([
            'tanggal'    => ['required', 'date'],
            'jenis'      => ['required', 'in:pemasukan,pengeluaran'],
            'kategori'   => ['required', 'string', 'max:255'],
            'jumlah'     => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Keuangan::create($validated);

        return redirect()
            ->route('keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil ditambahkan.');
    }

    /**
     * Form edit transaksi.
     */
    public function edit(Keuangan $keuangan)
    {
        return view('keuangan.edit', compact('keuangan'));
    }

    /**
     * Update transaksi.
     */
    public function update(Request $req, Keuangan $keuangan)
    {
        $validated = $req->validate([
            'tanggal'    => ['required', 'date'],
            'jenis'      => ['required', 'in:pemasukan,pengeluaran'],
            'kategori'   => ['required', 'string', 'max:255'],
            'jumlah'     => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $keuangan->update($validated);

        return redirect()
            ->route('keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil diperbarui.');
    }

    /**
     * Hapus transaksi.
     */
    public function destroy(Keuangan $keuangan)
    {
        $keuangan->delete();

        return redirect()
            ->route('keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil dihapus.');
    }

    public function show($id)
{
    $keuangan = Keuangan::findOrFail($id);
    return view('keuangan.show', compact('keuangan'));
}
}
