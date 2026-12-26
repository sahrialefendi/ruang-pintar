
@extends('layouts.dashboard')

@section('title', 'Kelola Tugas')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="text-uppercase fw-bold"
                  style="font-size:12px;letter-spacing:2px;color:#7047C6;">
                PUSAT PEMBELAJARAN
            </span>
            <h2 class="fw-bold mt-2 mb-1">Tugas dan Deadline</h2>
            <p class="text-secondary mb-0">
                Kelola tugas dan pantau batas waktu pengumpulan.
            </p>
        </div>

        <a href="{{ route('tugas.create') }}" class="btn btn-primary">
            + Buat Tugas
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
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-md-4">

            <form method="GET" action="{{ route('tugas.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="search"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="Cari judul tugas atau mata kuliah...">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" @selected(request('status') === 'aktif')>
                            Aktif
                        </option>
                        <option value="draft" @selected(request('status') === 'draft')>
                            Draft
                        </option>
                        <option value="selesai" @selected(request('status') === 'selesai')>
                            Selesai
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="deadline" class="form-select">
                        <option value="">Semua Deadline</option>
                        <option value="akan_datang"
                            @selected(request('deadline') === 'akan_datang')>
                            Akan Datang
                        </option>
                        <option value="lewat"
                            @selected(request('deadline') === 'lewat')>
                            Sudah Lewat
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        Cari
                    </button>
                    <a href="{{ route('tugas.index') }}"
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
                            <th>Judul Tugas</th>
                            <th>Mata Kuliah</th>
                            <th>Deadline</th>
                            <th>Nilai Maksimal</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tugas as $index => $item)
                            <tr>
                                <td>{{ $tugas->firstItem() + $index }}</td>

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
                                    <div class="fw-semibold">
                                        {{ $item->deadline?->format('d/m/Y H:i') ?? '-' }}
                                    </div>

                                    @if($item->deadline && $item->deadline->isPast())
                                        <small class="text-danger">Deadline lewat</small>
                                    @else
                                        <small class="text-success">Belum lewat</small>
                                    @endif
                                </td>

                                <td>{{ number_format((float) $item->nilai_maksimal, 0) }}</td>

                                <td>
                                    @if($item->status === 'aktif')
                                        <span class="badge rounded-pill bg-success-subtle text-success">
                                            Aktif
                                        </span>
                                    @elseif($item->status === 'draft')
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary">
                                            Draft
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning">
                                            Selesai
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('tugas.show', $item) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Detail
                                        </a>

                                        <a href="{{ route('tugas.edit', $item) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Edit
                                        </a>

                                        <form action="{{ route('tugas.destroy', $item) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus tugas ini?')">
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
                                    <div style="font-size:40px;">📝</div>
                                    <h6 class="fw-bold mt-2">Belum Ada Tugas</h6>
                                    <p class="text-secondary small mb-3">
                                        Tugas yang dibuat akan tampil di sini.
                                    </p>
                                    <a href="{{ route('tugas.create') }}"
                                       class="btn btn-primary">
                                        Buat Tugas Pertama
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $tugas->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
