<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Penjualan Warmindo</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10pt;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #e52d27;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            color: #b31217;
            font-size: 18pt;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0 0 0;
            font-size: 10pt;
            color: #666;
        }

        .info-cetak {
            text-align: right;
            font-size: 9pt;
            margin-bottom: 15px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background-color: #f1f3f8;
            color: #333;
            font-size: 9pt;
            text-transform: uppercase;
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        td {
            padding: 8px 10px;
            border: 1px solid #ddd;
            font-size: 9pt;
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .rincian-list {
            margin: 0;
            padding-left: 15px;
        }

        .tfoot-total th {
            background-color: #d1f7c4;
            color: #23a000;
            font-size: 11pt;
            padding: 12px 10px;
        }

        .footer-ttd {
            width: 100%;
            margin-top: 40px;
        }

        .footer-ttd td {
            border: none;
            text-align: center;
            width: 50%;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>WARMINDO 4 SEKAWAN</h2>
        <p>Laporan Rekapitulasi Pendapatan Penjualan</p>
    </div>

    <div class="info-cleak">
        @if (request('mulai') && request('sampai'))
            <p style="text-align: left; float: left; margin: 0;">
                <strong>Periode:</strong> {{ \Carbon\Carbon::parse(request('mulai'))->format('d M Y') }} s/d
                {{ \Carbon\Carbon::parse(request('sampai'))->format('d M Y') }}
            </p>
        @endif
        <p style="text-align: right; margin: 0;"><strong>Dicetak pada:</strong>
            {{ \Carbon\Carbon::now()->format('d M Y, H:i') }} WIB</p>
        <div style="clear: both;"></div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Waktu Selesai</th>
                <th width="20%">Nama Pelanggan</th>
                <th width="40%">Rincian Pesanan</th>
                <th width="20%">Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @php $totalPendapatan = 0; @endphp
            @forelse ($penjualan as $index => $p)
                @php $totalPendapatan += $p->total_harga; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        {{ $p->updated_at->format('d M Y') }}<br>
                        <span style="color: #666; font-size: 8pt;">{{ $p->updated_at->format('H:i') }} WIB</span>
                    </td>
                    <td>
                        <strong>{{ strtoupper($p->nama_pemesan) }}</strong><br>
                        <span style="font-size: 8pt; color: #666;">(Meja {{ $p->nomor_meja }})</span>
                    </td>
                    <td>
                        <ul class="rincian-list">
                            @foreach ($p->items as $item)
                                <li>
                                    <strong>{{ $item->jumlah }}x</strong> {{ $item->menu->nama_menu ?? 'Menu Dihapus' }}
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="text-right">
                        <strong>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</strong>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 30px;">
                        <em>Tidak ada data transaksi penjualan pada periode ini.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if (count($penjualan) > 0)
            <tfoot class="tfoot-total">
                <tr>
                    <th colspan="4" class="text-right">TOTAL PENDAPATAN :</th>
                    <th class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        @endif
    </table>

    <table class="footer-ttd">
        <tr>
            <td></td>
            <td>
                <p>Bekasi, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
                <p style="margin-bottom: 70px;">Pemilik / Admin Warmindo</p>
                <p><strong><u>( ........................................... )</u></strong></p>
            </td>
        </tr>
    </table>

</body>

</html>
