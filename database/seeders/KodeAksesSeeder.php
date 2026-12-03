<?php

namespace Database\Seeders;

use App\Models\KodeAkses;
use Illuminate\Database\Seeder;

class KodeAksesSeeder extends Seeder
{
    public function run(): void
    {
        $jumlah = 10; // ubah ke 25 kalau pegawainya 25

        for ($i = 1; $i <= $jumlah; $i++) {
            KodeAkses::firstOrCreate(['kode' => sprintf('A%02d', $i)]);
        }
    }
}