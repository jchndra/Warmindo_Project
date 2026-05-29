@extends('layouts.master')

@section('judul_halaman', 'Master Bahan Baku & Stok')

@section('konten')
    <style>
        .card-modern {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
            background-color: #fff;
        }

        .form-control-modern {
            border-radius: 10px;
            border: 1px solid #e4e6ef;
            padding: 12px 15px;
            background-color: #fcfcfd;
        }

        .form-control-modern:focus {
            background-color: #fff;
            border-color: #e52d27;
            box-shadow: 0 0 0 0.2rem rgba(229, 45, 39, 0.1);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #e52d27 0%, #b31217 100%);
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            border: none;
        }

        .btn-gradient:hover {
            box-shadow: 0 6px 15px rgba(229, 45, 39, 0.3);
            color: white;
        }
    </style>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-modern">
                <div class="card-header bg-white pt-4 pb-2"
                    style="border-bottom: 1px solid #f1f3f8; border-radius: 15px 15px 0 0;">
                    <h5 class="font-weight-bold"><i class="fas fa-plus-circle text-danger mr-2"></i> Tambah Bahan Baru</h5>
                </div>
                <div class="card-body">
                    <form action="/admin/simpan-bahan-baku" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Nama Bahan Utama</label>
                            <input type="text" name="nama_bahan" class="form-control form-control-modern"
                                placeholder="Contoh: Indomie Goreng" required>
                        </div>
                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Stok Awal Fisik (Pcs/Porsi)</label>
                            <input type="number" name="stok" class="form-control form-control-modern"
                                placeholder="Contoh: 40" required>
                        </div>
                        <button type="submit" class="btn btn-gradient w-100">Simpan Bahan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-modern">
                <div class="card-header bg-white pt-4 pb-2"
                    style="border-bottom: 1px solid #f1f3f8; border-radius: 15px 15px 0 0;">
                    <h5 class="font-weight-bold"><i class="fas fa-box text-danger mr-2"></i> Daftar Stok Gudang</h5>
                </div>
                <div class="card-body p-0">

                    @if (session('sukses'))
                        <div class="alert alert-success m-3 rounded"
                            style="background-color: #d1f7c4; color: #23a000; border: none;">
                            <i class="fas fa-check-circle mr-2"></i> {{ session('sukses') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-3 border-top-0">ID</th>
                                    <th class="py-3 border-top-0">Nama Bahan Baku</th>
                                    <th class="py-3 text-center border-top-0">Sisa Stok Fisik</th>
                                    <th class="px-4 py-3 text-center border-top-0">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($bahan_bakus as $bahan)
                                    <tr>
                                        <td class="px-4 py-3 font-weight-bold text-muted align-middle">#{{ $bahan->id }}
                                        </td>
                                        <td class="py-3 font-weight-bold align-middle">{{ $bahan->nama_bahan }}</td>
                                        <td class="py-3 text-center align-middle">
                                            @if ($bahan->stok <= 5)
                                                <span class="badge badge-danger px-3 py-2" style="border-radius: 8px;">Sisa
                                                    {{ $bahan->stok }}</span>
                                            @else
                                                <span class="badge badge-success px-3 py-2" style="border-radius: 8px;">Aman
                                                    ({{ $bahan->stok }})
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center align-middle">
                                            <button type="button"
                                                class="btn btn-sm btn-light text-primary mr-1 font-weight-bold"
                                                style="border-radius: 8px; background: #e1f0ff;" data-toggle="modal"
                                                data-target="#modalTambahStok{{ $bahan->id }}">
                                                <i class="fas fa-plus mr-1"></i> Stok
                                            </button>

                                            <form action="/admin/hapus-bahan-baku/{{ $bahan->id }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus bahan ini? Semua menu yang menggunakan bahan ini bisa error!');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger"
                                                    style="border-radius: 8px; background: #ffe2e5;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="modalTambahStok{{ $bahan->id }}" tabindex="-1"
                                        role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content" style="border-radius: 15px; border: none;">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title font-weight-bold"><i
                                                            class="fas fa-box-open text-primary mr-2"></i> Tambah Stok
                                                        Gudang</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="/admin/tambah-stok-gudang/{{ $bahan->id }}" method="POST">
                                                    @csrf
                                                    <div class="modal-body pt-3">
                                                        <h6 class="font-weight-bold text-dark mb-1">{{ $bahan->nama_bahan }}
                                                        </h6>
                                                        <p class="text-muted mb-4" style="font-size: 0.9rem;">Sisa stok saat
                                                            ini di gudang: <strong class="text-danger">{{ $bahan->stok }}
                                                                Pcs</strong></p>

                                                        <div class="form-group">
                                                            <label class="font-weight-bold"
                                                                style="font-size: 0.9rem;">Jumlah Barang Masuk / Dibeli
                                                                <span class="text-danger">*</span></label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text bg-light border-0"><i
                                                                            class="fas fa-plus text-success"></i></span>
                                                                </div>
                                                                <input type="number" name="jumlah_masuk"
                                                                    class="form-control form-control-modern border-left-0"
                                                                    placeholder="Misal: 50" min="1" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="button" class="btn btn-light"
                                                            style="border-radius: 10px; font-weight: 600;"
                                                            data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-gradient"
                                                            style="border-radius: 10px;">Simpan Stok</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">Belum ada bahan baku yang
                                            terdaftar di gudang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
