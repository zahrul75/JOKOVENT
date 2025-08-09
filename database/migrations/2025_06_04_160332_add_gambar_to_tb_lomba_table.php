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
            // Menambahkan kolom 'gambar' setelah 'status_lomba'
            // Gunakan 'string' untuk menyimpan path/URL gambar
            // nullable() berarti kolom ini boleh kosong
            $table->string('gambar')->nullable()->after('status_lomba');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_lomba', function (Blueprint $table) {
            // Menghapus kolom 'gambar' jika migration di-rollback
            $table->dropColumn('gambar');
        });
    }
};