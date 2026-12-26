
@extends('layouts.dashboard')

@section('title', 'Detail Pengumpulan')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('pengumpulan.index') }}"
           class="text-decoration-none small">
            ← Kembali ke Pengumpulan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 p-md-5">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary mb-3">
                        {{ $pengumpulan->tugas?->mataKuliah?->kode_mk ?? '-' }}
                    </span>

                    <h3 class="fw-bold mb-2">
                        {{ $pengumpulan->tugas?->judul ?? 'Tugas' }}
                    </h3>

                    <p class="text-secondary mb-0">
                        {{ $pengumpulan->tugas?->mataKuliah?->nama_mk ?? '-' }}
                    </p>
                </div>

                @if($pengumpulan->status === 'terlambat')
                    <span class="badge rounded-pill bg-danger-subtle text-danger">
                        Terlambat
                    </span>
                @else
                    <span class="badge rounded-pill bg-success-subtle text-success">
                        Tepat Waktu
                    </span>
                @endif
            </div>

            <hr>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100"
                         style="background:#F5F3FA;">
                        <div class="small text-secondary">Nama Mahasiswa</div>
                        <div class="fw-bold">
                            {{ $pengumpulan->mahasiswa?->nama ?? '-' }}
                        </div>
                        <small class="text-secondary">
                            NIM: {{ $pengumpulan->mahasiswa?->nim ?? '-' }}
                        </small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100"
                         style="background:#EEF7FC;">
                        <div class="small text-secondary">Waktu Pengumpulan</div>
                        <div class="fw-bold">
                            {{ $pengumpulan->tanggal_pengumpulan?->format('d F Y') ?? '-' }}
                        </div>
                        <small class="text-secondary">
                            {{ $pengumpulan->tanggal_pengumpulan?->format('H:i:s') ?? '-' }}
                        </small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="rounded-4 p-3 h-100"
                         style="background:#FFF6E9;">
                        <div class="small text-secondary">Deadline</div>
                        <div class="fw-bold">
                            {{ $pengumpulan->tugas?->deadline?->format('d F Y') ?? '-' }}
                        </div>
                        <small class="text-secondary">
                            {{ $pengumpulan->tugas?->deadline?->format('H:i') ?? '-' }}
                        </small>
                    </div>
                </div>

            </div>

            <h5 class="fw-bold mb-2">Catatan Mahasiswa</h5>

            <div class="text-secondary mb-4"
                 style="white-space:pre-line;">
                {{ $pengumpulan->catatan ?: 'Tidak ada catatan.' }}
            </div>

            <div class="rounded-4 p-4 mb-4"
                 style="background:#F5F3FA;">
                <div class="fw-bold mb-2">File Jawaban</div>

                <div class="text-secondary small mb-3">
                    {{ basename($pengumpulan->file_pengumpulan ?? '') ?: 'File tidak tersedia' }}
                </div>

                <a href="{{ route('pengumpulan.download', $pengumpulan) }}"
                   class="btn btn-primary">
                    Unduh Jawaban
                </a>
            </div>

            <div class="rounded-4 p-4 mb-4"
                 style="background:#F8F7FC;">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h5 class="fw-bold mb-0">Hasil Penilaian</h5>

                    @if($pengumpulan->nilai)
                        <span class="badge rounded-pill bg-success-subtle text-success">
                            Sudah Dinilai
                        </span>
                    @else
                        <span class="badge rounded-pill bg-warning-subtle text-warning">
                            Menunggu Penilaian
                        </span>
                    @endif
                </div>

                @if($pengumpulan->nilai)
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div>
                            <div class="small text-secondary">Nilai</div>
                            <div class="fw-bold"
                                 style="font-size:32px;color:#7047C6;">
                                {{ number_format((float) $pengumpulan->nilai->nilai, 2) }}
                            </div>
                        </div>

                        <div class="text-secondary">
                            dari
                            {{ number_format((float) ($pengumpulan->tugas?->nilai_maksimal ?? 100), 0) }}
                        </div>
                    </div>

                    <div class="mb-2 small text-secondary">
                        Dosen penilai:
                        {{ $pengumpulan->nilai->dosen?->nama ?? '-' }}
                    </div>

                    <div class="fw-semibold mb-1">Feedback Dosen</div>
                    <div class="text-secondary"
                         style="white-space:pre-line;">
                        {{ $pengumpulan->nilai->feedback ?: 'Tidak ada feedback.' }}
                    </div>

                    <small class="text-secondary d-block mt-3">
                        Tanggal penilaian:
                        {{ $pengumpulan->nilai->tanggal_penilaian?->format('d F Y H:i') ?? '-' }}
                    </small>
                @else
                    <p class="text-secondary mb-0">
                        Jawaban ini belum diberikan nilai oleh dosen.
                    </p>
                @endif
            </div>

            @if(auth()->user()->role === 'mahasiswa')
                <div class="d-flex flex-wrap gap-2">
                    @if(!$pengumpulan->nilai)
                        <a href="{{ route('pengumpulan.create', $pengumpulan->tugas) }}"
                           class="btn btn-primary">
                            Perbarui Jawaban
                        </a>

                        <form action="{{ route('pengumpulan.destroy', $pengumpulan) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus pengumpulan ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger">
                                Hapus Pengumpulan
                            </button>
                        </form>
                    @endif
                </div>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'dosen'], true))
                <a href="{{ route('penilaian.index') }}"
                   class="btn btn-primary">
                    Buka Halaman Penilaian
                </a>
            @endif

        </div>
    </div>
</div>
@endsection
