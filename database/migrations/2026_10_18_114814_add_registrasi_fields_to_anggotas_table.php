<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->string('email')->nullable()->unique();
            $table->string('nomor_anggota')->nullable()->unique();
            $table->string('jenis_pengguna')->default('anggota');
            $table->string('status')->default('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropColumn(['email', 'nomor_anggota', 'jenis_pengguna', 'status']);
        });
    }
};