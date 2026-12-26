
@extends('layouts.dashboard')

@section('title', 'Kelola Materi')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="text-uppercase fw-bold"
                  style="font-size:12px;letter-spacing:2px;color:#7047C6;">
                PUSAT PEMBELAJARAN
            </span>
            <h2 class="fw-bold mt-2 mb-1">Materi Pembelajaran</h2>
            <p class="text-secondary mb-0">
                Kelola dan pantau seluruh materi pembelajaran.
            </p>
        </div>

        <a href="{{ route('materi.create') }}" class="btn btn-primary">
            + Tambah Materi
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

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-md-4">

            <form method="GET" action="{{ route('materi.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-7">
                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        value="{{ request('q') }}"
                        placeholder="Cari judul atau mata kuliah..."
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="publik" @selected(request('status') === 'publik')>
                            Publik
                        </option>
                        <option value="draft" @selected(request('status') === 'draft')>
                            Draft
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        Cari
                    </button>
                    <a href="{{ route('materi.index') }}"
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
                            <th>Materi</th>
                            <th>Mata Kuliah</th>
                            <th>Jenis File</th>
                            <th>Tanggal Publikasi</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($materi as $index => $item)
                            <tr>
                                <td>{{ $materi->firstItem() + $index }}</td>

                                <td>
                                    <div class="fw-semibold">{{ $item->judul }}</div>
                                    <small class="text-secondary">
                                        {{ \Illuminate\Support\Str::limit($item->deskripsi, 55) }}
                                    </small>
                                </td>

                                <td>
                                    {{ $item->mataKuliah?->nama_mk ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark text-uppercase">
                                        {{ $item->jenis_file ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->tanggal_publikasi?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    @if($item->status === 'publik')
                                        <span class="badge rounded-pill bg-success-subtle text-success">
                                            Publik
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary">
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('materi.show', $item) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Detail
                                        </a>

                                        <a href="{{ route('materi.edit', $item) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Edit
                                        </a>

                                        <form action="{{ route('materi.destroy', $item) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus materi ini?')">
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
                                    <div style="font-size:40px;">📚</div>
                                    <h6 class="fw-bold mt-2">Belum Ada Materi</h6>
                                    <p class="text-secondary small mb-3">
                                        Materi yang ditambahkan akan muncul di sini.
                                    </p>
                                    <a href="{{ route('materi.create') }}"
                                       class="btn btn-primary">
                                        Tambah Materi Pertama
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $materi->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
