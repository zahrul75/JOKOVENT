<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_lomba', function (Blueprint $table) {
            // Tambahkan kolom baru untuk foreign key ke tb_pengguna
            $table->unsignedInteger('id_penyelenggara')->nullable()->after('id_lomba');

            // Opsional tapi sangat direkomendasikan: buat foreign key constraint
            // $table->foreign('id_penyelenggara')->references('id_pengguna')->on('tb_pengguna')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('tb_lomba', function (Blueprint $table) {
            // Jika Anda menambahkan foreign key, hapus dulu
            // $table->dropForeign(['id_penyelenggara']);
            $table->dropColumn('id_penyelenggara');
        });
    }
};