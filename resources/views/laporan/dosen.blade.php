@extends('layouts.dashboard')
@section('title','Laporan Dosen')
@section('page-heading','Laporan Dosen')
@section('content')
<div class="container-fluid py-3">
    <div class="rounded-4 p-4 mb-4 text-white" style="background:linear-gradient(120deg,#26334A,#7047C6,#35B9AE)">
        <h2 class="fw-bold">Laporan Pembelajaran</h2>
        <p class="mb-0">Ringkasan mata kuliah yang diampu {{ $dosen->nama }}.</p>
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            ['Mata Kuliah',$mataKuliah->count()],
            ['Mahasiswa Aktif',$totalMahasiswa],
            ['Pengumpulan',$totalPengumpulan],
            ['Sudah Dinilai',$totalPenilaian]
        ] as $s)
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <small class="text-secondary">{{ $s[0] }}</small>
                        <div class="fs-2 fw-bold">{{ number_format($s[1]) }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Mata Kuliah yang Diampu</h5>
            <div class="row g-3">
                @forelse($mataKuliah as $mk)
                    <div class="col-md-6 col-xl-4">
                        <div class="rounded-4 p-3 h-100" style="background:#F5F3FA">
                            <strong>{{ $mk->nama_mk }}</strong>
                            <small class="d-block text-secondary">{{ $mk->kode_mk }} · {{ $mk->sks }} SKS</small>
                            <div class="small mt-2">{{ $mk->materi_count }} materi · {{ $mk->tugas_count }} tugas</div>
                            <a href="{{ route('laporan.rekap-mata-kuliah',$mk) }}" class="btn btn-sm btn-outline-primary rounded-pill mt-3">Lihat Rekap</a>
                        </div>
                    </div>
                @empty
                    <p class="text-secondary">Belum ada mata kuliah.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Riwayat Pengumpulan</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Mahasiswa</th><th>Tugas</th><th>Mata Kuliah</th><th>Tanggal</th><th>Nilai</th><th></th></tr></thead>
                    <tbody>
                    @forelse($pengumpulan as $item)
                        <tr>
                            <td>{{ $item->mahasiswa?->nama ?? '-' }}</td>
                            <td>{{ $item->tugas?->judul ?? '-' }}</td>
                            <td>{{ $item->tugas?->mataKuliah?->nama_mk ?? '-' }}</td>
                            <td>{{ $item->tanggal_pengumpulan?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $item->nilai ? number_format((float)$item->nilai->nilai,2) : 'Belum dinilai' }}</td>
                            <td><a href="{{ route('penilaian.show',$item) }}" class="btn btn-sm btn-outline-primary rounded-pill">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary">Belum ada pengumpulan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pengumpulan->links() }}
        </div>
    </div>
</div>
@endsection