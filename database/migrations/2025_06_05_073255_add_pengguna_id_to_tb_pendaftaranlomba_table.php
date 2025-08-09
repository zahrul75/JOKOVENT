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
        Schema::table('tb_pendaftaranlomba', function (Blueprint $table) {
            // Tambahkan kolom id_pengguna sebagai foreign key
            $table->unsignedBigInteger('id_pengguna')->after('id_lomba')->nullable(); // Atau non-nullable jika wajib
            $table->foreign('id_pengguna')->references('id_pengguna')->on('tb_pengguna')->onDelete('set null'); // Atau 'cascade'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_pendaftaranlomba', function (Blueprint $table) {
            $table->dropForeign(['id_pengguna']);
            $table->dropColumn('id_pengguna');
        });
    }
};