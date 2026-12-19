<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_sinkronisasi', function (Blueprint $table) {
            $table->id();
            $table->string('jenis', 20);          // berita / profil
            $table->string('sumber', 20);         // manual / cron
            $table->boolean('berhasil')->default(true);
            $table->text('pesan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_sinkronisasi');
    }
};