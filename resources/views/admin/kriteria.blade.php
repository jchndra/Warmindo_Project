@extends('layouts.master')

@section('judul_halaman', 'Kelola Kriteria & Bobot SPK')

@section('konten')
    <style>
        .card-settings {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
            background-color: #fff;
        }

        .card-settings .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f1f3f8;
            border-radius: 15px 15px 0 0;
            padding: 20px 25px;
        }

        .card-settings .card-body {
            padding: 30px 25px;
        }

        /* Soft Alerts */
        .alert-soft-success {
            background-color: #d1f7c4;
            color: #23a000;
            border: none;
            border-radius: 10px;
            font-weight: 500;
            padding: 15px;
        }

        .alert-soft-warning {
            background-color: #fff4de;
            color: #ffa800;
            border: none;
            border-radius: 10px;
            font-weight: 500;
            padding: 15px;
            display: flex;
            align-items: center;
        }

        /* Seamless Table */
        .table-seamless th {
            border-top: none;
            border-bottom: 2px solid #f1f3f8;
            color: #a2a3b7;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            font-weight: 600;
            padding: 15px;
        }

        .table-seamless td {
            vertical-align: middle;
            border-top: 1px solid #f8f9fe;
            border-bottom: 1px solid #f8f9fe;
            padding: 15px;
            color: #3f4254;
            font-size: 0.95rem;
        }

        /* Desain Input Angka */
        .form-control-modern {
            border-radius: 10px;
            border: 1px solid #e4e6ef;
            padding: 10px 15px;
            font-size: 0.95rem;
            color: #3f4254;
            background-color: #fcfcfd;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .form-control-modern:focus {
            background-color: #fff;
            border-color: #0081ff;
            /* Warna fokus biru profesional */
            box-shadow: 0 0 0 0.2rem rgba(0, 129, 255, 0.1);
        }

        /* Gradient Button */
        .btn-gradient-primary {
            background: linear-gradient(135deg, #0081ff 0%, #005bc4 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 129, 255, 0.2);
            transition: all 0.3s;
        }

        .btn-gradient-primary:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 129, 255, 0.3);
        }
    </style>

    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card card-settings">

                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark m-0" style="font-size: 1.25rem;">
                        <i class="fas fa-sliders-h text-primary mr-2"></i> Pengaturan Persentase Bobot
                    </h3>
                </div>

                <form action="/admin/kriteria/update" method="POST">
                    @csrf
                    <div class="card-body">

                        @if (session('sukses'))
                            <div class="alert alert-soft-success mb-4">
                                <i class="fas fa-check-circle mr-2"></i> {{ session('sukses') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger border-0 mb-4" style="border-radius: 10px;">
                                <i class="fas fa-times-circle mr-2"></i> {{ session('error') }}
                            </div>
                        @endif

                        <div class="alert alert-soft-warning mb-4">
                            <i class="fas fa-exclamation-triangle fa-2x mr-3 opacity-75"></i>
                            <div>
                                Sistem algoritma SAW membutuhkan total bobot yang seimbang.<br>
                                Pastikan jumlah keseluruhan nilai di bawah ini adalah tepat <strong>100%</strong>.
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-seamless mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama Kriteria</th>
                                        <th class="text-center" style="width: 160px">Bobot (%)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kriterias as $k)
                                        <tr>
                                            <td class="font-weight-bold">
                                                @if (stripos($k->nama_kriteria, 'terjual') !== false || stripos($k->nama_kriteria, 'populer') !== false)
                                                    <i class="fas fa-fire text-danger mr-2"></i>
                                                @elseif(stripos($k->nama_kriteria, 'stok') !== false)
                                                    <i class="fas fa-boxes text-success mr-2"></i>
                                                @elseif(stripos($k->nama_kriteria, 'harga') !== false || stripos($k->nama_kriteria, 'profit') !== false)
                                                    <i class="fas fa-tags text-warning mr-2"></i>
                                                @elseif(stripos($k->nama_kriteria, 'waktu') !== false || stripos($k->nama_kriteria, 'saji') !== false)
                                                    <i class="fas fa-stopwatch mr-2" style="color: #f64e60;"></i>
                                                @else
                                                    <i class="fas fa-check text-info mr-2"></i>
                                                @endif
                                                {{ $k->nama_kriteria }}
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <input type="number" name="bobot[{{ $k->id }}]"
                                                        class="form-control form-control-modern text-center"
                                                        value="{{ $k->bobot }}" required min="1" max="100">
                                                    <div class="input-group-append">
                                                        <span
                                                            class="input-group-text bg-light text-muted border-0 font-weight-bold"
                                                            style="border-radius: 0 10px 10px 0;">%</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-top-0 pb-4 px-4 text-center"
                        style="border-radius: 0 0 15px 15px;">
                        <button type="submit" class="btn btn-gradient-primary w-100">
                            <i class="fas fa-save mr-1"></i> Simpan Konfigurasi Bobot
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
