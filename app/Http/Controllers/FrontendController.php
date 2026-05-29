<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;

class FrontendController extends Controller
{
    public function index()
    {
        // Load menu beserta resep dan bahan bakunya
        $menus = Menu::with('reseps.bahanBaku')->get();
        
        $menu_rekomendasi = Menu::orderBy('skor_spk', 'desc')->first(); 

        return view('pelanggan.katalog', compact('menus', 'menu_rekomendasi'));
    }

    // Memasukkan menu ke keranjang (Session)
    public function addToCart(Request $request, $id)
    {
        $menu = Menu::with('reseps.bahanBaku')->findOrFail($id);
        $cart = session()->get('cart', []);

        // Cek apakah menu ini sudah memiliki resep/komposisi yang terdaftar
        if ($menu->reseps->count() == 0) {
            return redirect()->back()->with('error', 'Maaf, resep/bahan baku untuk menu ini belum disetel oleh Admin.');
        }

        // Ambil jumlah dari form, jika kosong anggap 1
        $jumlah = $request->jumlah ? $request->jumlah : 1;

        // LOGIKA BARU: Menghitung porsi maksimal yang bisa dibuat dari resep
        $porsi_maksimal = 999999;
        foreach ($menu->reseps as $resep) {
            $kemampuan_bahan = floor($resep->bahanBaku->stok / $resep->jumlah_butuh);
            if ($kemampuan_bahan < $porsi_maksimal) {
                $porsi_maksimal = $kemampuan_bahan;
            }
        }

        // Menghitung total yang diminta (jumlah di form + yang sudah ada di keranjang)
        $total_diminta = $jumlah;
        if (isset($cart[$id])) {
            $total_diminta += $cart[$id]['jumlah'];
        }

        // Cek jika total permintaan melebihi kemampuan bahan di gudang
        if ($total_diminta > $porsi_maksimal) {
            return redirect()->back()->with('error', 'Maaf, stok bahan baku tidak cukup. Maksimal porsi yang bisa dibuat hanya ' . $porsi_maksimal . ' porsi.');
        }

        // Jika lolos validasi, masukkan ke keranjang
        if (isset($cart[$id])) {
            $cart[$id]['jumlah'] += $jumlah;
        } else {
            $cart[$id] = [
                "id" => $menu->id,
                "nama_menu" => $menu->nama_menu,
                "jumlah" => $jumlah,
                "harga" => $menu->harga,
                "foto" => $menu->foto
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('sukses', $jumlah . ' porsi ' . $menu->nama_menu . ' ditambahkan ke keranjang!');
    }

    // Menampilkan halaman keranjang
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('pelanggan.keranjang', compact('cart'));
    }

    // Fungsi tambah jumlah di keranjang
    public function plusCart($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $menu = Menu::with('reseps.bahanBaku')->find($id);
            
            if ($menu && $menu->reseps->count() > 0) {
                // Hitung ulang porsi maksimal
                $porsi_maksimal = 999999;
                foreach ($menu->reseps as $resep) {
                    $kemampuan = floor($resep->bahanBaku->stok / $resep->jumlah_butuh);
                    if ($kemampuan < $porsi_maksimal) {
                        $porsi_maksimal = $kemampuan;
                    }
                }

                // Cek apakah ditambah 1 masih cukup bahannya
                if (($cart[$id]['jumlah'] + 1) <= $porsi_maksimal) {
                    $cart[$id]['jumlah']++;
                    session()->put('cart', $cart);
                } else {
                    return redirect()->back()->with('error', 'Stok bahan baku di gudang sudah maksimal! Tidak bisa ditambah lagi.');
                }
            } else {
                return redirect()->back()->with('error', 'Menu ini belum dikonfigurasi resepnya.');
            }
        }
        return redirect()->back();
    }

    // Fungsi kurangi jumlah di keranjang
    public function minusCart($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            if ($cart[$id]['jumlah'] > 1) {
                // Jika lebih dari 1, kurangi jumlahnya
                $cart[$id]['jumlah']--;
                session()->put('cart', $cart);
            } else {
                // Jika jumlahnya 1 dan dikurangi lagi, hapus item dari keranjang
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
        }
        return redirect()->back();
    }

    // Memproses pesanan masuk ke Dapur / Database
    public function checkout(Request $request)
    {
        $request->validate([
            'nama_pemesan' => 'required',
            'no_meja' => 'required'
        ]);

        $cart = session()->get('cart');

        if (!$cart) {
            return redirect('/menu')->with('error', 'Keranjang Anda kosong!');
        }

        $totalBayar = 0;

        // 1. Hitung total bayar terlebih dahulu
        foreach ($cart as $id => $details) {
            $totalBayar += ($details['harga'] * $details['jumlah']);
        }

        // 2. Bikin "Kepala Struk" di Tabel Induk (orders)
        $order = Order::create([
            'nama_pemesan' => $request->nama_pemesan,
            'nomor_meja' => $request->no_meja,
            'total_harga' => $totalBayar,
            'status' => 'pending'
        ]);

        // 3. Masukkan "Isi Struk" dan KURANGI STOK BERDASARKAN RESEP
        // Di dalam foreach ($cart as $id => $details)
        foreach ($cart as $id => $details) {
            $menu = Menu::with('reseps.bahanBaku')->find($id);
            
            if ($menu && $menu->reseps->count() > 0) {
                
                foreach ($menu->reseps as $resep) {
                    $jumlah_potong = $resep->jumlah_butuh * $details['jumlah'];
                    
                    // 1. Potong stok fisik di Master Bahan Baku
                    $resep->bahanBaku->decrement('stok', $jumlah_potong);

                    // 2. LOGIKA BARU: AKUMULASI HARIAN (Mencegah tabel penuh)
                    $hari_ini = date('Y-m-d');
                    
                    // Cek apakah hari ini sudah ada riwayat keluar untuk bahan ini?
                    $riwayatHariIni = \App\Models\RiwayatStok::where('bahan_baku_id', $resep->bahanBaku->id)
                                        ->where('jenis', 'keluar')
                                        ->where('tanggal', $hari_ini)
                                        ->first();

                    if ($riwayatHariIni) {
                        // Jika sudah ada, cukup tambahkan jumlahnya saja! (TIDAK BUAT BARIS BARU)
                        $riwayatHariIni->increment('jumlah', $jumlah_potong);
                    } else {
                        // Jika belum ada pesanan hari ini, baru buat catatan pertama
                        \App\Models\RiwayatStok::create([
                            'bahan_baku_id' => $resep->bahanBaku->id,
                            'jenis'         => 'keluar',
                            'jumlah'        => $jumlah_potong,
                            'keterangan'    => 'Akumulasi Penjualan Harian',
                            'tanggal'       => $hari_ini,
                        ]);
                    }
                }

                // Simpan ke order_items
                OrderItem::create([
                    'order_id' => $order->id, 
                    'menu_id' => $id,
                    'jumlah' => $details['jumlah'],
                    'catatan' => $request->catatan[$id] ?? null
                ]);
            }
        }
        
        // 4. Simpan data ringkasan ke session khusus untuk halaman pembayaran
        session()->put('pembayaran', [
            'order_id' => $order->id, 
            'nama_pemesan' => $request->nama_pemesan,
            'no_meja' => $request->no_meja,
            'total' => $totalBayar
        ]);

        // Kosongkan keranjang setelah berhasil
        session()->forget('cart');
        
        // Arahkan ke halaman pembayaran
        return redirect('/menu/pembayaran');
    }

    public function pembayaran()
    {
        // Ambil data ringkasan pesanan tadi
        $data = session()->get('pembayaran');
        
        // Jika tidak ada data pembayaran (misal user asal ketik URL), kembalikan ke menu
        if (!$data) {
            return redirect('/menu');
        }

        return view('pelanggan.pembayaran', compact('data'));
    }
}