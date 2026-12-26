@extends('layouts.dashboard')

@section('title', 'Aktivitas Belajar')
@section('page-heading', 'Aktivitas Belajar')

@section('content')
<div class="container-fluid py-3">
    <div class="rounded-4 p-4 p-lg-5 mb-4 text-white"
         style="background:linear-gradient(120deg,#7047C6,#9B68DC 65%,#72B9E9);">
        <span class="badge rounded-pill bg-white text-primary mb-3">RINGKASAN BELAJAR</span>
        <h2 class="fw-bold mb-2">Perjalanan belajarmu</h2>
        <p class="mb-0 opacity-75">
            Pantau mata kuliah, materi, pengumpulan tugas, dan hasil penilaianmu.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small">Mata Kuliah Diikuti</div>
                    <div class="fs-2 fw-bold" style="color:#7047C6;">{{ $pendaftaran->count() }}</div>
                    <i class="bi bi-journals text-secondary"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small">Materi Tersedia</div>
                    <div class="fs-2 fw-bold text-info">{{ $totalMateri }}</div>
                    <i class="bi bi-journal-richtext text-secondary"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small">Tugas Dikumpulkan</div>
                    <div class="fs-2 fw-bold text-success">{{ $totalDikumpulkan }}</div>
                    <i class="bi bi-cloud-check text-secondary"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small">Tugas Sudah Dinilai</div>
                    <div class="fs-2 fw-bold text-warning">{{ $totalDinilai }}</div>
                    <i class="bi bi-award text-secondary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 p-4 pb-2">
                    <h5 class="fw-bold mb-1">Mata Kuliah Aktif</h5>
                    <p class="text-secondary small mb-0">Daftar mata kuliah yang sudah diterima.</p>
                </div>
                <div class="card-body p-4">
                    @forelse($pendaftaran as $item)
                        @if($item->mataKuliah)
                            <div class="rounded-4 p-3 mb-3" style="background:#F5F3FA;">
                                <div class="fw-bold">{{ $item->mataKuliah->nama_mk }}</div>
                                <div class="small text-secondary mb-2">
                                    {{ $item->mataKuliah->kode_mk }}
                                    · {{ $item->mataKuliah->dosen?->nama ?? '-' }}
                                </div>
                                <a href="{{ route('pembelajaran.show', $item->mataKuliah) }}"
                                   class="btn btn-sm btn-outline-primary rounded-pill">
                                    Buka Pembelajaran
                                </a>
                            </div>
                        @endif
                    @empty
                        <p class="text-secondary text-center py-3 mb-0">
                            Belum ada mata kuliah yang diterima.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 p-4 pb-2">
                    <h5 class="fw-bold mb-1">Riwayat Pengumpulan Tugas</h5>
                    <p class="text-secondary small mb-0">Aktivitas pengumpulan terbaru.</p>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Tugas</th>
                                    <th>Tanggal</th>
                                    <th>Nilai</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pengumpulan as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $item->tugas?->judul ?? '-' }}</div>
                                            <small class="text-secondary">
                                                {{ $item->tugas?->mataKuliah?->nama_mk ?? '-' }}
                                            </small>
                                        </td>
                                        <td class="small">
                                            {{ $item->tanggal_pengumpulan?->format('d M Y') ?? '-' }}
                                        </td>
                                        <td>
                                            @if($item->nilai)
                                                <span class="badge bg-success-subtle text-success">
                                                    {{ number_format((float) $item->nilai->nilai, 2) }}
                                                </span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning">Belum dinilai</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('aktivitas-mahasiswa.show', $item) }}"
                                               class="btn btn-sm btn-light rounded-pill">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">
                                            Belum ada aktivitas pengumpulan tugas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $pengumpulan->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection