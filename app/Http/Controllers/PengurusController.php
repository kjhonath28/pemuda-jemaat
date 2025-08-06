<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengurus;

class PengurusController extends Controller
{
    public function index()
    {
        $jumlahPengurus = Pengurus::count(); // atau logic lain
        return view('dashboard.index', compact('jumlahPengurus'));
    }

}


