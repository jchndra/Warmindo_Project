@extends('layouts.master')

@section('judul_halaman', 'Hasil Rekomendasi Algoritma SAW')

@section('konten')
    <style>
        .card-modern {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
            background-color: #fff;
        }

        .table-modern thead th {
            border-top: none;
            border-bottom: 2px solid #f1f3f8;
            color: #a2a3b7;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            font-weight: 600;
            padding: 15px 10px;
        }

        .table-modern tbody td {
            vertical-align: middle;
            border-bottom: 1px solid #f8f9fe;
            padding: 15px 10px;
            color: #3f4254;
            font-weight: 500;
        }

        .btn-gradient-primary {
            background: linear-gradient(135deg, #0081ff 0%, #005bc4 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 129, 255, 0.2);
            transition: all 0.3s;
        }

        .btn-gradient-primary:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 129, 255, 0.3);
        }

        .rank-badge {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }

        .rank-1 {
            background: linear-gradient(135deg, #ffd700 0%, #d4af37 100%);
            box-shadow: 0 4px 10px rgba(212, 175, 55, 0.4);
        }

        .rank-2 {
            background: linear-gradient(135deg, #e0e0e0 0%, #b8b8b8 100%);
            box-shadow: 0 4px 10px rgba(184, 184, 184, 0.4);
        }

        .rank-3 {
            background: linear-gradient(135deg, #cd7f32 0%, #a0522d 100%);
            box-shadow: 0 4px 10px rgba(160, 82, 45, 0.4);
        }

        .rank-other {
            background: #f1f3f8;
            color: #a2a3b7;
        }

        /* Style untuk Panel Kriteria (4 Box) */
        .kriteria-box {
            padding: 15px;
            border-radius: 12px;
            transition: 0.3s;
            height: 100%;
        }

        .kriteria-box:hover {
            transform: translateY(-3px);
        }

        .kb-1 {
            background: #e1f0ff;
            border-left: 4px solid #0081ff;
        }

        .kb-2 {
            background: #d1f7c4;
            border-left: 4px solid #23a000;
        }

        .kb-3 {
            background: #fff4de;
            border-left: 4px solid #ffa800;
        }

        /* Box Baru untuk Waktu Saji (C4) */
        .kb-4 {
            background: #ffe2e5;
            border-left: 4px solid #f64e60;
        }
    </style>

    <div class="row">
        <div class="col-12">
            <div class="card card-modern p-3">
                <div
                    class="card-header bg-white border-0 d-flex flex-column flex-md-row justify-content-between align-items-center mb-2">
                    <div class="mb-3 mb-md-0">
                        <h4 class="card-title font-weight-bold text-dark m-0">
                            <i class="fas fa-trophy text-warning mr-2"></i> Peringkat Rekomendasi Menu
                        </h4>
                        <p class="text-muted small mt-1 mb-0">Berdasarkan perhitungan SPK metode Simple Additive Weighting
                            (SAW).</p>
                    </div>

                    <form action="/admin/spk/hitung" method="GET">
                        <button type="submit" class="btn btn-gradient-primary">
                            <i class="fas fa-sync-alt mr-2"></i> Hitung Ulang SPK
                        </button>
                    </form>
                </div>

                @if (session('sukses'))
                    <div class="alert alert-success mt-2 mb-3 rounded"
                        style="background-color: #d1f7c4; color: #23a000; border: none;">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('sukses') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger mt-2 mb-3 rounded">
                        <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                    </div>
                @endif

                <div class="row px-3 mb-4 mt-2">
                    <div class="col-12 mb-2">
                        <span class="text-muted font-weight-bold"
                            style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">Parameter Penilaian
                            Algoritma:</span>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="kriteria-box kb-1">
                            <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.9rem;">C1: Total Penjualan</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge badge-primary px-2 py-1"
                                    style="background: #0081ff; border-radius: 6px;">Benefit</span>
                                <span class="font-weight-bold" style="color: #0081ff; font-size: 0.85rem;">Bobot: 40%</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="kriteria-box kb-2">
                            <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.9rem;">C2: Kapasitas Porsi</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge badge-success px-2 py-1"
                                    style="background: #23a000; border-radius: 6px;">Benefit</span>
                                <span class="font-weight-bold" style="color: #23a000; font-size: 0.85rem;">Bobot: 25%</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="kriteria-box kb-3">
                            <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.9rem;">C3: Harga (Profit)</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge badge-warning text-dark px-2 py-1"
                                    style="border-radius: 6px;">Benefit</span>
                                <span class="font-weight-bold" style="color: #ffa800; font-size: 0.85rem;">Bobot: 20%</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="kriteria-box kb-4">
                            <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.9rem;">C4: Waktu Saji</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge badge-danger px-2 py-1"
                                    style="background: #f64e60; border-radius: 6px;">Cost</span>
                                <span class="font-weight-bold" style="color: #f64e60; font-size: 0.85rem;">Bobot: 15%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body table-responsive p-0 border-top pt-3">
                    <table class="table table-modern text-nowrap w-100">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">Rank</th>
                                <th width="30%">Nama Menu & Harga</th>
                                <th class="text-center" width="15%">Penjualan (C1)</th>
                                <th class="text-center" width="15%">Maks Porsi (C2)</th>
                                <th class="text-center" width="15%">Waktu Saji (C4)</th>
                                <th class="text-center" width="20%">Skor Preferensi (V)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menus as $index => $m)
                                <tr>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center">
                                            <div
                                                class="rank-badge {{ $index == 0 ? 'rank-1' : ($index == 1 ? 'rank-2' : ($index == 2 ? 'rank-3' : 'rank-other')) }}">
                                                {{ $index + 1 }}
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if ($m->foto)
                                                <img src="{{ asset('storage/' . $m->foto) }}" width="45" height="45"
                                                    class="mr-3" style="object-fit: cover; border-radius: 10px;">
                                            @else
                                                <div class="bg-light mr-3 d-flex justify-content-center align-items-center"
                                                    style="width: 45px; height: 45px; border-radius: 10px;">
                                                    <i class="fas fa-utensils text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="font-weight-bold text-dark mb-0" style="white-space: normal;">
                                                    {{ $m->nama_menu }}</h6>
                                                <small class="text-muted">Rp {{ number_format($m->harga, 0, ',', '.') }}
                                                    (C3)
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center font-weight-bold text-primary" style="font-size: 1.05rem;">
                                        {{ $m->dinamis_terjual }}
                                    </td>

                                    <td class="text-center font-weight-bold">
                                        @if ($m->dinamis_porsi > 0 || ($m->reseps && $m->reseps->count() > 0))
                                            <span class="{{ $m->dinamis_porsi <= 5 ? 'text-danger' : 'text-success' }}"
                                                style="font-size: 1.05rem;">
                                                {{ $m->dinamis_porsi }}
                                            </span>
                                        @else
                                            <span class="badge badge-warning" style="border-radius: 6px;">No Resep</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <span class="font-weight-bold" style="color: #f64e60; font-size: 1.05rem;">
                                            <i class="far fa-clock" style="font-size: 0.85rem;"></i>
                                            {{ $m->waktu_saji ?? 1 }} Mnt
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge badge-light px-3 py-2"
                                            style="font-size: 0.95rem; border: 1px solid #e4e6ef; border-radius: 8px; color: #3f4254;">
                                            <i class="fas fa-star text-warning mr-1"></i>
                                            {{ number_format($m->skor_spk, 4) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">Belum ada data menu untuk
                                        dihitung.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
