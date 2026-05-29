@extends('layouts.master')

@section('judul_halaman', 'Dashboard Utama')

@section('konten')
    <style>
        /* Desain Stat Card Modern */
        .stat-card {
            background: #fff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.06);
        }

        .icon-box {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            transition: all 0.3s;
        }

        .icon-info {
            background-color: #e1f0ff;
            color: #0081ff;
        }

        .icon-success {
            background-color: #d1f7c4;
            color: #23a000;
        }

        .stat-card:hover .icon-box {
            transform: scale(1.1) rotate(5deg);
        }

        .stat-footer {
            display: block;
            padding: 12px 20px;
            background-color: #fcfcfd;
            border-top: 1px solid #f1f3f8;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none !important;
            transition: 0.2s;
        }

        .stat-footer-info {
            color: #0081ff;
        }

        .stat-footer-success {
            color: #23a000;
        }

        .stat-footer:hover {
            background-color: #f1f3f8;
        }

        /* Desain Card Tabel */
        .card-modern {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
            background-color: #fff;
        }

        .card-modern .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f1f3f8;
            border-radius: 15px 15px 0 0;
            padding: 20px 25px;
        }

        .table-seamless th {
            border-top: none;
            border-bottom: 2px solid #f1f3f8;
            color: #a2a3b7;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            font-weight: 600;
            padding: 15px 25px;
        }

        .table-seamless td {
            vertical-align: middle;
            border-bottom: 1px solid #f8f9fe;
            padding: 15px 25px;
            color: #3f4254;
            font-weight: 500;
        }

        .btn-modern-primary {
            background-color: #e1f0ff;
            color: #0081ff;
            border: none;
            border-radius: 8px;
            padding: 6px 15px;
            font-weight: 600;
            font-size: 0.8rem;
            transition: 0.2s;
        }

        .btn-modern-primary:hover {
            background-color: #0081ff;
            color: #fff;
        }
    </style>

    <div class="row">
        <div class="col-lg-6 col-md-6 mb-4">
            <div class="stat-card h-100 d-flex flex-column">
                <div class="card-body p-4 d-flex align-items-center justify-content-between flex-grow-1">
                    <div>
                        <p class="text-muted font-weight-bold mb-1 text-uppercase"
                            style="font-size: 0.8rem; letter-spacing: 0.5px;">Total Menu Terdaftar</p>
                        <h2 class="font-weight-bolder text-dark mb-0" style="font-size: 2.2rem;">{{ $total_menu }}</h2>
                    </div>
                    <div class="icon-box icon-info"><i class="fas fa-utensils"></i></div>
                </div>
                <a href="/admin/menu"
                    class="stat-footer stat-footer-info d-flex justify-content-between align-items-center">
                    <span>Lihat Detail Menu</span><i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-6 col-md-6 mb-4">
            <div class="stat-card h-100 d-flex flex-column">
                <div class="card-body p-4 d-flex align-items-center justify-content-between flex-grow-1">
                    <div>
                        <p class="text-muted font-weight-bold mb-1 text-uppercase"
                            style="font-size: 0.8rem; letter-spacing: 0.5px;">Total Pesanan Selesai</p>
                        <h1 class="font-weight-bold">{{ $pesanan_selesai }} <small
                                style="font-size: 1rem; color: #a2a3b7;">Transaksi</small></h1>
                    </div>
                    <div class="icon-box icon-success"><i class="fas fa-check-double"></i></div>
                </div>
                <a href="/admin/laporan"
                    class="stat-footer stat-footer-success d-flex justify-content-between align-items-center">
                    <span>Cek Data Penjualan</span><i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12">
            <div class="card card-modern">
                <div class="card-header d-flex align-items-center">
                    <div
                        style="background: #ffe2e5; color: #f64e60; padding: 10px; border-radius: 10px; margin-right: 15px;">
                        <i class="fas fa-exclamation-triangle fa-lg"></i>
                    </div>
                    <h3 class="card-title font-weight-bold text-dark m-0" style="font-size: 1.15rem;">
                        Peringatan Stok Gudang Menipis
                    </h3>
                </div>

                <div class="card-body p-0 table-responsive">
                    @if ($stok_kritis->count() > 0)
                        <table class="table table-seamless mb-0">
                            <thead>
                                <tr>
                                    <th>Bahan Baku</th>
                                    <th>Sisa Fisik</th>
                                    <th>Status Peringatan</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stok_kritis as $kritis)
                                    <tr>
                                        <td>
                                            <span class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                                <i class="fas fa-box-open text-muted mr-2"></i>{{ $kritis->nama_bahan }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="font-weight-bold" style="font-size: 1.1rem; color: #e52d27;">
                                                {{ $kritis->stok }} <span class="text-muted"
                                                    style="font-size: 0.8rem;">Pcs</span>
                                            </span>
                                        </td>
                                        <td>
                                            @if ($kritis->stok == 0)
                                                <span class="badge badge-danger px-2 py-1" style="border-radius: 6px;"><i
                                                        class="fas fa-times-circle mr-1"></i> Habis Total!</span>
                                            @elseif ($kritis->stok <= 5)
                                                <span class="badge"
                                                    style="background: #fff4de; color: #ffa800; border-radius: 6px;"><i
                                                        class="fas fa-exclamation-circle mr-1"></i> Sangat Kritis</span>
                                            @else
                                                <span class="badge badge-warning text-dark px-2 py-1"
                                                    style="border-radius: 6px;">Menipis</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <a href="/admin/bahan-baku" class="btn btn-modern-primary">
                                                <i class="fas fa-plus mr-1"></i> Restok Gudang
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center py-5">
                            <div
                                style="background: #d1f7c4; color: #23a000; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                <i class="fas fa-shield-alt fa-3x"></i>
                            </div>
                            <h5 class="font-weight-bold text-dark mb-1">Gudang Aman Terkendali</h5>
                            <p class="text-muted mb-0" style="font-size: 0.95rem;">Tidak ada bahan baku yang stoknya di
                                bawah 10 saat ini. Anda siap berjualan!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
