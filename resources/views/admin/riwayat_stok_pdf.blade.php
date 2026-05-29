<!DOCTYPE html>
<html>

<head>
    <title>Laporan Mutasi Stok</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10pt;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #e52d27;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            color: #b31217;
        }

        .header p {
            margin: 5px 0 0 0;
            font-size: 10pt;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #f1f3f8;
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .masuk {
            color: #23a000;
            font-weight: bold;
        }

        .keluar {
            color: #f64e60;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>WARMINDO 4 SEKAWAN</h2>
        <p>Laporan Riwayat Mutasi Stok Gudang</p>
        <p style="font-size: 8pt;">Dicetak pada: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Item / Bahan Baku</th>
                <th>Status</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($riwayats as $index => $riwayat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d M Y') }}</td>
                    <td>{{ $riwayat->bahanBaku->nama_bahan ?? '-' }}</td>
                    <td>
                        @if ($riwayat->jenis == 'masuk')
                            <span class="masuk">Masuk</span>
                        @else
                            <span class="keluar">Keluar</span>
                        @endif
                    </td>
                    <td>
                        @if ($riwayat->jenis == 'masuk')
                            <span class="masuk">+{{ $riwayat->jumlah }}</span>
                        @else
                            <span class="keluar">-{{ $riwayat->jumlah }}</span>
                        @endif
                    </td>
                    <td>{{ $riwayat->keterangan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
