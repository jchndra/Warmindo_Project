<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
        use HasFactory;

        // Tambahkan ini agar semua kolom bisa diisi (Mass Assignment)
        protected $guarded = []; 

        // Relasi: Setiap menu pasti memiliki 1 bahan baku utama
    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'bahan_baku_id');
    }

    // Tambahkan fungsi ini di dalam class Menu
    public function reseps()
    {
        return $this->hasMany(Resep::class, 'menu_id');
    }
}

