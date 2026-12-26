<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MahasiswaAdminController extends Controller
{
    /**
     * Menampilkan seluruh mahasiswa.
     */
    public function index(Request $request)
    {
        $query = Mahasiswa::with('user')
            ->withCount([
                'pendaftaranMataKuliah',
                'pengumpulanTugas',
            ]);

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($builder) use ($keyword) {
                $builder->where('nim', 'like', "%{$keyword}%")
                    ->orWhere('nama', 'like', "%{$keyword}%")
                    ->orWhere('program_studi', 'like', "%{$keyword}%")
                    ->orWhere('angkatan', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        if ($request->filled('program_studi')) {
            $query->where('program_studi', $request->program_studi);
        }

        $mahasiswa = $query
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $angkatanList = Mahasiswa::query()
            ->whereNotNull('angkatan')
            ->distinct()
            ->orderByDesc('angkatan')
            ->pluck('angkatan');

        $programStudiList = Mahasiswa::query()
            ->whereNotNull('program_studi')
            ->distinct()
            ->orderBy('program_studi')
            ->pluck('program_studi');

        return view('mahasiswa.index', compact(
            'mahasiswa',
            'angkatanList',
            'programStudiList'
        ));
    }

    /**
     * Menampilkan detail mahasiswa.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load([
            'user',
            'pendaftaranMataKuliah.mataKuliah.dosen',
            'pengumpulanTugas.tugas.mataKuliah',
            'pengumpulanTugas.nilai',
        ]);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Menampilkan form edit mahasiswa.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('user');

        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Memperbarui data mahasiswa dan akun login.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('user');

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'nim' => [
                'required',
                'string',
                'max:30',
                Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($mahasiswa->user_id),
            ],
            'program_studi' => ['required', 'string', 'max:150'],
            'angkatan' => ['required', 'string', 'max:10'],
            'jenis_kelamin' => [
                'nullable',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoLama = $mahasiswa->foto;
        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')
                ->store('foto-mahasiswa', 'public');
        }

        try {
            DB::transaction(function () use (
                $validated,
                $mahasiswa,
                $fotoBaru
            ) {
                $userData = [
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                ];

                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make(
                        $validated['password']
                    );
                }

                $mahasiswa->user->update($userData);

                $profileData = [
                    'nama' => $validated['nama'],
                    'nim' => $validated['nim'],
                    'program_studi' => $validated['program_studi'],
                    'angkatan' => $validated['angkatan'],
                    'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                    'no_hp' => $validated['no_hp'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                ];

                if ($fotoBaru) {
                    $profileData['foto'] = $fotoBaru;
                }

                $mahasiswa->update($profileData);
            });
        } catch (\Throwable $exception) {
            if ($fotoBaru) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $exception;
        }

        if ($fotoBaru && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Menghapus mahasiswa jika belum memiliki riwayat akademik.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('user');

        $memilikiPendaftaran = $mahasiswa
            ->pendaftaranMataKuliah()
            ->exists();

        $memilikiPengumpulan = $mahasiswa
            ->pengumpulanTugas()
            ->exists();

        if ($memilikiPendaftaran || $memilikiPengumpulan) {
            return back()->with(
                'error',
                'Mahasiswa tidak dapat dihapus karena sudah memiliki riwayat pendaftaran mata kuliah atau pengumpulan tugas.'
            );
        }

        $user = $mahasiswa->user;
        $foto = $mahasiswa->foto;

        DB::transaction(function () use ($mahasiswa, $user) {
            $mahasiswa->delete();

            if ($user) {
                $user->delete();
            }
        });

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa dan akun login berhasil dihapus.');
    }
}
