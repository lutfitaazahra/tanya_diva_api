<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fraksis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('dapils', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('wilayah')->nullable();
            $table->timestamps();
        });

        Schema::create('komisis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('anggotas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan')->default('Anggota');
            $table->foreignId('fraksi_id')->nullable()->constrained('fraksis')->nullOnDelete();
            $table->foreignId('dapil_id')->nullable()->constrained('dapils')->nullOnDelete();
            $table->foreignId('komisi_id')->nullable()->constrained('komisis')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('informasis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('kategori')->default('pengumuman'); // pengumuman | agenda
            $table->text('isi');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informasis');
        Schema::dropIfExists('anggotas');
        Schema::dropIfExists('komisis');
        Schema::dropIfExists('dapils');
        Schema::dropIfExists('fraksis');
    }
};