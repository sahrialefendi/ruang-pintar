
@extends('layouts.dashboard')

@section('title', 'Detail Dosen')

@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1" style="color:#26334A;">
                Detail Dosen
            </h3>
            <p class="text-secondary mb-0">
                Informasi lengkap data dosen Ruang Pintar.
            </p>
        </div>

        <a href="{{ route('dosen.index') }}"
           class="btn btn-light border rounded-3 px-3">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

    {{-- Profil Dosen --}}
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-4">

                <div class="col-md-auto text-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto"
                         style="width:110px;height:110px;background:#F0EAFE;color:#7047C6;font-size:42px;">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </div>

                <div class="col">
                    <span class="badge rounded-pill px-3 py-2 mb-2"
                          style="background:#EEE8FC;color:#7047C6;">
                        DATA DOSEN
                    </span>

                    <h4 class="fw-bold mb-1" style="color:#26334A;">
                        {{ $dosen->nama ?? $dosen->user->name ?? 'Nama tidak tersedia' }}
                    </h4>

                    <p class="text-secondary mb-2">
                        <i class="bi bi-envelope me-2"></i>
                        {{ $dosen->user->email ?? $dosen->email ?? '-' }}
                    </p>

                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>
                        Data Dosen
                    </span>
                </div>

            </div>
        </div>
    </div>

    {{-- Informasi Dosen --}}
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0" style="color:#26334A;">
                <i class="bi bi-person-lines-fill me-2" style="color:#7047C6;"></i>
                Informasi Pribadi
            </h5>
        </div>

        <div class="card-body p-4">
            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-secondary d-block mb-1">Nama Lengkap</small>
                    <div class="fw-semibold">
                        {{ $dosen->nama ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary d-block mb-1">NIDN</small>
                    <div class="fw-semibold">
                        {{ $dosen->nidn ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary d-block mb-1">Email</small>
                    <div class="fw-semibold">
                        {{ $dosen->user->email ?? $dosen->email ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary d-block mb-1">Nomor Telepon</small>
                    <div class="fw-semibold">
                        {{ $dosen->no_hp ?? $dosen->telepon ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary d-block mb-1">Jenis Kelamin</small>
                    <div class="fw-semibold">
                        {{ $dosen->jenis_kelamin ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary d-block mb-1">Alamat</small>
                    <div class="fw-semibold">
                        {{ $dosen->alamat ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Mata Kuliah --}}
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0" style="color:#26334A;">
                <i class="bi bi-book me-2" style="color:#35B9AE;"></i>
                Mata Kuliah yang Diampu
            </h5>
        </div>

        <div class="card-body p-4">
            @if(isset($dosen->mataKuliah) && $dosen->mataKuliah->count())
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-secondary">
                                <th>Kode Mata Kuliah</th>
                                <th>Nama Mata Kuliah</th>
                                <th>Semester</th>
                                <th>SKS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dosen->mataKuliah as $mk)
                                <tr>
                                    <td>{{ $mk->kode_mk ?? '-' }}</td>
                                    <td class="fw-semibold">{{ $mk->nama_mk ?? '-' }}</td>
                                    <td>{{ $mk->semester ?? '-' }}</td>
                                    <td>{{ $mk->sks ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="bi bi-journal-x fs-1 text-secondary"></i>
                    <p class="text-secondary mt-2 mb-0">
                        Belum ada mata kuliah yang diampu.
                    </p>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
