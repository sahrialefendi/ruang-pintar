
@extends('layouts.dashboard')

@section('title', 'Persetujuan Pendaftaran')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <span class="text-uppercase fw-bold"
              style="font-size:12px;letter-spacing:2px;color:#7047C6;">
            ADMINISTRASI AKADEMIK
        </span>
        <h2 class="fw-bold mt-2 mb-1">Persetujuan Pendaftaran</h2>
        <p class="text-secondary mb-0">
            Periksa dan proses pengajuan mata kuliah mahasiswa.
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

            <form method="GET"
                  action="{{ route('pendaftaran.admin') }}"
                  class="row g-2 mb-4">

                <div class="col-md-6">
                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        value="{{ request('q') }}"
                        placeholder="Cari nama mahasiswa, NIM, atau mata kuliah..."
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu"
                            @selected(request('status') === 'menunggu')>
                            Menunggu
                        </option>
                        <option value="diterima"
                            @selected(request('status') === 'diterima')>
                            Diterima
                        </option>
                        <option value="ditolak"
                            @selected(request('status') === 'ditolak')>
                            Ditolak
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        Cari
                    </button>
                    <a href="{{ route('pendaftaran.admin') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="text-secondary small">
                            <th>No.</th>
                            <th>Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th class="text-end">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pendaftaran as $index => $item)
                            <tr>
                                <td>{{ $pendaftaran->firstItem() + $index }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->mahasiswa?->nama ?? '-' }}
                                    </div>
                                    <small class="text-secondary">
                                        NIM: {{ $item->mahasiswa?->nim ?? '-' }}
                                    </small>
                                </td>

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
                                        <div class="d-flex justify-content-end gap-1">

                                            <form
                                                action="{{ route('pendaftaran.status', $item) }}"
                                                method="POST"
                                                onsubmit="return confirm('Setujui pendaftaran mahasiswa ini?')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden"
                                                       name="status"
                                                       value="diterima">

                                                <button type="submit"
                                                        class="btn btn-sm btn-success">
                                                    Setujui
                                                </button>
                                            </form>

                                            <form
                                                action="{{ route('pendaftaran.status', $item) }}"
                                                method="POST"
                                                onsubmit="return confirm('Tolak pendaftaran mahasiswa ini?')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden"
                                                       name="status"
                                                       value="ditolak">

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">
                                                    Tolak
                                                </button>
                                            </form>

                                        </div>
                                    @else
                                        <span class="text-secondary small">
                                            Sudah diproses
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div style="font-size:38px;">📋</div>
                                    <h6 class="fw-bold mt-2">
                                        Belum Ada Pengajuan
                                    </h6>
                                    <p class="text-secondary small mb-0">
                                        Pengajuan mahasiswa akan tampil di sini.
                                    </p>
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
