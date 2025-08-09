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
        Schema::table('tb_pengguna', function (Blueprint $table) {
            // Menambahkan kolom 'profile_picture' setelah 'no_telpon'
            // Gunakan 'string' untuk menyimpan path/URL gambar
            // nullable() berarti kolom ini boleh kosong (tidak wajib)
            $table->string('profile_picture')->nullable()->after('no_telpon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_pengguna', function (Blueprint $table) {
            // Menghapus kolom 'profile_picture' jika migration di-rollback
            $table->dropColumn('profile_picture');
        });
    }
};