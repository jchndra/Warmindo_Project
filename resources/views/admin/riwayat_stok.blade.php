@extends('layouts.master')

@section('judul_halaman', 'Buku Riwayat Mutasi Gudang')

@section('konten')
    <style>
        .card-modern {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
            background-color: #fff;
            overflow: hidden;
        }

        .table-modern thead th {
            border-top: none;
            border-bottom: 2px solid #f1f3f8;
            color: #a2a3b7;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            font-weight: 600;
            padding: 15px 20px;
        }

        .table-modern tbody td {
            vertical-align: middle;
            border-bottom: 1px solid #f8f9fe;
            padding: 15px 20px;
            color: #3f4254;
            font-weight: 500;
        }

        .table-modern tbody tr:hover {
            background-color: #f8f9fe;
        }

        .badge-masuk {
            background-color: #d1f7c4;
            color: #23a000;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .badge-keluar {
            background-color: #ffe2e5;
            color: #f64e60;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        /* Desain Tab Filter */
        .filter-container {
            background: #f8f9fe;
            padding: 6px;
            border-radius: 12px;
            display: inline-flex;
        }

        .btn-filter {
            border: none;
            background: transparent;
            color: #a2a3b7;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .btn-filter:hover {
            color: #3f4254;
        }

        .btn-filter.active {
            background: #fff;
            color: #0081ff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .btn-filter.active-masuk {
            background: #fff;
            color: #23a000;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .btn-filter.active-keluar {
            background: #fff;
            color: #f64e60;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        /* Desain Filter Tanggal (Menyamai Laporan) */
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

        .btn-gradient-primary {
            background: linear-gradient(135deg, #0081ff 0%, #005bc4 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 10px 20px;
            transition: 0.3s;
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
    </style>

    <div class="row">
        <div class="col-12">
            <div class="card card-modern">
                <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-center"
                    style="padding: 20px 25px; border-bottom: 1px solid #f1f3f8;">
                    <div class="mb-3 mb-md-0">
                        <h3 class="card-title font-weight-bold text-dark m-0" style="font-size: 1.25rem;">
                            <i class="fas fa-history text-primary mr-2"></i> Riwayat Mutasi Barang
                        </h3>
                        <p class="text-muted mb-0 mt-1" style="font-size: 0.85rem;">Catatan seluruh barang masuk dan keluar
                            dari gudang.</p>
                    </div>
                    <div>
                        <a href="/admin/riwayat-stok/pdf?filter=semua&mulai={{ request('mulai') }}&sampai={{ request('sampai') }}"
                            id="btn-cetak-pdf" class="btn text-white font-weight-bold mr-2"
                            style="border-radius: 10px; background: #e52d27; box-shadow: 0 4px 10px rgba(229, 45, 39, 0.2);">
                            <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                        </a>
                        <a href="/admin/bahan-baku" class="btn btn-light text-primary font-weight-bold"
                            style="border-radius: 10px;">
                            <i class="fas fa-box-open mr-1"></i> Ke Master Gudang
                        </a>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="filter-box mb-4">
                        <form action="/admin/riwayat-stok" method="GET" class="m-0">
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
                                        <a href="/admin/riwayat-stok" class="btn btn-soft-secondary">
                                            <i class="fas fa-sync-alt mr-1"></i> Reset
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="pb-3 border-bottom d-flex align-items-center mb-3">
                        <span class="text-muted font-weight-bold mr-3" style="font-size: 0.85rem;">Tampilkan:</span>
                        <div class="filter-container">
                            <button class="btn-filter active" id="btn-semua" onclick="filterMutasi('semua', this)">
                                <i class="fas fa-list mr-1"></i> Semua Mutasi
                            </button>
                            <button class="btn-filter" id="btn-masuk" onclick="filterMutasi('masuk', this)">
                                <i class="fas fa-arrow-down text-success mr-1"></i> Masuk
                            </button>
                            <button class="btn-filter" id="btn-keluar" onclick="filterMutasi('keluar', this)">
                                <i class="fas fa-arrow-up text-danger mr-1"></i> Keluar
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-modern text-nowrap w-100 m-0">
                            <thead>
                                <tr>
                                    <th>Tanggal & Waktu</th>
                                    <th>Jenis Mutasi</th>
                                    <th>Item / Bahan Baku</th>
                                    <th>Jumlah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-riwayat">
                                @forelse ($riwayats as $riwayat)
                                    <tr class="mutasi-row" data-jenis="{{ $riwayat->jenis }}">
                                        <td>
                                            <span
                                                class="font-weight-bold text-dark d-block">{{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d M Y') }}</span>
                                            <span class="text-muted"
                                                style="font-size: 0.75rem;">{{ \Carbon\Carbon::parse($riwayat->created_at)->format('H:i') }}
                                                WIB</span>
                                        </td>

                                        <td>
                                            @if ($riwayat->jenis == 'masuk')
                                                <span class="badge-masuk"><i class="fas fa-arrow-down mr-1"></i> Barang
                                                    Masuk</span>
                                            @else
                                                <span class="badge-keluar"><i class="fas fa-arrow-up mr-1"></i> Barang
                                                    Keluar</span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                                {{ $riwayat->bahanBaku->nama_bahan ?? 'Bahan Dihapus' }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($riwayat->jenis == 'masuk')
                                                <span class="text-success font-weight-bold" style="font-size: 1.1rem;">+
                                                    {{ $riwayat->jumlah }}</span>
                                            @else
                                                <span class="text-danger font-weight-bold" style="font-size: 1.1rem;">-
                                                    {{ $riwayat->jumlah }}</span>
                                            @endif
                                            <span class="text-muted ml-1" style="font-size: 0.8rem;">Pcs</span>
                                        </td>

                                        <td>
                                            <span class="text-muted" style="font-size: 0.85rem; font-style: italic;">
                                                {{ $riwayat->keterangan ?? '-' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div
                                                style="width: 80px; height: 80px; background: #f8f9fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                                                <i class="fas fa-clipboard-list fa-2x text-muted"></i>
                                            </div>
                                            <h6 class="text-muted font-weight-bold">Tidak ada riwayat mutasi.</h6>
                                            <p class="text-muted small">Coba ubah filter tanggal atau tambahkan stok baru.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div id="empty-filter" class="text-center py-5" style="display: none;">
                            <i class="fas fa-search fa-2x text-muted mb-3"></i>
                            <h6 class="text-muted font-weight-bold">Tidak ada data untuk filter ini.</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterMutasi(jenis, element) {
            let btns = document.querySelectorAll('.btn-filter');
            btns.forEach(btn => {
                btn.classList.remove('active', 'active-masuk', 'active-keluar');
            });

            if (jenis === 'masuk') element.classList.add('active-masuk');
            else if (jenis === 'keluar') element.classList.add('active-keluar');
            else element.classList.add('active');

            let rows = document.querySelectorAll('.mutasi-row');
            let dataFound = false;

            rows.forEach(row => {
                if (jenis === 'semua' || row.getAttribute('data-jenis') === jenis) {
                    row.style.display = '';
                    dataFound = true;
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('empty-filter').style.display = dataFound ? 'none' : 'block';

            // Menggabungkan filter Tab dan filter Tanggal untuk tombol Cetak PDF
            let tglMulai = "{{ request('mulai') }}";
            let tglSampai = "{{ request('sampai') }}";
            let pdfLink = '/admin/riwayat-stok/pdf?filter=' + jenis;

            if (tglMulai && tglSampai) {
                pdfLink += '&mulai=' + tglMulai + '&sampai=' + tglSampai;
            }

            document.getElementById('btn-cetak-pdf').href = pdfLink;
        }
    </script>
@endsection
