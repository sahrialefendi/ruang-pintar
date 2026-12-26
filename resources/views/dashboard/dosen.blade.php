
@extends('layouts.dashboard')

@section('title', 'Dashboard Dosen')
@section('page-heading', 'Dashboard Dosen')

@section('content')

<div class="organic-hero">
    <span class="hero-label">
        <i class="bi bi-mortarboard me-1"></i>
        RUANG PENGAJAR
    </span>

    <h1>Halo, {{ auth()->user()->name }}! 👋</h1>

    <p>
        Selamat datang di ruang pengajar Ruang Pintar.
        Kelola mata kuliah, bagikan materi, berikan tugas,
        dan pantau perkembangan belajar mahasiswa.
    </p>
</div>

<div class="section-heading">
    <h2>Ringkasan Pengajaran</h2>
    <p>Informasi kegiatan akademik yang Anda kelola.</p>
</div>

<div class="row g-3">
    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-purple">
            <div class="stat-icon"><i class="bi bi-book"></i></div>
            <div class="stat-label">Mata Kuliah</div>
            <div class="stat-value">{{ number_format($totalMataKuliah ?? 0) }}</div>
            <div class="stat-description">Mata kuliah yang diajar</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-blue">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div class="stat-label">Mahasiswa</div>
            <div class="stat-value">{{ number_format($totalMahasiswa ?? 0) }}</div>
            <div class="stat-description">Mahasiswa terdaftar</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-teal">
            <div class="stat-icon"><i class="bi bi-folder2-open"></i></div>
            <div class="stat-label">Materi</div>
            <div class="stat-value">{{ number_format($totalMateri ?? 0) }}</div>
            <div class="stat-description">Materi pembelajaran</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="rp-card stat-card color-coral">
            <div class="stat-icon"><i class="bi bi-clipboard-check"></i></div>
            <div class="stat-label">Tugas</div>
            <div class="stat-value">{{ number_format($totalTugas ?? 0) }}</div>
            <div class="stat-description">Tugas yang diberikan</div>
        </div>
    </div>
</div>

<div class="section-heading">
    <h2>Aktivitas Penilaian</h2>
    <p>Pantau pengumpulan dan penilaian tugas mahasiswa.</p>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="rp-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon color-teal mb-0">
                    <i class="bi bi-cloud-check"></i>
                </div>
                <div>
                    <div class="stat-label">Tugas Dikumpulkan</div>
                    <div class="stat-value">{{ number_format($totalPengumpulan ?? 0) }}</div>
                    <div class="stat-description">Total pengumpulan mahasiswa</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="rp-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon color-yellow mb-0">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="stat-label">Belum Dinilai</div>
                    <div class="stat-value">{{ number_format($belumDinilai ?? 0) }}</div>
                    <div class="stat-description">Menunggu pemeriksaan dosen</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section-heading">
    <h2>Menu Pengajaran</h2>
    <p>Akses fitur utama untuk mengelola pembelajaran.</p>
</div>

<div class="row g-3">
    <div class="col-md-6 col-xl-3">
        <a href="{{ route('mata-kuliah.index') }}" class="text-decoration-none">
            <div class="rp-card h-100">
                <div class="stat-icon color-purple">
                    <i class="bi bi-journal-bookmark"></i>
                </div>
                <h3 class="fs-6 fw-bold text-dark">Mata Kuliah</h3>
                <p class="text-secondary small mb-0">Kelola mata kuliah yang Anda ajarkan.</p>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('materi.index') }}" class="text-decoration-none">
            <div class="rp-card h-100">
                <div class="stat-icon color-blue">
                    <i class="bi bi-folder2-open"></i>
                </div>
                <h3 class="fs-6 fw-bold text-dark">Materi</h3>
                <p class="text-secondary small mb-0">Tambahkan materi untuk mahasiswa.</p>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('tugas.index') }}" class="text-decoration-none">
            <div class="rp-card h-100">
                <div class="stat-icon color-coral">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <h3 class="fs-6 fw-bold text-dark">Tugas</h3>
                <p class="text-secondary small mb-0">Buat dan kelola tugas pembelajaran.</p>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('penilaian.index') }}" class="text-decoration-none">
            <div class="rp-card h-100">
                <div class="stat-icon color-teal">
                    <i class="bi bi-award"></i>
                </div>
                <h3 class="fs-6 fw-bold text-dark">Penilaian</h3>
                <p class="text-secondary small mb-0">Periksa tugas dan berikan nilai.</p>
            </div>
        </a>
    </div>
</div>

<div class="section-heading">
    <h2>Mata Kuliah yang Dikelola</h2>
    <p>Daftar mata kuliah milik Anda.</p>
</div>

<div class="rp-card">
    @if(isset($mataKuliah) && $mataKuliah->count())
        <div class="table-responsive">
            <table class="table rp-table">
                <thead>
                    <tr>
                        <th>KODE</th>
                        <th>MATA KULIAH</th>
                        <th>SEMESTER</th>
                        <th>SKS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mataKuliah as $item)
                        <tr>
                            <td class="fw-bold">{{ $item->kode_mk }}</td>
                            <td>{{ $item->nama_mk }}</td>
                            <td>{{ $item->semester }}</td>
                            <td>{{ $item->sks }}</td>
                            <td>
                                <a href="{{ route('mata-kuliah.show', $item->id) }}"
                                   class="btn-rp-light">
                                    <i class="bi bi-eye"></i>
                                    Detail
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
                <i class="bi bi-journal-x"></i>
            </div>
            <h3>Belum Ada Mata Kuliah</h3>
            <p>Mata kuliah yang Anda kelola akan ditampilkan di sini.</p>
        </div>
    @endif
</div>

@endsection
