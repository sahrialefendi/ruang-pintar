@extends('layouts.dashboard')
@section('title','Pusat Aktivitas')
@section('page-heading','Pusat Aktivitas')
@section('content')
<div class="container-fluid py-3">
    <div class="rounded-4 p-4 mb-4 text-white" style="background:linear-gradient(120deg,#26334A,#7047C6,#35B9AE)">
        <h2 class="fw-bold">Pusat Aktivitas</h2>
        <p class="mb-0">Informasi materi, tugas, dan pengumpulan terbaru.</p>
    </div>
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Materi Terbaru</h5>
                    @forelse($materi as $item)
                        <div class="d-flex justify-content-between gap-2 border-bottom py-3">
                            <div>
                                <strong>{{ $item->judul }}</strong>
                                <small class="d-block text-secondary">{{ $item->mataKuliah?->nama_mk ?? '-' }}</small>
                                <small class="text-secondary">{{ $item->created_at?->diffForHumans() }}</small>
                            </div>
                            @if(auth()->user()->role === 'mahasiswa')
                                <a href="{{ route('pembelajaran.materi',$item) }}" class="btn btn-sm btn-light rounded-pill">Buka</a>
                            @else
                                <a href="{{ route('materi.show',$item) }}" class="btn btn-sm btn-light rounded-pill">Lihat</a>
                            @endif
                        </div>
                    @empty
                        <p class="text-secondary">Belum ada pembaruan materi.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Tugas Terbaru</h5>
                    @forelse($tugas as $item)
                        <div class="d-flex justify-content-between gap-2 border-bottom py-3">
                            <div>
                                <strong>{{ $item->judul }}</strong>
                                <small class="d-block text-secondary">{{ $item->mataKuliah?->nama_mk ?? '-' }}</small>
                                <small class="text-secondary">Deadline: {{ $item->deadline?->format('d M Y H:i') ?? '-' }}</small>
                            </div>
                            @if(auth()->user()->role === 'mahasiswa')
                                <a href="{{ route('pembelajaran.tugas',$item) }}" class="btn btn-sm btn-light rounded-pill">Buka</a>
                            @else
                                <a href="{{ route('tugas.show',$item) }}" class="btn btn-sm btn-light rounded-pill">Lihat</a>
                            @endif
                        </div>
                    @empty
                        <p class="text-secondary">Belum ada pembaruan tugas.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Pengumpulan Terbaru</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Tugas</th><th>Mahasiswa</th><th>Waktu</th><th>Penilaian</th><th></th></tr></thead>
                            <tbody>
                            @forelse($pengumpulan as $item)
                                <tr>
                                    <td>{{ $item->tugas?->judul ?? '-' }}</td>
                                    <td>{{ $item->mahasiswa?->nama ?? (auth()->user()->role === 'mahasiswa' ? 'Saya' : '-') }}</td>
                                    <td>{{ $item->tanggal_pengumpulan?->format('d M Y H:i') ?? '-' }}</td>
                                    <td>{{ $item->nilai ? 'Sudah dinilai' : 'Menunggu' }}</td>
                                    <td>
                                        @if(auth()->user()->role === 'mahasiswa')
                                            <a href="{{ route('aktivitas-mahasiswa.show',$item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                        @else
                                            <a href="{{ route('pengumpulan.show',$item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary">Belum ada pengumpulan.</td></tr>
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