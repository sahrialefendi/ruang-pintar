@extends('layouts.dashboard')
@section('title','Rekap Mata Kuliah')
@section('page-heading','Rekap Mata Kuliah')
@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold">{{ $mataKuliah->nama_mk }}</h3>
            <p class="text-secondary mb-0">{{ $mataKuliah->kode_mk }} · {{ $mataKuliah->sks }} SKS · Dosen {{ $mataKuliah->dosen?->nama ?? '-' }}</p>
        </div>
        <a href="{{ route('laporan.cetak.rekap-mata-kuliah',$mataKuliah) }}" target="_blank" class="btn btn-primary rounded-pill">
            <i class="bi bi-printer me-1"></i>Cetak Rekap
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4"><small class="text-secondary">Mahasiswa Diterima</small><div class="fs-2 fw-bold">{{ $pendaftaran->count() }}</div></div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4"><small class="text-secondary">Pengumpulan</small><div class="fs-2 fw-bold">{{ $pengumpulan->count() }}</div></div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4"><small class="text-secondary">Sudah Dinilai</small><div class="fs-2 fw-bold text-success">{{ $pengumpulan->filter(fn($p) => $p->nilai)->count() }}</div></div></div></div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Daftar Mahasiswa</h5>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Angkatan</th></tr></thead>
                    <tbody>
                    @forelse($pendaftaran as $item)
                        <tr>
                            <td>{{ $item->mahasiswa?->nim ?? '-' }}</td>
                            <td>{{ $item->mahasiswa?->nama ?? '-' }}</td>
                            <td>{{ $item->mahasiswa?->program_studi ?? '-' }}</td>
                            <td>{{ $item->mahasiswa?->angkatan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">Belum ada mahasiswa diterima.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Rekap Pengumpulan dan Nilai</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Mahasiswa</th><th>Tugas</th><th>Tanggal</th><th>Status</th><th>Nilai</th></tr></thead>
                    <tbody>
                    @forelse($pengumpulan as $item)
                        <tr>
                            <td>{{ $item->mahasiswa?->nama ?? '-' }}</td>
                            <td>{{ $item->tugas?->judul ?? '-' }}</td>
                            <td>{{ $item->tanggal_pengumpulan?->format('d M Y H:i') ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_',' ',$item->status)) }}</td>
                            <td>{{ $item->nilai ? number_format((float)$item->nilai->nilai,2) : 'Belum dinilai' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">Belum ada pengumpulan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection