@extends('layouts.dashboard')

@section('title', 'Detail Tugas')
@section('page-heading', 'Detail Tugas')

@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <a href="{{ route('pembelajaran.show', $tugas->mataKuliah) }}"
           class="text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Ruang Belajar
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill mb-3"
                  style="background:#EAF6FC;color:#2384B5;">
                {{ $tugas->mataKuliah?->kode_mk ?? 'TUGAS' }}
            </span>

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h2 class="fw-bold mb-2">{{ $tugas->judul }}</h2>
                    <p class="text-secondary">
                        {{ $tugas->mataKuliah?->nama_mk ?? '-' }}
                    </p>
                </div>
                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                    Tugas Aktif
                </span>
            </div>

            <hr>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100" style="background:#F5F3FA;">
                        <div class="small text-secondary mb-1">Dosen</div>
                        <div class="fw-bold">{{ $tugas->mataKuliah?->dosen?->nama ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100" style="background:#EEF7FC;">
                        <div class="small text-secondary mb-1">Batas Pengumpulan</div>
                        <div class="fw-bold">{{ $tugas->deadline?->format('d M Y, H:i') ?? '-' }}</div>
                        @if($tugas->deadline && $tugas->deadline->isPast())
                            <small class="text-danger">Deadline telah lewat.</small>
                        @else
                            <small class="text-success">Pengumpulan masih tersedia.</small>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100" style="background:#FFF6E9;">
                        <div class="small text-secondary mb-1">Nilai Maksimal</div>
                        <div class="fw-bold">{{ number_format((float) $tugas->nilai_maksimal, 0) }}</div>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Instruksi Tugas</h5>
            <div class="text-secondary mb-4"
                 style="white-space:pre-line;line-height:1.9;">
                {{ $tugas->deskripsi ?: 'Tidak ada instruksi tambahan.' }}
            </div>

            @if($tugas->lampiran)
                <div class="rounded-4 p-3 mb-4" style="background:#F5F3FA;">
                    <div class="fw-bold mb-2">Lampiran Tugas</div>
                    <div class="small text-secondary mb-3">{{ basename($tugas->lampiran) }}</div>
                    <a href="{{ route('tugas.download', $tugas) }}"
                       class="btn btn-outline-primary rounded-pill">
                        <i class="bi bi-download me-1"></i> Unduh Lampiran
                    </a>
                </div>
            @endif

            @if($pengumpulan)
                <div class="rounded-4 p-4 mb-4" style="background:#EAF8F0;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <h5 class="fw-bold mb-0">Tugas Sudah Dikumpulkan</h5>
                    </div>
                    <p class="text-secondary mb-2">
                        Tanggal pengumpulan:
                        {{ $pengumpulan->tanggal_pengumpulan?->format('d F Y, H:i') ?? '-' }}
                    </p>
                    @if($pengumpulan->nilai)
                        <div class="fw-bold">
                            Nilai: {{ number_format((float) $pengumpulan->nilai->nilai, 2) }}
                        </div>
                        @if($pengumpulan->nilai->feedback)
                            <div class="mt-2">
                                <strong>Feedback dosen:</strong>
                                <p class="mb-0">{{ $pengumpulan->nilai->feedback }}</p>
                            </div>
                        @endif
                    @else
                        <div class="text-secondary">Pengumpulan menunggu penilaian dosen.</div>
                    @endif

                    <a href="{{ route('pengumpulan.show', $pengumpulan) }}"
                       class="btn btn-outline-success rounded-pill mt-3">
                        Lihat Detail Pengumpulan
                    </a>
                </div>
            @elseif($tugas->deadline && $tugas->deadline->isPast())
                <div class="alert alert-warning rounded-4">
                    Batas waktu pengumpulan telah lewat. Hubungi dosen jika membutuhkan kebijakan pengumpulan susulan.
                </div>
            @else
                <a href="{{ route('pengumpulan.create', $tugas) }}"
                   class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-cloud-arrow-up me-1"></i> Kumpulkan Tugas
                </a>
            @endif
        </div>
    </div>
</div>
@endsection