<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Rapat Panitia</title>
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 5px;
        }
    </style>
</head>

<body>
    <h3>Laporan Rapat Panitia</h3>
    <p>Periode: {{ $bulan ? DateTime::createFromFormat('!m', $bulan)->format('F') : '-' }} {{ $tahun ?? '' }}</p>

    <strong>Rekap Rapat:</strong>
    <ul>
        @foreach ($rekap as $p)
            <li>{{ $p->nama }}: {{ $p->rapat_count }} rapat</li>
        @endforeach
    </ul>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th>Panitia</th>
                <th>Peserta Hadir</th>
                <th>Hasil</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $r)
                <tr>
                    <td>{{ $r->waktu }}</td>
                    <td>{{ $r->lokasi }}</td>
                    <td>{{ $r->kepanitiaan->nama ?? '-' }}</td>
                    <td>{{ $r->absensi->count() }}</td>
                    <td>{{ $r->deskripsi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>
    <div style="float: right; text-align: center;">
        <p>Ketua,</p>
        <img src="{{ $qrCodeSvgBase64 }}" width="80"><br>
        <strong>{{ $ketua->nama }}</strong>
    </div>
</body>

</html>
