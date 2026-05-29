<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang | Warmindo 4 Sekawan</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fe;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-bottom: 120px;
        }

        /* Gradient App Bar Modern */
        .app-bar {
            background: linear-gradient(135deg, #e52d27 0%, #b31217 100%);
            color: white;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 4px 15px rgba(229, 45, 39, 0.2);
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            margin-bottom: 20px;
        }

        /* Custom Card Soft */
        .card-custom {
            border: none;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.03);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header-soft {
            background-color: #fff;
            border-bottom: 2px dashed #f1f3f8;
            padding: 15px 20px;
        }

        .form-control-custom {
            border-radius: 12px;
            background-color: #fcfcfd;
            border: 1px solid #e4e6ef;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s;
            height: auto !important;
            min-height: 48px;
        }

        .form-control-custom:focus {
            background-color: #fff;
            border-color: #e52d27;
            box-shadow: 0 0 0 0.2rem rgba(229, 45, 39, 0.1);
        }

        /* Qty Controls (Plus/Minus) */
        .qty-wrapper {
            background-color: #f8f9fe;
            border-radius: 50px;
            border: 1px solid #e4e6ef;
            padding: 4px;
            display: inline-flex;
            align-items: center;
        }

        .btn-qty {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.75rem;
            transition: all 0.2s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .btn-qty-minus {
            background: #fff;
            color: #f64e60;
            border: 1px solid #f1f3f8;
        }

        .btn-qty-plus {
            background: #e52d27;
            color: #fff;
            border: none;
            box-shadow: 0 4px 8px rgba(229, 45, 39, 0.3);
        }

        .btn-qty-minus:hover {
            background: #ffe2e5;
        }

        .btn-qty-plus:hover {
            background: #b31217;
            transform: scale(1.05);
        }

        /* Sticky Bottom Action Bar */
        .bottom-action-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 25px;
            box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.05);
            border-top-left-radius: 25px;
            border-top-right-radius: 25px;
            z-index: 1030;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-checkout {
            background: linear-gradient(135deg, #e52d27 0%, #b31217 100%);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(229, 45, 39, 0.3);
            transition: 0.3s;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(229, 45, 39, 0.4);
            color: white;
        }
    </style>
</head>

<body>

    @php
        $cart = session()->get('cart', []);
        $total = 0;
    @endphp

    <div class="app-bar">
        <a href="/menu" class="text-white" style="font-size: 1.2rem; text-decoration: none; width: 30px;">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h5 class="mb-0 font-weight-bold" style="letter-spacing: 0.5px;">Keranjang Pesanan</h5>
        <div style="width: 30px;"></div>
    </div>

    <div class="container">

        @if (session('error'))
            <div class="alert alert-danger rounded-lg mb-4 shadow-sm border-0 d-flex align-items-center"
                style="border-radius: 12px;">
                <i class="fas fa-exclamation-triangle fa-lg mr-2"></i> {{ session('error') }}
            </div>
        @endif

        <form action="/menu/checkout" method="POST">
            @csrf

            <div class="card card-custom">
                <div class="card-header-soft d-flex align-items-center">
                    <i class="fas fa-shopping-basket text-danger mr-2 fa-lg"></i>
                    <h6 class="font-weight-bold mb-0 text-dark">Rincian Pesanan Anda</h6>
                </div>

                <div class="card-body p-3">
                    @forelse($cart as $id => $details)
                        @php $total += $details['harga'] * $details['jumlah']; @endphp

                        <div class="d-flex align-items-start mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">

                            @if (isset($details['foto']) && $details['foto'])
                                <img src="{{ asset('storage/' . $details['foto']) }}" class="mr-3"
                                    style="width: 80px; height: 80px; object-fit: cover; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
                            @else
                                <div class="bg-light mr-3 d-flex justify-content-center align-items-center"
                                    style="width: 80px; height: 80px; border-radius: 15px;">
                                    <i class="fas fa-utensils text-muted fa-2x" style="opacity: 0.5;"></i>
                                </div>
                            @endif

                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="font-weight-bold text-dark mb-0 pr-2"
                                        style="font-size: 1rem; line-height: 1.3;">
                                        {{ $details['nama_menu'] }}
                                    </h6>
                                </div>

                                <div class="text-danger font-weight-bold mb-2" style="font-size: 0.9rem;">
                                    Rp {{ number_format($details['harga'], 0, ',', '.') }}
                                </div>

                                <div class="d-flex justify-content-between align-items-end mt-2">

                                    <div class="input-group input-group-sm mr-2" style="max-width: 55%;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0 text-muted"
                                                style="border-radius: 8px 0 0 8px; border-color:#e4e6ef;">
                                                <i class="fas fa-pen" style="font-size: 0.7rem;"></i>
                                            </span>
                                        </div>
                                        <input type="text" name="catatan[{{ $id }}]"
                                            class="form-control border-left-0" placeholder="Catatan..."
                                            value="{{ $details['catatan'] ?? '' }}"
                                            style="border-radius: 0 8px 8px 0; font-size: 0.8rem; border-color:#e4e6ef; box-shadow: none;">
                                    </div>

                                    <div class="qty-wrapper">
                                        <a href="/menu/keranjang/minus/{{ $id }}"
                                            class="btn-qty btn-qty-minus text-decoration-none">
                                            <i class="fas fa-minus"></i>
                                        </a>
                                        <span class="mx-2 font-weight-bold text-dark"
                                            style="width: 20px; text-align: center; font-size: 0.95rem;">
                                            {{ $details['jumlah'] }}
                                        </span>
                                        <a href="/menu/keranjang/plus/{{ $id }}"
                                            class="btn-qty btn-qty-plus text-decoration-none">
                                            <i class="fas fa-plus"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <div
                                style="background: #ffe2e5; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                                <i class="fas fa-shopping-basket fa-2x text-danger"></i>
                            </div>
                            <h6 class="font-weight-bold text-dark">Keranjang Masih Kosong</h6>
                            <p class="text-muted small mb-4">Yuk, pilih menu lezat dari katalog kami!</p>
                            <a href="/menu" class="btn btn-outline-danger rounded-pill px-4 font-weight-bold">Lihat
                                Menu Warmindo</a>
                        </div>
                    @endforelse
                </div>
            </div>

            @if (count($cart) > 0)
                <div class="card card-custom mb-4">
                    <div class="card-header-soft d-flex align-items-center">
                        <i class="fas fa-user-edit text-primary mr-2 fa-lg"></i>
                        <h6 class="font-weight-bold mb-0 text-dark">Informasi Meja</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark mb-2" style="font-size: 0.9rem;">Nama Pemesan <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0"
                                        style="border-radius: 12px 0 0 12px; border-color:#e4e6ef;">
                                        <i class="fas fa-user text-muted"></i>
                                    </span>
                                </div>
                                <input type="text" name="nama_pemesan"
                                    class="form-control form-control-custom border-left-0"
                                    placeholder="Masukkan nama Anda" style="border-radius: 0 12px 12px 0;" required>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold text-dark mb-2" style="font-size: 0.9rem;">Nomor Meja <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0"
                                        style="border-radius: 12px 0 0 12px; border-color:#e4e6ef;">
                                        <i class="fas fa-chair text-muted"></i>
                                    </span>
                                </div>
                                <select name="no_meja" class="form-control form-control-custom border-left-0"
                                    style="border-radius: 0 12px 12px 0;" required>
                                    <option value="" disabled selected>Pilih Meja Anda...</option>
                                    @for ($i = 1; $i <= 20; $i++)
                                        <option value="{{ $i }}">Meja {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bottom-action-bar">
                    <div>
                        <span class="text-muted d-block font-weight-bold"
                            style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Total
                            Tagihan</span>
                        <h4 class="font-weight-bolder text-dark mb-0" style="letter-spacing: -0.5px;">Rp
                            {{ number_format($total, 0, ',', '.') }}</h4>
                    </div>

                    <button type="submit" class="btn btn-checkout">
                        Pesan Sekarang <i class="fas fa-paper-plane ml-1"></i>
                    </button>
                </div>
            @endif

        </form>
    </div>

</body>

</html>
