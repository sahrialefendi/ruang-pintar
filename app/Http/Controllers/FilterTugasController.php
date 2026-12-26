<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FilterTugasController extends Controller
{
    /**
     * Menampilkan daftar tugas dengan filter.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Tugas::query()
            ->with('mataKuliah.dosen');

        if ($user->role === 'dosen') {
            $dosen = $user->dosen;

            if (!$dosen) {
                abort(403, 'Profil dosen belum tersedia.');
            }

            $query->whereHas('mataKuliah', function ($builder) use ($dosen) {
                $builder->where('dosen_id', $dosen->id);
            });
        } elseif ($user->role === 'mahasiswa') {
            $mahasiswa = $user->mahasiswa;

            if (!$mahasiswa) {
                abort(403, 'Profil mahasiswa belum tersedia.');
            }

            $query->whereHas('mataKuliah.pendaftaranMataKuliah', function ($builder) use ($mahasiswa) {
                $builder->where('mahasiswa_id', $mahasiswa->id)
                    ->where('status', 'diterima');
            });
        } elseif ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $kataKunci = trim((string) $request->query('q', ''));
        $mataKuliahId = $request->query('mata_kuliah_id');
        $status = $request->query('status');
        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');

        if ($kataKunci !== '') {
            $query->where(function ($builder) use ($kataKunci) {
                $builder->where('judul', 'like', "%{$kataKunci}%")
                    ->orWhere('deskripsi', 'like', "%{$kataKunci}%")
                    ->orWhereHas('mataKuliah', function ($mkQuery) use ($kataKunci) {
                        $mkQuery->where('nama_mk', 'like', "%{$kataKunci}%")
                            ->orWhere('kode_mk', 'like', "%{$kataKunci}%");
                    });
            });
        }

        if (!empty($mataKuliahId)) {
            $query->where('mata_kuliah_id', $mataKuliahId);
        }

        if (in_array($status, ['aktif', 'selesai', 'draft'], true)) {
            $query->where('status', $status);
        }

        if (!empty($tanggalMulai)) {
            $query->whereDate('deadline', '>=', $tanggalMulai);
        }

        if (!empty($tanggalSelesai)) {
            $query->whereDate('deadline', '<=', $tanggalSelesai);
        }

        $tugas = $query
            ->orderBy('deadline')
            ->paginate(10)
            ->withQueryString();

        $daftarMataKuliah = MataKuliah::query()
            ->when($user->role === 'dosen', function ($builder) use ($user) {
                $builder->where('dosen_id', optional($user->dosen)->id);
            })
            ->when($user->role === 'mahasiswa', function ($builder) use ($user) {
                $builder->whereHas('pendaftaranMataKuliah', function ($pendaftaranQuery) use ($user) {
                    $pendaftaranQuery->where(
                        'mahasiswa_id',
                        optional($user->mahasiswa)->id
                    )->where('status', 'diterima');
                });
            })
            ->orderBy('nama_mk')
            ->get();

        return view('tugas.filter', compact(
            'tugas',
            'daftarMataKuliah',
            'kataKunci',
            'mataKuliahId',
            'status',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }
}
