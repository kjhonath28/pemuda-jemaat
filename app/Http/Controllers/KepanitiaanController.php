<?php

namespace App\Http\Controllers;

use App\Models\Kepanitiaan;
use App\Models\AnggotaKepanitiaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class KepanitiaanController extends Controller
{
    public function index() {
        $kepanitiaan = Kepanitiaan::all();
        return view('kepanitiaan.index', compact('kepanitiaan'));
    }

    public function create() {
        return view('kepanitiaan.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
        ]);

        Kepanitiaan::create($request->all());
        return redirect()->route('kepanitiaan.index')->with('success', 'Kepanitiaan berhasil dibuat.');
    }

    public function edit(Kepanitiaan $kepanitiaan) {
        return view('kepanitiaan.edit', compact('kepanitiaan'));
    }

    public function update(Request $request, Kepanitiaan $kepanitiaan) {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
        ]);

        $kepanitiaan->update($request->all());
        return redirect()->route('kepanitiaan.index')->with('success', 'Kepanitiaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
    $kepanitiaan = Kepanitiaan::findOrFail($id);
    $kepanitiaan->delete();

    return redirect()->route('kepanitiaan.index')->with('success', 'Data kepanitiaan berhasil dihapus.');
    }

    public function show($id)
    {
    $kepanitiaan = Kepanitiaan::findOrFail($id);

    return view('kepanitiaan.show', compact('kepanitiaan'));
    }

    public function listUntukPemuda()
    {
    $user = Auth::user();

    $kepanitiaan = Kepanitiaan::with(['anggota'])->get();

    // Ambil ID kepanitiaan yang diikuti user
    $gabungIds = \App\Models\AnggotaKepanitiaan::where('user_id', $user->id)
        ->pluck('kepanitiaan_id')
        ->toArray();

    return view('pemuda.kepanitiaan.list', compact('kepanitiaan', 'gabungIds'));
    }

    public function gabung($id)
{
    $userId = Auth::id();

    $pengajuan = AnggotaKepanitiaan::where('user_id', $userId)
        ->where('kepanitiaan_id', $id)
        ->first();

    if ($pengajuan && $pengajuan->status !== 'ditolak') {
        return redirect()->back()->with('error', 'Kamu sudah mengajukan sebelumnya.');
    }

    // Jika belum pernah atau status sebelumnya ditolak, ajukan ulang (reset ke menunggu)
    AnggotaKepanitiaan::updateOrCreate(
        ['user_id' => $userId, 'kepanitiaan_id' => $id],
        ['status' => 'menunggu']
    );

    return redirect()->route('kepanitiaan.list')->with('success', 'Pengajuan gabung berhasil dikirim.');
}


    public function pengajuan()
    {
    // Ambil semua data anggota kepanitiaan, termasuk relasi user dan kepanitiaan
    $pengajuan = \App\Models\AnggotaKepanitiaan::with(['user', 'kepanitiaan'])
                    ->orderBy('created_at', 'desc')
                    ->get();

    return view('admin.kepanitiaan.pengajuan', compact('pengajuan'));
    }

    public function setujui($id)
    {
    $pengajuan = AnggotaKepanitiaan::findOrFail($id);
    $pengajuan->update(['status' => 'diterima']);

    return redirect()->back()->with('success', 'Pengajuan berhasil disetujui.');
    }

public function tolak($id)
    {
    $pengajuan = AnggotaKepanitiaan::findOrFail($id);
    $pengajuan->update(['status' => 'ditolak']);

    return redirect()->back()->with('success', 'Pengajuan berhasil ditolak.');
    }


}
