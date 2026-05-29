<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->id();
            // Menyambungkan ke tabel menus
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade'); 
            $table->integer('jumlah_tambah');
            $table->date('tanggal');
            $table->string('keterangan')->nullable(); // Opsional: Catatan nota/tempat beli
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_masuks');
    }
};
