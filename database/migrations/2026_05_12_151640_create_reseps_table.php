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
        Schema::create('reseps', function (Blueprint $table) {
            $table->id();
            // Relasi ke Menu
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
            // Relasi ke Bahan Baku
            $table->foreignId('bahan_baku_id')->constrained('bahan_bakus')->onDelete('cascade');
            // Jumlah bahan yang dibutuhkan untuk 1 porsi menu ini
            $table->integer('jumlah_butuh'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reseps');
    }
};
