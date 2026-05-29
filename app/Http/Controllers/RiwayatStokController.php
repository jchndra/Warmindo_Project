<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RiwayatStok;
use App\Models\BahanBaku;
use Barryvdh\DomPDF\Facade\Pdf;

class RiwayatStokController extends Controller
{
    // Fungsi Pembantu untuk Filter Data (Tanggal & Jenis)
    private function dapatkanDataFilter(Request $request)
    {
        $query = RiwayatStok::with('bahanBaku');

        // Filter berdasarkan rentang tanggal
        if ($request->has('mulai') && $request->has('sampai') && $request->mulai != '' && $request->sampai != '') {
            $query->whereBetween('tanggal', [$request->mulai, $request->sampai]);
        }

        // Filter dari tombol PDF (Masuk/Keluar)
        if ($request->has('filter') && in_array($request->filter, ['masuk', 'keluar'])) {
            $query->where('jenis', $request->filter);
        }

        return $query->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
    }

    public function index(Request $request)
    {
        // Ambil data yang sudah difilter
        $riwayats = $this->dapatkanDataFilter($request);
        $bahan_bakus = BahanBaku::all(); 

        return view('admin.riwayat_stok', compact('riwayats', 'bahan_bakus'));
    }

    public function cetakPdf(Request $request)
    {
        $riwayats = $this->dapatkanDataFilter($request);
        
        $teks_filter = 'Semua Mutasi';
        if ($request->filter == 'masuk') {
            $teks_filter = 'Khusus Barang Masuk';
        } elseif ($request->filter == 'keluar') {
            $teks_filter = 'Khusus Barang Keluar';
        }
        
        $pdf = Pdf::loadView('admin.riwayat_stok_pdf', compact('riwayats', 'teks_filter'));
        
        return $pdf->download('Laporan_Mutasi_Stok_' . date('d-m-Y') . '.pdf');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bahan_baku_id' => 'required|exists:bahan_bakus,id',
            'jenis'         => 'required|in:masuk,keluar',
            'jumlah'        => 'required|integer|min:1',
            'tanggal'       => 'required|date',
        ]);

        $bahan = BahanBaku::findOrFail($request->bahan_baku_id);

        if ($request->jenis == 'keluar' && $bahan->stok < $request->jumlah) {
            return redirect()->back()->with('error', 'Gagal! Stok fisik ' . $bahan->nama_bahan . ' tidak cukup untuk dikurangi.');
        }

        RiwayatStok::create([
            'bahan_baku_id' => $request->bahan_baku_id,
            'jenis'         => $request->jenis,
            'jumlah'        => $request->jumlah,
            'keterangan'    => $request->keterangan,
            'tanggal'       => $request->tanggal,
        ]);

        if ($request->jenis == 'masuk') {
            $bahan->increment('stok', $request->jumlah);
        } else {
            $bahan->decrement('stok', $request->jumlah);
        }

        return redirect()->back()->with('sukses', 'Catatan stok berhasil disimpan!');
    }
}