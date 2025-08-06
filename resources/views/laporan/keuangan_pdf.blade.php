<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Pemuda</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            margin: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .logo {
            width: 80px;
            height: auto;
        }

        .title-center {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 6px;
            text-align: left;
        }

        .right {
            text-align: right;
        }

        .rekap {
            margin-bottom: 30px;
        }

        .signature {
            width: 100%;
            margin-top: 40px;
        }

        .signature-block {
            float: right;
            text-align: center;
        }

        .footer {
            border-top: 1px solid #000;
            font-size: 10pt;
            margin-top: 50px;
            padding-top: 10px;
            text-align: center;
            clear: both;
        }

        .qr-code {
            position: relative;
            top: -10px;
            margin: 0 auto;
            width: 100px;
            height: auto;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('logo-gke.png') }}" class="logo" alt="Logo GKE">
        <div style="flex: 1; text-align: center;">
            <strong>GEREJA KALIMANTAN EVANGELIS (GKE) EPPATA BANJARMASIN</strong><br>
            Jl. [Alamat Gereja], Banjarmasin, Kalimantan Selatan
        </div>
    </div>

    <div class="title-center">
        <h3>LAPORAN KEUANGAN PEMUDA</h3>
        <p>Nomor: 017/SIPJ-GKEE/{{ strtoupper(\Carbon\Carbon::now()->format('m/Y')) }}</p>
        <p>Periode: {{ $bulan }}/{{ $tahun }}</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th class="right">Jumlah (Rp)</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dataKeuangan as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td class="right">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    <td>{{ $item->keterangan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @php
        $totalPemasukan = $dataKeuangan->where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = $dataKeuangan->where('jenis', 'pengeluaran')->sum('jumlah');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;
    @endphp

    <div class="rekap">
        <p><strong>Rekapitulasi:</strong></p>
        <ul>
            <li>Total Pemasukan: Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</li>
            <li>Total Pengeluaran: Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</li>
            <li>Saldo Akhir: Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</li>
        </ul>
    </div>

    <div class="signature">
        <div class="signature-block">
            Banjarmasin, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
            Ketua Pemuda,<br><br>

            @if ($qrCodeSvgBase64)
                <div class="qr-code">
                    <img src="{{ $qrCodeSvgBase64 }}" width="100">
                </div>
            @endif

            <u>Hernando Fria Alvani, S.I.Kom</u><br>
            NIK: {{ $ketua?->nik ?? '-' }}
        </div>
    </div>

    <div class="footer">
        Dokumen ini dicetak otomatis dari Sistem Informasi Pemuda GKE Eppata
    </div>
</body>

</html>
