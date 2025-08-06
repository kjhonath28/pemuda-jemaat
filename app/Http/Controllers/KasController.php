<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keuangan;

class KasController extends Controller
{
    public function index()
    {
        $pemasukan = Keuangan::where('jenis', 'pemasukan')->sum('jumlah');
        $pengeluaran = Keuangan::where('jenis', 'pengeluaran')->sum('jumlah');

        $saldo = $pemasukan - $pengeluaran;

        return view('kas.index', compact('saldo', 'pemasukan', 'pengeluaran'));
    }
}
