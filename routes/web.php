<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    LoginController,
    DashboardController,
    ProfileController,
    PenggunaController,
    JadwalController,
    KeuanganController,
    InventarisController,
    RapatController,
    DaftarHadirIbadahController,
    ProgramKerjaController,
    KegiatanController,
    EvaluasiController,
    AspirasiController,
    DaftarHadirPemudaController,
    PembinaanController,
    HariBesarPemudaController,
    DonaturController,
    KetuaController,
    KasController,
    RapatPanitiaController,
    KepanitiaanController,
    LaporanController,
};

// Login Google
Route::get('auth/google', [LoginController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [LoginController::class, 'handleGoogleCallback']);

// Default route
Route::get('/', fn () => view('welcome'));
Route::get('/login', fn () => redirect('/auth/google'));

// Semua route yang butuh login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // Pengguna
    Route::resource('pengguna', PenggunaController::class);
    Route::get('/users-search', [PenggunaController::class, 'search'])->name('users.search');

    // Jadwal Ibadah
    Route::resource('jadwal', JadwalController::class)->except(['show']);
    Route::get('/jadwal', [JadwalController::class, 'list'])->name('jadwal.list');

    // 📌 Tambahkan route untuk pemuda di bawah ini
    Route::get('/jadwal-ibadah', [JadwalController::class, 'jadwalPemuda'])->name('jadwal.pemuda');

    // Keuangan
    Route::resource('keuangan', KeuanganController::class)->except(['show']);

    // Kas
    Route::get('/kas', [KasController::class, 'index'])->name('kas.index');


    // Inventaris
    Route::resource('inventaris', InventarisController::class)
    ->parameters(['inventaris' => 'inventaris']) // ⬅️ ini yang penting
    ->except(['show']);

    // Rapat
    Route::resource('rapat', RapatController::class)->except(['show']);

    // List Kepanitiaan
    Route::resource('kepanitiaan', KepanitiaanController::class)->middleware(['auth']);
    Route::get('/kepanitiaan', [KepanitiaanController::class, 'index'])->name('kepanitiaan.index');
    Route::get('/admin/kepanitiaan/pengajuan', [KepanitiaanController::class, 'pengajuan'])->name('admin.kepanitiaan.pengajuan');

    // Pengajuan Anggota Kepanitiaan
    Route::patch('/admin/kepanitiaan/pengajuan/{id}/setujui', [KepanitiaanController::class, 'setujui'])->name('admin.kepanitiaan.setujui');
    Route::patch('/admin/kepanitiaan/pengajuan/{id}/tolak', [KepanitiaanController::class, 'tolak'])->name('admin.kepanitiaan.tolak');


    // Untuk pemuda lihat daftar panitia
    Route::get('/pemuda/kepanitiaan/list', [KepanitiaanController::class, 'listUntukPemuda'])->name('kepanitiaan.list');

    //Rapat Panitia
    Route::prefix('rapat-panitia')->name('rapat.panitia.')->group(function () {
    Route::get('/', [\App\Http\Controllers\RapatPanitiaController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\RapatPanitiaController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\RapatPanitiaController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [\App\Http\Controllers\RapatPanitiaController::class, 'edit'])->name('edit');
    Route::put('/{id}', [\App\Http\Controllers\RapatPanitiaController::class, 'update'])->name('update');
    Route::delete('/{id}', [\App\Http\Controllers\RapatPanitiaController::class, 'destroy'])->name('destroy');
    });

    // Absensi Rapat Panitia
    Route::get('/rapat-panitia/{id}/absensi', [RapatPanitiaController::class, 'absensi'])->name('rapat.panitia.absen');
    Route::post('/rapat-panitia/{id}/absensi', [RapatPanitiaController::class, 'absensiSubmit'])->name('rapat.panitia.absen.submit');

    // Untuk ajukan gabung
    Route::post('/pemuda/kepanitiaan/{id}/gabung', [KepanitiaanController::class, 'gabung'])->middleware('auth')->name('kepanitiaan.gabung');

    // Daftar Hadir Ibadah (custom karena resource tidak cocok)
    Route::prefix('daftar-hadir')->name('daftar-hadir.')->group(function () {
        Route::get('/', [DaftarHadirIbadahController::class, 'index'])->name('index');
        Route::get('/create/{jadwal_id}', [DaftarHadirIbadahController::class, 'create'])->name('create');
        Route::post('/store', [DaftarHadirIbadahController::class, 'store'])->name('store');
        Route::get('/{id}', [DaftarHadirIbadahController::class, 'show'])->name('show');
        Route::get('/edit/{id}', [DaftarHadirIbadahController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [DaftarHadirIbadahController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [DaftarHadirIbadahController::class, 'destroy'])->name('destroy');
    });

    // Program Kerja
    Route::resource('program-kerja', ProgramKerjaController::class)->except(['show']);

    // Kegiatan
    Route::resource('/kegiatan', KegiatanController::class)->middleware('auth');

    // Evaluasi
    Route::resource('/evaluasi', EvaluasiController::class)->middleware('auth');

    // Aspirasi
    Route::resource('/aspirasi', AspirasiController::class);
    Route::get('/isi-aspirasi', [AspirasiController::class, 'formPemuda'])->name('aspirasi.form');
    Route::post('/isi-aspirasi', [AspirasiController::class, 'storePemuda'])->name('aspirasi.storepemuda');

    //Daftar Hadir Pemuda
    Route::get('/isi-daftar-hadir', [DaftarHadirPemudaController::class, 'create'])->name('daftarhadir.pemuda.form');
    Route::post('/isi-daftar-hadir', [DaftarHadirPemudaController::class, 'store'])->name('daftarhadir.pemuda.store');

    // Pembinaan
    Route::resource('pembinaan', PembinaanController::class)->except(['show']);

   // Hari Besar Pemuda
    Route::resource('hari-besar', HariBesarPemudaController::class)->except(['show']);

    // Donatur
    Route::resource('donatur', DonaturController::class)->except(['show', 'edit', 'update']);

    //Laporan Accessible
    Route::prefix('laporan')->group(function () {
    Route::get('/rapat', [LaporanController::class, 'rapat'])->name('laporan.rapat');
    Route::get('/laporan/rapat', [LaporanController::class, 'rapatpanitia'])->name('laporan.rapat');
    Route::get('/laporan/rapat/pdf', [LaporanController::class, 'cetakRapatPanitia'])->name('laporan.rapat.pdf');


    Route::get('/keuangan', [LaporanController::class, 'keuangan'])->name('laporan.keuangan');
    Route::get('/keuangan/{id}', [KeuanganController::class, 'show'])->name('keuangan.show');
    Route::get('/laporan/keuangan/cetak', [LaporanController::class, 'cetakKeuangan'])->name('laporan.keuangan.cetak');

    Route::get('/kehadiran', [LaporanController::class, 'kehadiran'])->name('laporan.kehadiran');
    Route::get('/laporan/ibadah', [LaporanController::class, 'ibadah'])->name('laporan.ibadah');
    Route::get('/laporan/ibadah/cetak', [LaporanController::class, 'cetakIbadah'])->name('laporan.ibadah.cetak');

    Route::get('/aspirasi', [LaporanController::class, 'aspirasi'])->name('laporan.aspirasi');
    Route::get('/aspirasi/cetak', [LaporanController::class, 'cetakAspirasi'])->name('laporan.aspirasi.cetak');

    Route::get('/laporan/kegiatan', [LaporanController::class, 'kegiatan'])->name('laporan.kegiatan');
    Route::get('/laporan/kegiatan/cetak', [LaporanController::class, 'cetakKegiatan'])->name('laporan.kegiatan.cetak');

    Route::get('/inventaris', [LaporanController::class, 'inventaris'])->name('laporan.inventaris');
    Route::get('/inventaris/cetak', [LaporanController::class, 'cetakInventaris'])->name('laporan.inventaris.cetak');

    Route::get('/laporan/program-kerja', [LaporanController::class, 'programKerja'])->name('laporan.program-kerja');
    Route::get('/laporan/program-kerja/cetak', [LaporanController::class, 'cetakProgramKerja'])->name('laporan.program-kerja.cetak');

    Route::get('/laporan/evaluasi', [LaporanController::class, 'evaluasiIndex'])->name('laporan.evaluasi');
    Route::get('/laporan/evaluasi/pdf', [LaporanController::class, 'cetakEvaluasi'])->name('laporan.evaluasi.cetak');


});




    // ✅ Route tambahan untuk filter
    Route::get('/keuangan/filter', [LaporanController::class, 'filterKeuangan'])->name('laporan.keuangan.filter');

    //Ketua Controll Access
    Route::get('/ketua/jadwal-ibadah', [App\Http\Controllers\KetuaController::class, 'LihatJadwalIbadah'])->name('ketua.jadwal');
    Route::get('/ketua/inventaris', [App\Http\Controllers\KetuaController::class, 'lihatInventaris'])->name('ketua.inventaris');
    Route::get('/ketua/rapat-mendatang', [KetuaController::class, 'lihatRapatMendatang'])->name('ketua.rapat.mendatang');
    Route::get('/absensi', [KetuaController::class, 'lihatDaftarHadir'])->name('ketua.absensi.index');
    Route::post('/ketua/rapat/{id}/keputusan', [RapatController::class, 'keputusan'])->name('rapat.keputusan');
    Route::get('/ketua/aspirasi', [AspirasiController::class, 'indexKetua'])->name('ketua.aspirasi.index');
    Route::post('/ketua/aspirasi/{id}/setujui', [AspirasiController::class, 'setujui'])->name('aspirasi.setujui');
    Route::post('/ketua/aspirasi/{id}/tolak', [AspirasiController::class, 'tolak'])->name('aspirasi.tolak');
    Route::post('/ketua/aspirasi/{id}/tunda', [AspirasiController::class, 'tunda'])->name('aspirasi.tunda');
});
require __DIR__.'/auth.php';
