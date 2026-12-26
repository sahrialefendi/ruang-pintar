
@extends('layouts.dashboard')

@section('title', 'Manajemen Mahasiswa')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <span class="text-uppercase fw-bold"
              style="font-size:12px;letter-spacing:2px;color:#7047C6;">
            AKADEMIK
        </span>
        <h2 class="fw-bold mt-2 mb-1">Manajemen Mahasiswa</h2>
        <p class="text-secondary mb-0">
            Kelola profil, akun, dan riwayat pembelajaran mahasiswa.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-md-4">

            <form method="GET"
                  action="{{ route('mahasiswa.index') }}"
                  class="row g-2 mb-4">

                <div class="col-lg-5">
                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        value="{{ request('q') }}"
                        placeholder="Cari nama, NIM, atau email..."
                    >
                </div>

                <div class="col-lg-3">
                    <select name="program_studi" class="form-select">
                        <option value="">Semua Program Studi</option>
                        @foreach($programStudiList as $program)
                            <option value="{{ $program }}"
                                @selected(request('program_studi') === $program)>
                                {{ $program }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2">
                    <select name="angkatan" class="form-select">
                        <option value="">Semua Angkatan</option>
                        @foreach($angkatanList as $angkatan)
                            <option value="{{ $angkatan }}"
                                @selected(request('angkatan') == $angkatan)>
                                {{ $angkatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        Cari
                    </button>
                    <a href="{{ route('mahasiswa.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="text-secondary small">
                            <th>No.</th>
                            <th>Mahasiswa</th>
                            <th>NIM</th>
                            <th>Program Studi</th>
                            <th>Angkatan</th>
                            <th>Mata Kuliah</th>
                            <th>Pengumpulan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($mahasiswa as $index => $item)
                            <tr>
                                <td>{{ $mahasiswa->firstItem() + $index }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item->foto)
                                            <img
                                                src="{{ asset('storage/' . $item->foto) }}"
                                                alt="Foto mahasiswa"
                                                style="width:44px;height:44px;border-radius:50%;object-fit:cover;"
                                            >
                                        @else
                                            <div class="d-flex align-items-center justify-content-center fw-bold"
                                                 style="width:44px;height:44px;border-radius:50%;background:#F0E9FF;color:#7047C6;">
                                                {{ strtoupper(substr($item->nama, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div>
                                            <div class="fw-semibold">{{ $item->nama }}</div>
                                            <small class="text-secondary">
                                                {{ $item->user?->email ?? '-' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $item->nim }}</td>
                                <td>{{ $item->program_studi }}</td>
                                <td>{{ $item->angkatan }}</td>

                                <td>
                                    <span class="badge rounded-pill bg-primary-subtle text-primary">
                                        {{ $item->pendaftaran_mata_kuliah_count }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge rounded-pill bg-info-subtle text-info">
                                        {{ $item->pengumpulan_tugas_count }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('mahasiswa.show', $item) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Detail
                                        </a>

                                        <a href="{{ route('mahasiswa.edit', $item) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('mahasiswa.destroy', $item) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div style="font-size:38px;">🎓</div>
                                    <h6 class="fw-bold mt-2">Belum Ada Mahasiswa</h6>
                                    <p class="text-secondary small mb-0">
                                        Mahasiswa yang mendaftar akan tampil di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $mahasiswa->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
