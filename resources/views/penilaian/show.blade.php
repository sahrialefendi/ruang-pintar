@extends('layouts.dashboard')
@section('title','Detail Penilaian')
@section('page-heading','Detail Penilaian')
@section('content')
<div class="container-fluid py-3">
    <a href="{{ route('penilaian.index') }}" class="text-decoration-none">← Kembali ke daftar penilaian</a>
    <div class="row g-4 mt-2">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold">{{ $pengumpulan->tugas?->judul ?? 'Tugas' }}</h3>
                    <p class="text-secondary">{{ $pengumpulan->tugas?->mataKuliah?->nama_mk ?? '-' }}</p>
                    <hr>
                    <p><strong>Mahasiswa:</strong> {{ $pengumpulan->mahasiswa?->nama ?? '-' }}</p>
                    <p><strong>NIM:</strong> {{ $pengumpulan->mahasiswa?->nim ?? '-' }}</p>
                    <p><strong>Deadline:</strong> {{ $pengumpulan->tugas?->deadline?->format('d M Y H:i') ?? '-' }}</p>
                    <p><strong>Dikumpulkan:</strong> {{ $pengumpulan->tanggal_pengumpulan?->format('d M Y H:i') ?? '-' }}</p>
                    <h5 class="fw-bold mt-4">Instruksi Tugas</h5>
                    <div style="white-space:pre-line">{{ $pengumpulan->tugas?->deskripsi ?? '-' }}</div>
                    <h5 class="fw-bold mt-4">Jawaban Mahasiswa</h5>
                    @if($pengumpulan->file_pengumpulan)
                        <a href="{{ route('pengumpulan.download',$pengumpulan) }}" class="btn btn-outline-primary rounded-pill">Unduh Jawaban</a>
                    @else
                        <p class="text-secondary">Tidak ada file jawaban.</p>
                    @endif
                    @if($pengumpulan->catatan)
                        <div class="rounded-3 p-3 mt-3" style="background:#F5F3FA">{{ $pengumpulan->catatan }}</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold">{{ $pengumpulan->nilai ? 'Perbarui Nilai' : 'Beri Penilaian' }}</h5>
                    <p class="small text-secondary">Nilai maksimal: {{ number_format((float)($pengumpulan->tugas?->nilai_maksimal ?? 100),2) }}</p>
                    <form method="POST" action="{{ $pengumpulan->nilai ? route('penilaian.update',$pengumpulan) : route('penilaian.store',$pengumpulan) }}">
                        @csrf
                        @if($pengumpulan->nilai) @method('PUT') @endif
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nilai</label>
                            <input type="number" name="nilai" class="form-control" min="0" max="{{ $pengumpulan->tugas?->nilai_maksimal ?? 100 }}" step="0.01" required value="{{ old('nilai',$pengumpulan->nilai?->nilai) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Feedback</label>
                            <textarea name="feedback" rows="5" class="form-control">{{ old('feedback',$pengumpulan->nilai?->feedback) }}</textarea>
                        </div>
                        <button class="btn btn-primary rounded-pill w-100">Simpan Penilaian</button>
                    </form>
                    @if($pengumpulan->nilai)
                        <form method="POST" action="{{ route('penilaian.destroy',$pengumpulan) }}" class="mt-2" onsubmit="return confirm('Hapus nilai ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger rounded-pill w-100">Hapus Nilai</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection