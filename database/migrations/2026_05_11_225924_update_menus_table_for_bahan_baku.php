<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('menus', function (Blueprint $table) {
            // 1. Hapus kolom stok yang lama karena sudah tidak dipakai
            $table->dropColumn('stok'); 
            
            // 2. Tambahkan kolom relasi ke tabel bahan_bakus
            $table->foreignId('bahan_baku_id')->nullable()->constrained('bahan_bakus')->onDelete('cascade')->after('kategori');
        });
    }

    public function down()
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->integer('stok')->default(0);
            $table->dropForeign(['bahan_baku_id']);
            $table->dropColumn('bahan_baku_id');
        });
    }
};