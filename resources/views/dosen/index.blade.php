
@extends('layouts.dashboard')

@section('title', 'Manajemen Dosen')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="text-uppercase fw-bold"
                  style="font-size:12px;letter-spacing:2px;color:#7047C6;">
                AKADEMIK
            </span>
            <h2 class="fw-bold mt-2 mb-1">Manajemen Dosen</h2>
            <p class="text-secondary mb-0">
                Kelola profil, akun, dan mata kuliah dosen.
            </p>
        </div>

        <a href="{{ route('dosen.create') }}" class="btn btn-primary">
            + Tambah Dosen
        </a>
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

            <form method="GET" action="{{ route('dosen.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-9">
                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        value="{{ request('q') }}"
                        placeholder="Cari nama, NIDN, bidang keahlian, atau email..."
                    >
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        Cari
                    </button>

                    <a href="{{ route('dosen.index') }}"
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
                            <th>Dosen</th>
                            <th>NIDN</th>
                            <th>Bidang Keahlian</th>
                            <th>Email Login</th>
                            <th>Mata Kuliah</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($dosen as $index => $item)
                            <tr>
                                <td>{{ $dosen->firstItem() + $index }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item->foto)
                                            <img
                                                src="{{ asset('storage/' . $item->foto) }}"
                                                alt="Foto dosen"
                                                style="width:45px;height:45px;border-radius:50%;object-fit:cover;"
                                            >
                                        @else
                                            <div class="d-flex align-items-center justify-content-center fw-bold"
                                                 style="width:45px;height:45px;border-radius:50%;background:#F0E9FF;color:#7047C6;">
                                                {{ strtoupper(substr($item->nama, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div class="fw-semibold">
                                            {{ $item->nama }}
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $item->nidn }}</td>
                                <td>{{ $item->bidang_keahlian ?: '-' }}</td>
                                <td>{{ $item->user?->email ?? '-' }}</td>

                                <td>
                                    <span class="badge rounded-pill bg-primary-subtle text-primary">
                                        {{ $item->mata_kuliah_count }} Mata Kuliah
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('dosen.show', $item) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Detail
                                        </a>

                                        <a href="{{ route('dosen.edit', $item) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('dosen.destroy', $item) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus dosen ini?')"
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
                                <td colspan="7" class="text-center py-5">
                                    <div style="font-size:38px;">👨‍🏫</div>
                                    <h6 class="fw-bold mt-2">Belum Ada Data Dosen</h6>
                                    <p class="text-secondary small mb-0">
                                        Tambahkan dosen untuk mulai mengelola pengajar.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $dosen->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
