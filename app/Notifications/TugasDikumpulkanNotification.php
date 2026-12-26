<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TugasDikumpulkanNotification extends Notification
{
    use Queueable;

    protected string $judul;
    protected string $pesan;
    protected int $pengumpulanId;
    protected int $tugasId;

    public function __construct(
        string $judul,
        string $pesan,
        int $pengumpulanId,
        int $tugasId
    ) {
        $this->judul = $judul;
        $this->pesan = $pesan;
        $this->pengumpulanId = $pengumpulanId;
        $this->tugasId = $tugasId;
    }

    /**
     * Notifikasi disimpan ke database.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data notifikasi yang disimpan.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'jenis' => 'pengumpulan_tugas',
            'pengumpulan_id' => $this->pengumpulanId,
            'tugas_id' => $this->tugasId,
            'dibaca' => false,
            'waktu' => now()->toDateTimeString(),
        ];
    }
}
