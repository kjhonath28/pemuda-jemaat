<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kegiatan Pemuda</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2,
        p {
            text-align: center;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
    </style>
</head>

<body>

    <h2>LAPORAN KEGIATAN PEMUDA</h2>
    <p>Gereja GKE Eppata Banjarmasin</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Tempat</th>
                <th>Penanggung Jawab</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $i => $kegiatan)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $kegiatan->nama_kegiatan }}</td>
                    <td>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}</td>
                    <td>{{ $kegiatan->waktu }}</td>
                    <td>{{ $kegiatan->tempat }}</td>
                    <td>{{ $kegiatan->penanggung_jawab }}</td>
                    <td>{{ $kegiatan->deskripsi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>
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


</body>

</html>
