<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tb_lomba', function (Blueprint $table) {
            // Ubah tipe kolom no_rekening menjadi VARCHAR dengan panjang yang sesuai
            $table->string('no_rekening', 50)->change(); // Misalnya, panjang 50 karakter
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_lomba', function (Blueprint $table) {
            // Kembalikan ke tipe integer jika migrasi di-rollback (hati-hati jika sudah ada data non-numerik)
            // Sebaiknya pastikan data aman sebelum rollback jika ada data varchar yang sudah masuk
            $table->integer('no_rekening')->change();
        });
    }
};