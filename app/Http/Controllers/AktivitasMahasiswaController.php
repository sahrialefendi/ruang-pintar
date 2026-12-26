<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\PendaftaranMataKuliah;
use App\Models\Materi;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AktivitasMahasiswaController extends Controller
{
    /**
     * Menampilkan ringkasan aktivitas mahasiswa.
     */
    public function index(): View
    {
        $mahasiswa = $this->getMahasiswaLogin();

        $pendaftaran = PendaftaranMataKuliah::with('mataKuliah.dosen')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'diterima')
            ->get();

        $mataKuliahIds = $pendaftaran->pluck('mata_kuliah_id');

        $totalMateri = Materi::whereIn(
            'mata_kuliah_id',
            $mataKuliahIds
        )
            ->where('status', 'publik')
            ->count();

        $pengumpulan = PengumpulanTugas::with([
            'tugas.mataKuliah',
            'nilai',
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->paginate(10);

        $totalDikumpulkan = PengumpulanTugas::where(
            'mahasiswa_id',
            $mahasiswa->id
        )->count();

        $totalDinilai = PengumpulanTugas::where(
            'mahasiswa_id',
            $mahasiswa->id
        )
            ->whereHas('nilai')
            ->count();

        return view('aktivitas-mahasiswa.index', compact(
            'mahasiswa',
            'pendaftaran',
            'totalMateri',
            'pengumpulan',
            'totalDikumpulkan',
            'totalDinilai'
        ));
    }

    /**
     * Menampilkan detail aktivitas mahasiswa.
     */
    public function show(PengumpulanTugas $pengumpulan): View
    {
        $mahasiswa = $this->getMahasiswaLogin();

        abort_unless(
            $pengumpulan->mahasiswa_id === $mahasiswa->id,
            403
        );

        $pengumpulan->load([
            'tugas.mataKuliah.dosen',
            'nilai.dosen',
        ]);

        return view('aktivitas-mahasiswa.detail', compact('pengumpulan'));
    }

    private function getMahasiswaLogin(): Mahasiswa
    {
        abort_unless(
            Auth::user()->role === 'mahasiswa',
            403
        );

        return Mahasiswa::where('user_id', Auth::id())
            ->firstOrFail();
    }
}
