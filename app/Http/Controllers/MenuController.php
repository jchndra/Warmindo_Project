<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Menu;
use App\Models\BahanBaku; // Memanggil model BahanBaku

class MenuController extends Controller
{
    // Fungsi untuk menampilkan halaman form
    public function create()
    {
        $bahan_bakus = BahanBaku::all(); // Mengambil semua bahan baku
        return view('admin.tambah_menu', compact('bahan_bakus'));
    }

    // Fungsi: Menampilkan daftar menu (Read)
    public function index()
    {
        // Memanggil menu beserta relasi bahan baku-nya
        $menus = Menu::with('bahanBaku')->get()->map(function($m) {
            // Hitung penjualan dari order_items
            $m->total_terjual = \App\Models\OrderItem::where('menu_id', $m->id)
                ->whereHas('order', function($query) {
                    $query->where('status', 'selesai');
                })->sum('jumlah');

            return $m;
        });

        return view('admin.menu_index', compact('menus'));
    }

    // Fungsi untuk menangkap data dari form dan menyimpan ke database
   public function store(Request $request)
    {
        // 1. Simpan Data Induk (Menu) terlebih dahulu
        // (Pastikan Anda menangani upload foto seperti biasa jika ada)
        $nama_file = null;
        if($request->hasFile('foto')){
            $nama_file = $request->file('foto')->store('foto_menu', 'public');
        }

        $menu = \App\Models\Menu::create([
            'nama_menu' => $request->nama_menu,
            'kategori'  => $request->kategori,
            'harga'     => $request->harga,
            'foto'      => $nama_file,
            // Kita kosongkan bahan_baku_id di tabel menu karena sekarang menggunakan tabel reseps
            'bahan_baku_id' => null 
        ]);

        // 2. Simpan Data Resep / Komposisi (Banyak bahan sekaligus)
        if ($request->has('bahan_baku_id')) {
            foreach ($request->bahan_baku_id as $key => $bahan_id) {
                // Pastikan tidak ada input kosong yang tersimpan
                if (!empty($bahan_id) && !empty($request->jumlah_butuh[$key])) {
                    \App\Models\Resep::create([
                        'menu_id'       => $menu->id,
                        'bahan_baku_id' => $bahan_id,
                        'jumlah_butuh'  => $request->jumlah_butuh[$key]
                    ]);
                }
            }
        }

        return redirect('/admin/menu')->with('sukses', 'Menu berhasil ditambahkan beserta resepnya!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $menu = Menu::find($id);
        $bahan_bakus = BahanBaku::all(); // Mengirim bahan baku ke form edit
        return view('admin.menu_edit', compact('menu', 'bahan_bakus'));
    }

    // Menyimpan perubahan (Update)
    public function update(Request $request, $id)
    {
        $menu = \App\Models\Menu::findOrFail($id);

        // 1. Update Data Induk (Menu)
        $nama_file = $menu->foto; // default pakai foto lama
        if ($request->hasFile('foto')) {
            $nama_file = $request->file('foto')->store('foto_menu', 'public');
        }

        $menu->update([
            'nama_menu' => $request->nama_menu,
            'kategori'  => $request->kategori,
            'harga'     => $request->harga,
            'foto'      => $nama_file,
            'bahan_baku_id' => null // Kosongkan, kita pakai tabel reseps
        ]);

        // 2. Hancurkan resep lama dari database agar tidak dobel
        \App\Models\Resep::where('menu_id', $menu->id)->delete();

        // 3. Masukkan resep yang baru diedit
        if ($request->has('bahan_baku_id')) {
            foreach ($request->bahan_baku_id as $key => $bahan_id) {
                if (!empty($bahan_id) && !empty($request->jumlah_butuh[$key])) {
                    \App\Models\Resep::create([
                        'menu_id'       => $menu->id,
                        'bahan_baku_id' => $bahan_id,
                        'jumlah_butuh'  => $request->jumlah_butuh[$key]
                    ]);
                }
            }
        }

        return redirect('/admin/menu')->with('sukses', 'Menu berhasil diupdate beserta resepnya!');
    }

    // Menghapus data (Delete)
    public function destroy($id)
    {
        $menu = Menu::find($id);
        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }
        $menu->delete();
        return redirect('/admin/menu')->with('sukses', 'Menu berhasil dihapus!');
    }
}