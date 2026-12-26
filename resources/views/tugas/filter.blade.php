@extends('layouts.dashboard')
@section('title','Filter Tugas')
@section('page-heading','Filter Tugas')
@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <h3 class="fw-bold">Pencarian dan Filter Tugas</h3>
        <p class="text-secondary">Cari tugas berdasarkan kata kunci, mata kuliah, status, dan deadline.</p>
    </div>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('tugas.filter') }}" class="row g-3">
                <div class="col-lg-4">
                    <label class="form-label">Kata kunci</label>
                    <input name="q" value="{{ $kataKunci }}" class="form-control" placeholder="Judul atau deskripsi tugas">
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Mata Kuliah</label>
                    <select name="mata_kuliah_id" class="form-select">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach($daftarMataKuliah as $mk)
                            <option value="{{ $mk->id }}" @selected((string)$mataKuliahId === (string)$mk->id)>{{ $mk->kode_mk }} — {{ $mk->nama_mk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach(['aktif'=>'Aktif','draft'=>'Draft','selesai'=>'Selesai'] as $key=>$label)
                            <option value="{{ $key }}" @selected($status===$key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Deadline mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control">
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Deadline sampai</label>
                    <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="form-control">
                </div>
                <div class="col-12">
                    <button class="btn btn-primary rounded-pill px-4">Terapkan Filter</button>
                    <a href="{{ route('tugas.filter') }}" class="btn btn-light rounded-pill px-4">Reset</a>
                </div>
            </form>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Tugas</th><th>Mata Kuliah</th><th>Deadline</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse($tugas as $item)
                        <tr>
                            <td><strong>{{ $item->judul }}</strong><small class="d-block text-secondary">{{ \Illuminate\Support\Str::limit($item->deskripsi,75) }}</small></td>
                            <td>{{ $item->mataKuliah?->nama_mk ?? '-' }}</td>
                            <td>{{ $item->deadline?->format('d M Y H:i') ?? '-' }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                            <td><a href="{{ route('tugas.show',$item) }}" class="btn btn-sm btn-outline-primary rounded-pill">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-secondary">Tidak ada tugas yang sesuai.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $tugas->links() }}
        </div>
    </div>
</div>
@endsection