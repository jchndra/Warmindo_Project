<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BahanBaku;

class BahanBakuController extends Controller
{
    // Menampilkan daftar bahan baku
    public function index()
    {
        $bahan_bakus = BahanBaku::orderBy('id', 'DESC')->get();
        return view('admin.bahan_baku', compact('bahan_bakus'));
    }

    // Menyimpan data bahan baku baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'stok' => 'required|integer|min:0'
        ]);

        BahanBaku::create([
            'nama_bahan' => $request->nama_bahan,
            'stok' => $request->stok
        ]);

        return redirect('/admin/bahan-baku')->with('sukses', 'Bahan baku baru berhasil ditambahkan!');
    }

    // Menghapus data bahan baku
    public function destroy($id)
    {
        $bahan = BahanBaku::findOrFail($id);
        
        // Peringatan: jika bahan ini dihapus, menu yang terhubung mungkin akan bermasalah.
        // Di sistem aslinya, pastikan tidak ada menu yang pakai bahan ini sebelum dihapus.
        $bahan->delete();

        return redirect('/admin/bahan-baku')->with('sukses', 'Data bahan baku berhasil dihapus!');
    }

    // Fungsi untuk menambah stok dari barang yang baru dibeli
   public function tambahStok(Request $request, $id)
    {
        $request->validate([
            'jumlah_masuk' => 'required|numeric|min:1'
        ]);

        $bahan = \App\Models\BahanBaku::findOrFail($id);
        
        // 1. Catat ke tabel Riwayat Stok dengan format yang sesuai dengan database Anda
        \App\Models\RiwayatStok::create([
            'bahan_baku_id' => $bahan->id,
            'jenis'         => 'masuk', // Otomatis diset 'masuk' karena ini form tambah stok
            'jumlah'        => $request->jumlah_masuk,
            'keterangan'    => 'Restok Cepat via Master Gudang',
            'tanggal'       => \Carbon\Carbon::now()->toDateString(), // Mengambil tanggal hari ini
        ]);

        // 2. Tambahkan fisik di Master Bahan Baku
        $bahan->increment('stok', $request->jumlah_masuk);

        return redirect()->back()->with('sukses', 'Berhasil menambahkan ' . $request->jumlah_masuk . ' stok baru untuk ' . $bahan->nama_bahan . '!');
    }
}