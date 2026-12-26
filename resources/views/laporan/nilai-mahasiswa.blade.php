@extends('layouts.dashboard')
@section('title','Laporan Nilai Mahasiswa')
@section('page-heading','Laporan Nilai Mahasiswa')
@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold">Laporan Nilai Mahasiswa</h3>
            <p class="text-secondary mb-0">{{ $mahasiswa->nama }} · {{ $mahasiswa->nim }}</p>
        </div>
        <a href="{{ route('laporan.cetak.nilai-mahasiswa',$mahasiswa) }}" target="_blank" class="btn btn-primary rounded-pill">
            <i class="bi bi-printer me-1"></i>Cetak
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4"><small class="text-secondary">Nama Mahasiswa</small><h5 class="fw-bold">{{ $mahasiswa->nama }}</h5><small>{{ $mahasiswa->program_studi }} · {{ $mahasiswa->angkatan }}</small></div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4"><small class="text-secondary">Jumlah Penilaian</small><div class="fs-2 fw-bold">{{ $nilai->count() }}</div></div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4"><small class="text-secondary">Rata-rata Nilai</small><div class="fs-2 fw-bold text-success">{{ $rataRata !== null ? number_format((float)$rataRata,2) : '—' }}</div></div></div></div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Tugas</th><th>Mata Kuliah</th><th>Dosen</th><th>Nilai</th><th>Tanggal</th><th>Feedback</th></tr></thead>
                    <tbody>
                    @forelse($nilai as $item)
                        <tr>
                            <td>{{ $item->pengumpulanTugas?->tugas?->judul ?? '-' }}</td>
                            <td>{{ $item->pengumpulanTugas?->tugas?->mataKuliah?->nama_mk ?? '-' }}</td>
                            <td>{{ $item->dosen?->nama ?? '-' }}</td>
                            <td class="fw-bold text-success">{{ number_format((float)$item->nilai,2) }}</td>
                            <td>{{ $item->tanggal_penilaian?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $item->feedback ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-secondary">Mahasiswa belum memiliki nilai.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection