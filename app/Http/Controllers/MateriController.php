<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\MataKuliah;
use App\Models\PendaftaranMataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MateriController extends Controller
{
    /**
     * Daftar materi.
     * Dosen hanya melihat materi mata kuliah yang diampu.
     * Admin dapat melihat seluruh materi.
     */
    public function index(Request $request)
    {
        $query = Materi::with('mataKuliah.dosen');

        if (auth()->user()->role === 'dosen') {
            $dosen = auth()->user()->dosen;

            abort_unless($dosen, 403, 'Profil dosen belum tersedia.');

            $query->whereHas('mataKuliah', function ($builder) use ($dosen) {
                $builder->where('dosen_id', $dosen->id);
            });
        } elseif (auth()->user()->role !== 'admin') {
            abort(403);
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

        $materi = $query->latest()->paginate(10)->withQueryString();

        return view('materi.index', compact('materi'));
    }

    /**
     * Form tambah materi.
     */
    public function create()
    {
        abort_unless(
            in_array(auth()->user()->role, ['admin', 'dosen'], true),
            403
        );

        $mataKuliah = $this->mataKuliahYangDapatDikelola();

        return view('materi.create', compact('mataKuliah'));
    }

    /**
     * Simpan materi baru.
     */
    public function store(Request $request)
    {
        abort_unless(
            in_array(auth()->user()->role, ['admin', 'dosen'], true),
            403
        );

        $validated = $request->validate([
            'mata_kuliah_id' => [
                'required',
                'integer',
                'exists:mata_kuliah,id',
            ],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'file_materi' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,mp4,webm,zip',
                'max:51200',
            ],
            'tanggal_publikasi' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['publik', 'draft'])],
        ]);

        $mataKuliah = MataKuliah::findOrFail($validated['mata_kuliah_id']);

        $this->pastikanBolehMengelola($mataKuliah);

        $file = $request->file('file_materi');
        $path = $file->store('materi', 'public');

        Materi::create([
            'mata_kuliah_id' => $mataKuliah->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'file_materi' => $path,
            'jenis_file' => strtolower($file->getClientOriginalExtension()),
            'tanggal_publikasi' => $validated['tanggal_publikasi'] ?? now()->toDateString(),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('materi.index')
            ->with('success', 'Materi pembelajaran berhasil ditambahkan.');
    }

    /**
     * Detail materi.
     */
    public function show(Materi $materi)
    {
        $materi->load('mataKuliah.dosen');

        $this->pastikanBolehMelihat($materi);

        return view('materi.show', compact('materi'));
    }

    /**
     * Form edit materi.
     */
    public function edit(Materi $materi)
    {
        $this->pastikanBolehMengelola($materi->mataKuliah);

        $mataKuliah = $this->mataKuliahYangDapatDikelola();

        return view('materi.edit', compact('materi', 'mataKuliah'));
    }

    /**
     * Perbarui materi.
     * File lama tetap dipakai jika tidak ada file pengganti.
     */
    public function update(Request $request, Materi $materi)
    {
        $this->pastikanBolehMengelola($materi->mataKuliah);

        $validated = $request->validate([
            'mata_kuliah_id' => [
                'required',
                'integer',
                'exists:mata_kuliah,id',
            ],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'file_materi' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,mp4,webm,zip',
                'max:51200',
            ],
            'tanggal_publikasi' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['publik', 'draft'])],
        ]);

        $mataKuliahBaru = MataKuliah::findOrFail(
            $validated['mata_kuliah_id']
        );

        $this->pastikanBolehMengelola($mataKuliahBaru);

        $data = [
            'mata_kuliah_id' => $mataKuliahBaru->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'tanggal_publikasi' => $validated['tanggal_publikasi']
                ?? $materi->tanggal_publikasi,
            'status' => $validated['status'],
        ];

        $fileLama = $materi->file_materi;

        if ($request->hasFile('file_materi')) {
            $file = $request->file('file_materi');

            $data['file_materi'] = $file->store('materi', 'public');
            $data['jenis_file'] = strtolower(
                $file->getClientOriginalExtension()
            );
        }

        $materi->update($data);

        if (
            $request->hasFile('file_materi')
            && $fileLama
            && Storage::disk('public')->exists($fileLama)
        ) {
            Storage::disk('public')->delete($fileLama);
        }

        return redirect()
            ->route('materi.index')
            ->with('success', 'Materi berhasil diperbarui.');
    }

    /**
     * Hapus materi.
     */
    public function destroy(Materi $materi)
    {
        $this->pastikanBolehMengelola($materi->mataKuliah);

        $file = $materi->file_materi;

        $materi->delete();

        if ($file && Storage::disk('public')->exists($file)) {
            Storage::disk('public')->delete($file);
        }

        return redirect()
            ->route('materi.index')
            ->with('success', 'Materi berhasil dihapus.');
    }

    /**
     * Unduh materi.
     * Mahasiswa hanya boleh mengunduh materi publik dari mata kuliah
     * yang pendaftarannya sudah diterima.
     */
    public function download(Materi $materi)
    {
        $this->pastikanBolehMelihat($materi);

        abort_unless(
            $materi->file_materi
            && Storage::disk('public')->exists($materi->file_materi),
            404,
            'File materi tidak ditemukan.'
        );

        return Storage::disk('public')->download(
            $materi->file_materi
        );
    }

    /**
     * Daftar mata kuliah yang boleh dikelola pengguna.
     */
    private function mataKuliahYangDapatDikelola()
    {
        $query = MataKuliah::orderBy('nama_mk');

        if (auth()->user()->role === 'dosen') {
            $dosen = auth()->user()->dosen;

            abort_unless($dosen, 403, 'Profil dosen belum tersedia.');

            $query->where('dosen_id', $dosen->id);
        } elseif (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return $query->get();
    }

    /**
     * Pastikan pengguna boleh mengelola mata kuliah.
     */
    private function pastikanBolehMengelola(MataKuliah $mataKuliah): void
    {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return;
        }

        abort_unless($role === 'dosen', 403);

        $dosen = auth()->user()->dosen;

        abort_unless(
            $dosen && $mataKuliah->dosen_id === $dosen->id,
            403,
            'Anda tidak memiliki akses untuk mengelola mata kuliah ini.'
        );
    }

    /**
     * Pastikan pengguna boleh melihat materi.
     */
    private function pastikanBolehMelihat(Materi $materi): void
    {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return;
        }

        if ($role === 'dosen') {
            $this->pastikanBolehMengelola($materi->mataKuliah);

            return;
        }

        abort_unless($role === 'mahasiswa', 403);

        abort_unless($materi->status === 'publik', 403);

        $mahasiswa = auth()->user()->mahasiswa;

        abort_unless($mahasiswa, 403, 'Profil mahasiswa belum tersedia.');

        $terdaftar = PendaftaranMataKuliah::where(
            'mahasiswa_id',
            $mahasiswa->id
        )
            ->where('mata_kuliah_id', $materi->mata_kuliah_id)
            ->where('status', 'diterima')
            ->exists();

        abort_unless(
            $terdaftar,
            403,
            'Anda belum mendapatkan persetujuan untuk mengakses materi ini.'
        );
    }
}
