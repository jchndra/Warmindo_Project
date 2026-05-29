<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * 1. FUNGSI PEMBANTU (HELPER)
     * Fungsi ini bertugas mengambil data dari database dan memfilternya berdasarkan tanggal.
     * Karena bersifat private, fungsi ini hanya bisa dipanggil dari dalam Controller ini saja.
     */
    private function dapatkanDataFilter(Request $request)
    {
        // Panggil data Order berserta Rinciannya, TAPI HANYA YANG STATUSNYA 'SELESAI'
        $query = Order::with('items.menu')->where('status', 'selesai');

        // Jika Bos Admin melakukan Filter Tanggal
        if ($request->has('mulai') && $request->has('sampai') && $request->mulai != '' && $request->sampai != '') {
            // Tambahkan jam 00:00:00 sampai 23:59:59 agar mencakup transaksi seharian penuh
            $query->whereBetween('updated_at', [$request->mulai . ' 00:00:00', $request->sampai . ' 23:59:59']);
        }

        // Eksekusi query, urutkan dari yang paling baru selesai
        return $query->orderBy('updated_at', 'desc')->get();
    }

    /**
     * 2. HALAMAN TAMPILAN UTAMA
     */
    public function index(Request $request)
    {
        // Panggil fungsi helper di atas
        $penjualan = $this->dapatkanDataFilter($request);

        return view('admin.laporan_penjualan', compact('penjualan')); 
    }

    /**
     * 3. CETAK KE PDF
     */
    public function cetakPdf(Request $request)
    {
        // Panggil fungsi helper yang sama, jadi data yang dicetak sesuai dengan filter yang aktif
        $penjualan = $this->dapatkanDataFilter($request);
        
        $pdf = Pdf::loadView('admin.cetak_laporan', compact('penjualan'));
        return $pdf->download('Laporan_Penjualan_Warmindo.pdf');
    }

    /**
     * 4. CETAK KE EXCEL
     */
    public function cetakExcel(Request $request)
    {
        // Panggil fungsi helper yang sama juga
        $penjualan = $this->dapatkanDataFilter($request);
        
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Penjualan_Warmindo.xls");
        
        return view('admin.cetak_laporan', compact('penjualan'));
    }
}