<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $query = Dosen::with('user')
            ->withCount('mataKuliah');

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($builder) use ($keyword) {
                $builder->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('nidn', 'like', "%{$keyword}%")
                    ->orWhere('bidang_keahlian', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('email', 'like', "%{$keyword}%");
                    });
            });
        }

        $dosen = $query->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('dosen.index', compact('dosen'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'nidn' => ['required', 'string', 'max:30', 'unique:dosen,nidn'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'bidang_keahlian' => ['nullable', 'string', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')
                ->store('foto-dosen', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $fotoPath) {
                $user = User::create([
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'dosen',
                ]);

                $user->dosen()->create([
                    'nidn' => $validated['nidn'],
                    'nama' => $validated['nama'],
                    'bidang_keahlian' => $validated['bidang_keahlian'] ?? null,
                    'no_hp' => $validated['no_hp'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'foto' => $fotoPath,
                ]);
            });
        } catch (\Throwable $exception) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Akun dan profil dosen berhasil ditambahkan.');
    }

    public function show(Dosen $dosen)
    {
        $dosen->load([
            'user',
            'mataKuliah' => function ($query) {
                $query->withCount(['materi', 'tugas'])
                    ->orderBy('nama_mk');
            },
        ]);

        return view('dosen.show', compact('dosen'));
    }

    public function edit(Dosen $dosen)
    {
        $dosen->load('user');

        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $dosen->load('user');

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'nidn' => [
                'required',
                'string',
                'max:30',
                Rule::unique('dosen', 'nidn')->ignore($dosen->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($dosen->user_id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'bidang_keahlian' => ['nullable', 'string', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoLama = $dosen->foto;
        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')
                ->store('foto-dosen', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $dosen, $fotoBaru) {
                $userData = [
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                ];

                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }

                $dosen->user->update($userData);

                $profileData = [
                    'nama' => $validated['nama'],
                    'nidn' => $validated['nidn'],
                    'bidang_keahlian' => $validated['bidang_keahlian'] ?? null,
                    'no_hp' => $validated['no_hp'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                ];

                if ($fotoBaru) {
                    $profileData['foto'] = $fotoBaru;
                }

                $dosen->update($profileData);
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
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->load('user');

        if ($dosen->mataKuliah()->exists()) {
            return back()->with(
                'error',
                'Dosen tidak dapat dihapus karena masih menjadi pengampu mata kuliah. Pindahkan mata kuliah ke dosen lain terlebih dahulu.'
            );
        }

        $user = $dosen->user;
        $foto = $dosen->foto;

        DB::transaction(function () use ($dosen, $user) {
            $dosen->delete();

            if ($user) {
                $user->delete();
            }
        });

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen dan akun login berhasil dihapus.');
    }
}
