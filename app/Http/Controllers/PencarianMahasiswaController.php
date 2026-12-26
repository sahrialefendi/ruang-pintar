<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class PencarianMahasiswaController extends Controller
{
    /**
     * Menampilkan pencarian data mahasiswa.
     */
    public function index(Request $request)
    {
        $kataKunci = trim((string) $request->query('q', ''));

        $query = Mahasiswa::query()
            ->with('user')
            ->withCount('pengumpulanTugas');

        if ($kataKunci !== '') {
            $query->where(function ($builder) use ($kataKunci) {
                $builder->where('nim', 'like', "%{$kataKunci}%")
                    ->orWhere('nama', 'like', "%{$kataKunci}%")
                    ->orWhere('program_studi', 'like', "%{$kataKunci}%")
                    ->orWhere('angkatan', 'like', "%{$kataKunci}%")
                    ->orWhereHas('user', function ($userQuery) use ($kataKunci) {
                        $userQuery->where('name', 'like', "%{$kataKunci}%")
                            ->orWhere('email', 'like', "%{$kataKunci}%");
                    });
            });
        }

        $mahasiswa = $query
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.pencarian', compact(
            'mahasiswa',
            'kataKunci'
        ));
    }
}
