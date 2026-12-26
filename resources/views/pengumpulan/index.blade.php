
@extends('layouts.dashboard')

@section('title', 'Pengumpulan Tugas')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="text-uppercase fw-bold"
                  style="font-size:12px;letter-spacing:2px;color:#7047C6;">
                PUSAT PEMBELAJARAN
            </span>
            <h2 class="fw-bold mt-2 mb-1">Pengumpulan Tugas</h2>
            <p class="text-secondary mb-0">
                Pantau jawaban, waktu pengumpulan, dan hasil penilaian.
            </p>
        </div>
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
                  action="{{ route('pengumpulan.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-7">
                    <input type="search"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="Cari nama mahasiswa, NIM, atau judul tugas...">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="tepat_waktu"
                            @selected(request('status') === 'tepat_waktu')>
                            Tepat Waktu
                        </option>
                        <option value="terlambat"
                            @selected(request('status') === 'terlambat')>
                            Terlambat
                        </option>
                        <option value="belum_dinilai"
                            @selected(request('status') === 'belum_dinilai')>
                            Belum Dinilai
                        </option>
                        <option value="sudah_dinilai"
                            @selected(request('status') === 'sudah_dinilai')>
                            Sudah Dinilai
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        Cari
                    </button>
                    <a href="{{ route('pengumpulan.index') }}"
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
                            <th>Tugas</th>
                            <th>Waktu Pengumpulan</th>
                            <th>Status Waktu</th>
                            <th>Penilaian</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengumpulan as $index => $item)
                            <tr>
                                <td>{{ $pengumpulan->firstItem() + $index }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->mahasiswa?->nama ?? '-' }}
                                    </div>
                                    <small class="text-secondary">
                                        {{ $item->mahasiswa?->nim ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->tugas?->judul ?? '-' }}
                                    </div>
                                    <small class="text-secondary">
                                        {{ $item->tugas?->mataKuliah?->nama_mk ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $item->tanggal_pengumpulan?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td>
                                    @if($item->status === 'terlambat')
                                        <span class="badge rounded-pill bg-danger-subtle text-danger">
                                            Terlambat
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-success-subtle text-success">
                                            Tepat Waktu
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->nilai)
                                        <span class="badge rounded-pill bg-success-subtle text-success">
                                            Sudah Dinilai
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning">
                                            Belum Dinilai
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('pengumpulan.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div style="font-size:40px;">📥</div>
                                    <h6 class="fw-bold mt-2">
                                        Belum Ada Pengumpulan
                                    </h6>
                                    <p class="text-secondary small mb-0">
                                        Data pengumpulan tugas akan tampil di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pengumpulan->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
