<?php

namespace Database\Seeders;

use App\Models\Komisi;
use Illuminate\Database\Seeder;

class KomisiSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            'Komisi A',
            'Komisi B',
            'Komisi C',
            'Komisi D',
            'Badan Kehormatan',
            'Badan Musyawarah',
            'Badan Anggaran',
            'Badan Pembentukan Peraturan Daerah',
        ];

        foreach ($daftar as $nama) {
            Komisi::firstOrCreate(['nama' => $nama]);
        }
    }
}