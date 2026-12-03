<?php

use App\Models\Anggota;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            // user_id berisi id Anggota (yang login lewat Sanctum)
            $table->foreignId('user_id')
                ->constrained((new Anggota)->getTable())
                ->cascadeOnDelete();
            $table->enum('role', ['user', 'bot']);
            $table->text('message');
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};