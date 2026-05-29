<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\OrderItem;

class SpkController extends Controller
{
    // 1. Fungsi Utama: Menghitung SPK
    public function hitungSpk()
    {
        $menus = Menu::with('reseps.bahanBaku')->get();

        if ($menus->isEmpty()) {
            return redirect()->back()->with('error', 'Data menu kosong.');
        }

        // --- TAHAP 1: Ambil Bobot Dinamis dari Database ---
        // Kita ambil semua kriteria dan ubah menjadi pasangan ['Nama Kriteria' => Bobot]
        $bobotDB = \App\Models\Kriteria::all()->pluck('bobot', 'nama_kriteria');

        // Bagi dengan 100 karena di form bentuknya persen (contoh: 40% menjadi 0.40)
        $w1 = ($bobotDB['Popularitas (Terjual)'] ?? 40) / 100; 
        $w2 = ($bobotDB['Stok Tersedia'] ?? 25) / 100; 
        $w3 = ($bobotDB['Harga / Profit'] ?? 20) / 100; 
        $w4 = ($bobotDB['Waktu Saji'] ?? 15) / 100;
        // Siapkan variabel untuk Max (Benefit) dan Min (Cost)
        $maxC1 = 0; 
        $maxC2 = 0; 
        $maxC3 = 0;
        $minC4 = 999999; // Set angka awal besar untuk mencari nilai terkecil Waktu Saji

        $dataHitung = []; // Menyimpan data sementara

        // --- TAHAP 2: Cari Nilai Riil & Nilai Max/Min ---
        foreach ($menus as $menu) {
            // C1: Hitung total terjual dari tabel order_items
            $terjual = OrderItem::where('menu_id', $menu->id)
                ->whereHas('order', function($q) {
                    $q->where('status', 'selesai'); 
                })->sum('jumlah');

            // C2: Hitung kemampuan porsi berdasarkan resep
            $porsi = 999999; 
            if($menu->reseps && $menu->reseps->count() > 0) {
                foreach($menu->reseps as $resep) {
                    $kemampuan = floor($resep->bahanBaku->stok / $resep->jumlah_butuh);
                    if($kemampuan < $porsi) $porsi = $kemampuan;
                }
            } else {
                $porsi = 0; 
            }

            // C3: Harga
            $harga = $menu->harga;

            // C4: Waktu Saji (Jika kosong/0, set minimal 1 menit agar tidak error)
            $waktu_saji = ($menu->waktu_saji && $menu->waktu_saji > 0) ? $menu->waktu_saji : 1;

            // Cari Nilai Max (Untuk Benefit)
            if ($terjual > $maxC1) $maxC1 = $terjual;
            if ($porsi > $maxC2) $maxC2 = $porsi;
            if ($harga > $maxC3) $maxC3 = $harga;

            // Cari Nilai Min (Untuk Cost - Waktu Saji)
            if ($waktu_saji < $minC4) $minC4 = $waktu_saji;

            // Simpan di memori array
            $dataHitung[$menu->id] = [
                'terjual'    => $terjual,
                'porsi'      => $porsi,
                'harga'      => $harga,
                'waktu_saji' => $waktu_saji
            ];
        }

        // Hindari error division by zero jika datanya 0 semua
        if ($maxC1 == 0) $maxC1 = 1;
        if ($maxC2 == 0) $maxC2 = 1;
        if ($maxC3 == 0) $maxC3 = 1;

        // --- TAHAP 3: Normalisasi & Save Skor ---
        foreach ($menus as $menu) {
            $dt = $dataHitung[$menu->id];

            // Normalisasi Benefit (Nilai / Nilai Max)
            $normC1 = $dt['terjual'] / $maxC1;
            $normC2 = $dt['porsi'] / $maxC2;
            $normC3 = $dt['harga'] / $maxC3;

            // Normalisasi Cost (Nilai Min / Nilai) -> RUMUS DIBALIK!
            $normC4 = $minC4 / $dt['waktu_saji'];

            // Perhitungan Nilai Akhir (Preferensi V)
            $skorAkhir = ($normC1 * $w1) + ($normC2 * $w2) + ($normC3 * $w3) + ($normC4 * $w4);

            // Update ke tabel menu
            Menu::where('id', $menu->id)->update(['skor_spk' => $skorAkhir]);
        }

        return redirect('/admin/spk')->with('sukses', 'Perhitungan SPK SAW berhasil diperbarui secara Real-Time!');
    }
    
    // 2. Fungsi Menampilkan Halaman (Di sini kita tempelkan nilainya agar muncul!)
    public function index()
    {
        $menus = Menu::with('reseps.bahanBaku')->orderBy('skor_spk', 'desc')->get();

        // TEMPELKAN DATA DINAMIS KE SETIAP MENU SAAT HALAMAN DIBUKA
        foreach($menus as $menu) {
            // Tempel Total Terjual
            $menu->dinamis_terjual = OrderItem::where('menu_id', $menu->id)
                ->whereHas('order', function($q) {
                    $q->where('status', 'selesai'); 
                })->sum('jumlah');

            // Tempel Maks Porsi
            $porsi = 999999;
            if($menu->reseps && $menu->reseps->count() > 0) {
                foreach($menu->reseps as $resep) {
                    $kemampuan = floor($resep->bahanBaku->stok / $resep->jumlah_butuh);
                    if($kemampuan < $porsi) $porsi = $kemampuan;
                }
            } else {
                $porsi = 0;
            }
            $menu->dinamis_porsi = $porsi;
            
            // Catatan: Waktu saji ($menu->waktu_saji) sudah langsung tersedia dari database, 
            // jadi tidak perlu ditempel secara dinamis di sini.
        }

        return view('admin.spk_index', compact('menus'));
    }
}