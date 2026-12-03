<?php

namespace App\Console\Commands;

use App\Models\Informasi;
use App\Services\PushService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AmbilBeritaSetwan extends Command
{
    protected $signature = 'setwan:ambil
        {--halaman=1 : Jumlah halaman daftar berita yang dibaca}
        {--limit=0 : Batasi jumlah berita yang diproses (0 = semua)}
        {--dry : Hanya tampilkan hasil, tidak disimpan ke database}
        {--tanpa-notif : Jangan kirim notifikasi push untuk berita baru}';

    protected $description = 'Ambil berita terbaru dari website resmi Setwan DPRD Wonosobo';

    private const BASE = 'https://setwan.wonosobokab.go.id';

    private const BULAN = [
        'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
        'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
        'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
    ];

    public function handle(PushService $push): int
    {
        $halaman = max(1, (int) $this->option('halaman'));
        $limit = (int) $this->option('limit');
        $dry = (bool) $this->option('dry');
        $kirimNotif = ! $this->option('tanpa-notif');

        // 1) Kumpulkan link berita dari halaman daftar
        $urls = [];
        for ($p = 1; $p <= $halaman; $p++) {
            $alamat = self::BASE . '/list-berita' . ($p > 1 ? "?page={$p}" : '');
            $html = $this->ambil($alamat);

            if ($html === null) {
                $this->warn("Halaman daftar {$p} gagal dibaca.");
                continue;
            }

            foreach ($this->cariLink($html) as $u) {
                $urls[$u] = true;
            }
            usleep(1_000_000); // jeda 1 detik, supaya tidak membebani server Setwan
        }

        $urls = array_keys($urls);
        if ($limit > 0) {
            $urls = array_slice($urls, 0, $limit);
        }

        $this->info('Ditemukan ' . count($urls) . ' berita.');

        // 2) Baca tiap berita
        $baru = 0;
        $diperbarui = 0;
        $gagal = 0;
        $notifTerkirim = 0;

        foreach ($urls as $url) {
            $html = $this->ambil($url);
            usleep(1_000_000);

            $data = $html ? $this->bacaDetail($html) : null;
            if ($data === null) {
                $this->warn("Gagal membaca: {$url}");
                $gagal++;
                continue;
            }

            if ($dry) {
                $this->line('----------------------------------------');
                $this->line('Judul    : ' . $data['judul']);
                $this->line('Tanggal  : ' . $data['tanggal']);
                $this->line('Kategori : ' . ($data['kategori'] ?? '-'));
                $this->line('Gambar   : ' . ($data['gambar'] ?? '-'));
                $this->line('Isi      : ' . Str::limit($data['isi'], 200));
                continue;
            }

            $info = Informasi::where('sumber_url', $url)->first();
            $sudahAda = $info !== null;
            $info ??= new Informasi();

            // forceFill supaya tidak terhalang $fillable di model
            $info->forceFill([
                'kategori' => 'pengumuman',
                'judul' => $data['judul'],
                'isi' => $data['isi'],
                'tanggal' => $data['tanggal'],
                'sumber_url' => $url,
                'gambar_url' => $data['gambar'],
            ])->save();

            if ($sudahAda) {
                $diperbarui++;
                continue;
            }

            $baru++;

            // Notifikasi push hanya untuk berita yang benar-benar baru
            if ($kirimNotif) {
                if ($push->kirimInformasi($info)) {
                    $notifTerkirim++;
                } else {
                    $this->warn("Notifikasi gagal dikirim untuk: {$info->judul}");
                }
            }
        }

        if (! $dry) {
            $this->info("Selesai. Baru: {$baru}, diperbarui: {$diperbarui}, gagal: {$gagal}, notifikasi terkirim: {$notifTerkirim}.");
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

    /** Ambil semua link /berita/detail/... dari halaman daftar */
    private function cariLink(string $html): array
    {
        preg_match_all('#/berita/detail/([a-z0-9\-]+)#i', $html, $m);

        return collect($m[1])
            ->unique()
            ->map(fn ($slug) => self::BASE . '/berita/detail/' . $slug)
            ->values()
            ->all();
    }

    /** Baca judul, tanggal, isi, kategori, dan gambar dari halaman detail */
    private function bacaDetail(string $html): ?array
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();
        $xp = new \DOMXPath($dom);

        // Baris meta, contoh: "HUMAS SETWAN | Selasa, 6 Oktober 2026"
        $meta = null;
        foreach ($xp->query('//h6') as $h6) {
            if ($this->cariTanggal($h6->textContent)) {
                $meta = $h6;
                break;
            }
        }
        if (! $meta) {
            return null;
        }

        $tanggal = $this->cariTanggal($meta->textContent);

        $judulNode = $xp->query('following::h4[1]', $meta)->item(0);
        if (! $judulNode) {
            return null;
        }
        $judul = $this->bersihkan($judulNode->textContent);

        // Paragraf isi: semua <p> setelah judul, berhenti di judul bagian berikutnya (<h3>)
        $paragraf = [];
        foreach ($xp->query('following::*[self::p or self::h3]', $judulNode) as $node) {
            if ($node->nodeName === 'h3') {
                break;
            }
            $teks = $this->bersihkan($node->textContent);
            if ($teks !== '') {
                $paragraf[] = $teks;
            }
        }
        $isi = implode("\n\n", $paragraf);

        $kategoriNode = $xp->query('following::a[contains(@href,"list-kategori")][1]', $meta)->item(0);
        $kategori = $kategoriNode ? $this->bersihkan($kategoriNode->textContent) : null;

        $gambarNode = $xp->query('//img[contains(@src,"show-picture")]')->item(0);
        $gambar = $gambarNode ? $gambarNode->getAttribute('src') : null;

        if ($judul === '') {
            return null;
        }

        if ($isi === '') {
            $isi = 'Informasi lengkap berupa gambar atau dokumen dapat dilihat di website resmi Setwan DPRD Wonosobo.';
        }

        return [
            'judul' => $judul,
            'isi' => $isi,
            'tanggal' => $tanggal,
            'kategori' => $kategori,
            'gambar' => $gambar,
        ];
    }

    /** Cari tanggal berbahasa Indonesia, hasil: "2026-10-06" atau null */
    private function cariTanggal(string $teks): ?string
    {
        $pola = '/(\d{1,2})\s+(' . implode('|', array_keys(self::BULAN)) . ')\s+(\d{4})/i';

        if (! preg_match($pola, $teks, $m)) {
            return null;
        }

        return Carbon::create((int) $m[3], self::BULAN[strtolower($m[2])], (int) $m[1])->toDateString();
    }

    private function bersihkan(string $teks): string
    {
        return trim(preg_replace('/\s+/u', ' ', $teks));
    }
}