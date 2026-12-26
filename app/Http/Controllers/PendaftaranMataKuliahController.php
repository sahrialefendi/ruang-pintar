<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\PendaftaranMataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PendaftaranMataKuliahController extends Controller
{
    /**
     * Mengambil profil mahasiswa yang sedang login.
     */
    private function mahasiswaLogin(): Mahasiswa
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->first();

        abort_unless($mahasiswa, 403, 'Profil mahasiswa belum tersedia.');

        return $mahasiswa;
    }

    /**
     * Katalog mata kuliah untuk mahasiswa.
     */
    public function katalog(Request $request)
    {
        $mahasiswa = $this->mahasiswaLogin();

        $query = MataKuliah::with('dosen')
            ->where('status', 'aktif');

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($builder) use ($keyword) {
                $builder->where('kode_mk', 'like', "%{$keyword}%")
                    ->orWhere('nama_mk', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhereHas('dosen', function ($dosenQuery) use ($keyword) {
                        $dosenQuery->where('nama', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $mataKuliah = $query
            ->orderBy('semester')
            ->orderBy('nama_mk')
            ->paginate(9)
            ->withQueryString();

        $pendaftaranSaya = PendaftaranMataKuliah::where(
            'mahasiswa_id',
            $mahasiswa->id
        )->get()->keyBy('mata_kuliah_id');

        return view('pendaftaran.katalog', compact(
            'mataKuliah',
            'pendaftaranSaya'
        ));
    }

    /**
     * Mahasiswa mengajukan pendaftaran mata kuliah.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => [
                'required',
                'integer',
                'exists:mata_kuliah,id',
            ],
        ]);

        $mahasiswa = $this->mahasiswaLogin();

        $mataKuliah = MataKuliah::findOrFail(
            $validated['mata_kuliah_id']
        );

        if ($mataKuliah->status !== 'aktif') {
            return back()->with(
                'error',
                'Mata kuliah ini sedang tidak tersedia.'
            );
        }

        $pendaftaranLama = PendaftaranMataKuliah::where(
            'mahasiswa_id',
            $mahasiswa->id
        )->where(
            'mata_kuliah_id',
            $mataKuliah->id
        )->first();

        if ($pendaftaranLama) {
            if ($pendaftaranLama->status === 'ditolak') {
                $pendaftaranLama->update([
                    'status' => 'menunggu',
                    'tanggal_daftar' => now()->toDateString(),
                ]);

                return back()->with(
                    'success',
                    'Pengajuan ulang berhasil. Silakan menunggu persetujuan admin.'
                );
            }

            return back()->with(
                'error',
                'Anda sudah pernah mendaftarkan mata kuliah ini.'
            );
        }

        PendaftaranMataKuliah::create([
            'mahasiswa_id' => $mahasiswa->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'tanggal_daftar' => now()->toDateString(),
            'status' => 'menunggu',
        ]);

        return back()->with(
            'success',
            'Pendaftaran berhasil dikirim. Silakan menunggu persetujuan admin.'
        );
    }

    /**
     * Daftar pendaftaran milik mahasiswa.
     */
    public function saya()
    {
        $mahasiswa = $this->mahasiswaLogin();

        $pendaftaran = PendaftaranMataKuliah::with([
            'mataKuliah.dosen',
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->paginate(10);

        return view('pendaftaran.saya', compact('pendaftaran'));
    }

    /**
     * Daftar seluruh pengajuan untuk admin.
     */
    public function adminIndex(Request $request)
    {
        $query = PendaftaranMataKuliah::with([
            'mahasiswa.user',
            'mataKuliah.dosen',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($builder) use ($keyword) {
                $builder->whereHas('mahasiswa', function ($mahasiswaQuery) use ($keyword) {
                    $mahasiswaQuery->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('nim', 'like', "%{$keyword}%");
                })->orWhereHas('mataKuliah', function ($mataKuliahQuery) use ($keyword) {
                    $mataKuliahQuery->where('nama_mk', 'like', "%{$keyword}%")
                        ->orWhere('kode_mk', 'like', "%{$keyword}%");
                });
            });
        }

        $pendaftaran = $query
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pendaftaran.admin-index', compact('pendaftaran'));
    }

    /**
     * Admin menyetujui atau menolak pendaftaran.
     */
    public function updateStatus(Request $request, PendaftaranMataKuliah $pendaftaran)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['diterima', 'ditolak']),
            ],
        ]);

        if ($pendaftaran->status !== 'menunggu') {
            return back()->with(
                'error',
                'Pengajuan ini sudah diproses sebelumnya.'
            );
        }

        $pendaftaran->update([
            'status' => $validated['status'],
        ]);

        $pesan = $validated['status'] === 'diterima'
            ? 'Pendaftaran mahasiswa berhasil disetujui.'
            : 'Pendaftaran mahasiswa berhasil ditolak.';

        return back()->with('success', $pesan);
    }

    /**
     * Mahasiswa membatalkan pengajuan yang masih menunggu.
     */
    public function destroy(PendaftaranMataKuliah $pendaftaran)
    {
        $mahasiswa = $this->mahasiswaLogin();

        abort_unless(
            $pendaftaran->mahasiswa_id === $mahasiswa->id,
            403
        );

        if ($pendaftaran->status !== 'menunggu') {
            return back()->with(
                'error',
                'Hanya pendaftaran yang masih menunggu yang dapat dibatalkan.'
            );
        }

        $pendaftaran->delete();

        return redirect()
            ->route('pendaftaran.saya')
            ->with('success', 'Pengajuan pendaftaran berhasil dibatalkan.');
    }
}
