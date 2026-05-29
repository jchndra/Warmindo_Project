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
    Schema::table('menus', function (Blueprint $table) {
        // Menambahkan kolom skor_spk dengan tipe float (desimal)
        $table->float('skor_spk')->default(0)->after('stok');
    });
}

public function down()
{
    Schema::table('menus', function (Blueprint $table) {
        $table->dropColumn('skor_spk');
    });
}
};
