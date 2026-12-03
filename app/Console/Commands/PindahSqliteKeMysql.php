<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PindahSqliteKeMysql extends Command
{
    protected $signature = 'data:pindah-sqlite';

    protected $description = 'Salin data dari database.sqlite lama ke MySQL';

    // Tabel yang tidak perlu disalin
    private array $lewati = [
        'migrations',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
        'sessions',
        'personal_access_tokens',
        'password_reset_tokens',
        'reset_password_otps',
        'informasis', // berita diambil ulang lewat setwan:ambil
    ];

    public function handle()
    {
        $path = database_path('database.sqlite');

        if (! file_exists($path)) {
            $this->error('File database.sqlite tidak ditemukan.');
            return 1;
        }

        config(['database.connections.sqlite_lama' => [
            'driver' => 'sqlite',
            'database' => $path,
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);

        $lama = DB::connection('sqlite_lama');

        $daftarTabel = $lama->select(
            "SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%'"
        );

        Schema::disableForeignKeyConstraints();

        foreach ($daftarTabel as $t) {
            $tabel = $t->name;

            if (in_array($tabel, $this->lewati)) {
                continue;
            }

            if (! Schema::hasTable($tabel)) {
                $this->warn("Dilewati: tabel {$tabel} tidak ada di MySQL.");
                continue;
            }

            $kolomBaru = Schema::getColumnListing($tabel);
            $baris = $lama->table($tabel)->get();

            DB::table($tabel)->truncate();

            $data = [];
            foreach ($baris as $b) {
                $b = (array) $b;
                $data[] = array_intersect_key($b, array_flip($kolomBaru));
            }

            foreach (array_chunk($data, 100) as $potong) {
                DB::table($tabel)->insert($potong);
            }

            $this->info("{$tabel}: " . count($data) . ' baris disalin.');
        }

        Schema::enableForeignKeyConstraints();

        $this->info('Selesai! Data SQLite sudah pindah ke MySQL.');

        return 0;
    }
}