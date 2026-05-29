@extends('layouts.master')

@section('judul_halaman', 'Daftar Menu Warmindo')

@section('konten')
    <style>
        .table-modern thead th {
            border-top: none;
            border-bottom: 2px solid #f1f3f8;
            color: #a2a3b7;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            font-weight: 600;
            padding: 12px 10px;
        }

        .table-modern tbody td {
            vertical-align: middle;
            border-bottom: 1px solid #f8f9fe;
            padding: 12px 10px;
            color: #3f4254;
            font-weight: 500;
            word-wrap: break-word;
        }

        .table-modern tbody tr {
            transition: all 0.2s ease;
        }

        .table-modern tbody tr:hover {
            background-color: #f8f9fe;
            transform: scale(1.002);
        }

        .btn-tambah {
            background: linear-gradient(135deg, #e52d27 0%, #b31217 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 8px 15px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(229, 45, 39, 0.3);
            transition: all 0.3s;
        }

        .btn-tambah:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(229, 45, 39, 0.4);
        }

        .badge-soft-info,
        .badge-soft-success,
        .badge-soft-secondary {
            padding: 5px 10px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-block;
        }

        .badge-soft-info {
            background-color: #e1f0ff;
            color: #0081ff;
        }

        .badge-soft-success {
            background-color: #d1f7c4;
            color: #23a000;
        }

        .badge-soft-secondary {
            background-color: #f1f3f8;
            color: #a2a3b7;
        }

        /* Badge untuk waktu saji */
        .badge-soft-warning {
            background-color: #fff4de;
            color: #ffa800;
            padding: 5px 10px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-block;
        }

        .btn-action {
            border-radius: 8px;
            padding: 6px 10px;
            font-weight: 600;
            font-size: 0.75rem;
            transition: 0.2s;
            border: none;
        }

        .btn-edit {
            background-color: #fff4de;
            color: #ffa800;
        }

        .btn-edit:hover {
            background-color: #ffa800;
            color: #fff;
        }

        .btn-hapus {
            background-color: #ffe2e5;
            color: #f64e60;
        }

        .btn-hapus:hover {
            background-color: #f64e60;
            color: #fff;
        }

        .box-rincian {
            background: #f8f9fe;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #e4e6ef;
            width: 100%;
            max-width: 250px;
        }
    </style>

    <div class="row">
        <div class="col-12">
            <div class="card p-3" style="border: none; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.04);">

                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center mb-2 px-2">
                    <h3 class="card-title font-weight-bold text-dark m-0" style="font-size: 1.1rem;">Data Master Menu</h3>
                    <div class="card-tools m-0">
                        <a href="/admin/tambah-menu" class="btn btn-tambah">
                            <i class="fas fa-plus-circle mr-1"></i> Tambah Menu Baru
                        </a>
                    </div>
                </div>

                @if (session('sukses'))
                    <div class="alert alert-success mt-2 mb-0 rounded">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('sukses') }}
                    </div>
                @endif

                <div class="card-body table-responsive p-0 mt-2 overflow-hidden">
                    <table class="table table-modern w-100 m-0">
                        <thead>
                            <tr>
                                <th width="3%">No</th>
                                <th width="7%">Foto</th>
                                <th width="10%">Kategori</th>
                                <th width="18%">Nama Menu</th>
                                <th width="11%">Harga Jual</th>
                                <th width="9%">Waktu Saji</th>
                                <th width="24%">Stok & Komposisi</th>
                                <th width="8%">Terjual</th>
                                <th width="10%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($menus as $index => $m)
                                <tr>
                                    <td class="text-muted font-weight-bold text-center">{{ $index + 1 }}</td>
                                    <td>
                                        @if ($m->foto)
                                            <img src="{{ asset('storage/' . $m->foto) }}" width="45" height="45"
                                                style="object-fit: cover; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                        @else
                                            <span class="badge-soft-secondary" style="font-size: 0.65rem;">Belum ada</span>
                                        @endif
                                    </td>
                                    <td><span class="badge-soft-info">{{ $m->kategori }}</span></td>

                                    <td class="font-weight-bold text-dark" style="white-space: normal;">{{ $m->nama_menu }}
                                    </td>

                                    <td class="text-success font-weight-bold">Rp {{ number_format($m->harga, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="badge-soft-warning">
                                            <i class="far fa-clock mr-1"></i> {{ $m->waktu_saji }} Mnt
                                        </span>
                                    </td>

                                    <td>
                                        @if ($m->reseps && $m->reseps->count() > 0)
                                            @php
                                                $porsi_tersedia = 999999;
                                                foreach ($m->reseps as $resep) {
                                                    $kemampuan = floor($resep->bahanBaku->stok / $resep->jumlah_butuh);
                                                    if ($kemampuan < $porsi_tersedia) {
                                                        $porsi_tersedia = $kemampuan;
                                                    }
                                                }
                                            @endphp

                                            @if ($porsi_tersedia <= 5)
                                                <span class="text-danger font-weight-bold" style="font-size: 0.95rem;">
                                                    <i class="fas fa-exclamation-circle mr-1"></i> Max:
                                                    {{ $porsi_tersedia }} Porsi
                                                </span>
                                            @else
                                                <span class="text-dark font-weight-bold" style="font-size: 0.95rem;">
                                                    Max: {{ $porsi_tersedia }} Porsi
                                                </span>
                                            @endif

                                            <div class="mt-1 box-rincian">
                                                <span class="d-block text-muted mb-1"
                                                    style="font-size: 0.65rem; font-weight: 700; text-transform: uppercase;">
                                                    <i class="fas fa-box-open mr-1"></i> Rincian Gudang:
                                                </span>
                                                <ul class="mb-0 pl-3" style="font-size: 0.75rem; color: #5e6278;">
                                                    @foreach ($m->reseps as $resep)
                                                        <li style="margin-bottom: 2px; line-height: 1.2;">
                                                            <strong>{{ $resep->bahanBaku->nama_bahan }}</strong>:
                                                            <span
                                                                class="{{ $resep->bahanBaku->stok < $resep->jumlah_butuh * 5 ? 'text-danger font-weight-bold' : 'text-success font-weight-bold' }}">
                                                                Sisa {{ $resep->bahanBaku->stok }}
                                                            </span>
                                                            <span class="text-muted"
                                                                style="font-size: 0.65rem;">({{ $resep->jumlah_butuh }}/porsi)</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @else
                                            <span class="badge badge-danger"
                                                style="border-radius: 6px; padding: 4px 6px; font-weight: 500; font-size: 0.7rem;">
                                                <i class="fas fa-exclamation-triangle"></i> Bahan Belum Diatur
                                            </span>
                                        @endif
                                    </td>

                                    <td><span class="badge-soft-success"><i class="fas fa-chart-line mr-1"></i>
                                            {{ $m->total_terjual }} Porsi</span></td>

                                    <td class="text-center" style="white-space: nowrap;">
                                        <a href="/admin/menu/edit/{{ $m->id }}"
                                            class="btn btn-action btn-edit mr-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="/admin/menu/hapus/{{ $m->id }}" class="btn btn-action btn-hapus"
                                            onclick="return confirm('Yakin ingin menghapus menu {{ $m->nama_menu }}?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                            @if ($menus->isEmpty())
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="80"
                                            style="opacity: 0.3; margin-bottom: 15px;">
                                        <h6 class="text-muted font-weight-bold">Belum ada data menu.</h6>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
