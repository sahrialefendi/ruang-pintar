@extends('layouts.dashboard')
@section('title','Nilai Saya')
@section('page-heading','Nilai Saya')
@section('content')
<div class="container-fluid py-3">
    <div class="rounded-4 p-4 mb-4 text-white" style="background:linear-gradient(120deg,#7047C6,#9B68DC,#72B9E9)">
        <h2 class="fw-bold">Rekap Nilai Saya</h2>
        <p class="mb-0">Nilai dan umpan balik dari dosen.</p>
    </div>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Tugas</th><th>Mata Kuliah</th><th>Dosen</th><th>Nilai</th><th>Tanggal</th><th>Feedback</th></tr></thead>
                    <tbody>
                    @forelse($nilai as $item)
                        <tr>
                            <td>{{ $item->pengumpulan?->tugas?->judul ?? '-' }}</td>
                            <td>{{ $item->pengumpulan?->tugas?->mataKuliah?->nama_mk ?? '-' }}</td>
                            <td>{{ $item->dosen?->nama ?? '-' }}</td>
                            <td><span class="badge bg-success-subtle text-success">{{ number_format((float)$item->nilai,2) }}</span></td>
                            <td>{{ $item->tanggal_penilaian?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $item->feedback ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-secondary">Belum ada nilai yang diterbitkan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $nilai->links() }}
        </div>
    </div>
</div>
@endsection