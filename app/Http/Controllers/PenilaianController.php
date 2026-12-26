<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Dosen;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    /**
     * Daftar pengumpulan yang dapat dinilai oleh Dosen.
     */
    public function index(): View
    {
        $dosen = $this->getDosenLogin();

        $pengumpulan = PengumpulanTugas::with([
            'mahasiswa',
            'tugas.mataKuliah',
            'nilai',
        ])
            ->whereHas('tugas.mataKuliah', function ($query) use ($dosen) {
                $query->where('dosen_id', $dosen->id);
            })
            ->latest()
            ->paginate(10);

        return view('penilaian.index', compact('pengumpulan'));
    }

    /**
     * Menampilkan detail pengumpulan untuk dinilai.
     */
    public function show(PengumpulanTugas $pengumpulan): View
    {
        $this->authorizeDosenPengumpulan($pengumpulan);

        $pengumpulan->load([
            'mahasiswa',
            'tugas.mataKuliah',
            'nilai.dosen',
        ]);

        return view('penilaian.show', compact('pengumpulan'));
    }

    /**
     * Menyimpan penilaian baru.
     */
    public function store(
        Request $request,
        PengumpulanTugas $pengumpulan
    ): RedirectResponse {
        $dosen = $this->authorizeDosenPengumpulan($pengumpulan);

        if ($pengumpulan->nilai()->exists()) {
            return back()->with(
                'error',
                'Pengumpulan ini sudah memiliki nilai. Gunakan fitur edit nilai.'
            );
        }

        $validated = $request->validate([
            'nilai' => [
                'required',
                'numeric',
                'min:0',
                'max:' . $pengumpulan->tugas->nilai_maksimal,
            ],
            'feedback' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ], [
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.min' => 'Nilai tidak boleh kurang dari 0.',
            'nilai.max' => 'Nilai melebihi nilai maksimal tugas.',
        ]);

        Nilai::create([
            'pengumpulan_tugas_id' => $pengumpulan->id,
            'dosen_id' => $dosen->id,
            'nilai' => $validated['nilai'],
            'feedback' => $validated['feedback'] ?? null,
            'tanggal_penilaian' => now(),
        ]);

        $pengumpulan->update([
        'status' => 'sudah_dinilai',
        ]);

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Nilai berhasil disimpan.');
    }

    /**
     * Memperbarui nilai yang sudah diberikan.
     */
    public function update(
        Request $request,
        PengumpulanTugas $pengumpulan
    ): RedirectResponse {
        $dosen = $this->authorizeDosenPengumpulan($pengumpulan);

        $nilai = $pengumpulan->nilai;

        abort_unless($nilai, 404, 'Nilai belum tersedia.');

        $validated = $request->validate([
            'nilai' => [
                'required',
                'numeric',
                'min:0',
                'max:' . $pengumpulan->tugas->nilai_maksimal,
            ],
            'feedback' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ]);

        $nilai->update([
            'dosen_id' => $dosen->id,
            'nilai' => $validated['nilai'],
            'feedback' => $validated['feedback'] ?? null,
            'tanggal_penilaian' => now(),
        ]);

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Nilai berhasil diperbarui.');
    }

    /**
     * Menghapus penilaian.
     */
    public function destroy(
        PengumpulanTugas $pengumpulan
    ): RedirectResponse {
        $this->authorizeDosenPengumpulan($pengumpulan);

        $nilai = $pengumpulan->nilai;

        abort_unless($nilai, 404, 'Nilai belum tersedia.');

        $nilai->delete();

        $pengumpulan->loadMissing('tugas');

$statusPengumpulan = $pengumpulan->tanggal_pengumpulan
    && $pengumpulan->tugas?->deadline
    && $pengumpulan->tanggal_pengumpulan->gt($pengumpulan->tugas->deadline)
        ? 'terlambat'
        : 'tepat_waktu';

$pengumpulan->update([
    'status' => $statusPengumpulan,
]);

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Penilaian berhasil dihapus.');
    }

    /**
     * Riwayat nilai mahasiswa yang sedang login.
     */
    public function nilaiSaya(): View
    {
        abort_unless(
            Auth::user()->role === 'mahasiswa',
            403
        );

        $mahasiswa = \App\Models\Mahasiswa::where(
            'user_id',
            Auth::id()
        )->firstOrFail();

        $nilai = Nilai::with([
            'pengumpulan.tugas.mataKuliah',
            'dosen',
        ])
            ->whereHas('pengumpulan', function ($query) use ($mahasiswa) {
                $query->where('mahasiswa_id', $mahasiswa->id);
            })
            ->latest()
            ->paginate(10);

        return view('penilaian.nilai-mahasiswa', compact('nilai'));
    }

    /**
     * Mendapatkan profil Dosen yang login.
     */
    private function getDosenLogin(): Dosen
    {
        abort_unless(
            Auth::user()->role === 'dosen',
            403,
            'Fitur ini hanya dapat digunakan oleh Dosen.'
        );

        return Dosen::where('user_id', Auth::id())
            ->firstOrFail();
    }

    /**
     * Memastikan pengumpulan berasal dari mata kuliah milik Dosen.
     */
    private function authorizeDosenPengumpulan(
        PengumpulanTugas $pengumpulan
    ): Dosen {
        $dosen = $this->getDosenLogin();

        $milikDosen = $pengumpulan->tugas()
            ->whereHas('mataKuliah', function ($query) use ($dosen) {
                $query->where('dosen_id', $dosen->id);
            })
            ->exists();

        abort_unless(
            $milikDosen,
            403,
            'Anda tidak memiliki akses untuk menilai pengumpulan ini.'
        );

        return $dosen;
    }
}
