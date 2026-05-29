<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory;
    protected $guarded = []; // Mengizinkan semua kolom diisi

    // Relasi ke Resep (Sistem Baru)
    public function reseps()
    {
        return $this->hasMany(Resep::class, 'bahan_baku_id');
    }
}