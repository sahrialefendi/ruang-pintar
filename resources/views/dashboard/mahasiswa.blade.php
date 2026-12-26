
@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa')
@section('page-heading', 'Dashboard Mahasiswa')

@section('content')

<div class="organic-hero">
    <span class="hero-label">
        <i class="bi bi-stars me-1"></i>
        STUDENT LEARNING SPACE
    </span>

    <h1>Hai, {{ auth()->user()->name }}! 👋</h1>

    <p>
        Selamat datang di ruang belajar digitalmu.
        Pelajari materi, kerjakan tugas, kumpulkan pekerjaan,
        dan pantau hasil belajarmu dalam satu tempat.
    </p>
</div>

<div class="section-heading">
    <h2>Perjalanan Belajarmu</h2>
    <p>Ringkasan aktivitas akademik Anda.</p>
</div>

<div class="row g-3">
    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-purple">
            <div class="stat-icon"><i class="bi bi-book"></i></div>
            <div class="stat-label">Mata Kuliah</div>
            <div class="stat-value">{{ number_format($totalMataKuliah ?? 0) }}</div>
            <div class="stat-description">Mata kuliah diterima</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-blue">
            <div class="stat-icon"><i class="bi bi-folder2-open"></i></div>
            <div class="stat-label">Materi</div>
            <div class="stat-value">{{ number_format($totalMateri ?? 0) }}</div>
            <div class="stat-description">Materi tersedia</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-coral">
            <div class="stat-icon"><i class="bi bi-clipboard-check"></i></div>
            <div class="stat-label">Tugas</div>
            <div class="stat-value">{{ number_format($totalTugas ?? 0) }}</div>
            <div class="stat-description">Tugas tersedia</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-teal">
            <div class="stat-icon"><i class="bi bi-award"></i></div>
            <div class="stat-label">Nilai</div>
            <div class="stat-value">{{ number_format($totalNilai ?? 0) }}</div>
            <div class="stat-description">Tugas sudah dinilai</div>
        </div>
    </div>
</div>

<div class="section-heading">
    <h2>Progres Tugas</h2>
    <p>Ketahui perkembangan pengumpulan tugasmu.</p>
</div>

<div class="rp-card">
    @php
        $totalTugasProgres = (int) ($totalTugas ?? 0);
        $totalSudahKumpul = (int) ($totalPengumpulan ?? 0);
        $persentase = $totalTugasProgres > 0
            ? min(100, round(($totalSudahKumpul / $totalTugasProgres) * 100))
            : 0;
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h3 class="fs-6 fw-bold mb-1">Pengumpulan Tugas</h3>
            <p class="text-secondary small mb-0">
                {{ $totalSudahKumpul }} dari {{ $totalTugasProgres }} tugas telah dikumpulkan
            </p>
        </div>
        <strong class="fs-4" style="color:#7047C6">{{ $persentase }}%</strong>
    </div>

    <div class="progress rounded-pill" style="height:11px;background:#F0EAFB">
        <div class="progress-bar rounded-pill"
             role="progressbar"
             style="width:{{ $persentase }}%;background:linear-gradient(90deg,#7047C6,#72B9E9)"
             aria-valuenow="{{ $persentase }}"
             aria-valuemin="0"
             aria-valuemax="100">
        </div>
    </div>
</div>

<div class="section-heading">
    <h2>Ruang Belajarmu</h2>
    <p>Akses fitur pembelajaran dengan mudah.</p>
</div>

<div class="row g-3">
    <div class="col-md-6 col-xl-3">
        <a href="{{ route('pendaftaran.katalog') }}" class="text-decoration-none">
            <div class="rp-card h-100">
                <div class="stat-icon color-purple">
                    <i class="bi bi-journal-plus"></i>
                </div>
                <h3 class="fs-6 fw-bold text-dark">Cari Mata Kuliah</h3>
                <p class="text-secondary small mb-0">Temukan dan daftar mata kuliah.</p>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('pembelajaran.index') }}" class="text-decoration-none">
            <div class="rp-card h-100">
                <div class="stat-icon color-blue">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <h3 class="fs-6 fw-bold text-dark">Pembelajaran</h3>
                <p class="text-secondary small mb-0">Akses materi pembelajaran.</p>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('pengumpulan.index') }}" class="text-decoration-none">
            <div class="rp-card h-100">
                <div class="stat-icon color-coral">
                    <i class="bi bi-cloud-arrow-up"></i>
                </div>
                <h3 class="fs-6 fw-bold text-dark">Kumpulkan Tugas</h3>
                <p class="text-secondary small mb-0">Unggah hasil pekerjaanmu.</p>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('nilai.saya') }}" class="text-decoration-none">
            <div class="rp-card h-100">
                <div class="stat-icon color-teal">
                    <i class="bi bi-award"></i>
                </div>
                <h3 class="fs-6 fw-bold text-dark">Hasil Nilai</h3>
                <p class="text-secondary small mb-0">Lihat hasil penilaian tugas.</p>
            </div>
        </a>
    </div>
</div>

<div class="section-heading">
    <h2>Tugas Terbaru</h2>
    <p>Tugas pembelajaran yang perlu kamu perhatikan.</p>
</div>

<div class="rp-card">
    @if(isset($tugasTerbaru) && $tugasTerbaru->count())
        <div class="table-responsive">
            <table class="table rp-table">
                <thead>
                    <tr>
                        <th>TUGAS</th>
                        <th>MATA KULIAH</th>
                        <th>DEADLINE</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tugasTerbaru as $tugas)
                        <tr>
                            <td class="fw-bold">{{ $tugas->judul }}</td>
                            <td>{{ $tugas->mataKuliah->nama_mk ?? '-' }}</td>
                            <td>
                                {{ $tugas->deadline?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td>
                                <a href="{{ route('pembelajaran.show', $tugas->mata_kuliah_id) }}"
                                   class="btn-rp-light">
                                    <i class="bi bi-arrow-right"></i>
                                    Buka
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="rp-empty">
            <div class="rp-empty-icon">
                <i class="bi bi-clipboard2-check"></i>
            </div>
            <h3>Belum Ada Tugas</h3>
            <p>Tugas dari mata kuliah yang kamu ikuti akan muncul di sini.</p>
        </div>
    @endif
</div>

@endsection
