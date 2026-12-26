
@extends('layouts.dashboard')

@section('title', 'Detail Tugas')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('tugas.index') }}"
           class="text-decoration-none small">
            ← Kembali ke Daftar Tugas
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary mb-3">
                        {{ $tugas->mataKuliah?->kode_mk ?? '-' }}
                    </span>

                    <h2 class="fw-bold mb-2">{{ $tugas->judul }}</h2>

                    <p class="text-secondary">
                        {{ $tugas->mataKuliah?->nama_mk ?? '-' }}
                    </p>
                </div>

                @if($tugas->status === 'aktif')
                    <span class="badge rounded-pill bg-success-subtle text-success">
                        Aktif
                    </span>
                @elseif($tugas->status === 'draft')
                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">
                        Draft
                    </span>
                @else
                    <span class="badge rounded-pill bg-warning-subtle text-warning">
                        Selesai
                    </span>
                @endif
            </div>

            <hr>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100"
                         style="background:#F5F3FA;">
                        <div class="small text-secondary mb-1">Dosen</div>
                        <div class="fw-bold">
                            {{ $tugas->mataKuliah?->dosen?->nama ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100"
                         style="background:#EEF7FC;">
                        <div class="small text-secondary mb-1">Deadline</div>
                        <div class="fw-bold">
                            {{ $tugas->deadline?->format('d F Y, H:i') ?? '-' }}
                        </div>

                        @if($tugas->deadline && $tugas->deadline->isPast())
                            <small class="text-danger">Waktu pengumpulan telah lewat</small>
                        @else
                            <small class="text-success">Waktu pengumpulan masih tersedia</small>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100"
                         style="background:#FFF6E9;">
                        <div class="small text-secondary mb-1">Nilai Maksimal</div>
                        <div class="fw-bold">
                            {{ number_format((float) $tugas->nilai_maksimal, 0) }}
                        </div>
                    </div>
                </div>

            </div>

            <h5 class="fw-bold mb-3">Instruksi Tugas</h5>

            <div class="text-secondary mb-4"
                 style="white-space:pre-line;line-height:1.8;">
                {{ $tugas->deskripsi }}
            </div>

            @if($tugas->lampiran)
                <div class="rounded-4 p-4 mb-4"
                     style="background:#F5F3FA;">
                    <div class="fw-bold mb-2">Lampiran Tugas</div>
                    <div class="text-secondary small mb-3">
                        {{ basename($tugas->lampiran) }}
                    </div>

                    <a href="{{ route('tugas.download', $tugas) }}"
                       class="btn btn-primary">
                        Unduh Lampiran
                    </a>
                </div>
            @endif

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('tugas.edit', $tugas) }}"
                   class="btn btn-outline-secondary">
                    Edit Tugas
                </a>

                <a href="{{ route('tugas.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
