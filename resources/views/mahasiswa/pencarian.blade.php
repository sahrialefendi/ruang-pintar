@extends('layouts.dashboard')
@section('title','Pencarian Mahasiswa')
@section('page-heading','Pencarian Mahasiswa')
@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <h3 class="fw-bold">Pencarian Mahasiswa</h3>
        <p class="text-secondary">Cari berdasarkan nama, NIM, program studi, angkatan, atau email.</p>
    </div>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('mahasiswa.pencarian') }}" class="input-group mb-4">
                <input name="q" value="{{ $kataKunci }}" class="form-control" placeholder="Masukkan nama atau NIM">
                <button class="btn btn-primary px-4">Cari</button>
                <a href="{{ route('mahasiswa.pencarian') }}" class="btn btn-light">Reset</a>
            </form>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Nama</th><th>NIM</th><th>Program Studi</th><th>Angkatan</th><th>Pengumpulan</th><th></th></tr></thead>
                    <tbody>
                    @forelse($mahasiswa as $item)
                        <tr>
                            <td>{{ $item->nama }}<small class="d-block text-secondary">{{ $item->user?->email ?? '-' }}</small></td>
                            <td>{{ $item->nim }}</td>
                            <td>{{ $item->program_studi }}</td>
                            <td>{{ $item->angkatan }}</td>
                            <td>{{ $item->pengumpulan_tugas_count }}</td>
                            <td><a href="{{ route('mahasiswa.show',$item) }}" class="btn btn-sm btn-outline-primary rounded-pill">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-secondary">Tidak ada mahasiswa yang cocok.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $mahasiswa->links() }}
        </div>
    </div>
</div>
@endsection