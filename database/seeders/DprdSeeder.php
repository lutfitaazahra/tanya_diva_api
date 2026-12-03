<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Dapil;
use App\Models\Fraksi;
use App\Models\Komisi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data anggota DPRD Kab. Wonosobo 2024-2029 (dari Rekap_Data_DPRD.docx).
 * Aman dijalankan berulang: data dicocokkan lewat nama, tidak ada yang dihapus.
 *
 * Jalankan: php artisan db:seed --class=DprdSeeder
 */
class DprdSeeder extends Seeder
{
    public function run(): void
    {
        $peta = [
            'NP'   => 'Fraksi Nasdem-Perindo',
            'PDIP' => 'Fraksi PDI-P',
            'PKB'  => 'Fraksi PKB',
            'GER'  => 'Fraksi Gerindra',
            'DEM'  => 'Fraksi Demokrat',
            'GOL'  => 'Fraksi Golkar',
        ];

        $fraksi = [];
        foreach ($peta as $kode => $nama) {
            $fraksi[$kode] = Fraksi::firstOrCreate(['nama' => $nama])->id;
        }

        $dapil = [];
        for ($i = 1; $i <= 6; $i++) {
            $dapil[$i] = Dapil::firstOrCreate(['nama' => "Dapil $i"])->id;
        }

        $komisi = [];
        foreach (['A', 'B', 'C', 'D'] as $h) {
            $komisi[$h] = Komisi::firstOrCreate(['nama' => "Komisi $h"])->id;
        }

        // [nama, jabatan, fraksi, dapil, komisi]  (null = belum ada di dokumen)
        $data = [
            // Pimpinan
            ['EKO PRASETYO H. W, S.H.', 'Ketua DPRD', 'PDIP', 4, null],
            ['ACHMAD FAQIH, M.H.', 'Wakil Ketua DPRD', null, 6, null],
            ['SUMARDIYO, S.E.', 'Wakil Ketua DPRD', null, null, null],
            ['MUGI SUGENG, S.E., S.H.', 'Wakil Ketua DPRD', 'DEM', null, null],

            // Komisi A
            ['SURADI ROMELAN, S.T.', 'Ketua Komisi A', 'GER', null, 'A'],
            ['ANTO, S.M.', 'Wakil Ketua Komisi A', 'GOL', null, 'A'],
            ['HABIBILAH', 'Sekretaris Komisi A', null, 5, 'A'],
            ['SAFIK ANANG HIDAYATULLOH', 'Anggota', 'DEM', null, 'A'],
            ['WAHYU AJI WALUYO, S.K.M.', 'Anggota', 'PDIP', null, 'A'],
            ['MUHAMMAD RAFI MAULANA', 'Anggota', 'NP', null, 'A'],

            // Komisi B
            ['Drs. H. AZIZ NURIHARYONO', 'Ketua Komisi B', 'PDIP', 2, 'B'],
            ['H. SHOLEH', 'Wakil Ketua Komisi B', 'GER', null, 'B'],
            ['SUTOPO', 'Sekretaris Komisi B', 'DEM', 1, 'B'],
            ['H. KHAEDAR RISKANA, S.E.', 'Anggota', 'PDIP', null, 'B'],
            ['JUMINI, S.Sos.', 'Anggota', 'PDIP', 2, 'B'],
            ['INDAH PUTRIKA BAKARA, S.Si.', 'Anggota', 'PDIP', null, 'B'],

            // Komisi C
            ['WAHYU NUGROHO, S.Sos.', 'Ketua Komisi C', null, null, 'C'],
            ['NURKHOLIS', 'Wakil Ketua Komisi C', null, 3, 'C'],
            ['WISNU IBET PRADANA, S.T.', 'Sekretaris Komisi C', 'NP', null, 'C'],
            ['TAAT ZULKARNAIN', 'Anggota', 'DEM', null, 'C'],
            ['EKA GUNADI, S.E.', 'Anggota', null, null, 'C'],
            ['INDRI WIDIASTUTI, S.H., M.Si.', 'Anggota', null, null, 'C'],

            // Komisi D
            ['H. SUWONDO YUDHISTIRO, S.Sos.I, M.Ag.', 'Ketua Komisi D', null, 2, 'D'],
            ['IZANATUL MUZIAH, S.E.', 'Wakil Ketua Komisi D', null, 4, 'D'],
            ['CHAMDAN, S.E.', 'Sekretaris Komisi D', 'DEM', 6, 'D'],
            ['EDY SUTOTO, S.E.', 'Anggota', null, null, 'D'],
            ['FATONI YUNIANTO', 'Anggota', null, 5, 'D'],
            ['TEGUH TEJO PRAMONO, S.IP.', 'Anggota', 'PKB', null, 'D'],

            // Belum tercatat di komisi mana pun
            ['ANANG AGUS AFANI', 'Anggota', 'PKB', 1, null],
            ['WILLIE BAGUS PRIAMBODO, S.IP.', 'Anggota', 'GOL', 1, null],
            ['AMIR HUSEIN', 'Anggota', null, 3, null],
            ['IBNU NGAKIL, M.AP', 'Anggota', 'PKB', 3, null],
            ['AGUS ACHMAD MUHAMMAD', 'Anggota', 'GOL', 4, null],
            ['BANGKIT AGUNG PRASETYO', 'Anggota', 'PKB', 5, null],
            ['AGUS RIYADI, S.Sos.', 'Anggota', 'GOL', 6, null],
            ['AGUS PUJIANTORO', 'Anggota', 'NP', null, null],
            ['BAYU ADJIE NUGRAHA', 'Anggota', 'NP', null, null],
            ['AHMAD KAHFI', 'Anggota', 'PKB', null, null],
            ['VIKI ANDRIAN SUSANTO', 'Anggota', 'PKB', null, null],
            ['WAHYONO, S.E.', 'Anggota', 'GER', null, null],
            ['PARBI WAHYU ARDI, S.E.', 'Anggota', 'GER', null, null],
            ['DWI SEPTIYANI, S.H.', 'Anggota', 'GER', null, null],
            ["MA'ARIF, M.Kom.", 'Anggota', 'GER', null, null],
            ['DONY HERMANTO, S.E.', 'Anggota', 'GOL', null, null],
            ['RIZKY JANUAR PRIBADI, S.E.', 'Anggota', null, null, null],
            ['H. KHUSNUL MAJAZI', 'Anggota', null, null, null],
        ];

        $baru = [];

        foreach ($data as [$nama, $jabatan, $f, $d, $k]) {
            $a = Anggota::firstOrNew(['nama' => $nama]);
            $dibuat = !$a->exists;

            $a->jabatan = $jabatan;
            $a->fraksi_id = $f ? $fraksi[$f] : null;
            $a->dapil_id = $d ? $dapil[$d] : null;
            $a->komisi_id = $k ? $komisi[$k] : null;

            if ($dibuat) {
                $a->jenis_pengguna = 'anggota';
                $a->role = 'anggota';
                $a->kode_aktivasi = 'DIVA-' . Str::upper(Str::random(6));
            }

            $a->save();

            if ($dibuat) {
                $baru[] = [$nama, $a->kode_aktivasi];
            }
        }

        $this->command?->info(count($baru) . ' anggota baru ditambahkan. Kode aktivasi (catat, hanya tampil sekarang):');
        if ($baru) {
            $this->command?->table(['Nama', 'Kode aktivasi'], $baru);
        }
    }
}