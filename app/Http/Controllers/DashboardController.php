<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use App\Models\BahanBaku; // WAJIB DITAMBAHKAN AGAR BISA MEMBACA GUDANG

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Menghitung Total Menu
        $total_menu = Menu::count();

        // 2. Menghitung Total Transaksi/Pesanan yang berstatus 'selesai'
        $pesanan_selesai = Order::where('status', 'selesai')->count();

        // 3. LOGIKA BARU YANG BENAR: Cek langsung ke Master Bahan Baku
        // Cari bahan baku yang stoknya 10 atau ke bawah, urutkan dari yang paling sedikit
        $stok_kritis = BahanBaku::where('stok', '<=', 10)
            ->orderBy('stok', 'asc')
            ->take(5) // Ambil 5 teratas saja agar dashboard rapi
            ->get();

        return view('admin.dashboard', compact('total_menu', 'pesanan_selesai', 'stok_kritis'));
    }
}