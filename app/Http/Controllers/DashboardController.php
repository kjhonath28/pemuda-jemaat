<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemuda;
use App\Models\Pengurus;
use App\Models\Inventaris;
use App\Models\Donatur;
use App\Models\Jadwal;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahPemuda = Pemuda::count();
        $jumlahPengurus = Pengurus::count();
        $jumlahInventaris = Inventaris::count();
        $jumlahDonatur = Donatur::count();

        $jadwal = Jadwal::orderBy('tanggal', 'asc')
            ->where('tanggal', '>=', Carbon::today())
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'jumlahPemuda',
            'jumlahPengurus',
            'jumlahInventaris',
            'jumlahDonatur',
            'jadwal'
        ));
    }
}
