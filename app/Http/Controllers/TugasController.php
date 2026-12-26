<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TugasController extends Controller
{
    /**
     * Daftar tugas untuk admin dan dosen.
     */
    public function index(Request $request)
    {
        $this->pastikanPengelola();

        $query = Tugas::with('mataKuliah.dosen');

        if (auth()->user()->role === 'dosen') {
            $dosen = auth()->user()->dosen;

            abort_unless($dosen, 403, 'Profil dosen belum tersedia.');

            $query->whereHas('mataKuliah', function ($builder) use ($dosen) {
                $builder->where('dosen_id', $dosen->id);
            });
        }

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($builder) use ($keyword) {
                $builder->where('judul', 'like', "%{$keyword}%")
                    ->orWhereHas('mataKuliah', function ($mk) use ($keyword) {
                        $mk->where('nama_mk', 'like', "%{$keyword}%")
                            ->orWhere('kode_mk', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('deadline')) {
            if ($request->deadline === 'akan_datang') {
                $query->where('deadline', '>=', now());
            } elseif ($request->deadline === 'lewat') {
                $query->where('deadline', '<', now());
            }
        }

        $tugas = $query
            ->orderBy('deadline')
            ->paginate(10)
            ->withQueryString();

        return view('tugas.index', compact('tugas'));
    }

    /**
     * Form tambah tugas.
     */
    public function create()
    {
        $this->pastikanPengelola();

        $mataKuliah = $this->mataKuliahYangDapatDikelola();

        return view('tugas.create', compact('mataKuliah'));
    }

    /**
     * Simpan tugas baru.
     */
    public function store(Request $request)
    {
        $this->pastikanPengelola();

        $validated = $request->validate([
            'mata_kuliah_id' => [
                'required',
                'integer',
                'exists:mata_kuliah,id',
            ],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'deadline' => ['required', 'date'],
            'nilai_maksimal' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'lampiran' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip',
                'max:51200',
            ],
            'status' => [
                'required',
                Rule::in(['aktif', 'draft', 'selesai']),
            ],
        ]);

        $mataKuliah = MataKuliah::findOrFail(
            $validated['mata_kuliah_id']
        );

        $this->pastikanBolehMengelola($mataKuliah);

        $data = [
            'mata_kuliah_id' => $mataKuliah->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'deadline' => $validated['deadline'],
            'nilai_maksimal' => $validated['nilai_maksimal'],
            'status' => $validated['status'],
        ];

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')
                ->store('lampiran-tugas', 'public');
        }

        Tugas::create($data);

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    /**
     * Detail tugas.
     */
    public function show(Tugas $tugas)
    {
        $tugas->load('mataKuliah.dosen');

        $this->pastikanBolehMelihat($tugas);

        return view('tugas.show', compact('tugas'));
    }

    /**
     * Form edit tugas.
     */
    public function edit(Tugas $tugas)
    {
        $this->pastikanBolehMengelola($tugas->mataKuliah);

        $mataKuliah = $this->mataKuliahYangDapatDikelola();

        return view('tugas.edit', compact('tugas', 'mataKuliah'));
    }

    /**
     * Perbarui tugas.
     */
    public function update(Request $request, Tugas $tugas)
    {
        $this->pastikanBolehMengelola($tugas->mataKuliah);

        $validated = $request->validate([
            'mata_kuliah_id' => [
                'required',
                'integer',
                'exists:mata_kuliah,id',
            ],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'deadline' => ['required', 'date'],
            'nilai_maksimal' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'lampiran' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip',
                'max:51200',
            ],
            'status' => [
                'required',
                Rule::in(['aktif', 'draft', 'selesai']),
            ],
        ]);

        $mataKuliahBaru = MataKuliah::findOrFail(
            $validated['mata_kuliah_id']
        );

        $this->pastikanBolehMengelola($mataKuliahBaru);

        $data = [
            'mata_kuliah_id' => $mataKuliahBaru->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'deadline' => $validated['deadline'],
            'nilai_maksimal' => $validated['nilai_maksimal'],
            'status' => $validated['status'],
        ];

        $lampiranLama = $tugas->lampiran;

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')
                ->store('lampiran-tugas', 'public');
        }

        $tugas->update($data);

        if (
            $request->hasFile('lampiran')
            && $lampiranLama
            && Storage::disk('public')->exists($lampiranLama)
        ) {
            Storage::disk('public')->delete($lampiranLama);
        }

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    /**
     * Hapus tugas.
     * Tugas yang sudah memiliki pengumpulan tidak boleh dihapus.
     */
    public function destroy(Tugas $tugas)
    {
        $this->pastikanBolehMengelola($tugas->mataKuliah);

        if ($tugas->pengumpulanTugas()->exists()) {
            return back()->with(
                'error',
                'Tugas tidak dapat dihapus karena sudah memiliki pengumpulan mahasiswa.'
            );
        }

        $lampiran = $tugas->lampiran;

        $tugas->delete();

        if ($lampiran && Storage::disk('public')->exists($lampiran)) {
            Storage::disk('public')->delete($lampiran);
        }

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    /**
     * Unduh lampiran tugas.
     */
    public function download(Tugas $tugas)
    {
        $this->pastikanBolehMelihat($tugas);

        abort_unless(
            $tugas->lampiran
            && Storage::disk('public')->exists($tugas->lampiran),
            404,
            'Lampiran tugas tidak ditemukan.'
        );

        return Storage::disk('public')->download($tugas->lampiran);
    }

    /**
     * Daftar mata kuliah yang dapat dikelola.
     */
    private function mataKuliahYangDapatDikelola()
    {
        $query = MataKuliah::orderBy('nama_mk');

        if (auth()->user()->role === 'dosen') {
            $dosen = auth()->user()->dosen;

            abort_unless($dosen, 403, 'Profil dosen belum tersedia.');

            $query->where('dosen_id', $dosen->id);
        }

        return $query->get();
    }

    /**
     * Pastikan hanya admin atau dosen yang mengelola tugas.
     */
    private function pastikanPengelola(): void
    {
        abort_unless(
            in_array(auth()->user()->role, ['admin', 'dosen'], true),
            403
        );
    }

    /**
     * Pastikan dosen hanya mengelola tugas mata kuliahnya sendiri.
     */
    private function pastikanBolehMengelola(MataKuliah $mataKuliah): void
    {
        $this->pastikanPengelola();

        if (auth()->user()->role === 'admin') {
            return;
        }

        $dosen = auth()->user()->dosen;

        abort_unless(
            $dosen && $mataKuliah->dosen_id === $dosen->id,
            403,
            'Anda tidak memiliki hak untuk mengelola tugas ini.'
        );
    }

    /**
     * Pastikan mahasiswa hanya melihat tugas mata kuliah yang disetujui.
     */
    private function pastikanBolehMelihat(Tugas $tugas): void
    {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return;
        }

        if ($role === 'dosen') {
            $this->pastikanBolehMengelola($tugas->mataKuliah);

            return;
        }

        abort_unless($role === 'mahasiswa', 403);

        abort_unless($tugas->status === 'aktif', 403);

        $mahasiswa = auth()->user()->mahasiswa;

        abort_unless($mahasiswa, 403, 'Profil mahasiswa belum tersedia.');

        $terdaftar = $mahasiswa->pendaftaranMataKuliah()
            ->where('mata_kuliah_id', $tugas->mata_kuliah_id)
            ->where('status', 'diterima')
            ->exists();

        abort_unless(
            $terdaftar,
            403,
            'Anda belum mendapatkan persetujuan untuk mengakses tugas ini.'
        );
    }
}
