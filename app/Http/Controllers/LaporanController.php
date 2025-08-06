<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Keuangan;
use App\Models\User;
use App\Models\DaftarHadirIbadah;
use App\Models\RapatPanitia;
use App\Models\Kepanitiaan;
use App\Models\AbsensiRapatPanitia;
use App\Models\Aspirasi;
use App\Models\Kegiatan;
use App\Models\Inventaris;
use App\Models\ProgramKerja;
use App\Models\Evaluasi;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class LaporanController extends Controller
{

public function keuangan()
{
    return view('laporan.keuangan');
}

public function filterKeuangan(Request $request)
{
    $data = Keuangan::query();

    if ($request->filled('bulan')) {
        $data->whereMonth('tanggal', $request->bulan);
    }

    if ($request->filled('tahun')) {
        $data->whereYear('tanggal', $request->tahun);
    }

    return view('laporan.keuangan', [
        'hasil' => $data->get()
    ]);
}

public function cetakKeuangan(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    $data = Keuangan::when($bulan, function ($query) use ($bulan) {
        return $query->whereMonth('tanggal', $bulan);
    })->when($tahun, function ($query) use ($tahun) {
        return $query->whereYear('tanggal', $tahun);
    })->orderBy('tanggal')->get();

    $totalPemasukan = $data->where('jenis', 'pemasukan')->sum('jumlah');
    $totalPengeluaran = $data->where('jenis', 'pengeluaran')->sum('jumlah');
    $saldoAkhir = $totalPemasukan - $totalPengeluaran;

    $ketua = User::where('role', 'Ketua')->first();

    // Generate QR base64
    $qrCodeSvgBase64 = 'data:image/svg+xml;base64,' . base64_encode(
    QrCode::format('svg')->size(100)->generate($ketua->nama . ' - ID: ' . $ketua->id)
);


    $pdf = PDF::loadView('laporan.keuangan_pdf', [
    'dataKeuangan' => $data,
    'bulan' => $bulan,
    'tahun' => $tahun,
    'ketua' => $ketua,
    'qrCodeSvgBase64' => $qrCodeSvgBase64
]);


    return $pdf->stream('laporan-keuangan.pdf');
}

public function ibadah(Request $request)
{
    $dataIbadah = DaftarHadirIbadah::with('jadwal');

    if ($request->filled('bulan') || $request->filled('tahun')) {
        $dataIbadah->whereHas('jadwal', function ($q) use ($request) {
            if ($request->filled('bulan')) {
                $q->whereMonth('tanggal', $request->bulan);
            }
            if ($request->filled('tahun')) {
                $q->whereYear('tanggal', $request->tahun);
            }
        });
    }

    $dataIbadah = $dataIbadah->get()->sortBy(function ($item) {
        return $item->jadwal->tanggal ?? now();
    });

    $grouped = $dataIbadah->groupBy('jadwal_id');

    $statistik = [
        'total_ibadah' => $grouped->count(),
        'total_kehadiran' => $dataIbadah->where('status_hadir', 'hadir')->count(),
        'rata_rata' => $grouped->map(function ($group) {
            return $group->where('status_hadir', 'hadir')->count();
        })->avg(),
    ];

    return view('laporan.ibadah', [
        'grouped' => $grouped,
        'statistik' => $statistik
    ]);
}

public function cetakIbadah(Request $request)
{
    $dataIbadah = DaftarHadirIbadah::with('jadwal')
        ->when($request->bulan, function ($q) use ($request) {
            $q->whereHas('jadwal', function ($q2) use ($request) {
                $q2->whereMonth('tanggal', $request->bulan);
            });
        })
        ->when($request->tahun, function ($q) use ($request) {
            $q->whereHas('jadwal', function ($q2) use ($request) {
                $q2->whereYear('tanggal', $request->tahun);
            });
        })
        ->get()
        ->sortBy(function ($item) {
            return $item->jadwal->tanggal ?? now();
        });

    $grouped = $dataIbadah->groupBy('jadwal_id');
    $dataIbadah = $grouped->map(function ($items) {
    $first = $items->first();
    return (object)[
        'tanggal' => $first->jadwal->tanggal ?? null,
        'pengantar_pujian' => $first->jadwal->pengantar_pujian ?? '-',
        'pelayan_firman' => $first->jadwal->pelayan_firman ?? '-',
        'absensi' => $items->where('status_hadir', 'hadir'), // ⬅️ hanya yang hadir
    ];
});

    $statistik = [
        'total_ibadah' => $grouped->count(),
        'total_kehadiran' => $dataIbadah->where('status_hadir', 'hadir')->count(),
        'rata_rata' => $grouped->map(function ($group) {
            return $group->where('status_hadir', 'hadir')->count();
        })->avg(),
    ];

    $ketua = User::where('role', 'Ketua')->first();

    $qrCodeSvgBase64 = 'data:image/svg+xml;base64,' . base64_encode(
        QrCode::format('svg')->size(100)->generate($ketua->nama . ' - ID: ' . $ketua->id)
    );

    $pdf = PDF::loadView('laporan.ibadah_pdf', [
        'grouped' => $grouped,
        'data' => $dataIbadah,
        'statistik' => $statistik,
        'bulan' => $request->bulan,
        'tahun' => $request->tahun,
        'ketua' => $ketua,
        'qrCodeSvgBase64' => $qrCodeSvgBase64,
    ]);

    return $pdf->stream('laporan-ibadah.cetak');
}

public function rapatPanitia(Request $request)
{
    $rapat = RapatPanitia::with(['kepanitiaan', 'absensi']);

    if ($request->filled('bulan')) {
        $rapat->whereMonth('waktu', $request->bulan);
    }

    if ($request->filled('tahun')) {
        $rapat->whereYear('waktu', $request->tahun);
    }

    $data = $rapat->orderBy('waktu', 'desc')->get();

    $rekap = Kepanitiaan::withCount(['rapat' => function ($q) use ($request) {
        if ($request->filled('bulan')) {
            $q->whereMonth('waktu', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $q->whereYear('waktu', $request->tahun);
        }
    }])->get();

    return view('laporan.rapat', compact('data', 'rekap'));
}

    public function cetakRapatPanitia(Request $request)
{
    $rapat = RapatPanitia::with(['kepanitiaan', 'absensi'])
        ->when($request->bulan, fn($q) => $q->whereMonth('waktu', $request->bulan))
        ->when($request->tahun, fn($q) => $q->whereYear('waktu', $request->tahun))
        ->orderBy('waktu', 'desc')
        ->get();

    $rekap = Kepanitiaan::withCount(['rapat' => function ($q) use ($request) {
        if ($request->filled('bulan')) {
            $q->whereMonth('waktu', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $q->whereYear('waktu', $request->tahun);
        }
    }])->get();

    $ketua = User::where('role', 'Ketua')->first();

    $qrCodeSvgBase64 = 'data:image/svg+xml;base64,' . base64_encode(
        QrCode::format('svg')->size(100)->generate($ketua->nama . ' - ID: ' . $ketua->id)
    );

    $pdf = Pdf::loadView('laporan.rapat_pdf', [
        'data' => $rapat,
        'rekap' => $rekap,
        'bulan' => $request->bulan,
        'tahun' => $request->tahun,
        'ketua' => $ketua,
        'qrCodeSvgBase64' => $qrCodeSvgBase64,
    ]);

    return $pdf->stream('laporan-rapat.pdf');
}

public function aspirasi(Request $request)
{
    $query = Aspirasi::query();

    // Filter berdasarkan status jika dipilih
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter berdasarkan nama pengusul (opsional)
    if ($request->filled('nama')) {
        $query->where('nama', 'like', '%' . $request->nama . '%');
    }

    $aspirasi = $query->orderBy('tanggal', 'desc')->get();

    return view('laporan.aspirasi', compact('aspirasi'));
}

public function cetakAspirasi()
{
    $data = Aspirasi::orderBy('tanggal', 'desc')->get();
    $ketua = User::where('role', 'Ketua')->first();

    $qrCodeSvgBase64 = 'data:image/svg+xml;base64,' . base64_encode(
        QrCode::format('svg')->size(100)->generate($ketua->nama . ' - ID: ' . $ketua->id)
    );

    $pdf = PDF::loadView('laporan.aspirasi_pdf', [
        'data' => $data,
        'ketua' => $ketua,
        'qrCodeSvgBase64' => $qrCodeSvgBase64
    ])->setPaper('A4', 'portrait');

    return $pdf->stream('laporan_aspirasi_usulan.pdf');
}

    public function kegiatan(Request $request)
{
    $data = [];

    if ($request->filled('bulan') && $request->filled('tahun')) {
        $data = Kegiatan::whereMonth('tanggal', $request->bulan)
                        ->whereYear('tanggal', $request->tahun)
                        ->orderBy('tanggal')
                        ->get();
    }

    return view('laporan.kegiatan', [
        'data' => $data,
        'bulan' => $request->bulan,
        'tahun' => $request->tahun,
    ]);
}

public function cetakKegiatan(Request $request)
{
    $request->validate([
        'bulan' => 'required|numeric',
        'tahun' => 'required|numeric',
    ]);

    $data = Kegiatan::whereMonth('tanggal', $request->bulan)
                    ->whereYear('tanggal', $request->tahun)
                    ->orderBy('tanggal')
                    ->get();

    $ketua = User::where('role', 'Ketua')->first();

    $qrCodeSvgBase64 = 'data:image/svg+xml;base64,' . base64_encode(
        QrCode::format('svg')->size(100)->generate($ketua->nama . ' - ID: ' . $ketua->id)
    );

    $pdf = Pdf::loadView('laporan.kegiatan_pdf', [
        'data' => $data,
        'bulan' => $request->bulan,
        'tahun' => $request->tahun,
        'ketua' => $ketua,
        'qrCodeSvgBase64' => $qrCodeSvgBase64
    ])->setPaper('A4', 'landscape');

    return $pdf->stream('laporan-kegiatan.cetak');
}

    public function inventaris(Request $request)
{
    $inventaris = Inventaris::query();

    if ($request->filled('kondisi')) {
    $inventaris->where('kondisi', $request->kondisi);
    }

    if ($request->filled('tahun')) {
        $inventaris->whereYear('created_at', $request->tahun);
    }

    return view('laporan.inventaris', [
        'inventaris' => $inventaris->get(),
        'kondisi' => $request->kondisi,
        'tahun' => $request->tahun
    ]);
}

public function cetakInventaris(Request $request)
{
    $inventaris = Inventaris::query()
        ->when($request->kondisi, function ($q) use ($request) {
            return $q->whereRaw('LOWER(kondisi) = ?', [strtolower($request->kondisi)]);
        })
        ->when($request->tahun, function ($q) use ($request) {
            return $q->whereYear('created_at', $request->tahun);
        })
        ->get();

    $ketua = User::where('role', 'Ketua')->first();

    $qrCodeSvgBase64 = 'data:image/svg+xml;base64,' . base64_encode(
        QrCode::format('svg')->size(100)->generate($ketua->nama . ' - ID: ' . $ketua->id)
    );

    $pdf = PDF::loadView('laporan.inventaris_pdf', [
        'inventaris' => $inventaris,
        'kondisi' => $request->kondisi,
        'tahun' => $request->tahun,
        'qrCodeSvgBase64' => $qrCodeSvgBase64
    ]);

    return $pdf->stream('laporan-inventaris.cetak');
}

public function programKerja(Request $request)
{
    $tahun = $request->tahun;

    $programKerja = ProgramKerja::query()
        ->when($tahun, fn($q) => $q->whereYear('tanggal_mulai', $tahun))
        ->get();

    return view('laporan.program_kerja', [
        'programKerja' => $programKerja,
        'tahun' => $tahun,
    ]);
}

public function cetakProgramKerja(Request $request)
{
    $tahun = $request->tahun;

    $programKerja = ProgramKerja::query()
        ->when($tahun, fn($q) => $q->whereYear('tanggal_mulai', $tahun))
        ->get();

    $ketua = User::where('role', 'Ketua')->first();

    $qrText = "Disetujui oleh Ketua Pemuda:\n" .
              ($ketua->nama ?? '-') . "\nNIK: " . ($ketua->nik ?? '-') . "\n" .
              "Tanggal: " . now()->format('d-m-Y');

    $qrCodeSvg = QrCode::format('svg')->size(100)->generate($qrText);
    $qrCodeSvgBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrCodeSvg);

    $pdf = PDF::loadView('laporan.program_kerja_pdf', [
        'programKerja' => $programKerja,
        'tahun' => $tahun,
        'ketua' => $ketua,
        'qrCodeSvgBase64' => $qrCodeSvgBase64,
    ]);

    return $pdf->stream('laporan-program-kerja.cetak');
}

    public function evaluasiIndex(Request $request)
{
    $evaluasi = Evaluasi::query()
        ->when($request->mulai, fn($q) => $q->whereDate('tanggal_pelayanan', '>=', $request->mulai))
        ->when($request->sampai, fn($q) => $q->whereDate('tanggal_pelayanan', '<=', $request->sampai))
        ->orderBy('tanggal_pelayanan', 'asc')
        ->get();

    return view('laporan.evaluasi_pelayanan', compact('evaluasi'));
}

public function cetakEvaluasi(Request $request)
{
    $mulai = $request->mulai;
    $sampai = $request->sampai;

    $evaluasi = Evaluasi::query()
        ->when($mulai, fn($q) => $q->whereDate('tanggal_pelayanan', '>=', $mulai))
        ->when($sampai, fn($q) => $q->whereDate('tanggal_pelayanan', '<=', $sampai))
        ->orderBy('tanggal_pelayanan', 'asc')
        ->get();

    $periode = $mulai && $sampai
        ? Carbon::parse($mulai)->translatedFormat('d F Y') . ' s.d. ' . Carbon::parse($sampai)->translatedFormat('d F Y')
        : ($mulai ? 'Mulai ' . Carbon::parse($mulai)->translatedFormat('d F Y')
        : ($sampai ? 'Sampai ' . Carbon::parse($sampai)->translatedFormat('d F Y') : 'Semua Periode'));

    $ketua = \App\Models\User::where('role', 'Ketua')->first();

    $qrCodeSvgBase64 = null;
    if ($ketua) {
        $qrData = 'Laporan Evaluasi | Ketua: ' . $ketua->name . ' | ' . now()->format('d-m-Y');
        $qrSvg = QrCode::format('svg')->size(100)->generate($qrData);
        $qrCodeSvgBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
    }

    $pdf = Pdf::loadView('laporan.evaluasi_pelayanan_pdf', compact(
        'evaluasi', 'periode', 'ketua', 'qrCodeSvgBase64'
    ))->setPaper('A4', 'portrait');

    return $pdf->stream('laporan-evaluasi-pelayanan.cetak');
}
}
