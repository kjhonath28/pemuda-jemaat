<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kehadiran Ibadah Pemuda</title>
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
        <h3>LAPORAN DAFTAR HADIR IBADAH PEMUDA</h3>
        <p>Nomor: 018/SIPJ-GKEE/{{ strtoupper(\Carbon\Carbon::now()->format('m/Y')) }}</p>
        <p>Periode: {{ $bulan }}/{{ $tahun }}</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pengantar Pujian</th>
                <th>Jumlah Hadir</th>
                <th>Pelayan Firman</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                    <td>{{ $item->pengantar_pujian ?? '-' }}</td>
                    <td>{{ $item->absensi->count() }} orang</td>
                    <td>{{ $item->pelayan_firman ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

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
