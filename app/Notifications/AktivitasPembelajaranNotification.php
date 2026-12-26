<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AktivitasPembelajaranNotification extends Notification
{
    use Queueable;

    protected string $judul;
    protected string $pesan;
    protected string $jenis;
    protected ?int $referensiId;

    public function __construct(
        string $judul,
        string $pesan,
        string $jenis = 'pembelajaran',
        ?int $referensiId = null
    ) {
        $this->judul = $judul;
        $this->pesan = $pesan;
        $this->jenis = $jenis;
        $this->referensiId = $referensiId;
    }

    /**
     * Notifikasi disimpan ke database.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data yang disimpan pada tabel notifications.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'jenis' => $this->jenis,
            'referensi_id' => $this->referensiId,
            'dibaca' => false,
            'waktu' => now()->toDateTimeString(),
        ];
    }
}
