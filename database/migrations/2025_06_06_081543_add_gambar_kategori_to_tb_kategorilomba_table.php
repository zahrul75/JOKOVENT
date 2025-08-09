<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_kategorilomba', function (Blueprint $table) {
            // Tambahkan kolom baru untuk menyimpan path gambar, bisa null jika ada kategori tanpa gambar
            $table->string('gambar_kategori', 255)->nullable()->after('kategori_lomba');
        });
    }

    public function down(): void
    {
        Schema::table('tb_kategorilomba', function (Blueprint $table) {
            $table->dropColumn('gambar_kategori');
        });
    }
};