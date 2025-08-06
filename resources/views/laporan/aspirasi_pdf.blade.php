<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Aspirasi & Usulan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        h2,
        h4 {
            margin: 0;
            padding: 0;
        }

        .qr {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>

<body>
    <h2>Laporan Aspirasi & Usulan</h2>
    <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pengusul</th>
                <th>Kategori</th>
                <th>Isi Usulan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ ucfirst($item->kategori) }}</td>
                    <td>{{ $item->isi }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="qr">
        <p>Ketua: {{ $ketua->nama }}</p>
        <img src="{{ $qrCodeSvgBase64 }}" width="100" alt="QR Code Ketua">
    </div>
</body>

</html>
