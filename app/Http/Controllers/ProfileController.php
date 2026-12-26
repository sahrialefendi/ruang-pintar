<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna.
     */
    public function edit()
    {
        $user = Auth::user();

        $profile = match ($user->role) {
            'mahasiswa' => $user->mahasiswa,
            'dosen' => $user->dosen,
            default => null,
        };

        return view('profil.edit', compact('user', 'profile'));
    }

    /**
     * Memperbarui data akun dan profil.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ];

        if ($user->role === 'mahasiswa') {
            $rules = array_merge($rules, [
                'nim' => [
                    'required',
                    'string',
                    'max:30',
                    Rule::unique('mahasiswa', 'nim')->ignore(
                        optional($user->mahasiswa)->id
                    ),
                ],
                'program_studi' => ['required', 'string', 'max:100'],
                'angkatan' => ['required', 'digits:4'],
                'no_hp' => ['nullable', 'string', 'max:20'],
                'alamat' => ['nullable', 'string', 'max:1000'],
            ]);
        }

        if ($user->role === 'dosen') {
            $rules = array_merge($rules, [
                'nidn' => [
                    'required',
                    'string',
                    'max:30',
                    Rule::unique('dosen', 'nidn')->ignore(
                        optional($user->dosen)->id
                    ),
                ],
                'bidang_keahlian' => ['nullable', 'string', 'max:150'],
                'no_hp' => ['nullable', 'string', 'max:20'],
                'alamat' => ['nullable', 'string', 'max:1000'],
            ]);
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah digunakan.',
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.unique' => 'NIDN sudah digunakan.',
            'program_studi.required' => 'Program studi wajib diisi.',
            'angkatan.required' => 'Tahun angkatan wajib diisi.',
            'angkatan.digits' => 'Angkatan harus terdiri dari 4 angka.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $profile = match ($user->role) {
            'mahasiswa' => $user->mahasiswa,
            'dosen' => $user->dosen,
            default => null,
        };

        if (in_array($user->role, ['mahasiswa', 'dosen'], true) && !$profile) {
            return back()->with(
                'error',
                'Profil akademik belum tersedia. Hubungi administrator.'
            );
        }

        $fotoLama = $profile?->foto;
        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')
                ->store('foto-profil', 'public');
        }

        try {
            DB::transaction(function () use (
                $user,
                $profile,
                $validated,
                $fotoBaru
            ) {
                $user->name = $validated['name'];
                $user->email = $validated['email'];

                if (!empty($validated['password'])) {
                    $user->password = Hash::make($validated['password']);
                }

                $user->save();

                if ($profile) {
                    $dataProfil = [];

                    if ($user->role === 'mahasiswa') {
                        $dataProfil = [
                            'nim' => $validated['nim'],
                            'nama' => $validated['name'],
                            'program_studi' => $validated['program_studi'],
                            'angkatan' => $validated['angkatan'],
                            'no_hp' => $validated['no_hp'] ?? null,
                            'alamat' => $validated['alamat'] ?? null,
                        ];
                    }

                    if ($user->role === 'dosen') {
                        $dataProfil = [
                            'nidn' => $validated['nidn'],
                            'nama' => $validated['name'],
                            'bidang_keahlian' => $validated['bidang_keahlian'] ?? null,
                            'no_hp' => $validated['no_hp'] ?? null,
                            'alamat' => $validated['alamat'] ?? null,
                        ];
                    }

                    if ($fotoBaru) {
                        $dataProfil['foto'] = $fotoBaru;
                    }

                    $profile->update($dataProfil);
                }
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
            ->route('profil.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
