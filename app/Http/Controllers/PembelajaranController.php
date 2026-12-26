<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use App\Models\PendaftaranMataKuliah;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PembelajaranController extends Controller
{
    public function index(): View
    {
        $mahasiswa = $this->getMahasiswaLogin();

        $pendaftaran = PendaftaranMataKuliah::with('mataKuliah.dosen')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'diterima')
            ->latest()
            ->paginate(9);

        return view('pembelajaran.index', compact('pendaftaran'));
    }

    public function show(MataKuliah $mataKuliah): View
    {
        $mahasiswa = $this->getMahasiswaLogin();

        $terdaftar = PendaftaranMataKuliah::where('mahasiswa_id', $mahasiswa->id)
            ->where('mata_kuliah_id', $mataKuliah->id)
            ->where('status', 'diterima')
            ->exists();

        abort_unless($terdaftar, 403, 'Anda belum diterima pada mata kuliah ini.');

        $mataKuliah->load('dosen');

        $materi = Materi::where('mata_kuliah_id', $mataKuliah->id)
            ->where('status', 'publik')
            ->orderByDesc('tanggal_publikasi')
            ->get();

        $tugas = Tugas::where('mata_kuliah_id', $mataKuliah->id)
            ->where('status', 'aktif')
            ->orderBy('deadline')
            ->get();

        $pengumpulan = PengumpulanTugas::with('nilai')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('tugas_id', $tugas->pluck('id'))
            ->get()
            ->keyBy('tugas_id');

        return view('pembelajaran.show', compact(
            'mahasiswa',
            'mataKuliah',
            'materi',
            'tugas',
            'pengumpulan'
        ));
    }

    public function materi(Materi $materi): View
    {
        $mahasiswa = $this->getMahasiswaLogin();

        $terdaftar = PendaftaranMataKuliah::where('mahasiswa_id', $mahasiswa->id)
            ->where('mata_kuliah_id', $materi->mata_kuliah_id)
            ->where('status', 'diterima')
            ->exists();

        abort_unless($terdaftar, 403, 'Anda belum diterima pada mata kuliah ini.');
        abort_unless($materi->status === 'publik', 404, 'Materi belum dipublikasikan.');

        $materi->load('mataKuliah.dosen');

        return view('pembelajaran.materi', compact('materi'));
    }

    public function tugas(Tugas $tugas): View
    {
        $mahasiswa = $this->getMahasiswaLogin();

        $terdaftar = PendaftaranMataKuliah::where('mahasiswa_id', $mahasiswa->id)
            ->where('mata_kuliah_id', $tugas->mata_kuliah_id)
            ->where('status', 'diterima')
            ->exists();

        abort_unless($terdaftar, 403, 'Anda belum diterima pada mata kuliah ini.');
        abort_unless($tugas->status === 'aktif', 404, 'Tugas belum diaktifkan.');

        $tugas->load('mataKuliah.dosen');

        $pengumpulan = PengumpulanTugas::with('nilai')
            ->where('tugas_id', $tugas->id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->first();

        return view('pembelajaran.tugas', compact('tugas', 'pengumpulan'));
    }

    private function getMahasiswaLogin(): Mahasiswa
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'mahasiswa',
            403,
            'Halaman ini hanya dapat diakses oleh mahasiswa.'
        );

        return Mahasiswa::where('user_id', Auth::id())->firstOrFail();
    }
}