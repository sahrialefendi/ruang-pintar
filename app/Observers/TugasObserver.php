<?php

namespace App\Observers;

use App\Models\PendaftaranMataKuliah;
use App\Models\Tugas;
use App\Notifications\AktivitasPembelajaranNotification;

class TugasObserver
{
    /**
     * Dipanggil setelah tugas berhasil dibuat.
     */
    public function created(Tugas $tugas): void
    {
        $tugas->loadMissing('mataKuliah');

        $namaMataKuliah = $tugas->mataKuliah->nama_mk
            ?? 'Mata Kuliah';

        $pendaftaran = PendaftaranMataKuliah::query()
            ->with('mahasiswa.user')
            ->where('mata_kuliah_id', $tugas->mata_kuliah_id)
            ->where('status', 'diterima')
            ->get();

        foreach ($pendaftaran as $dataPendaftaran) {
            $user = $dataPendaftaran->mahasiswa?->user;

            if ($user) {
                $user->notify(
                    new AktivitasPembelajaranNotification(
                        'Tugas baru tersedia',
                        'Tugas "' . $tugas->judul
                            . '" telah ditambahkan pada mata kuliah '
                            . $namaMataKuliah . '.',
                        'tugas',
                        $tugas->id
                    )
                );
            }
        }
    }
}
