
@extends('layouts.dashboard')

@section('title', 'Pendaftaran Saya')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Pendaftaran Saya</h2>
        <p class="text-secondary mb-0">
            Pantau status pengajuan mata kuliah Anda.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-md-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <h5 class="fw-bold mb-0">Riwayat Pengajuan</h5>

                <a href="{{ route('pendaftaran.katalog') }}"
                   class="btn btn-primary">
                    + Cari Mata Kuliah
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="text-secondary small">
                            <th>No.</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen</th>
                            <th>SKS</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pendaftaran as $index => $item)
                            <tr>
                                <td>{{ $pendaftaran->firstItem() + $index }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->mataKuliah?->nama_mk ?? '-' }}
                                    </div>
                                    <small class="text-secondary">
                                        {{ $item->mataKuliah?->kode_mk ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $item->mataKuliah?->dosen?->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->mataKuliah?->sks ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->tanggal_daftar?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    @if($item->status === 'diterima')
                                        <span class="badge rounded-pill bg-success-subtle text-success">
                                            Diterima
                                        </span>
                                    @elseif($item->status === 'ditolak')
                                        <span class="badge rounded-pill bg-danger-subtle text-danger">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->status === 'menunggu')
                                        <form
                                            action="{{ route('pendaftaran.destroy', $item) }}"
                                            method="POST"
                                            onsubmit="return confirm('Batalkan pengajuan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-secondary small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div style="font-size:38px;">📝</div>
                                    <h6 class="fw-bold mt-2">
                                        Belum Ada Pendaftaran
                                    </h6>
                                    <p class="text-secondary small">
                                        Silakan pilih mata kuliah melalui katalog.
                                    </p>
                                    <a href="{{ route('pendaftaran.katalog') }}"
                                       class="btn btn-primary">
                                        Buka Katalog
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pendaftaran->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
