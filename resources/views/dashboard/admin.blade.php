
@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard Admin')

@section('content')

<div class="organic-hero">
    <span class="hero-label">
        <i class="bi bi-stars me-1"></i>
        ADMINISTRATOR
    </span>

    <h1>Selamat datang, {{ auth()->user()->name }}! 👋</h1>

    <p>
        Kelola aktivitas pembelajaran, data dosen, mahasiswa,
        dan mata kuliah melalui satu ruang kendali.
        Mari ciptakan pengalaman belajar yang lebih baik.
    </p>
</div>

<div class="section-heading">
    <h2>Ringkasan Sistem</h2>
    <p>Informasi utama aktivitas akademik Ruang Pintar.</p>
</div>

<div class="row g-3">
    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-purple">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div class="stat-label">Total Mahasiswa</div>
            <div class="stat-value">{{ number_format($totalMahasiswa ?? 0) }}</div>
            <div class="stat-description">Mahasiswa terdaftar</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-blue">
            <div class="stat-icon"><i class="bi bi-person-video3"></i></div>
            <div class="stat-label">Total Dosen</div>
            <div class="stat-value">{{ number_format($totalDosen ?? 0) }}</div>
            <div class="stat-description">Dosen terdaftar</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-teal">
            <div class="stat-icon"><i class="bi bi-book"></i></div>
            <div class="stat-label">Mata Kuliah</div>
            <div class="stat-value">{{ number_format($totalMataKuliah ?? 0) }}</div>
            <div class="stat-description">Mata kuliah tersedia</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-coral">
            <div class="stat-icon"><i class="bi bi-clipboard-check"></i></div>
            <div class="stat-label">Total Tugas</div>
            <div class="stat-value">{{ number_format($totalTugas ?? 0) }}</div>
            <div class="stat-description">Tugas pembelajaran</div>
        </div>
    </div>
</div>

<div class="section-heading">
    <h2>Aktivitas Akademik</h2>
    <p>Ringkasan kegiatan pembelajaran terbaru.</p>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="rp-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="fs-6 fw-bold mb-1">Pengumpulan Tugas</h3>
                    <p class="text-secondary mb-0 small">Ringkasan pengumpulan mahasiswa</p>
                </div>
                <span class="rp-badge rp-badge-purple">Akademik</span>
            </div>

            <div class="row g-3">
                <div class="col-6">
                    <div class="p-3 rounded-4" style="background:#E9F8F2">
                        <div class="small text-secondary">Sudah Dikumpulkan</div>
                        <div class="fs-3 fw-bold mt-1" style="color:#218B69">
                            {{ number_format($totalPengumpulan ?? 0) }}
                        </div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="p-3 rounded-4" style="background:#FFF0F1">
                        <div class="small text-secondary">Belum Dinilai</div>
                        <div class="fs-3 fw-bold mt-1" style="color:#D45C69">
                            {{ number_format($belumDinilai ?? 0) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('laporan.index') }}" class="btn-rp-light">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    Lihat Laporan
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="rp-card">
            <h3 class="fs-6 fw-bold mb-3">Akses Cepat</h3>

            <div class="d-grid gap-2">
                <a href="{{ route('mata-kuliah.index') }}" class="btn-rp-light justify-content-start">
                    <i class="bi bi-book text-primary"></i>
                    Kelola Mata Kuliah
                    <i class="bi bi-arrow-up-right ms-auto"></i>
                </a>

                <a href="{{ route('dosen.index') }}" class="btn-rp-light justify-content-start">
                    <i class="bi bi-person-video3 text-success"></i>
                    Kelola Data Dosen
                    <i class="bi bi-arrow-up-right ms-auto"></i>
                </a>

                <a href="{{ route('mahasiswa.index') }}" class="btn-rp-light justify-content-start">
                    <i class="bi bi-people text-danger"></i>
                    Kelola Mahasiswa
                    <i class="bi bi-arrow-up-right ms-auto"></i>
                </a>

                <a href="{{ route('laporan.index') }}" class="btn-rp-light justify-content-start">
                    <i class="bi bi-bar-chart text-warning"></i>
                    Laporan Akademik
                    <i class="bi bi-arrow-up-right ms-auto"></i>
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
