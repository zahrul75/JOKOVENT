<?php

// database/migrations/xxxx_xx_xx_xxxxxx_add_role_to_tb_pengguna_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_pengguna', function (Blueprint $table) {
            $table->string('role', 50)->default('peserta')->after('no_telpon'); // Atau sesuaikan posisi kolom
        });
    }

    public function down(): void
    {
        Schema::table('tb_pengguna', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
