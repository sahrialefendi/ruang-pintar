<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\PendaftaranMataKuliah;
use App\Models\PengumpulanTugas;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Halaman utama laporan Admin.
     */
    public function admin(Request $request): View
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $query = PengumpulanTugas::with([
            'mahasiswa',
            'tugas.mataKuliah',
            'nilai',
        ]);

        if ($request->filled('mata_kuliah_id')) {
            $query->whereHas('tugas', function ($q) use ($request) {
                $q->where('mata_kuliah_id', $request->mata_kuliah_id);
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_pengumpulan',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'tanggal_pengumpulan',
                '<=',
                $request->tanggal_selesai
            );
        }

        $pengumpulan = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $mataKuliah = MataKuliah::orderBy('nama_mk')->get();

        $totalMahasiswa = Mahasiswa::count();
        $totalDosen = Dosen::count();
        $totalMataKuliah = MataKuliah::count();
        $totalPendaftaran = PendaftaranMataKuliah::count();
        $totalPengumpulan = PengumpulanTugas::count();
        $totalPenilaian = Nilai::count();

        return view('laporan.admin', compact(
            'pengumpulan',
            'mataKuliah',
            'totalMahasiswa',
            'totalDosen',
            'totalMataKuliah',
            'totalPendaftaran',
            'totalPengumpulan',
            'totalPenilaian'
        ));
    }

    /**
     * Laporan aktivitas pembelajaran Dosen.
     */
    public function dosen(): View
    {
        abort_unless(Auth::user()->role === 'dosen', 403);

        $dosen = Dosen::where('user_id', Auth::id())
            ->firstOrFail();

        $mataKuliah = MataKuliah::where('dosen_id', $dosen->id)
            ->withCount([
                'materi',
                'tugas',
            ])
            ->get();

        $mataKuliahIds = $mataKuliah->pluck('id');

        $pengumpulan = PengumpulanTugas::with([
            'mahasiswa',
            'tugas.mataKuliah',
            'nilai',
        ])
            ->whereHas('tugas', function ($query) use ($mataKuliahIds) {
                $query->whereIn('mata_kuliah_id', $mataKuliahIds);
            })
            ->latest()
            ->paginate(15);

        $totalMahasiswa = PendaftaranMataKuliah::whereIn(
            'mata_kuliah_id',
            $mataKuliahIds
        )
            ->where('status', 'diterima')
            ->distinct()
            ->count('mahasiswa_id');

        $totalPengumpulan = PengumpulanTugas::whereHas(
            'tugas',
            function ($query) use ($mataKuliahIds) {
                $query->whereIn('mata_kuliah_id', $mataKuliahIds);
            }
        )->count();

        $totalPenilaian = Nilai::where('dosen_id', $dosen->id)
            ->count();

        return view('laporan.dosen', compact(
            'dosen',
            'mataKuliah',
            'pengumpulan',
            'totalMahasiswa',
            'totalPengumpulan',
            'totalPenilaian'
        ));
    }

    /**
     * Laporan nilai satu mahasiswa untuk Admin.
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

        return view('laporan.nilai-mahasiswa', compact(
            'mahasiswa',
            'nilai',
            'rataRata'
        ));
    }

    /**
     * Rekap pembelajaran satu mata kuliah.
     */
    public function rekapMataKuliah(MataKuliah $mataKuliah): View
    {
        $role = Auth::user()->role;

        if ($role === 'dosen') {
            $dosen = Dosen::where('user_id', Auth::id())
                ->firstOrFail();

            abort_unless($mataKuliah->dosen_id === $dosen->id, 403);
        } elseif ($role !== 'admin') {
            abort(403);
        }

        $pendaftaran = PendaftaranMataKuliah::with('mahasiswa')
            ->where('mata_kuliah_id', $mataKuliah->id)
            ->where('status', 'diterima')
            ->get();

        $pengumpulan = PengumpulanTugas::with([
            'mahasiswa',
            'tugas',
            'nilai',
        ])
            ->whereHas('tugas', function ($query) use ($mataKuliah) {
                $query->where('mata_kuliah_id', $mataKuliah->id);
            })
            ->get();

        return view('laporan.rekap-mata-kuliah', compact(
            'mataKuliah',
            'pendaftaran',
            'pengumpulan'
        ));
    }
}
