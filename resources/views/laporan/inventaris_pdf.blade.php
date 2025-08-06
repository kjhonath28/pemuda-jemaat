<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris Pemuda</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>

<body>
    <h3 style="text-align:center;">Laporan Inventaris Pemuda</h3>
    @if ($kondisi || $tahun)
        <p>
            Filter:
            {{ $kondisi ? 'Kondisi: ' . ucfirst($kondisi) : '' }}
            {{ $kondisi && $tahun ? ' | ' : '' }}
            {{ $tahun ? 'Tahun: ' . $tahun : '' }}
        </p>
    @endif


    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Lokasi Penyimpanan</th>
                <th>Tanggal Input</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($inventaris as $item)
                <tr>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kondisi }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}</td>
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
