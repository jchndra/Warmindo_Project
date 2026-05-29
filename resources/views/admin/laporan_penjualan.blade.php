@extends('layouts.master')

@section('judul_halaman', 'Laporan Data Penjualan')

@section('konten')
    <style>
        /* Card Utama Modern */
        .card-modern {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
            background-color: #fff;
            overflow: hidden;
        }

        .card-modern .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f1f3f8;
            padding: 20px 25px;
        }

        /* Filter Box */
        .filter-box {
            background-color: #fcfcfd;
            border: 1px dashed #e4e6ef;
            border-radius: 12px;
            padding: 20px;
            transition: 0.3s;
        }

        .filter-box:hover {
            border-color: #0081ff;
            background-color: #f8f9fe;
        }

        .form-control-modern {
            border-radius: 8px;
            border: 1px solid #e4e6ef;
            padding: 10px 15px;
            font-size: 0.9rem;
        }

        .form-control-modern:focus {
            border-color: #0081ff;
            box-shadow: 0 0 0 0.2rem rgba(0, 129, 255, 0.1);
        }

        /* Tabel Modern */
        .table-modern {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .table-modern th {
            border-top: none;
            border-bottom: 2px solid #f1f3f8;
            color: #a2a3b7;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 15px;
            letter-spacing: 0.5px;
        }

        .table-modern td {
            border-bottom: 1px solid #f8f9fe;
            padding: 15px;
            vertical-align: middle;
            color: #3f4254;
            transition: 0.2s;
        }

        .table-modern tbody tr:hover td {
            background-color: #f8f9fe;
            transform: translateY(-1px);
        }

        /* Buttons & Badges */
        .btn-gradient-primary {
            background: linear-gradient(135deg, #0081ff 0%, #005bc4 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 10px 20px;
            box-shadow: 0 4px 12px rgba(0, 129, 255, 0.2);
            transition: 0.3s;
        }

        .btn-gradient-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 129, 255, 0.3);
            color: white;
        }

        .btn-soft-success {
            background-color: #d1f7c4;
            color: #23a000;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 8px 16px;
            transition: 0.3s;
        }

        .btn-soft-success:hover {
            background-color: #23a000;
            color: white;
            box-shadow: 0 4px 12px rgba(35, 160, 0, 0.2);
        }

        .btn-soft-danger {
            background-color: #ffe2e5;
            color: #f64e60;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 8px 16px;
            transition: 0.3s;
        }

        .btn-soft-danger:hover {
            background-color: #f64e60;
            color: white;
            box-shadow: 0 4px 12px rgba(246, 78, 96, 0.2);
        }

        .btn-soft-secondary {
            background-color: #f1f3f8;
            color: #5e6278;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .btn-soft-secondary:hover {
            background-color: #e4e6ef;
            color: #3f4254;
        }

        /* Footer Total */
        .tfoot-gradient {
            background: linear-gradient(135deg, #23a000 0%, #1a7a00 100%);
            color: white;
        }

        .tfoot-gradient th {
            color: white !important;
            font-size: 1rem !important;
            border: none !important;
            padding: 15px 20px !important;
        }
    </style>

    <div class="row">
        <div class="col-12">
            <div class="card card-modern">

                <!-- HEADER CARD -->
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title font-weight-bold text-dark m-0" style="font-size: 1.25rem;">
                            <i class="fas fa-chart-line text-success mr-2"></i> Rekap Pendapatan Penjualan
                        </h3>
                    </div>

                    <div class="mt-3 mt-md-0">
                        <!-- Tombol Export membawa data filter -->
                        <a href="/admin/laporan/excel?mulai={{ request('mulai') }}&sampai={{ request('sampai') }}"
                            class="btn btn-soft-success mr-2">
                            <i class="fas fa-file-excel mr-1"></i> Export Excel
                        </a>
                        <a href="/admin/laporan/pdf?mulai={{ request('mulai') }}&sampai={{ request('sampai') }}"
                            class="btn btn-soft-danger">
                            <i class="fas fa-file-pdf mr-1"></i> Export PDF
                        </a>
                    </div>
                </div>

                <div class="card-body p-4">

                    <!-- FORM FILTER TANGGAL MODERN -->
                    <div class="filter-box mb-4">
                        <form action="/admin/laporan" method="GET" class="m-0">
                            <div class="row align-items-end">
                                <div class="col-md-3 mb-3 mb-md-0">
                                    <label class="font-weight-bold text-muted mb-2" style="font-size: 0.85rem;">Mulai
                                        Tanggal</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white border-right-0"
                                                style="border-radius: 8px 0 0 8px; border-color:#e4e6ef;"><i
                                                    class="fas fa-calendar-alt text-muted"></i></span>
                                        </div>
                                        <input type="date" name="mulai"
                                            class="form-control form-control-modern border-left-0"
                                            style="border-radius: 0 8px 8px 0;" value="{{ request('mulai') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3 mb-md-0">
                                    <label class="font-weight-bold text-muted mb-2" style="font-size: 0.85rem;">Sampai
                                        Tanggal</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white border-right-0"
                                                style="border-radius: 8px 0 0 8px; border-color:#e4e6ef;"><i
                                                    class="fas fa-calendar-check text-muted"></i></span>
                                        </div>
                                        <input type="date" name="sampai"
                                            class="form-control form-control-modern border-left-0"
                                            style="border-radius: 0 8px 8px 0;" value="{{ request('sampai') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-gradient-primary mr-2">
                                        <i class="fas fa-filter mr-1"></i> Filter Data
                                    </button>
                                    @if (request('mulai') || request('sampai'))
                                        <a href="/admin/laporan" class="btn btn-soft-secondary">
                                            <i class="fas fa-sync-alt mr-1"></i> Reset
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- TABEL DATA -->
                    <div class="table-responsive">
                        <table class="table table-modern text-nowrap mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 15%;">Waktu Selesai</th>
                                    <th style="width: 25%;">Identitas Pelanggan</th>
                                    <th style="width: 35%;">Rincian Pesanan</th>
                                    <th style="width: 20%; text-align: right;">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $totalPendapatan = 0; @endphp
                                @forelse ($penjualan as $index => $p)
                                    @php
                                        // LOGIKA BARU: Langsung ambil dari total_harga, tidak perlu dikali manual lagi!
                                        $totalPendapatan += $p->total_harga;
                                    @endphp
                                    <tr>
                                        <td class="font-weight-bold text-muted">{{ $index + 1 }}</td>
                                        <td>
                                            <span
                                                class="font-weight-bold text-dark d-block">{{ $p->updated_at->format('d M Y') }}</span>
                                            <span class="text-muted"
                                                style="font-size: 0.8rem;">{{ $p->updated_at->format('H:i') }} WIB</span>
                                        </td>
                                        <td>
                                            <span
                                                class="font-weight-bold text-dark text-uppercase d-block">{{ $p->nama_pemesan }}</span>
                                            <span class="badge badge-light text-muted border mt-1"><i
                                                    class="fas fa-chair mr-1"></i> Meja {{ $p->nomor_meja }}</span>
                                        </td>

                                        <!-- Looping Rincian Makanan dalam 1 Struk -->
                                        <td>
                                            <ul class="list-unstyled mb-0">
                                                @foreach ($p->items as $item)
                                                    <li style="font-size: 0.9rem; margin-bottom: 4px;">
                                                        <span
                                                            class="text-danger font-weight-bold mr-1">{{ $item->jumlah }}x</span>
                                                        <span
                                                            class="text-dark">{{ $item->menu->nama_menu ?? 'Menu Dihapus' }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>

                                        <td class="text-right">
                                            <span class="font-weight-bolder" style="color: #23a000; font-size: 1.05rem;">Rp
                                                {{ number_format($p->total_harga, 0, ',', '.') }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <!-- Empty State Modern -->
                                    <tr>
                                        <td colspan="5" class="text-center py-5 border-bottom-0">
                                            <div
                                                style="width: 80px; height: 80px; background: #f8f9fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                                                <i class="fas fa-receipt fa-2x text-muted" style="opacity: 0.5;"></i>
                                            </div>
                                            <h6 class="font-weight-bold text-dark">Belum Ada Transaksi</h6>
                                            <p class="text-muted small mb-0">Silakan ubah filter tanggal atau selesaikan
                                                pesanan di Dapur terlebih dahulu.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                            <!-- FOOTER TOTAL -->
                            @if (count($penjualan) > 0)
                                <tfoot class="tfoot-gradient">
                                    <tr>
                                        <th colspan="4" class="text-right" style="border-radius: 0 0 0 15px;">TOTAL
                                            PENDAPATAN KESELURUHAN :</th>
                                        <th class="text-right font-weight-bolder"
                                            style="font-size: 1.25rem !important; border-radius: 0 0 15px 0;">
                                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                                        </th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
