
@extends('layouts.dashboard')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Detail Mahasiswa</h2>
            <p class="text-secondary mb-0">
                Profil dan aktivitas akademik mahasiswa.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('mahasiswa.edit', $mahasiswa) }}"
               class="btn btn-primary">
                Edit Mahasiswa
            </a>

            <a href="{{ route('mahasiswa.index') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 text-center">

                    @if($mahasiswa->foto)
                        <img
                            src="{{ asset('storage/' . $mahasiswa->foto) }}"
                            alt="Foto mahasiswa"
                            class="rounded-circle mb-3"
                            style="width:120px;height:120px;object-fit:cover;"
                        >
                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold"
                             style="width:120px;height:120px;background:linear-gradient(135deg,#7047C6,#A98AE8);color:white;font-size:42px;">
                            {{ strtoupper(substr($mahasiswa->nama, 0, 1)) }}
                        </div>
                    @endif

                    <h4 class="fw-bold mb-1">{{ $mahasiswa->nama }}</h4>
                    <p class="text-secondary mb-2">{{ $mahasiswa->nim }}</p>

                    <span class="badge rounded-pill bg-primary-subtle text-primary">
                        Mahasiswa
                    </span>

                    <hr class="my-4">

                    <div class="text-start">
                        <div class="small text-secondary">Email</div>
                        <div class="fw-semibold mb-3">
                            {{ $mahasiswa->user?->email ?? '-' }}
                        </div>

                        <div class="small text-secondary">Program Studi</div>
                        <div class="fw-semibold mb-3">
                            {{ $mahasiswa->program_studi }}
                        </div>

                        <div class="small text-secondary">Angkatan</div>
                        <div class="fw-semibold mb-3">
                            {{ $mahasiswa->angkatan }}
                        </div>

                        <div class="small text-secondary">Jenis Kelamin</div>
                        <div class="fw-semibold mb-3">
                            {{ $mahasiswa->jenis_kelamin ?: '-' }}
                        </div>

                        <div class="small text-secondary">Nomor HP</div>
                        <div class="fw-semibold mb-3">
                            {{ $mahasiswa->no_hp ?: '-' }}
                        </div>

                        <div class="small text-secondary">Alamat</div>
                        <div class="fw-semibold">
                            {{ $mahasiswa->alamat ?: '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-8">

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="text-secondary small">
                                Mata Kuliah Terdaftar
                            </div>
                            <h2 class="fw-bold mb-0">
                                {{ $mahasiswa->pendaftaranMataKuliah->count() }}
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="text-secondary small">
                                Total Pengumpulan Tugas
                            </div>
                            <h2 class="fw-bold mb-0">
                                {{ $mahasiswa->pengumpulanTugas->count() }}
                            </h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Mata Kuliah Mahasiswa</h5>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-secondary small">
                                    <th>Mata Kuliah</th>
                                    <th>Dosen</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($mahasiswa->pendaftaranMataKuliah as $pendaftaran)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $pendaftaran->mataKuliah?->nama_mk ?? '-' }}
                                            </div>
                                            <small class="text-secondary">
                                                {{ $pendaftaran->mataKuliah?->kode_mk ?? '' }}
                                            </small>
                                        </td>

                                        <td>
                                            {{ $pendaftaran->mataKuliah?->dosen?->nama ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $pendaftaran->tanggal_daftar
                                                ? \Illuminate\Support\Carbon::parse($pendaftaran->tanggal_daftar)->format('d/m/Y')
                                                : '-' }}
                                        </td>

                                        <td>
                                            <span class="badge rounded-pill
                                                {{ $pendaftaran->status === 'diterima' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                                {{ ucfirst($pendaftaran->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">
                                            Belum mendaftar mata kuliah.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Riwayat Pengumpulan Tugas</h5>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-secondary small">
                                    <th>Tugas</th>
                                    <th>Mata Kuliah</th>
                                    <th>Tanggal Kumpul</th>
                                    <th>Nilai</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($mahasiswa->pengumpulanTugas as $pengumpulan)
                                    <tr>
                                        <td>
                                            {{ $pengumpulan->tugas?->judul ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $pengumpulan->tugas?->mataKuliah?->nama_mk ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $pengumpulan->tanggal_pengumpulan
                                                ? \Illuminate\Support\Carbon::parse($pengumpulan->tanggal_pengumpulan)->format('d/m/Y H:i')
                                                : '-' }}
                                        </td>

                                        <td>
                                            @if($pengumpulan->nilai)
                                                <span class="badge rounded-pill bg-success-subtle text-success">
                                                    {{ $pengumpulan->nilai->nilai }}
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-warning-subtle text-warning">
                                                    Belum dinilai
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">
                                            Belum ada pengumpulan tugas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
