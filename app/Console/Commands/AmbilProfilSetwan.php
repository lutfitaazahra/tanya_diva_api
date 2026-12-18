<?php

namespace App\Console\Commands;

use App\Models\Informasi;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AmbilProfilSetwan extends Command
{
    protected $signature = 'setwan:ambil-profil
        {--slug= : Ambil satu halaman /page/ saja, contoh: pimpinan atau layanan}
        {--path= : Ambil alamat selain /page/, contoh: cari-fraksi/8 (judul diambil otomatis dari halaman)}
        {--judul= : Judul untuk halaman di luar daftar bawaan}
        {--dry : Hanya tampilkan hasil, tidak disimpan ke database}';

    protected $description = 'Ambil halaman menu (Profil, Pimpinan, Layanan, Fraksi, dll) dari website resmi Setwan DPRD Wonosobo';

    private const BASE = 'https://setwan.wonosobokab.go.id';

    // slug halaman => judul yang disimpan (dipakai saat command dijalankan tanpa --slug)
    private const HALAMAN = [
        'profil-opd' => 'Profil Sekretariat DPRD Kabupaten Wonosobo',
        'profil-pimpinan' => 'Profil Pimpinan Sekretariat DPRD',
        'visi-misi' => 'Visi dan Misi Sekretariat DPRD',
        'tupoksi' => 'Tugas Pokok dan Fungsi (Tupoksi) Sekretariat DPRD',
        'personil' => 'Personil Sekretariat DPRD',
        'struktur-organisasi' => 'Struktur Organisasi Sekretariat DPRD',
        'pimpinan' => 'Pimpinan DPRD Kabupaten Wonosobo',
    ];

    public function handle(): int
    {
        $dry = (bool) $this->option('dry');
        $slug = $this->option('slug');
        $path = $this->option('path');
        $baru = 0;
        $diperbarui = 0;
        $gagal = 0;

        $daftar = self::HALAMAN;

        if ($slug && $path) {
            $this->error('Pakai salah satu saja: --slug atau --path.');
            return self::FAILURE;
        }

        if ($slug) {
            if (! preg_match('/^[a-z0-9\-]+$/', $slug)) {
                $this->error('Slug hanya boleh huruf kecil, angka, dan tanda minus.');
                return self::FAILURE;
            }

            $judulSlug = $this->option('judul')
                ?: (self::HALAMAN[$slug] ?? Str::title(str_replace('-', ' ', $slug)));

            $daftar = [$slug => $judulSlug];
        }

        if ($path) {
            if (! preg_match('#^[a-zA-Z0-9_\-]+(/[a-zA-Z0-9_\-]+)*$#', $path)) {
                $this->error('Path hanya boleh huruf kecil, angka, tanda minus, dan garis miring, contoh: cari-fraksi/8');
                return self::FAILURE;
            }

            // judul null = diambil otomatis dari halaman
            $daftar = [$path => $this->option('judul')];
        }

        foreach ($daftar as $alamat => $judul) {
            $url = $path
                ? self::BASE . '/' . $alamat
                : self::BASE . '/page/' . $alamat;

            $html = $this->ambil($url);
            usleep(1_000_000); // jeda 1 detik, supaya tidak membebani server Setwan

            if ($html === null) {
                $this->warn("Gagal membaca: {$url}");
                $gagal++;
                continue;
            }

            if ($judul === null || $judul === '') {
                $judul = $this->judulDariHalaman($html)
                    ?? Str::title(str_replace(['-', '/'], ' ', $alamat));
            }

            $isi = $this->bacaIsi($html);
            if ($isi === '') {
                $isi = "Halaman ini berisi gambar atau dokumen. Informasi lengkap dapat dilihat di {$url}";
            }

            if ($dry) {
                $this->line('----------------------------------------');
                $this->line('Judul : ' . $judul);
                $this->line('URL   : ' . $url);
                $this->line('Isi   : ' . Str::limit($isi, 1500));
                continue;
            }

            $info = Informasi::where('sumber_url', $url)->first();
            $sudahAda = $info !== null;
            $info ??= new Informasi();

            // forceFill supaya tidak terhalang $fillable di model
            $info->forceFill([
                'kategori' => 'profil',
                'judul' => $judul,
                'isi' => $isi,
                'tanggal' => now()->toDateString(),
                'sumber_url' => $url,
                'gambar_url' => null,
            ])->save();

            $sudahAda ? $diperbarui++ : $baru++;
        }

        if (! $dry) {
            $this->info("Selesai. Baru: {$baru}, diperbarui: {$diperbarui}, gagal: {$gagal}.");
        }

        return self::SUCCESS;
    }

    private function ambil(string $url): ?string
    {
        try {
            $res = Http::timeout(20)
                ->withHeaders([
                    'User-Agent' => 'TanyaDiva-KP/1.0 (mahasiswa UNSIQ, KP di Sekretariat DPRD Wonosobo)',
                    'Accept-Language' => 'id',
                ])
                ->get($url);

            return $res->successful() ? $res->body() : null;
        } catch (\Throwable $e) {
            $this->warn('Gagal mengambil ' . $url . ': ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Judul otomatis untuk halaman seperti /cari-fraksi/8:
     * judul dari <h2> ("Fraksi Partai Nasdem-Perindo") + periode dari <h5> ("(2024-2029)").
     */
    private function judulDariHalaman(string $html): ?string
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();
        $xp = new \DOMXPath($dom);

        $judul = null;
        foreach ($xp->query('//h2') as $h2) {
            $t = $this->bersihkan($h2->textContent);
            if ($t !== '') {
                $judul = $t;
                break;
            }
        }
        if ($judul === null) {
            return null;
        }

        foreach ($xp->query('//h5') as $h5) {
            $t = $this->bersihkan($h5->textContent);
            if (preg_match('/^\(\d{4}\s*-\s*\d{4}\)$/', $t)) {
                return $judul . ' ' . $t;
            }
        }

        return $judul;
    }

    /**
     * Baca isi halaman: paragraf, daftar, dan baris tabel,
     * berhenti saat bertemu bagian footer ("Kantor").
     * Untuk halaman komisi/badan/fraksi, nama orang di bawah judul jabatan
     * (Ketua, Wakil Ketua, Sekretaris, Anggota) ikut diambil.
     */
    private function bacaIsi(string $html): string
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();
        $xp = new \DOMXPath($dom);

        // li yang mengandung link dianggap menu navigasi, jadi dilewati
        $query = '//p[not(ancestor::tr)]'
            . ' | //li[not(ancestor::tr) and not(.//a)]'
            . ' | //tr'
            . ' | //h1 | //h2 | //h3 | //h4 | //h5 | //h6';

        $baris = [];
        foreach ($xp->query($query) as $node) {
            $nama = $node->nodeName;

            if ($nama === 'h3' && stripos($node->textContent, 'Kantor') !== false) {
                break; // mulai footer
            }

            if ($nama === 'tr') {
                $sel = [];
                foreach ($xp->query('./th | ./td', $node) as $c) {
                    $t = $this->bersihkan($c->textContent);
                    if ($t !== '') {
                        $sel[] = $t;
                    }
                }
                $teks = implode(' | ', $sel);
            } else {
                $teks = $this->bersihkan($node->textContent);

                // judul jabatan (KETUA, WAKIL KETUA, dst.) => tambahkan nama orangnya
                if ($teks !== '' && $this->adalahJabatan($nama, $teks)) {
                    $orang = $this->namaSetelahJabatan($node);
                    if ($orang !== '') {
                        $teks .= ': ' . $orang;
                    }
                }

                if ($nama === 'li' && $teks !== '') {
                    $teks = '- ' . $teks;
                }
            }

            if ($teks !== '') {
                $baris[] = $teks;
            }
        }

        return implode("\n", $baris);
    }

    private function adalahJabatan(string $namaTag, string $teks): bool
    {
        return in_array($namaTag, ['h3', 'h4', 'h5', 'h6'], true)
            && preg_match('/^(ketua|wakil ketua|sekretaris|bendahara|anggota)(\s+[ivx0-9]+)?(\s*\/\s*(bukan\s+)?anggota)?$/iu', $teks) === 1;
    }

    /**
     * Cari nama orang untuk sebuah judul jabatan.
     * 1) teks tepat setelah heading, sampai bertemu heading lain;
     * 2) kalau kosong, teks di wadah heading itu dikurangi teks jabatannya.
     */
    private function namaSetelahJabatan(\DOMNode $heading): string
    {
        $jabatan = $this->bersihkan($heading->textContent);

        $teks = '';
        for ($n = $heading->nextSibling; $n !== null; $n = $n->nextSibling) {
            if ($n instanceof \DOMElement && preg_match('/^h[1-6]$/i', $n->nodeName)) {
                break;
            }
            $teks = $this->bersihkan($teks . ' ' . $n->textContent);
            if ($teks !== '') {
                break;
            }
        }
        if ($teks !== '' && mb_strlen($teks) <= 150) {
            return $teks;
        }

        $induk = $heading->parentNode;
        if ($induk instanceof \DOMElement) {
            $xp = new \DOMXPath($induk->ownerDocument);
            $jumlahHeading = $xp->query('.//h3 | .//h4 | .//h5 | .//h6', $induk)->length;

            if ($jumlahHeading === 1) {
                $sisa = trim(Str::replaceFirst($jabatan, '', $this->bersihkan($induk->textContent)));
                if ($sisa !== '' && mb_strlen($sisa) <= 150) {
                    return $sisa;
                }
            }
        }

        return '';
    }

    private function bersihkan(string $teks): string
    {
        return trim(preg_replace('/\s+/u', ' ', $teks));
    }
}