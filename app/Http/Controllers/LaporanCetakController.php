<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\PengumpulanTugas;
use App\Models\Nilai;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LaporanCetakController extends Controller
{
    /**
     * Cetak seluruh laporan pengumpulan tugas.
     */
    public function pengumpulan(): View
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $pengumpulan = PengumpulanTugas::with([
            'mahasiswa',
            'tugas.mataKuliah',
            'nilai',
        ])
            ->latest()
            ->get();

        return view('laporan.cetak.pengumpulan', compact('pengumpulan'));
    }

    /**
     * Cetak laporan nilai mahasiswa.
     */
    public function nilaiMahasiswa(Mahasiswa $mahasiswa): View
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $mahasiswa->load('user');

        $nilai = Nilai::with([
            'pengumpulanTugas.tugas.mataKuliah',
            'dosen',
        ])
            ->whereHas('pengumpulanTugas', function ($query) use ($mahasiswa) {
                $query->where('mahasiswa_id', $mahasiswa->id);
            })
            ->latest()
            ->get();

        $rataRata = $nilai->avg('nilai');

        return view('laporan.cetak.nilai-mahasiswa', compact(
            'mahasiswa',
            'nilai',
            'rataRata'
        ));
    }

    /**
     * Cetak rekap mata kuliah.
     */
    public function rekapMataKuliah(MataKuliah $mataKuliah): View
    {
        $role = Auth::user()->role;

        if ($role === 'dosen') {
            $dosen = Dosen::where('user_id', Auth::id())
                ->firstOrFail();

            abort_unless($mataKuliah->dosen_id === $dosen->id, 403);
        } else {
            abort_unless($role === 'admin', 403);
        }

        $mataKuliah->load('dosen');

        $pengumpulan = PengumpulanTugas::with([
            'mahasiswa',
            'tugas',
            'nilai',
        ])
            ->whereHas('tugas', function ($query) use ($mataKuliah) {
                $query->where('mata_kuliah_id', $mataKuliah->id);
            })
            ->get();

        return view('laporan.cetak.rekap-mata-kuliah', compact(
            'mataKuliah',
            'pengumpulan'
        ));
    }
}
