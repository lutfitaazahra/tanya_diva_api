<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\ChatMessage;
use App\Models\Dapil;
use App\Models\Fraksi;
use App\Models\Informasi;
use App\Models\Komisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function tanya(Request $request)
    {
        $request->validate(['pesan' => 'required|string|max:300']);
        $pesan = trim($request->pesan);
        $userId = $request->user()->id;
        $namaUser = (string) $request->user()->nama;

        // Utama: dijawab AI. Kalau gagal (limit/error/tanpa internet), pakai jawaban kata kunci.
        $jawaban = $this->tanyaAi($pesan, $namaUser) ?? $this->jawab(strtolower($pesan));

        // Simpan riwayat chat (pertanyaan dulu, baru jawaban, supaya urutan id benar)
        ChatMessage::create([
            'user_id' => $userId,
            'role' => 'user',
            'message' => $pesan,
        ]);
        ChatMessage::create([
            'user_id' => $userId,
            'role' => 'bot',
            'message' => $jawaban,
        ]);

        return response()->json(['jawaban' => $jawaban]);
    }

    // ------------------------------------------------------------------
    // AI (Gemini)
    // ------------------------------------------------------------------

    private function tanyaAi(string $pesan, string $namaUser = ''): ?string
    {
        $apiKey = config('services.gemini.key');
        if (! $apiKey) {
            return null;
        }

        $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

        try {
            $response = Http::timeout(30)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                    'systemInstruction' => [
                        'parts' => [['text' => $this->petunjukAi($namaUser)]],
                    ],
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $pesan]]],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 2048,
                    ],
                ]);

            if ($response->failed()) {
                Log::warning('Gemini gagal: ' . $response->status() . ' ' . $response->body());
                return null;
            }

            $parts = data_get($response->json(), 'candidates.0.content.parts', []);
            $teks = collect($parts)->pluck('text')->filter()->implode('');

            return trim($teks) !== '' ? trim($teks) : null;
        } catch (\Throwable $e) {
            Log::warning('Gemini error: ' . $e->getMessage());
            return null;
        }
    }

    private function petunjukAi(string $namaUser = ''): string
    {
        $infoUser = $namaUser !== ''
            ? "Nama pengguna yang sedang bertanya: {$namaUser}.\n"
            : '';

        return "Kamu adalah Tanya DIVA, asisten informasi internal DPRD Kabupaten Wonosobo.\n"
            . "Pengguna aplikasi adalah anggota DPRD atau staf Sekretariat DPRD.\n"
            . $infoUser . "\n"
            . "ATURAN:\n"
            . "- Jawab dalam bahasa Indonesia yang sopan, ramah, dan singkat.\n"
            . "- Jenis kelamin pengguna tidak diketahui. JANGAN memakai sapaan Bapak, Ibu, Pak, Bu, atau Bapak/Ibu. Kalau perlu menyapa, pakai nama pengguna saja tanpa gelar, atau langsung jawab tanpa sapaan.\n"
            . "- Jawab HANYA berdasarkan DATA di bawah. Jangan mengarang nama, jabatan, atau informasi apa pun.\n"
            . "- Kalau informasinya tidak ada di data, katakan belum ada datanya.\n"
            . "- Kalau pertanyaan di luar topik DPRD Wonosobo, tolak dengan sopan dan arahkan ke topik fraksi, komisi, dapil, anggota, pengumuman, atau profil Sekretariat DPRD.\n"
            . "- Jangan pakai format markdown (tanpa tanda bintang atau pagar). Untuk daftar, pakai tanda '-' di awal baris.\n\n"
            . "DATA:\n" . $this->bangunKonteks();
    }

    private function bangunKonteks(): string
    {
        $anggota = Anggota::with(['fraksi', 'dapil', 'komisi'])->orderBy('nama')->get();

        $barisAnggota = $anggota->map(function ($a) {
            return '- ' . $a->nama
                . ' | Jabatan: ' . ($a->jabatan ?? '-')
                . ' | Fraksi: ' . ($a->fraksi->nama ?? '-')
                . ' (' . ($a->jabatan_fraksi ?? 'Anggota') . ')'
                . ' | Dapil: ' . ($a->dapil->nama ?? '-')
                . ' | Komisi: ' . ($a->komisi->nama ?? '-');
        })->implode("\n");

        $fraksi = Fraksi::orderBy('nama')->pluck('nama')->map(fn ($n) => "- {$n}")->implode("\n");
        $komisi = Komisi::orderBy('nama')->pluck('nama')->map(fn ($n) => "- {$n}")->implode("\n");

        $dapil = Dapil::orderBy('nama')->get()
            ->map(fn ($d) => "- {$d->nama}" . ($d->wilayah ? ": {$d->wilayah}" : ''))
            ->implode("\n");

        $pengumuman = Informasi::whereIn('kategori', ['pengumuman', 'agenda'])
            ->orderByDesc('tanggal')->take(40)->get()
            ->map(fn ($i) => "- {$i->tanggal->format('d-m-Y')} | {$i->kategori} | {$i->judul}: " . Str::limit(strip_tags($i->isi), 500))
            ->implode("\n");

        $profil = Informasi::where('kategori', 'profil')->orderBy('id')->get()
            ->map(fn ($i) => "Halaman: {$i->judul}\n" . Str::limit(strip_tags($i->isi), 6000))
            ->implode("\n\n");

        return "[ANGGOTA DPRD]\n" . ($barisAnggota ?: '(belum ada data)') . "\n\n"
            . "[FRAKSI]\n" . ($fraksi ?: '(belum ada data)') . "\n\n"
            . "[KOMISI]\n" . ($komisi ?: '(belum ada data)') . "\n\n"
            . "[DAPIL]\n" . ($dapil ?: '(belum ada data)') . "\n\n"
            . "[PENGUMUMAN DAN AGENDA TERBARU]\n" . ($pengumuman ?: '(belum ada pengumuman)') . "\n\n"
            . "[PROFIL SEKRETARIAT DPRD]\n" . ($profil ?: '(belum ada data)');
    }

    // ------------------------------------------------------------------
    // Cadangan: jawaban berbasis kata kunci (dipakai kalau AI gagal)
    // ------------------------------------------------------------------

    private function jawab(string $pesan): string
    {
        foreach (Fraksi::all() as $f) {
            if (str_contains($pesan, strtolower($f->nama))) {
                $list = $this->urutJabatanFraksi(Anggota::where('fraksi_id', $f->id)->get());

                if ($list->isEmpty()) {
                    return "Anggota {$f->nama}: belum ada data.";
                }

                $baris = $list->map(fn ($a) => $this->barisFraksi($a))->implode("\n");
                return "Anggota {$f->nama}:\n{$baris}";
            }
        }

        foreach (Komisi::all() as $k) {
            if (str_contains($pesan, strtolower($k->nama))) {
                $list = Anggota::where('komisi_id', $k->id)->get();
                return $this->daftarAnggota("Anggota {$k->nama}", $list);
            }
        }

        foreach (Dapil::all() as $d) {
            if (str_contains($pesan, strtolower($d->nama))) {
                $list = Anggota::where('dapil_id', $d->id)->get();
                $wilayah = $d->wilayah ? "\nWilayah: {$d->wilayah}" : '';
                return $this->daftarAnggota("Anggota {$d->nama}", $list) . $wilayah;
            }
        }

        foreach (Anggota::with(['fraksi', 'dapil', 'komisi'])->get() as $a) {
            if (str_contains($pesan, strtolower($a->nama))) {
                return "{$a->nama}\n"
                    . "Jabatan: {$a->jabatan}\n"
                    . 'Fraksi: ' . ($a->fraksi->nama ?? '-') . "\n"
                    . 'Dapil: ' . ($a->dapil->nama ?? '-') . "\n"
                    . 'Komisi: ' . ($a->komisi->nama ?? '-');
            }
        }

        if (str_contains($pesan, 'pengumuman') || str_contains($pesan, 'informasi') || str_contains($pesan, 'terbaru')) {
            return $this->daftarInformasi('Pengumuman terbaru', 'pengumuman');
        }

        if (str_contains($pesan, 'fraksi')) {
            return $this->daftarSemuaFraksi();
        }

        if (str_contains($pesan, 'komisi')) {
            return "Daftar komisi:\n" . $this->daftarNama(Komisi::orderBy('nama')->pluck('nama'));
        }

        if (str_contains($pesan, 'dapil') || str_contains($pesan, 'daerah pemilihan')) {
            return "Daftar dapil:\n" . $this->daftarNama(Dapil::orderBy('nama')->pluck('nama'));
        }

        if (str_contains($pesan, 'anggota')) {
            return $this->daftarAnggota('Daftar anggota DPRD', Anggota::orderBy('nama')->get());
        }

        return 'Maaf, aku belum paham pertanyaannya. Coba tanyakan tentang fraksi, komisi, dapil, anggota, atau pengumuman.';
    }

    private function daftarSemuaFraksi(): string
    {
        $semua = Fraksi::orderBy('nama')->get();

        if ($semua->isEmpty()) {
            return 'Daftar fraksi: belum ada data.';
        }

        $blok = $semua->map(function ($f) {
            $anggota = $this->urutJabatanFraksi(Anggota::where('fraksi_id', $f->id)->get());
            $isi = $anggota->isEmpty()
                ? '(belum ada data)'
                : $anggota->map(fn ($a) => $this->barisFraksi($a))->implode("\n");

            return "{$f->nama} ({$anggota->count()} anggota):\n{$isi}";
        });

        return "Daftar fraksi:\n\n" . $blok->implode("\n\n");
    }

    private function urutJabatanFraksi($anggota)
    {
        $urutan = ['Ketua' => 0, 'Wakil Ketua' => 1, 'Sekretaris' => 2, 'Anggota' => 3];

        return $anggota
            ->sortBy(fn ($a) => ($urutan[$a->jabatan_fraksi] ?? 4) . '-' . $a->nama)
            ->values();
    }

    private function barisFraksi($a): string
    {
        return "- {$a->nama} (" . ($a->jabatan_fraksi ?? 'Anggota') . ')';
    }

    private function daftarAnggota(string $judul, $list): string
    {
        if ($list->isEmpty()) {
            return "{$judul}: belum ada data.";
        }

        $baris = $list->map(fn ($a) => "- {$a->nama} ({$a->jabatan})")->implode("\n");
        return "{$judul}:\n{$baris}";
    }

    private function daftarNama($koleksi): string
    {
        return $koleksi->isEmpty()
            ? 'Belum ada data.'
            : $koleksi->map(fn ($n) => "- {$n}")->implode("\n");
    }

    private function daftarInformasi(string $judul, string $kategori): string
    {
        $list = Informasi::where('kategori', $kategori)->orderByDesc('tanggal')->take(5)->get();

        if ($list->isEmpty()) {
            return "{$judul}: belum ada data.";
        }

        $baris = $list->map(fn ($i) => "- {$i->tanggal->format('d-m-Y')}: {$i->judul}")->implode("\n");
        return "{$judul}:\n{$baris}";
    }
}