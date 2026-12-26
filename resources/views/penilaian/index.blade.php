@extends('layouts.dashboard')
@section('title','Penilaian Tugas')
@section('page-heading','Penilaian Tugas')
@section('content')
<div class="container-fluid py-3">
    <div class="rounded-4 p-4 mb-4 text-white" style="background:linear-gradient(120deg,#26334A,#7047C6,#9B68DC)">
        <h2 class="fw-bold">Penilaian Pengumpulan Tugas</h2>
        <p class="mb-0">Periksa jawaban mahasiswa dan berikan penilaian.</p>
    </div>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Mahasiswa</th><th>Tugas</th><th>Mata Kuliah</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse($pengumpulan as $item)
                        <tr>
                            <td>{{ $item->mahasiswa?->nama ?? '-' }}<small class="d-block text-secondary">{{ $item->mahasiswa?->nim ?? '-' }}</small></td>
                            <td>{{ $item->tugas?->judul ?? '-' }}</td>
                            <td>{{ $item->tugas?->mataKuliah?->nama_mk ?? '-' }}</td>
                            <td>{{ $item->tanggal_pengumpulan?->format('d M Y H:i') ?? '-' }}</td>
                            <td>
                                @if($item->nilai)
                                    <span class="badge bg-success-subtle text-success">Sudah dinilai</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning">Belum dinilai</span>
                                @endif
                            </td>
                            <td><a href="{{ route('penilaian.show',$item) }}" class="btn btn-sm btn-primary rounded-pill">{{ $item->nilai ? 'Edit Nilai' : 'Nilai' }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-secondary">Belum ada pengumpulan tugas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pengumpulan->links() }}
        </div>
    </div>
</div>
@endsection