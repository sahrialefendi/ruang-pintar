@extends('layouts.dashboard')

@section('title', 'Materi Pembelajaran')
@section('page-heading', 'Materi Pembelajaran')

@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <a href="{{ route('pembelajaran.show', $materi->mataKuliah) }}"
           class="text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Ruang Belajar
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill mb-3"
                  style="background:#F0EAFE;color:#7047C6;">
                {{ $materi->mataKuliah?->kode_mk ?? 'MATERI' }}
            </span>

            <h2 class="fw-bold mb-2">{{ $materi->judul }}</h2>
            <p class="text-secondary mb-4">
                {{ $materi->mataKuliah?->nama_mk ?? '-' }}
                · Dosen {{ $materi->mataKuliah?->dosen?->nama ?? '-' }}
            </p>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="rounded-4 p-3 h-100" style="background:#F5F3FA;">
                        <div class="small text-secondary mb-1">Tanggal Publikasi</div>
                        <div class="fw-semibold">
                            {{ $materi->tanggal_publikasi?->format('d F Y') ?? '-' }}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-4 p-3 h-100" style="background:#EEF7FC;">
                        <div class="small text-secondary mb-1">Jenis File</div>
                        <div class="fw-semibold">{{ strtoupper($materi->jenis_file ?? 'Dokumen') }}</div>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Deskripsi Materi</h5>
            <div class="text-secondary mb-4"
                 style="white-space:pre-line;line-height:1.9;">
                {{ $materi->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}
            </div>

            @if($materi->file_materi)
                <div class="rounded-4 p-4" style="background:#F5F3FA;">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="rounded-3 p-3 bg-white">
                            <i class="bi bi-file-earmark-arrow-down fs-2" style="color:#7047C6;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold">File Materi</div>
                            <div class="small text-secondary">{{ basename($materi->file_materi) }}</div>
                        </div>
                        <a href="{{ route('materi.download', $materi) }}"
                           class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-download me-1"></i> Unduh Materi
                        </a>
                    </div>
                </div>
            @else
                <div class="alert alert-info rounded-4">
                    Belum ada file lampiran untuk materi ini.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection