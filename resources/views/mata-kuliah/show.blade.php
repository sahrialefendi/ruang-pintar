
@extends('layouts.dashboard')

@section('title', 'Detail Mata Kuliah')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Detail Mata Kuliah</h2>
            <p class="text-secondary mb-0">
                Informasi lengkap mata kuliah.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('mata-kuliah.edit', $mataKuliah) }}"
               class="btn btn-primary">
                Edit Mata Kuliah
            </a>

            <a href="{{ route('mata-kuliah.index') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                @if($mataKuliah->gambar)
                    <img
                        src="{{ asset('storage/' . $mataKuliah->gambar) }}"
                        alt="Gambar mata kuliah"
                        style="width:100%;height:260px;object-fit:cover;"
                    >
                @else
                    <div class="d-flex align-items-center justify-content-center"
                         style="height:260px;background:linear-gradient(135deg,#7047C6,#A98AE8);font-size:75px;">
                        📚
                    </div>
                @endif

                <div class="card-body p-4">
                    <span class="badge rounded-pill mb-3
                        {{ $mataKuliah->status === 'aktif' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                        {{ ucfirst($mataKuliah->status) }}
                    </span>

                    <h3 class="fw-bold">{{ $mataKuliah->nama_mk }}</h3>

                    <p class="text-secondary">
                        {{ $mataKuliah->kode_mk }}
                    </p>

                    <hr>

                    <p class="text-secondary mb-1">Deskripsi</p>
                    <p class="mb-0">
                        {{ $mataKuliah->deskripsi ?: 'Belum ada deskripsi.' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-7">

            <div class="row g-3 mb-4">

                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="text-secondary small">Semester</div>
                            <h3 class="fw-bold mb-0">
                                {{ $mataKuliah->semester }}
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="text-secondary small">Jumlah SKS</div>
                            <h3 class="fw-bold mb-0">
                                {{ $mataKuliah->sks }} SKS
                            </h3>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Dosen Pengampu</h5>

                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:50px;height:50px;background:#F0E9FF;color:#7047C6;font-weight:800;">
                            {{ strtoupper(substr($mataKuliah->dosen?->nama ?? 'D', 0, 1)) }}
                        </div>

                        <div>
                            <div class="fw-bold">
                                {{ $mataKuliah->dosen?->nama ?? 'Belum ditentukan' }}
                            </div>
                            <small class="text-secondary">
                                NIDN: {{ $mataKuliah->dosen?->nidn ?? '-' }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Ringkasan Pembelajaran</h5>

                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary">Jumlah Materi</span>
                        <strong>{{ $mataKuliah->materi->count() }}</strong>
                    </div>

                    <div class="d-flex justify-content-between py-2">
                        <span class="text-secondary">Jumlah Tugas</span>
                        <strong>{{ $mataKuliah->tugas->count() }}</strong>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
