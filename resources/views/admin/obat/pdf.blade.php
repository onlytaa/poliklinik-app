<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Obat</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #cccccc;
            padding: 9px;
            text-align: left;
        }

        th {
            background-color: #e2e8f0;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 20px;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA OBAT</h2>

    <div class="subtitle">
        Sistem Informasi Poliklinik
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Kemasan</th>
                <th>Stok</th>
                <th>Harga</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($obat as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_obat }}</td>
                    <td>{{ $item->kemasan ?? '-' }}</td>
                    <td class="text-center">
                        {{ $item->stok }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">
                        Belum ada data obat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total jenis obat: {{ $obat->count() }}
        <br>
        Tanggal cetak: {{ now()->format('d/m/Y') }}
    </div>

</body>

</html>