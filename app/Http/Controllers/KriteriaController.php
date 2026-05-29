<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;

class KriteriaController extends Controller
{
    public function index()
    {
        // Jika tabel kosong, otomatis buat data awal untuk 4 kriteria
        if (Kriteria::count() == 0) {
            Kriteria::create(['nama_kriteria' => 'Popularitas (Terjual)', 'bobot' => 40]);
            Kriteria::create(['nama_kriteria' => 'Stok Tersedia', 'bobot' => 25]);
            Kriteria::create(['nama_kriteria' => 'Harga / Profit', 'bobot' => 20]);
            Kriteria::create(['nama_kriteria' => 'Waktu Saji', 'bobot' => 15]); // Kriteria ke-4 (Cost)
        }

        $kriterias = Kriteria::all();
        return view('admin.kriteria', compact('kriterias'));
    }

    public function update(Request $request)
    {
        // Validasi opsional: Memastikan total inputan dari form wajib 100%
        $total_bobot = array_sum($request->bobot);
        if ($total_bobot != 100) {
            return redirect()->back()->with('error', 'Gagal! Total penjumlahan seluruh bobot kriteria harus tepat 100%. Sekarang totalnya: ' . $total_bobot . '%');
        }

        // Menyimpan perubahan bobot dari form
        foreach ($request->bobot as $id => $nilai_bobot) {
            Kriteria::where('id', $id)->update(['bobot' => $nilai_bobot]);
        }

        return redirect()->back()->with('sukses', 'Bobot Kriteria SPK berhasil diperbarui!');
    }
}