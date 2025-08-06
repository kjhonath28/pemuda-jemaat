<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemuda; // Pastikan model Pemuda sudah dibuat

class PemudaController extends Controller
{
    public function index()
{
    $jumlahPemuda = Pemuda::count(); // atau logic lain
    return view('dashboard.index', compact('jumlahPemuda'));
}

}
