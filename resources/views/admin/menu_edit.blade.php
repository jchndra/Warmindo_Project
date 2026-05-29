@extends('layouts.master')

@section('judul_halaman', 'Edit Menu')

@section('konten')
    <style>
        .card-form {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
            background-color: #fff;
        }

        .card-form .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f1f3f8;
            border-radius: 15px 15px 0 0;
            padding: 20px 25px;
        }

        .card-form .card-body {
            padding: 30px 25px;
        }

        .form-label {
            font-weight: 600;
            color: #3f4254;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .form-control-modern {
            border-radius: 10px;
            border: 1px solid #e4e6ef;
            padding: 12px 15px;
            height: auto;
            font-size: 0.95rem;
            color: #3f4254;
            background-color: #fcfcfd;
            transition: all 0.3s ease;
        }

        .form-control-modern:focus {
            background-color: #fff;
            border-color: #ffa800;
            box-shadow: 0 0 0 0.2rem rgba(255, 168, 0, 0.1);
        }

        .file-input-wrapper {
            border: 2px dashed #e4e6ef;
            border-radius: 10px;
            padding: 20px;
            background-color: #fcfcfd;
            transition: all 0.3s ease;
        }

        .file-input-wrapper:hover {
            border-color: #ffa800;
            background-color: #fff;
        }

        .btn-warning-modern {
            background: linear-gradient(135deg, #ffa800 0%, #e09400 100%);
            color: white !important;
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(255, 168, 0, 0.2);
            transition: all 0.3s;
        }

        .btn-warning-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255, 168, 0, 0.3);
        }

        .btn-light-modern {
            background-color: #f1f3f8;
            color: #5e6278;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s;
        }

        .btn-light-modern:hover {
            background-color: #e4e6ef;
            color: #3f4254;
        }

        .resep-row {
            background: #fff4de;
            padding: 15px;
            border-radius: 12px;
            border: 1px dashed #ffa800;
        }
    </style>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card card-form">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold text-dark m-0" style="font-size: 1.25rem;">
                        <i class="fas fa-edit text-warning mr-2"></i> Edit Menu: {{ $menu->nama_menu }}
                    </h3>
                    <a href="/admin/menu" class="btn btn-light-modern"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
                </div>

                <form action="/admin/menu/update/{{ $menu->id }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card-body">

                        <div class="form-group mb-4">
                            <label class="form-label">Nama Menu <span class="text-danger">*</span></label>
                            <input type="text" name="nama_menu" class="form-control form-control-modern"
                                value="{{ $menu->nama_menu }}" required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label">Foto Menu</label>
                            <div class="file-input-wrapper">
                                <div class="d-flex align-items-center mb-2">
                                    @if ($menu->foto)
                                        <img src="{{ asset('storage/' . $menu->foto) }}" width="60" height="60"
                                            class="mr-3"
                                            style="object-fit: cover; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                    @endif
                                    <input type="file" name="foto" class="form-control-file font-weight-bold"
                                        accept="image/*">
                                </div>
                                <small class="text-muted"><i class="fas fa-info-circle text-info"></i> Kosongkan jika tidak
                                    ingin mengubah foto.</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-4">
                                    <label class="form-label">Kategori Menu <span class="text-danger">*</span></label>
                                    <select name="kategori" class="form-control form-control-modern" required>
                                        <option value="Nasi" {{ $menu->kategori == 'Nasi' ? 'selected' : '' }}>🍚 Nasi
                                        </option>
                                        <option value="Mie" {{ $menu->kategori == 'Mie' ? 'selected' : '' }}>🍜 Mie
                                        </option>
                                        <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>🥤
                                            Minuman</option>
                                        <option value="Snack Extra"
                                            {{ $menu->kategori == 'Snack Extra' ? 'selected' : '' }}>🍟 Snack Extra</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-4">
                                    <label class="form-label">Harga Jual <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light text-dark"
                                                style="border-radius: 10px 0 0 10px; border: 1px solid #e4e6ef; border-right: none; font-weight: 600;">Rp</span>
                                        </div>
                                        <input type="number" name="harga" class="form-control form-control-modern"
                                            style="border-radius: 0 10px 10px 0; border-left: none;"
                                            value="{{ $menu->harga }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-4">
                                    <label class="form-label">Waktu Saji <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="waktu_saji" class="form-control form-control-modern"
                                            style="border-radius: 10px 0 0 10px; border-right: none;"
                                            value="{{ $menu->waktu_saji }}" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text bg-light text-dark"
                                                style="border-radius: 0 10px 10px 0; border: 1px solid #e4e6ef; border-left: none; font-weight: 600;">Menit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="form-label">Resep / Komposisi Bahan <span class="text-danger">*</span></label>

                            <div id="resep-container">
                                @if ($menu->reseps->count() > 0)
                                    @foreach ($menu->reseps as $index => $resep)
                                        <div class="row resep-row mb-3 align-items-center">
                                            <div class="col-md-6 mb-2 mb-md-0">
                                                <select name="bahan_baku_id[]" class="form-control form-control-modern"
                                                    required>
                                                    <option value="" disabled>-- Pilih Bahan --</option>
                                                    @foreach ($bahan_bakus as $bahan)
                                                        <option value="{{ $bahan->id }}"
                                                            {{ $resep->bahan_baku_id == $bahan->id ? 'selected' : '' }}>
                                                            {{ $bahan->nama_bahan }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2 mb-md-0">
                                                <input type="number" name="jumlah_butuh[]"
                                                    class="form-control form-control-modern"
                                                    value="{{ $resep->jumlah_butuh }}" min="1" required>
                                            </div>
                                            <div class="col-md-2 text-right">
                                                @if ($index == 0)
                                                    <button type="button" class="btn btn-success btn-add-resep w-100"
                                                        style="border-radius: 10px; height: 45px;"><i
                                                            class="fas fa-plus"></i></button>
                                                @else
                                                    <button type="button" class="btn btn-danger btn-remove-resep w-100"
                                                        style="border-radius: 10px; height: 45px;"><i
                                                            class="fas fa-minus"></i></button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="row resep-row mb-3 align-items-center">
                                        <div class="col-md-6 mb-2 mb-md-0">
                                            <select name="bahan_baku_id[]" class="form-control form-control-modern"
                                                required>
                                                <option value="" disabled selected>-- Pilih Bahan --</option>
                                                @foreach ($bahan_bakus as $bahan)
                                                    <option value="{{ $bahan->id }}">{{ $bahan->nama_bahan }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-2 mb-md-0">
                                            <input type="number" name="jumlah_butuh[]"
                                                class="form-control form-control-modern" placeholder="Qty Butuh"
                                                min="1" required>
                                        </div>
                                        <div class="col-md-2 text-right">
                                            <button type="button" class="btn btn-success btn-add-resep w-100"
                                                style="border-radius: 10px; height: 45px;"><i
                                                    class="fas fa-plus"></i></button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>

                    <div class="card-footer bg-white border-top-0 pb-4 px-4 text-right"
                        style="border-radius: 0 0 15px 15px;">
                        <button type="submit" class="btn btn-warning-modern">
                            <i class="fas fa-save mr-1"></i> Update Data Menu
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('resep-container');

            container.addEventListener('click', function(e) {
                if (e.target.closest('.btn-add-resep')) {
                    const firstRow = container.querySelector('.resep-row');
                    const newRow = firstRow.cloneNode(true);

                    newRow.querySelector('select').selectedIndex = 0;
                    newRow.querySelector('input').value = '';

                    const btn = newRow.querySelector('.btn-add-resep');
                    if (btn) {
                        btn.classList.remove('btn-success', 'btn-add-resep');
                        btn.classList.add('btn-danger', 'btn-remove-resep');
                        btn.innerHTML = '<i class="fas fa-minus"></i>';
                    }

                    container.appendChild(newRow);
                } else if (e.target.closest('.btn-remove-resep')) {
                    e.target.closest('.resep-row').remove();
                }
            });
        });
    </script>
@endsection
