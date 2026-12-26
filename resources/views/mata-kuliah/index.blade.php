
@extends('layouts.dashboard')

@section('title', 'Manajemen Mata Kuliah')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="text-uppercase fw-bold"
                  style="font-size:12px;letter-spacing:2px;color:#7047C6;">
                AKADEMIK
            </span>
            <h2 class="fw-bold mt-2 mb-1">Manajemen Mata Kuliah</h2>
            <p class="text-secondary mb-0">
                Kelola mata kuliah dan dosen pengampu.
            </p>
        </div>

        <a href="{{ route('mata-kuliah.create') }}"
           class="btn btn-primary">
            + Tambah Mata Kuliah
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
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-md-4">

            <form method="GET" action="{{ route('mata-kuliah.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-6">
                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        value="{{ request('q') }}"
                        placeholder="Cari kode, nama mata kuliah, atau dosen..."
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" @selected(request('status') === 'aktif')>
                            Aktif
                        </option>
                        <option value="nonaktif" @selected(request('status') === 'nonaktif')>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary flex-fill" type="submit">
                        Cari
                    </button>
                    <a href="{{ route('mata-kuliah.index') }}"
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
                            <th>Mata Kuliah</th>
                            <th>Dosen Pengampu</th>
                            <th>Semester</th>
                            <th>SKS</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($mataKuliah as $index => $item)
                            <tr>
                                <td>
                                    {{ $mataKuliah->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item->gambar)
                                            <img
                                                src="{{ asset('storage/' . $item->gambar) }}"
                                                alt="Gambar mata kuliah"
                                                style="width:48px;height:48px;object-fit:cover;border-radius:12px;"
                                            >
                                        @else
                                            <div class="d-flex align-items-center justify-content-center"
                                                 style="width:48px;height:48px;border-radius:12px;background:#F0E9FF;color:#7047C6;font-size:20px;">
                                                📚
                                            </div>
                                        @endif

                                        <div>
                                            <div class="fw-bold">
                                                {{ $item->nama_mk }}
                                            </div>
                                            <small class="text-secondary">
                                                {{ $item->kode_mk }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ $item->dosen?->nama ?? 'Belum ditentukan' }}
                                </td>

                                <td>{{ $item->semester }}</td>
                                <td>{{ $item->sks }}</td>

                                <td>
                                    @if($item->status === 'aktif')
                                        <span class="badge rounded-pill bg-success-subtle text-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a
                                            href="{{ route('mata-kuliah.show', $item) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Detail"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            href="{{ route('mata-kuliah.edit', $item) }}"
                                            class="btn btn-sm btn-outline-secondary"
                                            title="Edit"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('mata-kuliah.destroy', $item) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div style="font-size:36px;">📚</div>
                                    <h6 class="fw-bold mt-2">
                                        Belum Ada Mata Kuliah
                                    </h6>
                                    <p class="text-secondary small mb-0">
                                        Tambahkan mata kuliah pertama Anda.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $mataKuliah->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
