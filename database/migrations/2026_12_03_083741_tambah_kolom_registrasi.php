<?php

use App\Models\KodeAkses;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bagian/bidang kerja, hanya untuk jenis pengguna "staf"
        Schema::table('anggotas', function (Blueprint $table) {
            $table->string('bagian', 100)->nullable()->after('jabatan');
        });

        // Jenis kode akses: staf / anggota / pimpinan (kosong = semua jenis)
        Schema::table((new KodeAkses)->getTable(), function (Blueprint $table) {
            $table->string('jenis', 20)->nullable()->after('kode');
        });
    }

    public function down(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropColumn('bagian');
        });

        Schema::table((new KodeAkses)->getTable(), function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }
};