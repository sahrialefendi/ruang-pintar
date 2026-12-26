@extends('layouts.dashboard')

@section('title', 'Ruang Belajar')
@section('page-heading', 'Ruang Belajar')

@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <a href="{{ route('pembelajaran.index') }}" class="text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Pembelajaran
        </a>
    </div>

    <div class="rounded-4 p-4 p-lg-5 mb-4 text-white"
         style="background:linear-gradient(120deg,#26334A,#7047C6 65%,#9B68DC);">
        <span class="badge rounded-pill bg-white text-primary mb-3">
            {{ $mataKuliah->kode_mk }}
        </span>
        <h2 class="fw-bold mb-2">{{ $mataKuliah->nama_mk }}</h2>
        <p class="mb-3 opacity-75">
            {{ $mataKuliah->deskripsi ?: 'Selamat belajar dan ikuti seluruh materi serta tugas.' }}
        </p>
        <div class="d-flex flex-wrap gap-3 small">
            <span><i class="bi bi-person-video3 me-1"></i>{{ $mataKuliah->dosen?->nama ?? '-' }}</span>
            <span><i class="bi bi-journal-text me-1"></i>{{ $mataKuliah->sks }} SKS</span>
            <span><i class="bi bi-calendar3 me-1"></i>Semester {{ $mataKuliah->semester }}</span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small">Total Materi</div>
                    <div class="fs-2 fw-bold" style="color:#7047C6;">{{ $materi->count() }}</div>
                    <i class="bi bi-journal-richtext text-secondary"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small">Tugas Aktif</div>
                    <div class="fs-2 fw-bold text-info">{{ $tugas->count() }}</div>
                    <i class="bi bi-clipboard-check text-secondary"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small">Tugas Dikumpulkan</div>
                    <div class="fs-2 fw-bold text-success">{{ $pengumpulan->count() }}</div>
                    <i class="bi bi-cloud-check text-secondary"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small">Belum Dikumpulkan</div>
                    <div class="fs-2 fw-bold text-warning">
                        {{ max(0, $tugas->count() - $pengumpulan->count()) }}
                    </div>
                    <i class="bi bi-hourglass-split text-secondary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 p-4 pb-2">
                    <h5 class="fw-bold mb-1"><i class="bi bi-journal-richtext me-2" style="color:#7047C6;"></i>Materi Pembelajaran</h5>
                    <p class="text-secondary small mb-0">Materi yang telah dipublikasikan oleh dosen.</p>
                </div>
                <div class="card-body p-4">
                    @forelse($materi as $item)
                        <div class="d-flex align-items-start gap-3 p-3 rounded-4 mb-3"
                             style="background:#F5F3FA;">
                            <div class="rounded-3 p-3" style="background:#E9DFFF;color:#7047C6;">
                                <i class="bi bi-file-earmark-text fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">{{ $item->judul }}</h6>
                                <p class="text-secondary small mb-2">
                                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 100) }}
                                </p>
                                <small class="text-secondary">
                                    {{ $item->tanggal_publikasi?->format('d M Y') ?? '-' }}
                                </small>
                            </div>
                            <a href="{{ route('pembelajaran.materi', $item) }}"
                               class="btn btn-sm btn-outline-primary rounded-pill">
                                Buka
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-4 text-secondary">
                            <i class="bi bi-folder2-open fs-1"></i>
                            <p class="mb-0 mt-2">Belum ada materi yang dipublikasikan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 p-4 pb-2">
                    <h5 class="fw-bold mb-1"><i class="bi bi-clipboard-check me-2 text-info"></i>Daftar Tugas</h5>
                    <p class="text-secondary small mb-0">Selesaikan tugas sebelum batas waktu.</p>
                </div>
                <div class="card-body p-4">
                    @forelse($tugas as $item)
                        @php($hasil = $pengumpulan->get($item->id))
                        <div class="p-3 rounded-4 mb-3" style="background:#EEF7FC;">
                            <div class="d-flex justify-content-between gap-2">
                                <h6 class="fw-bold mb-1">{{ $item->judul }}</h6>
                                @if($hasil)
                                    <span class="badge bg-success-subtle text-success align-self-start">Dikumpulkan</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning align-self-start">Belum</span>
                                @endif
                            </div>
                            <div class="small text-secondary mb-2">
                                Deadline: {{ $item->deadline?->format('d M Y, H:i') ?? '-' }}
                            </div>
                            <a href="{{ route('pembelajaran.tugas', $item) }}"
                               class="btn btn-sm btn-primary rounded-pill px-3">
                                Lihat Tugas
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-4 text-secondary">
                            <i class="bi bi-clipboard-x fs-1"></i>
                            <p class="mb-0 mt-2">Belum ada tugas aktif.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection