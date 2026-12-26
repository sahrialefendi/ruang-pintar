@extends('layouts.dashboard')
@section('title','Laporan Akademik')
@section('page-heading','Laporan Akademik')
@section('content')
<div class="container-fluid py-3">
    <div class="rounded-4 p-4 mb-4 text-white" style="background:linear-gradient(120deg,#26334A,#7047C6,#72B9E9)">
        <h2 class="fw-bold">Laporan Akademik</h2>
        <p class="mb-0">Ringkasan aktivitas akademik seluruh pengguna.</p>
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            ['Mahasiswa',$totalMahasiswa],
            ['Dosen',$totalDosen],
            ['Mata Kuliah',$totalMataKuliah],
            ['Pendaftaran',$totalPendaftaran],
            ['Pengumpulan',$totalPengumpulan],
            ['Penilaian',$totalPenilaian]
        ] as $s)
            <div class="col-6 col-xl-2">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-3">
                        <small class="text-secondary">{{ $s[0] }}</small>
                        <div class="fs-3 fw-bold">{{ number_format($s[1]) }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="fw-bold mb-0">Filter Laporan</h5>
                <a href="{{ route('laporan.cetak.pengumpulan') }}" target="_blank" class="btn btn-outline-primary rounded-pill">
                    <i class="bi bi-printer me-1"></i>Cetak
                </a>
            </div>
            <form method="GET" action="{{ route('laporan.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Mata Kuliah</label>
                    <select name="mata_kuliah_id" class="form-select">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach($mataKuliah as $mk)
                            <option value="{{ $mk->id }}" @selected((string)request('mata_kuliah_id') === (string)$mk->id)>
                                {{ $mk->kode_mk }} — {{ $mk->nama_mk }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary rounded-pill w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Data Pengumpulan Tugas</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Mahasiswa</th><th>Tugas</th><th>Mata Kuliah</th><th>Tanggal</th><th>Status</th><th>Nilai</th><th></th></tr></thead>
                    <tbody>
                    @forelse($pengumpulan as $item)
                        <tr>
                            <td>{{ $item->mahasiswa?->nama ?? '-' }}<small class="d-block text-secondary">{{ $item->mahasiswa?->nim ?? '-' }}</small></td>
                            <td>{{ $item->tugas?->judul ?? '-' }}</td>
                            <td>{{ $item->tugas?->mataKuliah?->nama_mk ?? '-' }}</td>
                            <td>{{ $item->tanggal_pengumpulan?->format('d M Y H:i') ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_',' ',$item->status)) }}</td>
                            <td>{{ $item->nilai ? number_format((float)$item->nilai->nilai,2) : 'Belum dinilai' }}</td>
                            <td><a href="{{ route('laporan.nilai-mahasiswa',$item->mahasiswa) }}" class="btn btn-sm btn-light rounded-pill">Nilai</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5 text-secondary">Belum ada data pengumpulan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pengumpulan->links() }}
        </div>
    </div>
</div>
@endsection