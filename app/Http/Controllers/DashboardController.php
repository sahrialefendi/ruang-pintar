<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Materi;
use App\Models\Nilai;
use App\Models\PengumpulanTugas;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Mengarahkan pengguna ke dashboard sesuai peran.
     */
    public function index()
    {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('dashboard.admin'),
            'dosen' => redirect()->route('dashboard.dosen'),
            'mahasiswa' => redirect()->route('dashboard.mahasiswa'),
            default => abort(403, 'Peran pengguna tidak dikenali.'),
        };
    }

    /**
     * Dashboard administrator.
     */
    public function admin()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalDosen = Dosen::count();
        $totalMataKuliah = MataKuliah::count();
        $totalTugas = Tugas::count();
        $totalPengumpulan = PengumpulanTugas::count();

        $belumDinilai = PengumpulanTugas::whereDoesntHave('nilai')
            ->count();

        return view('dashboard.admin', compact(
            'totalMahasiswa',
            'totalDosen',
            'totalMataKuliah',
            'totalTugas',
            'totalPengumpulan',
            'belumDinilai'
        ));
    }

    /**
     * Dashboard dosen.
     */
    public function dosen()
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        abort_unless($dosen, 403, 'Profil dosen belum tersedia.');

        $mataKuliah = MataKuliah::where('dosen_id', $dosen->id)
            ->with('dosen')
            ->withCount('pendaftaranMataKuliah')
            ->orderBy('nama_mk')
            ->get();

        $idMataKuliah = $mataKuliah->pluck('id');

        $totalMataKuliah = $mataKuliah->count();

        $totalMahasiswa = \DB::table('pendaftaran_mata_kuliah')
            ->whereIn('mata_kuliah_id', $idMataKuliah)
            ->where('status', 'diterima')
            ->distinct('mahasiswa_id')
            ->count('mahasiswa_id');

        $totalMateri = Materi::whereIn('mata_kuliah_id', $idMataKuliah)
            ->count();

        $totalTugas = Tugas::whereIn('mata_kuliah_id', $idMataKuliah)
            ->count();

        $totalPengumpulan = PengumpulanTugas::whereHas(
            'tugas',
            function ($query) use ($idMataKuliah) {
                $query->whereIn('mata_kuliah_id', $idMataKuliah);
            }
        )->count();

        $belumDinilai = PengumpulanTugas::whereHas(
            'tugas',
            function ($query) use ($idMataKuliah) {
                $query->whereIn('mata_kuliah_id', $idMataKuliah);
            }
        )->whereDoesntHave('nilai')->count();

        return view('dashboard.dosen', compact(
            'mataKuliah',
            'totalMataKuliah',
            'totalMahasiswa',
            'totalMateri',
            'totalTugas',
            'totalPengumpulan',
            'belumDinilai'
        ));
    }

    /**
     * Dashboard mahasiswa.
     */
    public function mahasiswa()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        abort_unless($mahasiswa, 403, 'Profil mahasiswa belum tersedia.');

        $idMataKuliah = $mahasiswa->pendaftaranMataKuliah()
            ->where('status', 'diterima')
            ->pluck('mata_kuliah_id');

        $totalMataKuliah = $idMataKuliah->count();

        $totalMateri = Materi::whereIn('mata_kuliah_id', $idMataKuliah)
            ->where('status', 'publik')
            ->count();

        $totalTugas = Tugas::whereIn('mata_kuliah_id', $idMataKuliah)
            ->where('status', 'aktif')
            ->count();

        $totalPengumpulan = PengumpulanTugas::where(
            'mahasiswa_id',
            $mahasiswa->id
        )->whereHas('tugas', function ($query) use ($idMataKuliah) {
            $query->whereIn('mata_kuliah_id', $idMataKuliah);
        })->count();

        $totalNilai = Nilai::whereHas(
            'pengumpulanTugas',
            function ($query) use ($mahasiswa) {
                $query->where('mahasiswa_id', $mahasiswa->id);
            }
        )->count();

        $tugasTerbaru = Tugas::with('mataKuliah')
            ->whereIn('mata_kuliah_id', $idMataKuliah)
            ->where('status', 'aktif')
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        return view('dashboard.mahasiswa', compact(
            'totalMataKuliah',
            'totalMateri',
            'totalTugas',
            'totalPengumpulan',
            'totalNilai',
            'tugasTerbaru'
        ));
    }
}
