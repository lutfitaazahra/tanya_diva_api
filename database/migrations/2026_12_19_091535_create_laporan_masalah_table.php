<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_masalah', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('anggota_id')->nullable();
            $table->string('kategori', 30)->default('error');   // error / saran / lainnya
            $table->string('judul', 150);
            $table->text('isi');
            $table->string('versi_aplikasi', 30)->nullable();
            $table->string('perangkat', 100)->nullable();
            $table->string('status', 20)->default('baru');      // baru / diproses / selesai
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_masalah');
    }
};