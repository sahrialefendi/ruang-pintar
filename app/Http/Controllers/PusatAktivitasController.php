<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use App\Models\PendaftaranMataKuliah;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PusatAktivitasController extends Controller
{
    /**
     * Menampilkan aktivitas terbaru berdasarkan role.
     */
    public function index(): View
    {
        $user = Auth::user();

        $materi = collect();
        $tugas = collect();
        $pengumpulan = collect();

        if ($user->role === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', $user->id)
                ->firstOrFail();

            $mataKuliahIds = PendaftaranMataKuliah::where(
                'mahasiswa_id',
                $mahasiswa->id
            )
                ->where('status', 'diterima')
                ->pluck('mata_kuliah_id');

            $materi = Materi::with('mataKuliah')
                ->whereIn('mata_kuliah_id', $mataKuliahIds)
                ->where('status', 'aktif')
                ->latest()
                ->take(8)
                ->get();

            $tugas = Tugas::with('mataKuliah')
    ->whereIn('mata_kuliah_id', $mataKuliahIds)
    ->where('status', 'aktif')
    ->latest()
    ->take(8)
    ->get();


            $pengumpulan = PengumpulanTugas::with([
                'tugas.mataKuliah',
                'nilai',
            ])
                ->where('mahasiswa_id', $mahasiswa->id)
                ->latest()
                ->take(8)
                ->get();
        } elseif ($user->role === 'dosen') {
            $dosen = Dosen::where('user_id', $user->id)
                ->firstOrFail();

            $materi = Materi::with('mataKuliah')
                ->whereHas('mataKuliah', function ($query) use ($dosen) {
                    $query->where('dosen_id', $dosen->id);
                })
                ->latest()
                ->take(8)
                ->get();

            $tugas = Tugas::with('mataKuliah')
                ->whereHas('mataKuliah', function ($query) use ($dosen) {
                    $query->where('dosen_id', $dosen->id);
                })
                ->latest()
                ->take(8)
                ->get();

            $pengumpulan = PengumpulanTugas::with([
                'mahasiswa',
                'tugas.mataKuliah',
                'nilai',
            ])
                ->whereHas('tugas.mataKuliah', function ($query) use ($dosen) {
                    $query->where('dosen_id', $dosen->id);
                })
                ->latest()
                ->take(8)
                ->get();
        } elseif ($user->role === 'admin') {
            $materi = Materi::with('mataKuliah')
                ->latest()
                ->take(8)
                ->get();

            $tugas = Tugas::with('mataKuliah')
                ->latest()
                ->take(8)
                ->get();

            $pengumpulan = PengumpulanTugas::with([
                'mahasiswa',
                'tugas.mataKuliah',
                'nilai',
            ])
                ->latest()
                ->take(8)
                ->get();
        } else {
            abort(403);
        }

        return view('aktivitas.notifikasi', compact(
            'materi',
            'tugas',
            'pengumpulan'
        ));
    }
}
