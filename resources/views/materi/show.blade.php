
@extends('layouts.dashboard')

@section('title', 'Detail Materi')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('materi.index') }}"
           class="text-decoration-none small">
            ← Kembali ke Daftar Materi
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary mb-3">
                        {{ $materi->mataKuliah?->kode_mk ?? '-' }}
                    </span>

                    <h2 class="fw-bold mb-2">{{ $materi->judul }}</h2>

                    <p class="text-secondary mb-0">
                        {{ $materi->mataKuliah?->nama_mk ?? '-' }}
                    </p>
                </div>

                @if($materi->status === 'publik')
                    <span class="badge rounded-pill bg-success-subtle text-success">
                        Publik
                    </span>
                @else
                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">
                        Draft
                    </span>
                @endif
            </div>

            <hr>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="small text-secondary">Dosen</div>
                    <div class="fw-semibold">
                        {{ $materi->mataKuliah?->dosen?->nama ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="small text-secondary">Tanggal Publikasi</div>
                    <div class="fw-semibold">
                        {{ $materi->tanggal_publikasi?->format('d F Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="small text-secondary">Jenis File</div>
                    <div class="fw-semibold text-uppercase">
                        {{ $materi->jenis_file ?? '-' }}
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-2">Deskripsi Materi</h5>

            <div class="text-secondary mb-4"
                 style="white-space:pre-line;">
                {{ $materi->deskripsi ?: 'Belum ada deskripsi materi.' }}
            </div>

            <div class="rounded-4 p-4"
                 style="background:#F5F3FA;">
                <div class="fw-bold mb-2">File Pembelajaran</div>

                <div class="text-secondary small mb-3">
                    {{ basename($materi->file_materi ?? '') ?: 'File tidak tersedia' }}
                </div>

                <a href="{{ route('materi.download', $materi) }}"
                   class="btn btn-primary"
                   target="_blank">
                    Unduh Materi
                </a>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ route('materi.edit', $materi) }}"
                   class="btn btn-outline-secondary">
                    Edit Materi
                </a>

                <a href="{{ route('materi.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
