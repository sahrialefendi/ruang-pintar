@extends('layouts.dashboard')

@section('title', 'Pembelajaran')
@section('page-heading', 'Pembelajaran')

@section('content')
<div class="container-fluid py-3">
    <div class="rounded-4 p-4 p-lg-5 mb-4 text-white"
         style="background:linear-gradient(120deg,#7047C6,#9B68DC 60%,#72B9E9);">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="badge rounded-pill bg-white text-primary mb-3">RUANG BELAJAR</span>
                <h2 class="fw-bold mb-2">Selamat datang di ruang pembelajaran!</h2>
                <p class="mb-0 opacity-75">
                    Akses materi, kerjakan tugas, dan pantau kegiatan perkuliahanmu.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <i class="bi bi-mortarboard" style="font-size:5rem;opacity:.75;"></i>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-1">Mata Kuliah Saya</h4>
            <p class="text-secondary mb-0">Mata kuliah yang pendaftarannya telah diterima.</p>
        </div>
        <a href="{{ route('pendaftaran.katalog') }}" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Cari Mata Kuliah
        </a>
    </div>

    <div class="row g-4">
        @forelse($pendaftaran as $item)
            @php($mk = $item->mataKuliah)
            @if($mk)
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div style="height:9px;background:linear-gradient(90deg,#7047C6,#72B9E9);"></div>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background:#F0EAFE;color:#7047C6;">
                                    {{ $mk->kode_mk }}
                                </span>
                                <span class="badge bg-success-subtle text-success rounded-pill">
                                    Diterima
                                </span>
                            </div>

                            <h5 class="fw-bold mb-2">{{ $mk->nama_mk }}</h5>
                            <p class="text-secondary small mb-3">
                                {{ \Illuminate\Support\Str::limit($mk->deskripsi ?? 'Belum ada deskripsi mata kuliah.', 110) }}
                            </p>

                            <div class="small text-secondary mb-2">
                                <i class="bi bi-person-video3 me-2"></i>
                                {{ $mk->dosen?->nama ?? 'Dosen belum tersedia' }}
                            </div>
                            <div class="small text-secondary mb-3">
                                <i class="bi bi-journal-text me-2"></i>
                                {{ $mk->sks }} SKS · Semester {{ $mk->semester }}
                            </div>

                            <div class="mt-auto">
                                <a href="{{ route('pembelajaran.show', $mk) }}"
                                   class="btn btn-primary w-100 rounded-pill">
                                    Masuk Ruang Belajar
                                    <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-journal-x text-secondary" style="font-size:3rem;"></i>
                        <h5 class="fw-bold mt-3">Belum Ada Mata Kuliah</h5>
                        <p class="text-secondary">
                            Kamu belum memiliki mata kuliah dengan status pendaftaran diterima.
                        </p>
                        <a href="{{ route('pendaftaran.katalog') }}" class="btn btn-primary rounded-pill px-4">
                            Jelajahi Mata Kuliah
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $pendaftaran->links() }}
    </div>
</div>
@endsection