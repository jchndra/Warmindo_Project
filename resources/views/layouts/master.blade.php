<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | Warmindo 4 Sekawan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>
        body {
            font-family: 'Poppins', sans-serif !important;
            background-color: #f4f7fc;
        }

        /* Navbar Modern */
        .main-header {
            border-bottom: none !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(5px);
        }

        /* Content Background */
        .content-wrapper {
            background-color: #f8f9fe;
        }

        /* Sidebar Sleek Dark */
        .main-sidebar {
            background-color: #1e1e2d !important;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.05) !important;
        }

        .brand-link {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
            padding: 20px 0.5rem;
        }

        .brand-text {
            letter-spacing: 1px;
            font-size: 1.1rem;
            color: #ffffff;
        }

        /* Sidebar Menu Kapsul */
        .nav-sidebar .nav-item .nav-link {
            border-radius: 12px;
            margin: 4px 12px;
            padding: 10px 15px;
            color: #a2a3b7;
            transition: all 0.3s ease;
        }

        /* PERBAIKAN: Membiarkan teks sidebar turun ke baris baru (tidak terpotong) */
        .nav-sidebar .nav-link p,
        .nav-sidebar .nav-link span {
            white-space: normal !important;
            line-height: 1.4 !important;
            word-wrap: break-word !important;
            font-size: 0.95rem;
        }

        /* PERBAIKAN: Memastikan posisi icon tetap di tengah sejajar dengan teks */
        .nav-sidebar .nav-link {
            display: flex !important;
            align-items: center !important;
        }

        /* PERBAIKAN: Memberi jarak yang pas antara icon dan teks */
        .nav-sidebar .nav-link i,
        .nav-sidebar .nav-icon {
            margin-right: 12px !important;
            font-size: 1.1rem !important;
            width: 25px !important;
            text-align: center !important;
        }

        /* Efek Hover Melayang */
        .nav-sidebar .nav-item .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #ffffff;
            transform: translateX(5px);
        }

        /* Menu Aktif dengan Gradient Merah Warmindo */
        .nav-sidebar .nav-item .nav-link.active {
            background: linear-gradient(135deg, #e52d27 0%, #b31217 100%) !important;
            box-shadow: 0 4px 12px rgba(229, 45, 39, 0.3) !important;
            color: #ffffff !important;
            font-weight: 500;
        }

        .nav-sidebar .nav-header {
            color: #555770;
            font-size: 0.75rem;
            letter-spacing: 1.5px;
            padding-left: 20px;
            font-weight: 600;
        }

        /* Tombol Logout Elegan */
        .btn-logout-sidebar {
            background: rgba(220, 53, 69, 0.1);
            color: #ff5b5c !important;
            border-radius: 12px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .btn-logout-sidebar:hover {
            background: #dc3545;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
            transform: translateY(-2px);
        }

        /* Card Modern custom */
        .card {
            border: none !important;
            border-radius: 15px !important;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04) !important;
            transition: box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08) !important;
        }

        .card-header {
            border-bottom: 1px solid #f1f3f8 !important;
            background-color: #ffffff !important;
            border-radius: 15px 15px 0 0 !important;
            padding: 1.25rem 1.5rem;
        }

        /* Tombol Global Radius */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 16px;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button" style="color: #1e1e2d;">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="#" class="brand-link text-center mt-2 mb-2">
                <span class="brand-text font-weight-bold"><i class="fas fa-store text-danger mr-2"></i>WARMINDO</span>
            </a>

            <div class="sidebar">
                <nav class="mt-3">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                        <li class="nav-item">
                            <a href="/admin/dashboard"
                                class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-home"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header mt-3">MASTER DATA</li>

                        <li class="nav-item">
                            <a class="nav-link" href="/admin/bahan-baku">
                                <i class="fas fa-box"></i>
                                <span>Manajemen Bahan Baku</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/admin/riwayat-stok">
                                <i class="fas fa-boxes"></i>
                                <span>Manajemen Stok Gudang</span>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a href="/admin/menu" class="nav-link {{ Request::is('admin/menu*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-hamburger"></i>
                                <p>Kelola Menu</p>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a href="/admin/kriteria"
                                class="nav-link {{ Request::is('admin/kriteria*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-sliders-h"></i>
                                <p>Kriteria & Bobot</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/transaksi"
                                class="nav-link {{ Request::is('admin/transaksi*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-concierge-bell"></i>
                                <p>Pesanan Masuk</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/spk" class="nav-link {{ Request::is('admin/spk*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-award"></i>
                                <p>Hasil Rekomendasi</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/laporan"
                                class="nav-link {{ Request::is('admin/laporan*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>Data Penjualan</p>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>

            <div class="sidebar-custom px-3 mt-5 mb-4">
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit"
                        class="nav-link btn btn-logout-sidebar w-100 text-left font-weight-bold d-flex align-items-center">
                        <i class="nav-icon fas fa-sign-out-alt mr-2"></i>
                        <p class="mb-0">Logout System</p>
                    </button>
                </form>
            </div>
        </aside>

        <div class="content-wrapper">
            <div class="content-header pt-4 pb-2">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-6">
                            <h4 class="m-0 font-weight-bold text-dark" style="letter-spacing: -0.5px;">@yield('judul_halaman')
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    @yield('konten')
                </div>
            </div>
        </div>

        <footer class="main-footer"
            style="border-top: none; background: transparent; color: #a2a3b7; font-size: 0.9rem;">
            <div class="float-right d-none d-sm-inline font-weight-bold">
                V1.0
            </div>
            <strong>Copyright &copy; 2026 Warmindo 4 Sekawan.</strong>
        </footer>
    </div>

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
</body>

</html>
