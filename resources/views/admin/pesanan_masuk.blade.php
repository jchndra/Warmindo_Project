@extends('layouts.master')

@section('judul_halaman', 'Layar Antrean Dapur & Kasir')

@section('konten')
    <style>
        /* Card Utama Modern */
        .card-modern {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
            background-color: #fff;
            overflow: hidden;
        }

        .card-modern .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f1f3f8;
            padding: 20px 25px;
        }

        /* Indikator Live Sinkronisasi */
        .live-indicator {
            display: inline-flex;
            align-items: center;
            background: rgba(229, 45, 39, 0.1);
            color: #e52d27;
            padding: 8px 15px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: #e52d27;
            border-radius: 50%;
            margin-right: 8px;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(229, 45, 39, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(229, 45, 39, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(229, 45, 39, 0);
            }
        }

        /* Tabel ala Kanban Card */
        .table-kanban {
            border-collapse: separate;
            border-spacing: 0 12px;
            margin-top: -12px;
        }

        .table-kanban th {
            border: none;
            color: #a2a3b7;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 10px 20px;
        }

        .table-kanban tbody tr {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s;
            border-radius: 12px;
        }

        .table-kanban tbody tr:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        }

        .table-kanban td {
            background-color: #fff;
            border: none;
            padding: 20px;
            vertical-align: middle;
            color: #3f4254;
        }

        /* Sudut Melengkung pada Baris Tabel */
        .table-kanban td:first-child {
            border-radius: 12px 0 0 12px;
            border-left: 4px solid #0081ff;
        }

        /* Garis aksen kiri */
        .table-kanban td:last-child {
            border-radius: 0 12px 12px 0;
        }

        /* Badges & Notes */
        .badge-soft-warning {
            background-color: #fff4de;
            color: #ffa800;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .note-box {
            background-color: #f8f9fe;
            border-left: 3px solid #ffa800;
            padding: 8px 12px;
            border-radius: 0 8px 8px 0;
            font-size: 0.85rem;
            margin-top: 8px;
            color: #5e6278;
        }

        /* Gradient Buttons */
        .btn-gradient-success {
            background: linear-gradient(135deg, #23a000 0%, #1a7a00 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.85rem;
            box-shadow: 0 4px 12px rgba(35, 160, 0, 0.2);
        }

        .btn-gradient-warning {
            background: linear-gradient(135deg, #ffa800 0%, #d88e00 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 600;
            font-size: 0.8rem;
            box-shadow: 0 4px 12px rgba(255, 168, 0, 0.2);
        }
    </style>

    <div class="row">
        <div class="col-12">
            <div class="card card-modern">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title font-weight-bold text-dark m-0" style="font-size: 1.25rem;">
                            <i class="fas fa-fire-alt text-danger mr-2"></i> Monitor Antrean Dapur
                        </h3>
                        <p class="text-muted mb-0 mt-1" style="font-size: 0.85rem;">
                            {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
                    </div>

                    <div class="mt-3 mt-md-0 d-flex align-items-center">
                        <div class="live-indicator">
                            <div class="pulse-dot"></div>
                            Sinkronisasi Aktif
                        </div>
                    </div>
                </div>

                <div class="card-body bg-light" style="padding: 25px;">
                    @if (session('sukses'))
                        <div class="alert alert-success border-0 mb-4"
                            style="border-radius: 12px; background-color: #d1f7c4; color: #23a000; font-weight: 500;">
                            <i class="fas fa-check-circle mr-2"></i> {{ session('sukses') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-kanban text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">Jam Masuk</th>
                                    <th style="width: 15%;">Informasi Pemesan</th>
                                    <th style="width: 35%;">Rincian Pesanan (1 Struk)</th>
                                    <th style="width: 20%; text-align: center;">Total Tagihan</th>
                                    <th style="width: 20%; text-align: right;">Aksi Dapur</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pesanans as $p)
                                    <tr>
                                        <td class="align-middle">
                                            <span class="font-weight-bold text-dark"
                                                style="font-size: 1.1rem;">{{ $p->created_at->format('H:i') }}</span>
                                            <span class="text-muted d-block" style="font-size: 0.75rem;">WIB</span>
                                        </td>

                                        <td class="align-middle">
                                            <span class="badge d-inline-block mb-1"
                                                style="background-color: #fff4de; color: #ffa800; border-radius: 6px; padding: 6px 10px;">
                                                <i class="fas fa-chair mr-1"></i> Meja {{ $p->nomor_meja }}
                                            </span>
                                            <div class="font-weight-bold text-dark text-truncate" style="max-width: 150px;">
                                                {{ strtoupper($p->nama_pemesan) }}
                                            </div>
                                        </td>

                                        <td class="align-middle">
                                            <ul class="list-unstyled mb-0" style="min-width: 200px;">
                                                @foreach ($p->items as $item)
                                                    <li class="mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                                                        style="border-color: #e4e6ef !important; border-style: dashed !important;">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <span class="font-weight-bold text-dark d-block"
                                                                    style="font-size: 0.95rem;">
                                                                    <i class="fas fa-utensils text-muted mr-1"
                                                                        style="font-size: 0.8rem;"></i>
                                                                    {{ $item->menu->nama_menu ?? 'Menu Dihapus' }}

                                                                    @if ($item->menu && $item->menu->waktu_saji)
                                                                        <span class="ml-2 px-2 py-1"
                                                                            style="background-color: #e1f0ff; color: #0081ff; border-radius: 4px; font-size: 0.7rem; font-weight: 600; display: inline-block;">
                                                                            <i class="far fa-clock"></i>
                                                                            {{ $item->menu->waktu_saji }} Mnt
                                                                        </span>
                                                                    @endif

                                                                </span>

                                                                @if ($item->catatan)
                                                                    <div class="text-muted mt-1"
                                                                        style="font-size: 0.8rem; padding-left: 20px;">
                                                                        <i
                                                                            class="fas fa-comment-dots text-warning mr-1"></i>
                                                                        Catatan: <i>{{ $item->catatan }}</i>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <span class="font-weight-bolder ml-3"
                                                                style="color: #e52d27; font-size: 1rem;">
                                                                {{ $item->jumlah }}x
                                                            </span>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>

                                        <td class="text-center align-middle">
                                            <h6 class="font-weight-bold text-dark mb-1">Rp
                                                {{ number_format($p->total_harga, 0, ',', '.') }}</h6>

                                            @if ($p->status == 'pending')
                                                <span class="badge badge-danger p-2"
                                                    style="border-radius: 6px; font-weight: 500;">Belum Bayar</span>
                                            @else
                                                <span class="badge badge-success p-2"
                                                    style="border-radius: 6px; font-weight: 500;"><i
                                                        class="fas fa-check-circle mr-1"></i> Lunas</span>
                                            @endif
                                        </td>

                                        <td class="text-right align-middle">
                                            @if ($p->status == 'pending')
                                                <a href="/admin/pesanan/bayar/{{ $p->id }}" class="btn shadow-sm"
                                                    style="background: linear-gradient(135deg, #ffa800 0%, #d88e00 100%); color: white; border-radius: 8px; font-weight: 600; font-size: 0.85rem; padding: 10px 15px;">
                                                    <i class="fas fa-hand-holding-usd mr-1"></i> Terima Uang
                                                </a>
                                            @else
                                                <a href="/admin/pesanan/selesai/{{ $p->id }}" class="btn shadow-sm"
                                                    style="background: linear-gradient(135deg, #23a000 0%, #1a7a00 100%); color: white; border-radius: 8px; font-weight: 600; font-size: 0.85rem; padding: 10px 15px;">
                                                    <i class="fas fa-concierge-bell mr-1"></i> Hidangkan
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr style="box-shadow: none; background: transparent;">
                                        <td colspan="5" class="text-center py-5"
                                            style="border: none; background: transparent;">
                                            <div
                                                style="width: 100px; height: 100px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                                                <i class="fas fa-mug-hot fa-3x" style="color: #e4e6ef;"></i>
                                            </div>
                                            <h5 class="font-weight-bold text-dark mb-1">Dapur Sedang Kosong</h5>
                                            <p class="text-muted mb-0">Belum ada pesanan masuk. Sistem akan mendeteksi
                                                otomatis jika ada pesanan baru.</p>
                                        </td>
                                    </tr>
                                @endempty
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Refresh halaman otomatis setiap 10 detik untuk memuat pesanan baru
    setInterval(function() {
        window.location.reload();
    }, 10000);
</script>
@endsection
