<?php

namespace App\Observers;

use App\Models\Materi;
use App\Models\PendaftaranMataKuliah;
use App\Notifications\AktivitasPembelajaranNotification;

class MateriObserver
{
    /**
     * Dipanggil setelah materi berhasil dibuat.
     */
    public function created(Materi $materi): void
    {
        $materi->loadMissing('mataKuliah');

        $namaMataKuliah = $materi->mataKuliah->nama_mk
            ?? 'Mata Kuliah';

        $pendaftaran = PendaftaranMataKuliah::query()
            ->with('mahasiswa.user')
            ->where('mata_kuliah_id', $materi->mata_kuliah_id)
            ->where('status', 'diterima')
            ->get();

        foreach ($pendaftaran as $dataPendaftaran) {
            $user = $dataPendaftaran->mahasiswa?->user;

            if ($user) {
                $user->notify(
                    new AktivitasPembelajaranNotification(
                        'Materi pembelajaran baru',
                        'Materi "' . $materi->judul
                            . '" telah ditambahkan pada mata kuliah '
                            . $namaMataKuliah . '.',
                        'materi',
                        $materi->id
                    )
                );
            }
        }
    }
}
