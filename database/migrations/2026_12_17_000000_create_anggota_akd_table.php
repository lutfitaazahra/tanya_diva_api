<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('anggota_akd')) {
            return;
        }

        Schema::create('anggota_akd', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggotas')->cascadeOnDelete();
            $table->foreignId('komisi_id')->constrained('komisis');
            $table->string('jabatan')->default('Anggota');
            $table->timestamps();
            $table->unique(['anggota_id', 'komisi_id']);
        });

        foreach (DB::table('anggotas')->whereNotNull('komisi_id')->get(['id', 'komisi_id']) as $a) {
            DB::table('anggota_akd')->insert([
                'anggota_id' => $a->id,
                'komisi_id' => $a->komisi_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_akd');
    }
};