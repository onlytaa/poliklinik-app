<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pasien</title>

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

        .footer {
            margin-top: 20px;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA PASIEN</h2>

    <div class="subtitle">
        Sistem Informasi Poliklinik
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>No. RM</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pasiens as $pasien)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $pasien->nama }}</td>
                    <td>{{ $pasien->email }}</td>
                    <td>{{ $pasien->no_ktp ?? '-' }}</td>
                    <td>{{ $pasien->no_hp ?? '-' }}</td>
                    <td>{{ $pasien->alamat ?? '-' }}</td>
                    <td>{{ $pasien->no_rm ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Belum ada data pasien
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total pasien: {{ $pasiens->count() }}
        <br>
        Tanggal cetak: {{ now()->format('d/m/Y') }}
    </div>

</body>

</html>