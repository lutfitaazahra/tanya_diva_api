<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;

/**
 * Mengisi jabatan di dalam fraksi (Ketua / Wakil Ketua / Sekretaris / Anggota)
 * dari Rekap_Data_DPRD.docx. Hanya mengubah kolom jabatan_fraksi.
 *
 * Jalankan: php artisan db:seed --class=JabatanFraksiSeeder
 */
class JabatanFraksiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Fraksi Nasdem-Perindo
            'WISNU IBET PRADANA, S.T.' => 'Ketua',
            'AGUS PUJIANTORO' => 'Wakil Ketua',
            'BAYU ADJIE NUGRAHA' => 'Sekretaris',
            'MUHAMMAD RAFI MAULANA' => 'Anggota',

            // Fraksi PDI-P
            'H. KHAEDAR RISKANA, S.E.' => 'Ketua',
            'JUMINI, S.Sos.' => 'Wakil Ketua',
            'WAHYU AJI WALUYO, S.K.M.' => 'Sekretaris',
            'EKO PRASETYO H. W, S.H.' => 'Anggota',
            'Drs. H. AZIZ NURIHARYONO' => 'Anggota',
            'INDAH PUTRIKA BAKARA, S.Si.' => 'Anggota',

            // Fraksi PKB
            'TEGUH TEJO PRAMONO, S.IP.' => 'Ketua',
            'IBNU NGAKIL, M.AP' => 'Wakil Ketua',
            'AHMAD KAHFI' => 'Sekretaris',
            'BANGKIT AGUNG PRASETYO' => 'Anggota',
            'VIKI ANDRIAN SUSANTO' => 'Anggota',
            'ANANG AGUS AFANI' => 'Anggota',

            // Fraksi Gerindra
            'H. SHOLEH' => 'Ketua',
            'WAHYONO, S.E.' => 'Wakil Ketua',
            'SURADI ROMELAN, S.T.' => 'Sekretaris',
            'PARBI WAHYU ARDI, S.E.' => 'Anggota',
            'DWI SEPTIYANI, S.H.' => 'Anggota',
            "MA'ARIF, M.Kom." => 'Anggota',

            // Fraksi Demokrat
            'CHAMDAN, S.E.' => 'Ketua',
            'TAAT ZULKARNAIN' => 'Wakil Ketua',
            'SUTOPO' => 'Sekretaris',
            'SAFIK ANANG HIDAYATULLOH' => 'Anggota',
            'MUGI SUGENG, S.E., S.H.' => 'Anggota',

            // Fraksi Golkar
            'WILLIE BAGUS PRIAMBODO, S.IP.' => 'Ketua',
            'ANTO, S.M.' => 'Wakil Ketua',
            'DONY HERMANTO, S.E.' => 'Sekretaris',
            'AGUS RIYADI, S.Sos.' => 'Anggota',
            'AGUS ACHMAD MUHAMMAD' => 'Anggota',
        ];

        $terisi = 0;
        $tidakKetemu = [];

        foreach ($data as $nama => $jabatan) {
            $jumlah = Anggota::where('nama', $nama)->update(['jabatan_fraksi' => $jabatan]);

            if ($jumlah > 0) {
                $terisi++;
            } else {
                $tidakKetemu[] = $nama;
            }
        }

        $this->command?->info("{$terisi} dari " . count($data) . ' anggota terisi jabatan fraksinya.');

        if ($tidakKetemu) {
            $this->command?->warn('Nama tidak ditemukan di database: ' . implode('; ', $tidakKetemu));
        }
    }
}