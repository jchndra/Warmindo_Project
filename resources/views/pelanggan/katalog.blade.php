<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | Warmindo 4 Sekawan</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Poppins', sans-serif;
            padding-bottom: 100px;
            color: #333;
        }

        /* 1. Header Custom Curve */
        .header-bg {
            background: linear-gradient(135deg, #e52d27 0%, #b31217 100%);
            border-radius: 0 0 35px 35px;
            padding: 30px 20px 60px;
            color: white;
            box-shadow: 0 4px 15px rgba(229, 45, 39, 0.2);
        }

        /* 2. Floating Search Bar */
        .search-container {
            margin-top: -30px;
            padding: 0 15px;
            position: relative;
            z-index: 10;
        }

        .search-input {
            border-radius: 25px;
            border: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            padding: 16px 20px 16px 50px;
            font-size: 0.95rem;
            background-color: #fff;
        }

        .search-icon {
            position: absolute;
            left: 35px;
            top: 18px;
            color: #b31217;
            font-size: 1.1rem;
        }

        /* 3. Hero Banner Premium */
        .hero-banner {
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 100%);
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.25);
            color: white;
            position: relative;
            overflow: hidden;
            border: none;
            padding: 20px;
        }

        .hero-banner::after {
            content: '\f005';
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            right: -20px;
            top: -30px;
            font-size: 8rem;
            opacity: 0.1;
            transform: rotate(15deg);
        }

        /* 4. Filter Kategori Melintang */
        .horizontal-scroll {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            -ms-overflow-style: none;
            scrollbar-width: none;
            padding-bottom: 10px;
            padding-top: 5px;
        }

        .horizontal-scroll::-webkit-scrollbar {
            display: none;
        }

        .category-pill {
            padding: 10px 22px;
            border-radius: 50px;
            background: #ffffff;
            color: #666;
            margin-right: 12px;
            border: 1px solid #eee;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
        }

        .category-pill.active {
            background: #e52d27;
            color: white;
            border-color: #e52d27;
            box-shadow: 0 6px 15px rgba(229, 45, 39, 0.25);
        }

        /* 5. Menu Card Modern */
        .menu-card {
            border: none;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
        }

        .menu-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255, 255, 255, 0.9);
            color: #e52d27;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 700;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            z-index: 2;
        }

        /* Badge Rekomendasi SPK */
        .spk-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(135deg, #ffd700 0%, #ff9800 100%);
            color: #fff;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.65rem;
            font-weight: 800;
            box-shadow: 0 2px 8px rgba(255, 168, 0, 0.4);
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* 6. Capsule Qty Control */
        .qty-capsule {
            background: #f4f6f9;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px;
            border: 1px solid #e9ecef;
        }

        .qty-btn {
            background: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            color: #e52d27;
            cursor: pointer;
            transition: 0.2s;
        }

        .qty-btn:active {
            transform: scale(0.9);
        }

        .qty-input {
            border: none;
            background: transparent;
            width: 30px;
            text-align: center;
            font-weight: 600;
            font-size: 0.9rem;
            color: #333;
        }

        .qty-input:focus {
            outline: none;
        }

        /* Add Button */
        .btn-add {
            border-radius: 50px;
            font-weight: 600;
            padding: 10px;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        /* Floating Cart */
        .floating-cart {
            position: fixed;
            bottom: 25px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 450px;
            background: #212529;
            color: white;
            border-radius: 50px;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 25px rgba(33, 37, 41, 0.4);
            z-index: 1000;
            text-decoration: none !important;
            transition: 0.3s;
        }

        .floating-cart:active {
            transform: translateX(-50%) scale(0.96);
        }
    </style>
</head>

<body>

    <div class="header-bg text-center">
        <h3 class="font-weight-bold mb-0"><i class="fas fa-store mr-2"></i>WARMINDO</h3>
        <p class="mb-0" style="opacity: 0.8; font-size: 0.9rem;">4 Sekawan</p>
    </div>

    <div class="container" style="max-width: 600px;">

        <div class="search-container mb-4">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="searchInput" class="form-control search-input w-100"
                placeholder="Mau makan apa hari ini?">
        </div>

        @if (session('error'))
            <div class="alert alert-danger rounded-lg mb-4 shadow-sm" style="border-radius: 15px;">
                <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
            </div>
        @endif

        @if (isset($menu_rekomendasi))
            <div class="hero-banner mb-4">
                <div class="row align-items-center relative" style="z-index: 2;">
                    <div class="col-7 pr-0">
                        <div class="badge badge-light text-danger mb-2 px-2 py-1" style="border-radius: 8px;"><i
                                class="fas fa-crown text-warning"></i> Terbaik Hari Ini</div>
                        <h5 class="font-weight-bold mb-1" style="line-height: 1.3;">{{ $menu_rekomendasi->nama_menu }}
                        </h5>
                        <p class="mb-3 font-weight-bold"
                            style="font-size: 1.2rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">Rp
                            {{ number_format($menu_rekomendasi->harga, 0, ',', '.') }}</p>

                        <form action="/menu/add-to-cart/{{ $menu_rekomendasi->id }}" method="POST">
                            @csrf
                            <input type="hidden" name="jumlah" value="1">
                            <button type="submit" class="btn btn-light text-danger btn-sm font-weight-bold"
                                style="border-radius: 50px; padding: 6px 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                                <i class="fas fa-plus mr-1"></i> Pesan
                            </button>
                        </form>
                    </div>
                    <div class="col-5 text-center pl-0">
                        @if ($menu_rekomendasi->foto)
                            <img src="{{ asset('storage/' . $menu_rekomendasi->foto) }}" alt="Rekomendasi"
                                style="width: 110px; height: 110px; border-radius: 20px; object-fit: cover; box-shadow: 0 8px 15px rgba(0,0,0,0.2); border: 3px solid rgba(255,255,255,0.3); transform: rotate(5deg);">
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="horizontal-scroll mb-4">
            <div class="category-pill active" onclick="filterKategori('semua', this)">Semua Menu</div>
            <div class="category-pill" onclick="filterKategori('mie', this)">🍜 Mie</div>
            <div class="category-pill" onclick="filterKategori('nasi', this)">🍚 Nasi</div>
            <div class="category-pill" onclick="filterKategori('minuman', this)">🥤 Minuman</div>
            <div class="category-pill" onclick="filterKategori('snack extra', this)">🍟 Snack Extra</div>
        </div>

        <h6 class="font-weight-bold mb-3 text-dark">Daftar Menu Pilihan</h6>

        <div class="row" id="menuContainer">
            @forelse($menus as $index => $m)
                @php
                    // LOGIKA BARU: MENGHITUNG PORSI BERDASARKAN RESEP
                    $porsi_tersedia = 999999;

                    if ($m->reseps->count() > 0) {
                        foreach ($m->reseps as $resep) {
                            $kemampuan = floor($resep->bahanBaku->stok / $resep->jumlah_butuh);
                            if ($kemampuan < $porsi_tersedia) {
                                $porsi_tersedia = $kemampuan;
                            }
                        }
                    } else {
                        $porsi_tersedia = 0; // Jika admin belum setting resep, otomatis dianggap habis
                    }
                @endphp

                <div class="col-6 mb-4 menu-item" data-kategori="{{ strtolower($m->kategori) }}"
                    data-nama="{{ strtolower($m->nama_menu) }}">

                    <div class="menu-card h-100 d-flex flex-column"
                        style="{{ $porsi_tersedia <= 0 ? 'opacity: 0.75;' : '' }}">

                        <div class="menu-badge">{{ $m->kategori }}</div>

                        @if ($index < 3 && $m->skor_spk > 0)
                            <div class="spk-badge" title="Direkomendasikan oleh Sistem (SPK SAW)">
                                <i class="fas fa-star"></i> Rekomendasi
                            </div>
                        @endif

                        <div style="position: relative; height: 130px; overflow: hidden; border-radius: 20px 20px 0 0;">
                            @if ($m->foto)
                                <img src="{{ asset('storage/' . $m->foto) }}"
                                    style="width: 100%; height: 100%; object-fit: cover; {{ $porsi_tersedia <= 0 ? 'filter: grayscale(100%) blur(1px);' : '' }}">
                            @else
                                <div class="bg-light d-flex justify-content-center align-items-center h-100"
                                    style="{{ $porsi_tersedia <= 0 ? 'filter: grayscale(100%);' : '' }}">
                                    <i class="fas fa-utensils fa-2x text-muted"></i>
                                </div>
                            @endif

                            @if ($porsi_tersedia <= 0)
                                <div class="position-absolute d-flex justify-content-center align-items-center"
                                    style="top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);">
                                    <span class="badge badge-danger px-3 py-2"
                                        style="font-size: 0.8rem; border-radius: 8px;">Habis</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <h6 class="font-weight-bold text-dark mb-1"
                                style="font-size: 0.95rem; line-height: 1.3; {{ $porsi_tersedia <= 0 ? 'text-decoration: line-through; color: #aaa !important;' : '' }}">
                                {{ $m->nama_menu }}</h6>

                            <div class="mb-2" style="font-size: 0.75rem; color: #6c757d; font-weight: 500;">
                                <i class="far fa-clock text-info mr-1"></i> Estimasi: {{ $m->waktu_saji ?? 1 }} Mnt
                            </div>

                            <p class="text-danger font-weight-bold mb-3" style="font-size: 1rem;">Rp
                                {{ number_format($m->harga, 0, ',', '.') }}</p>

                            <div class="mt-auto">
                                @if ($porsi_tersedia > 0)
                                    <form action="/menu/add-to-cart/{{ $m->id }}" method="POST">
                                        @csrf
                                        <div class="qty-capsule mb-2">
                                            <button type="button" class="qty-btn"
                                                onclick="kurang({{ $m->id }})"><i
                                                    class="fas fa-minus"></i></button>

                                            <input type="number" name="jumlah" id="qty-{{ $m->id }}"
                                                value="1" min="1" max="{{ $porsi_tersedia }}"
                                                class="qty-input" readonly>

                                            <button type="button" class="qty-btn"
                                                onclick="tambah({{ $m->id }}, {{ $porsi_tersedia }})"><i
                                                    class="fas fa-plus"></i></button>
                                        </div>
                                        <button type="submit"
                                            class="btn btn-danger btn-block btn-add shadow-sm">Tambah</button>
                                    </form>
                                @else
                                    <div style="height: 42px;"></div> <button
                                        class="btn btn-secondary btn-block btn-add"
                                        style="background: #e9ecef; border: none; color: #999;"
                                        disabled>Kosong</button>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/2748/2748558.png" width="100"
                        style="opacity: 0.5; margin-bottom: 15px;">
                    <h5 class="text-secondary font-weight-bold">Menu Sedang Disiapkan</h5>
                </div>
            @endforelse
        </div>
    </div>

    @php
        $cart = session()->get('cart', []);
        $totalItem = 0;
        $totalHarga = 0;
        foreach ($cart as $item) {
            $totalItem += $item['jumlah'];
            $totalHarga += $item['jumlah'] * $item['harga'];
        }
    @endphp

    @if ($totalItem > 0)
        <a href="/menu/keranjang" class="floating-cart">
            <div class="d-flex align-items-center">
                <div style="background: #e52d27; padding: 5px 12px; border-radius: 12px; margin-right: 12px;">
                    <i class="fas fa-shopping-bag"></i> <span
                        class="font-weight-bold ml-1">{{ $totalItem }}</span>
                </div>
                <span class="font-weight-bold" style="font-size: 1.1rem;">Rp
                    {{ number_format($totalHarga, 0, ',', '.') }}</span>
            </div>
            <div class="font-weight-bold text-warning">
                Checkout <i class="fas fa-arrow-right ml-1"></i>
            </div>
        </a>
    @endif

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            document.querySelectorAll('.menu-item').forEach(item => {
                let nama = item.getAttribute('data-nama');
                item.style.display = nama.includes(filter) ? 'block' : 'none';
            });
        });

        function filterKategori(kategori, element) {
            document.querySelectorAll('.category-pill').forEach(el => el.classList.remove('active'));
            element.classList.add('active');
            document.querySelectorAll('.menu-item').forEach(item => {
                let kat = item.getAttribute('data-kategori');
                document.getElementById('searchInput').value = '';
                item.style.display = (kategori === 'semua' || kat === kategori) ? 'block' : 'none';
            });
        }

        function tambah(id, stokMax) {
            let input = document.getElementById('qty-' + id);
            if (parseInt(input.value) < stokMax) input.value = parseInt(input.value) + 1;
            else alert('Maaf, menu ini hanya bisa dibuat ' + stokMax + ' porsi berdasarkan sisa bahan di dapur.');
        }

        function kurang(id) {
            let input = document.getElementById('qty-' + id);
            if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
        }
    </script>
</body>

</html>
