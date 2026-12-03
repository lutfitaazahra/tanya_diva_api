<?php

namespace App\Services;

use App\Models\Informasi;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class PushService
{
    public function __construct(private Messaging $messaging)
    {
    }

    /** Kirim notifikasi untuk satu berita baru. */
    public function kirimInformasi(Informasi $informasi): bool
    {
        return $this->kirim(
            'Pengumuman baru',
            Str::limit($informasi->judul, 100),
            ['informasi_id' => (string) $informasi->id]
        );
    }

    /** Kirim notifikasi ke semua pengguna yang subscribe topik "pengumuman". */
    public function kirim(string $judul, string $isi, array $data = []): bool
    {
        try {
            $pesan = CloudMessage::new()
                ->toTopic('pengumuman')
                ->withNotification(Notification::create($judul, $isi))
                ->withData($data)
                ->withAndroidConfig([
                    'notification' => ['channel_id' => 'pengumuman'],
                ]);

            $this->messaging->send($pesan);

            return true;
        } catch (\Throwable $e) {
            // Gagal kirim notif tidak boleh menggagalkan scraping.
            Log::warning('Gagal kirim notifikasi: ' . $e->getMessage());

            return false;
        }
    }
}