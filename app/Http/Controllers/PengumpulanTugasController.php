<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\PengumpulanTugas;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengumpulanTugasController extends Controller
{
    /**
     * Menampilkan daftar pengumpulan sesuai peran pengguna.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = PengumpulanTugas::with([
            'tugas.mataKuliah',
            'mahasiswa.user',
            'nilai',
        ]);

        if ($user->role === 'mahasiswa') {
            $mahasiswa = $user->mahasiswa;

            abort_unless($mahasiswa, 403, 'Profil mahasiswa belum tersedia.');

            $query->where('mahasiswa_id', $mahasiswa->id);
        } elseif ($user->role === 'dosen') {
            $dosen = $user->dosen;

            abort_unless($dosen, 403, 'Profil dosen belum tersedia.');

            $query->whereHas('tugas.mataKuliah', function ($builder) use ($dosen) {
                $builder->where('dosen_id', $dosen->id);
            });
        } elseif ($user->role !== 'admin') {
            abort(403);
        }

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($builder) use ($keyword) {
                $builder->whereHas('tugas', function ($tugas) use ($keyword) {
                    $tugas->where('judul', 'like', "%{$keyword}%");
                })->orWhereHas('mahasiswa', function ($mahasiswa) use ($keyword) {
                    $mahasiswa->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('nim', 'like', "%{$keyword}%");
                });
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'belum_dinilai') {
                $query->whereDoesntHave('nilai');
            } elseif ($request->status === 'sudah_dinilai') {
                $query->whereHas('nilai');
            } elseif (in_array($request->status, ['tepat_waktu', 'terlambat'], true)) {
                $query->where('status', $request->status);
            }
        }

        $pengumpulan = $query
            ->latest('tanggal_pengumpulan')
            ->paginate(10)
            ->withQueryString();

        return view('pengumpulan.index', compact('pengumpulan'));
    }

    /**
     * Form pengumpulan tugas untuk mahasiswa.
     */
    public function create(Tugas $tugas)
    {
        $mahasiswa = $this->pastikanMahasiswaDapatMengumpulkan($tugas);

        $pengumpulanSebelumnya = PengumpulanTugas::with('nilai')
            ->where('tugas_id', $tugas->id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->first();

        if ($pengumpulanSebelumnya && $pengumpulanSebelumnya->nilai) {
            return redirect()
                ->route('pengumpulan.show', $pengumpulanSebelumnya)
                ->with('error', 'Tugas ini sudah dinilai dan tidak dapat diubah.');
        }

        return view('pengumpulan.create', compact(
            'tugas',
            'pengumpulanSebelumnya'
        ));
    }

    /**
     * Simpan jawaban baru atau perbarui jawaban yang belum dinilai.
     */
    public function store(Request $request, Tugas $tugas)
    {
        $mahasiswa = $this->pastikanMahasiswaDapatMengumpulkan($tugas);

        $pengumpulanLama = PengumpulanTugas::with('nilai')
            ->where('tugas_id', $tugas->id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->first();

        if ($pengumpulanLama && $pengumpulanLama->nilai) {
            return back()->with(
                'error',
                'Jawaban sudah dinilai sehingga tidak dapat diubah.'
            );
        }

        $validated = $request->validate([
            'file_pengumpulan' => [
                $pengumpulanLama ? 'nullable' : 'required',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip',
                'max:51200',
            ],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        if (!$request->hasFile('file_pengumpulan') && !$pengumpulanLama) {
            return back()
                ->withErrors([
                    'file_pengumpulan' => 'File jawaban wajib diunggah.',
                ])
                ->withInput();
        }

        $waktuPengumpulan = now();

        $status = $waktuPengumpulan->gt($tugas->deadline)
            ? 'terlambat'
            : 'tepat_waktu';

        $data = [
            'tugas_id' => $tugas->id,
            'mahasiswa_id' => $mahasiswa->id,
            'catatan' => $validated['catatan'] ?? null,
            'tanggal_pengumpulan' => $waktuPengumpulan,
            'status' => $status,
        ];

        $fileLama = $pengumpulanLama?->file_pengumpulan;

        if ($request->hasFile('file_pengumpulan')) {
            $data['file_pengumpulan'] = $request
                ->file('file_pengumpulan')
                ->store('pengumpulan-tugas', 'public');
        } elseif ($fileLama) {
            $data['file_pengumpulan'] = $fileLama;
        }

        if ($pengumpulanLama) {
            $pengumpulanLama->update($data);
            $pengumpulan = $pengumpulanLama->fresh();
        } else {
            $pengumpulan = PengumpulanTugas::create($data);
        }

        if (
            $request->hasFile('file_pengumpulan')
            && $fileLama
            && Storage::disk('public')->exists($fileLama)
        ) {
            Storage::disk('public')->delete($fileLama);
        }

        return redirect()
            ->route('pengumpulan.show', $pengumpulan)
            ->with(
                'success',
                $status === 'terlambat'
                    ? 'Jawaban berhasil dikirim, tetapi melewati deadline.'
                    : 'Jawaban berhasil dikumpulkan tepat waktu.'
            );
    }

    /**
     * Detail pengumpulan tugas.
     */
    public function show(PengumpulanTugas $pengumpulan)
    {
        $this->pastikanBolehMelihat($pengumpulan);

        $pengumpulan->load([
            'tugas.mataKuliah.dosen',
            'mahasiswa.user',
            'nilai.dosen',
        ]);

        return view('pengumpulan.show', compact('pengumpulan'));
    }

    /**
     * Unduh jawaban mahasiswa.
     */
    public function download(PengumpulanTugas $pengumpulan)
    {
        $this->pastikanBolehMelihat($pengumpulan);

        abort_unless(
            $pengumpulan->file_pengumpulan
            && Storage::disk('public')->exists($pengumpulan->file_pengumpulan),
            404,
            'File pengumpulan tidak ditemukan.'
        );

        return Storage::disk('public')->download(
            $pengumpulan->file_pengumpulan
        );
    }

    /**
     * Hapus jawaban sendiri selama belum dinilai.
     */
    public function destroy(PengumpulanTugas $pengumpulan)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        abort_unless(
            auth()->user()->role === 'mahasiswa'
            && $mahasiswa
            && $pengumpulan->mahasiswa_id === $mahasiswa->id,
            403
        );

        if ($pengumpulan->nilai()->exists()) {
            return back()->with(
                'error',
                'Jawaban yang sudah dinilai tidak dapat dihapus.'
            );
        }

        $file = $pengumpulan->file_pengumpulan;

        $pengumpulan->delete();

        if ($file && Storage::disk('public')->exists($file)) {
            Storage::disk('public')->delete($file);
        }

        return redirect()
            ->route('pengumpulan.index')
            ->with('success', 'Pengumpulan tugas berhasil dihapus.');
    }

    /**
     * Validasi akses mahasiswa terhadap tugas.
     */
    private function pastikanMahasiswaDapatMengumpulkan(Tugas $tugas)
    {
        abort_unless(auth()->user()->role === 'mahasiswa', 403);

        abort_unless(
            $tugas->status === 'aktif',
            403,
            'Tugas ini tidak sedang dibuka.'
        );

        $mahasiswa = auth()->user()->mahasiswa;

        abort_unless($mahasiswa, 403, 'Profil mahasiswa belum tersedia.');

        $terdaftar = $mahasiswa->pendaftaranMataKuliah()
            ->where('mata_kuliah_id', $tugas->mata_kuliah_id)
            ->where('status', 'diterima')
            ->exists();

        abort_unless(
            $terdaftar,
            403,
            'Anda belum disetujui pada mata kuliah ini.'
        );

        return $mahasiswa;
    }

    /**
     * Periksa apakah pengguna boleh melihat pengumpulan.
     */
    private function pastikanBolehMelihat(PengumpulanTugas $pengumpulan): void
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'mahasiswa') {
            $mahasiswa = $user->mahasiswa;

            abort_unless(
                $mahasiswa
                && $pengumpulan->mahasiswa_id === $mahasiswa->id,
                403
            );

            return;
        }

        if ($user->role === 'dosen') {
            $dosen = $user->dosen;

            abort_unless(
                $dosen
                && $pengumpulan->tugas()
                    ->whereHas('mataKuliah', function ($query) use ($dosen) {
                        $query->where('dosen_id', $dosen->id);
                    })
                    ->exists(),
                403
            );

            return;
        }

        abort(403);
    }
}
