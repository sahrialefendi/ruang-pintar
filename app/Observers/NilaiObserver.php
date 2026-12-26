<?php

namespace App\Observers;

use App\Models\Nilai;
use App\Notifications\AktivitasPembelajaranNotification;

class NilaiObserver
{
    /**
     * Dipanggil setelah nilai baru dibuat.
     */
    public function created(Nilai $nilai): void
    {
        $this->kirimNotifikasiNilai($nilai, 'Nilai tugas telah diberikan');
    }

    /**
     * Dipanggil setelah nilai diperbarui.
     */
    public function updated(Nilai $nilai): void
    {
        if ($nilai->wasChanged(['nilai', 'feedback'])) {
            $this->kirimNotifikasiNilai($nilai, 'Nilai tugas telah diperbarui');
        }
    }

    /**
     * Mengirim notifikasi kepada mahasiswa pemilik pengumpulan.
     */
    private function kirimNotifikasiNilai(
        Nilai $nilai,
        string $judulNotifikasi
    ): void {
        $nilai->loadMissing([
            'pengumpulanTugas.mahasiswa.user',
            'pengumpulanTugas.tugas',
        ]);

        $pengumpulan = $nilai->pengumpulanTugas;

        if (!$pengumpulan) {
            return;
        }

        $mahasiswa = $pengumpulan->mahasiswa;
        $user = $mahasiswa?->user;

        if (!$user) {
            return;
        }

        $namaTugas = $pengumpulan->tugas->judul
            ?? 'Tugas';

        $user->notify(
            new AktivitasPembelajaranNotification(
                $judulNotifikasi,
                'Nilai untuk tugas "' . $namaTugas
                    . '" sudah tersedia. Silakan periksa halaman nilai.',
                'nilai',
                $nilai->id
            )
        );
    }
}
