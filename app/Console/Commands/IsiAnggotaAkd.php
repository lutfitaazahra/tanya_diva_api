<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class IsiAnggotaAkd extends Command
{
    protected $signature = 'setwan:isi-akd {--dry : Hanya tampilkan, tidak disimpan}';
    protected $description = 'Isi keanggotaan AKD dari teks halaman Setwan di tabel informasis';

    public function handle(): int
    {
        // nama terpanjang dicek dulu, supaya nama pendek tidak salah cocok
        $anggota = DB::table('anggotas')->get(['id', 'nama'])
            ->map(fn ($a) => ['id' => $a->id, 'asli' => $a->nama, 'kunci' => $this->kunciNama($a->nama)])
            ->filter(fn ($a) => mb_strlen($a['kunci']) >= 3)
            ->sortByDesc(fn ($a) => mb_strlen($a['kunci']));

        $komisi = DB::table('komisis')->get(['id', 'nama'])
            ->sortByDesc(fn ($k) => mb_strlen($k->nama));

        $ketemu = [];
        $halaman = [];

        // hanya halaman profil, supaya berita tidak ikut terbaca
        foreach (DB::table('informasis')->where('kategori', 'profil')->get(['judul', 'isi']) as $info) {
            $judul = ' ' . $this->normal($info->judul) . ' ';
            $akd = $komisi->first(fn ($k) => str_contains($judul, ' ' . $this->normal($k->nama) . ' '));
            if (! $akd) {
                continue;
            }

            $halaman[$akd->id] = true;
            $jabatan = 'Anggota';

            foreach (preg_split('/\R/u', (string) $info->isi) as $baris) {
                $teks = ' ' . $this->normal($baris) . ' ';

                if (preg_match('/^ (?:- )?(wakil ketua|ketua|sekretaris|anggota) /u', $teks, $m)) {
                    $jabatan = ucwords($m[1]);
                }

                foreach ($anggota as $a) {
                    $cari = ' ' . $a['kunci'] . ' ';
                    if (! str_contains($teks, $cari)) {
                        continue;
                    }

                    // baris tabel: jabatan bisa berada di baris yang sama
                    $peran = str_contains($baris, '|')
                        && preg_match('/\b(wakil ketua|ketua|sekretaris|anggota)\b/iu', $baris, $r)
                            ? ucwords(mb_strtolower($r[1]))
                            : $jabatan;

                    $ketemu[$akd->id][$a['id']] ??= ['nama' => $a['asli'], 'jabatan' => $peran];
                    $teks = str_replace($cari, ' ', $teks);
                }
            }
        }

        foreach ($komisi->sortBy('nama') as $k) {
            $daftar = $ketemu[$k->id] ?? [];
            $this->info("{$k->nama}: " . count($daftar) . ' anggota'
                . (isset($halaman[$k->id]) ? '' : ' (halamannya belum ada di informasis)'));

            foreach ($daftar as $anggotaId => $d) {
                $this->line("  - {$d['jabatan']}: {$d['nama']}");

                if (! $this->option('dry')) {
                    DB::table('anggota_akd')->updateOrInsert(
                        ['anggota_id' => $anggotaId, 'komisi_id' => $k->id],
                        ['jabatan' => $d['jabatan'], 'created_at' => now(), 'updated_at' => now()]
                    );
                }
            }
        }

        return self::SUCCESS;
    }

    private function normal(string $teks): string
    {
        $teks = preg_replace('/[^\p{L}\p{N}\-]+/u', ' ', mb_strtolower($teks));

        return trim($teks);
    }

    private function kunciNama(string $nama): string
    {
        $nama = $this->normal(explode(',', $nama)[0]); // buang gelar belakang

        return preg_replace('/^(?:(?:h|hj|drs|dra|dr|ir|kh|k|prof) )+/u', '', $nama);
    }
}