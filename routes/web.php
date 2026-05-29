<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\SpkController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\RiwayatStokController;


Route::get('/', function () {
    return redirect('/login'); // Jika buka web pertama kali, langsung diarahkan ke login
});

// Rute Login & Logout
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);

// Rute Publik untuk Pelanggan (Tidak perlu login)
Route::get('/menu', [FrontendController::class, 'index']);
// Rute Publik untuk Pelanggan (TIDAK PERLU LOGIN)
Route::get('/menu', [FrontendController::class, 'index']);
Route::post('/menu/add-to-cart/{id}', [FrontendController::class, 'addToCart']);
Route::get('/menu/keranjang', [FrontendController::class, 'cart']);
Route::get('/menu/keranjang/plus/{id}', [FrontendController::class, 'plusCart']);
Route::get('/menu/keranjang/minus/{id}', [FrontendController::class, 'minusCart']);
Route::post('/menu/checkout', [FrontendController::class, 'checkout']);
Route::get('/menu/pembayaran', [FrontendController::class, 'pembayaran']);

// Rute untuk menampilkan halaman Pesanan Masuk / Antrean Dapur
Route::get('/admin/transaksi', [App\Http\Controllers\TransaksiController::class, 'index']);

// Rute untuk aksi tombol Kasir dan Dapur
Route::get('/admin/pesanan/bayar/{id}', [App\Http\Controllers\TransaksiController::class, 'bayar']);
Route::get('/admin/pesanan/selesai/{id}', [App\Http\Controllers\TransaksiController::class, 'selesaikanPesanan']);
Route::get('/admin/riwayat-stok/pdf', [App\Http\Controllers\RiwayatStokController::class, 'cetakPdf']);

Route::get('/admin/laporan', [LaporanController::class, 'index']);
Route::get('/admin/laporan/pdf', [LaporanController::class, 'cetakPdf']);
Route::get('/admin/laporan/excel', [LaporanController::class, 'cetakExcel']);


// KUMPULAN RUTE ADMIN (DIGEMBOK, WAJIB LOGIN)
Route::middleware(['auth'])->group(function () {
    
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    // Rute Menu
    Route::get('/admin/menu', [MenuController::class, 'index']);
    Route::get('/admin/tambah-menu', [MenuController::class, 'create']);
    Route::post('/admin/simpan-menu', [MenuController::class, 'store']);
    Route::get('/admin/menu/edit/{id}', [MenuController::class, 'edit']);
    Route::post('/admin/menu/update/{id}', [MenuController::class, 'update']);
    Route::get('/admin/menu/hapus/{id}', [MenuController::class, 'destroy']);

    // CRUD Bahan Baku (Master Data)
    Route::get('/admin/bahan-baku', [BahanBakuController::class, 'index']);
    Route::post('/admin/simpan-bahan-baku', [BahanBakuController::class, 'store']);
    Route::delete('/admin/hapus-bahan-baku/{id}', [BahanBakuController::class, 'destroy']);
    Route::post('/admin/tambah-stok-gudang/{id}', [BahanBakuController::class, 'tambahStok']);

    // Manajemen Riwayat Stok
    Route::get('/admin/riwayat-stok', [RiwayatStokController::class, 'index']);
    Route::post('/admin/simpan-riwayat-stok', [RiwayatStokController::class, 'store']);
    Route::get('/admin/riwayat-stok/pdf', [App\Http\Controllers\RiwayatStokController::class, 'cetakPdf']);

    // Rute Kriteria
    Route::get('/admin/kriteria', [KriteriaController::class, 'index']);
    Route::post('/admin/kriteria/update', [KriteriaController::class, 'update']);

    // Rute Transaksi
    Route::get('/admin/pesanan', [TransaksiController::class, 'index']);
    Route::get('/admin/pesanan/bayar/{id}', [TransaksiController::class, 'bayar']);
    Route::get('/admin/pesanan/selesai/{id}', [TransaksiController::class, 'selesaikanPesanan']);

    // Rute SPK
    Route::get('/admin/spk', [SpkController::class, 'index']);
    Route::get('/admin/spk/hitung', [SpkController::class, 'hitungSpk']);

    // Rute Export & Cetak
    Route::get('/admin/spk/pdf', [SpkController::class, 'cetakPdf']);
    Route::get('/admin/spk/excel', [SpkController::class, 'exportExcel']);
});