@extends('layouts.dashboard')

@section('title', 'Detail Aktivitas')
@section('page-heading', 'Detail Aktivitas')

@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <a href="{{ route('aktivitas-mahasiswa.index') }}" class="text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Aktivitas Belajar
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill mb-3"
                  style="background:#F0EAFE;color:#7047C6;">
                DETAIL PENGUMPULAN
            </span>

            <h2 class="fw-bold mb-2">{{ $pengumpulan->tugas?->judul ?? 'Tugas' }}</h2>
            <p class="text-secondary mb-4">
                {{ $pengumpulan->tugas?->mataKuliah?->nama_mk ?? '-' }}
            </p>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100" style="background:#F5F3FA;">
                        <div class="small text-secondary mb-1">Tanggal Pengumpulan</div>
                        <div class="fw-bold">
                            {{ $pengumpulan->tanggal_pengumpulan?->format('d F Y, H:i') ?? '-' }}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100" style="background:#EEF7FC;">
                        <div class="small text-secondary mb-1">Deadline</div>
                        <div class="fw-bold">
                            {{ $pengumpulan->tugas?->deadline?->format('d F Y, H:i') ?? '-' }}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100" style="background:#FFF6E9;">
                        <div class="small text-secondary mb-1">Nilai Maksimal</div>
                        <div class="fw-bold">
                            {{ number_format((float) ($pengumpulan->tugas?->nilai_maksimal ?? 0), 0) }}
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Informasi Tugas</h5>
            <div class="rounded-4 p-3 mb-4" style="background:#F8F9FC;">
                <div class="small text-secondary mb-1">Instruksi</div>
                <div style="white-space:pre-line;line-height:1.8;">
                    {{ $pengumpulan->tugas?->deskripsi ?? '-' }}
                </div>
            </div>

            <h5 class="fw-bold mb-3">Jawaban yang Dikumpulkan</h5>
            <div class="rounded-4 p-3 mb-4" style="background:#EEF7FC;">
                <div class="small text-secondary mb-1">File Pengumpulan</div>
                @if($pengumpulan->file_pengumpulan)
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <div class="fw-semibold">{{ basename($pengumpulan->file_pengumpulan) }}</div>
                        <a href="{{ route('pengumpulan.download', $pengumpulan) }}"
                           class="btn btn-sm btn-primary rounded-pill">
                            <i class="bi bi-download me-1"></i> Unduh Jawaban
                        </a>
                    </div>
                @else
                    <div class="text-secondary">Tidak ada file pengumpulan.</div>
                @endif

                @if($pengumpulan->catatan)
                    <hr>
                    <div class="small text-secondary mb-1">Catatan Mahasiswa</div>
                    <div style="white-space:pre-line;">{{ $pengumpulan->catatan }}</div>
                @endif
            </div>

            <h5 class="fw-bold mb-3">Hasil Penilaian</h5>
            @if($pengumpulan->nilai)
                <div class="rounded-4 p-4" style="background:#EAF8F0;">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <div class="small text-secondary mb-1">Nilai yang Diperoleh</div>
                            <div class="display-5 fw-bold text-success">
                                {{ number_format((float) $pengumpulan->nilai->nilai, 2) }}
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="small text-secondary">Dosen Penilai</div>
                            <div class="fw-bold">{{ $pengumpulan->nilai->dosen?->nama ?? '-' }}</div>
                        </div>
                    </div>

                    <hr>
                    <div class="small text-secondary mb-1">Tanggal Penilaian</div>
                    <div class="mb-3">
                        {{ $pengumpulan->nilai->tanggal_penilaian?->format('d F Y, H:i') ?? '-' }}
                    </div>

                    <div class="small text-secondary mb-1">Feedback Dosen</div>
                    <div style="white-space:pre-line;">
                        {{ $pengumpulan->nilai->feedback ?: 'Tidak ada feedback tambahan.' }}
                    </div>
                </div>
            @else
                <div class="alert alert-warning rounded-4 mb-0">
                    <i class="bi bi-hourglass-split me-2"></i>
                    Pengumpulan sudah tercatat dan sedang menunggu penilaian dosen.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection