<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kode_akses', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->unsignedBigInteger('user_id')->nullable(); // diisi saat kode dipakai
            $table->timestamp('dipakai_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kode_akses');
    }
};