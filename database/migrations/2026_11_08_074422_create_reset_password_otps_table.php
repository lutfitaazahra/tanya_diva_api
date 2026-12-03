<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reset_password_otps', function (Blueprint $table) {
            $table->id();
            $table->string('email', 150)->index();
            $table->string('otp_hash');
            $table->unsignedTinyInteger('percobaan')->default(0);
            $table->timestamp('kedaluwarsa_pada');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reset_password_otps');
    }
};