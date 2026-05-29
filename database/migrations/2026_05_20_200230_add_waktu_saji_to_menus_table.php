<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('menus', function (Blueprint $table) {
            // Menambahkan kolom waktu_saji setelah kolom harga
            $table->integer('waktu_saji')->default(5)->after('harga')
                  ->comment('Estimasi waktu penyajian dalam satuan menit');
        });
    }

    public function down()
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn('waktu_saji');
        });
    }
};