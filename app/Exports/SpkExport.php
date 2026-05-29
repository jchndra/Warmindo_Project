<?php

namespace App\Exports;

use App\Models\Menu;
use App\Models\Kriteria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SpkExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $menus = Menu::all();
        if ($menus->isEmpty()) return collect([]);

        // Ambil Bobot dari Database
        $w_terjual = Kriteria::where('nama_kriteria', 'Popularitas (Terjual)')->first()->bobot / 100;
        $w_stok    = Kriteria::where('nama_kriteria', 'Stok Tersedia')->first()->bobot / 100;
        $w_harga   = Kriteria::where('nama_kriteria', 'Harga / Profit')->first()->bobot / 100;

        $max_terjual = $menus->max('total_terjual') ?: 1;
        $max_stok    = $menus->max('stok') ?: 1;
        $max_harga   = $menus->max('harga') ?: 1;

        return $menus->map(function($m, $key) use ($max_terjual, $max_stok, $max_harga, $w_terjual, $w_stok, $w_harga) {
            $skor = ($m->total_terjual / $max_terjual * $w_terjual) + 
                    ($m->stok / $max_stok * $w_stok) + 
                    ($m->harga / $max_harga * $w_harga);

            return [
                'Rank' => $key + 1,
                'Nama Menu' => $m->nama_menu,
                'Kategori' => $m->kategori,
                'Terjual' => $m->total_terjual . ' Porsi',
                'Sisa Stok' => $m->stok,
                'Skor Akhir' => round($skor, 4)
            ];
        })->sortByDesc('Skor Akhir')->values();
    }

    public function headings(): array
    {
        return ["Peringkat", "Nama Menu", "Kategori", "Total Terjual", "Sisa Stok", "Skor Preferensi (V)"];
    }
}