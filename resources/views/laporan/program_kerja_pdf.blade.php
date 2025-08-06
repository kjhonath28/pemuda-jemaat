<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Program Kerja Pemuda</title>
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
        <h3>LAPORAN PROGRAM KERJA PEMUDA</h3>
        <p>Nomor: 021/SIPJ-GKEE/{{ strtoupper(\Carbon\Carbon::now()->format('m/Y')) }}</p>
        <p>Tahun Program: {{ $tahun ?? 'Semua Tahun' }}</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Program</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Penanggung Jawab</th>
                <th>Status</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($programKerja as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}</td>
                    <td>
                        {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') : '-' }}
                    </td>
                    <td>{{ $item->penanggung_jawab }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                    <td>{{ $item->deskripsi ?? '-' }}</td>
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
