<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MataKuliahController extends Controller
{
    /**
     * Menampilkan daftar mata kuliah.
     */
    public function index(Request $request)
    {
        $query = MataKuliah::with('dosen')
            ->withCount(['materi', 'tugas']);

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($builder) use ($keyword) {
                $builder->where('kode_mk', 'like', "%{$keyword}%")
                    ->orWhere('nama_mk', 'like', "%{$keyword}%")
                    ->orWhereHas('dosen', function ($dosenQuery) use ($keyword) {
                        $dosenQuery->where('nama', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mataKuliah = $query
            ->orderBy('nama_mk')
            ->paginate(10)
            ->withQueryString();

        return view('mata-kuliah.index', compact('mataKuliah'));
    }

    /**
     * Menampilkan form tambah mata kuliah.
     */
    public function create()
    {
        $dosen = Dosen::with('user')
            ->orderBy('nama')
            ->get();

        return view('mata-kuliah.create', compact('dosen'));
    }

    /**
     * Menyimpan mata kuliah baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'dosen_id' => ['required', 'exists:dosen,id'],
            'kode_mk' => ['required', 'string', 'max:30', 'unique:mata_kuliah,kode_mk'],
            'nama_mk' => ['required', 'string', 'max:150'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'dosen_id.required' => 'Pilih dosen pengampu.',
            'dosen_id.exists' => 'Dosen yang dipilih tidak ditemukan.',
            'kode_mk.unique' => 'Kode mata kuliah sudah digunakan.',
            'nama_mk.required' => 'Nama mata kuliah wajib diisi.',
            'semester.required' => 'Semester wajib diisi.',
            'sks.required' => 'Jumlah SKS wajib diisi.',
            'gambar.image' => 'File gambar harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('mata-kuliah', 'public');
        }

        MataKuliah::create($validated);

        return redirect()
            ->route('mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail mata kuliah.
     */
    public function show(MataKuliah $mataKuliah)
    {
        $mataKuliah->load([
            'dosen.user',
            'materi',
            'tugas',
        ]);

        return view('mata-kuliah.show', compact('mataKuliah'));
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(MataKuliah $mataKuliah)
    {
        $dosen = Dosen::with('user')
            ->orderBy('nama')
            ->get();

        return view('mata-kuliah.edit', compact('mataKuliah', 'dosen'));
    }

    /**
     * Memperbarui mata kuliah.
     */
    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $validated = $request->validate([
            'dosen_id' => ['required', 'exists:dosen,id'],
            'kode_mk' => [
                'required',
                'string',
                'max:30',
                Rule::unique('mata_kuliah', 'kode_mk')->ignore($mataKuliah->id),
            ],
            'nama_mk' => ['required', 'string', 'max:150'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $gambarLama = $mataKuliah->gambar;
        $gambarBaru = null;

        if ($request->hasFile('gambar')) {
            $gambarBaru = $request->file('gambar')
                ->store('mata-kuliah', 'public');

            $validated['gambar'] = $gambarBaru;
        } else {
            unset($validated['gambar']);
        }

        try {
            $mataKuliah->update($validated);
        } catch (\Throwable $exception) {
            if ($gambarBaru) {
                Storage::disk('public')->delete($gambarBaru);
            }

            throw $exception;
        }

        if ($gambarBaru && $gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()
            ->route('mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    /**
     * Menghapus mata kuliah.
     */
    public function destroy(MataKuliah $mataKuliah)
    {
        $memilikiPendaftaran = $mataKuliah->pendaftaranMataKuliah()->exists();
        $memilikiMateri = $mataKuliah->materi()->exists();
        $memilikiTugas = $mataKuliah->tugas()->exists();

        if ($memilikiPendaftaran || $memilikiMateri || $memilikiTugas) {
            return back()->with(
                'error',
                'Mata kuliah tidak dapat dihapus karena sudah memiliki pendaftaran, materi, atau tugas.'
            );
        }

        $gambar = $mataKuliah->gambar;

        $mataKuliah->delete();

        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

        return redirect()
            ->route('mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
