<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // KITA GANTI MENGGUNAKAN MODEL ORDER

class TransaksiController extends Controller
{
    // Menampilkan layar antrean dapur
    public function index()
    {
        // Ambil pesanan dari tabel 'orders' beserta rincian item & nama menunya
        // Tampilkan yang statusnya masih 'pending' atau 'dimasak' (belum selesai)
        $pesanans = Order::with('items.menu')
                        ->whereIn('status', ['pending', 'dimasak'])
                        ->orderBy('created_at', 'asc')
                        ->get();
                        
        return view('admin.pesanan_masuk', compact('pesanans'));
    }

    // Fungsi ketika tombol "Selesai" diklik oleh koki/kasir
    public function selesaikanPesanan($id)
    {
        $pesanan = Order::findOrFail($id);
        
        // Ubah status order menjadi selesai
        $pesanan->update(['status' => 'selesai']);
        
        return redirect()->back()->with('sukses', 'Pesanan atas nama ' . strtoupper($pesanan->nama_pemesan) . ' (Meja ' . $pesanan->nomor_meja . ') telah selesai dihidangkan!');
    }

    // Fungsi ketika tombol "Terima Uang / Bayar" diklik
    public function bayar($id)
    {
        $pesanan = Order::findOrFail($id);
        
        // Karena di tabel 'orders' yang baru kita menggunakan enum ['pending', 'dimasak', 'selesai'],
        // kita jadikan status 'dimasak' sebagai penanda bahwa uang sudah diterima dan pesanan sedang dibuat.
        $pesanan->update(['status' => 'dimasak']);
        
        return redirect()->back()->with('sukses', 'Pembayaran dari ' . strtoupper($pesanan->nama_pemesan) . ' berhasil diterima. Silakan proses pesanan!');
    }
}