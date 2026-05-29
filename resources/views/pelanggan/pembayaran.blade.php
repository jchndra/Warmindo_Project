<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran | Warmindo 4 Sekawan</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .success-circle {
            width: 80px;
            height: 80px;
            background-color: #d4edda;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: #28a745;
            font-size: 2.5rem;
            box-shadow: 0 4px 10px rgba(40, 167, 69, 0.2);
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .qris-box {
            border: 2px dashed #ccc;
            border-radius: 15px;
            padding: 20px;
            background-color: #fff;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>

<body class="d-flex flex-column align-items-center justify-content-center" style="min-height: 100vh; padding: 20px;">

    <div class="container" style="max-width: 450px;">

        <!-- Animasi Sukses -->
        <div class="text-center mb-4">
            <div class="success-circle">
                <i class="fas fa-check"></i>
            </div>
            <h4 class="font-weight-bold text-dark">Pesanan Berhasil Dibuat!</h4>
            <p class="text-muted">Koki kami sudah menerima pesanan Anda.</p>
        </div>

        <!-- Detail Tagihan -->
        <div class="card card-custom mb-4">
            <div class="card-body p-4 text-center">
                <p class="text-muted mb-1">Total Tagihan</p>
                <h1 class="font-weight-bold text-danger mb-3">Rp {{ number_format($data['total'], 0, ',', '.') }}</h1>

                <hr class="mb-3">

                <div class="d-flex justify-content-between text-left mb-2">
                    <span class="text-muted">Nama Pemesan</span>
                    <span class="font-weight-bold text-dark">{{ $data['nama_pemesan'] }}</span>
                </div>
                <div class="d-flex justify-content-between text-left">
                    <span class="text-muted">Nomor Meja</span>
                    <span class="font-weight-bold text-dark badge badge-warning">Meja {{ $data['no_meja'] }}</span>
                </div>
            </div>
        </div>

        <!-- Instruksi Pembayaran -->
        <div class="card card-custom mb-4">
            <div class="card-body p-4">
                <h6 class="font-weight-bold text-center mb-3">Pilih Metode Pembayaran</h6>

                <ul class="nav nav-pills nav-fill mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active font-weight-bold" id="pills-kasir-tab" data-toggle="pill"
                            href="#pills-kasir" role="tab" style="border-radius: 50px;">Bayar di Kasir</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link font-weight-bold" id="pills-qris-tab" data-toggle="pill" href="#pills-qris"
                            role="tab" style="border-radius: 50px;">Scan QRIS</a>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <!-- Tab Kasir -->
                    <div class="tab-pane fade show active text-center" id="pills-kasir" role="tabpanel">
                        <i class="fas fa-cash-register fa-3x text-secondary mb-3 mt-3"></i>
                        <p class="text-muted text-sm">Silakan menuju ke kasir dan sebutkan <strong>Meja
                                {{ $data['no_meja'] }}</strong> untuk melakukan pembayaran secara tunai.</p>
                    </div>

                    <!-- Tab QRIS -->
                    <div class="tab-pane fade" id="pills-qris" role="tabpanel">
                        <div class="qris-box">
                            <h5 class="font-weight-bold text-primary mb-3">QRIS</h5>
                            <i class="fas fa-qrcode fa-5x text-dark mb-2"></i>
                            <p class="text-muted small mt-2 mb-0">Buka aplikasi E-Wallet / M-Banking Anda dan scan kode
                                ini.</p>
                        </div>
                        <p class="text-muted text-sm">Silakan menuju ke kasir dan sebutkan <strong>Meja
                                {{ $data['no_meja'] }}</strong> telah melakukan pembayaran secara Qris.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Kembali -->
        <a href="/menu" class="btn btn-outline-danger btn-block btn-lg rounded-pill font-weight-bold">
            Kembali ke Katalog Menu
        </a>

    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
