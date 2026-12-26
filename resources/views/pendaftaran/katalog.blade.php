
@extends('layouts.dashboard')

@section('title', 'Katalog Mata Kuliah')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <span class="text-uppercase fw-bold"
              style="font-size:12px;letter-spacing:2px;color:#7047C6;">
            PEMBELAJARAN
        </span>
        <h2 class="fw-bold mt-2 mb-1">Katalog Mata Kuliah</h2>
        <p class="text-secondary mb-0">
            Temukan mata kuliah dan ajukan pendaftaran untuk mulai belajar.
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

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('pendaftaran.katalog') }}"
                  class="row g-2">

                <div class="col-md-7">
                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        value="{{ request('q') }}"
                        placeholder="Cari nama mata kuliah, kode, atau dosen..."
                    >
                </div>

                <div class="col-md-3">
                    <select name="semester" class="form-select">
                        <option value="">Semua Semester</option>
                        @for($i = 1; $i <= 14; $i++)
                            <option value="{{ $i }}"
                                @selected((string) request('semester') === (string) $i)>
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        Cari
                    </button>
                    <a href="{{ route('pendaftaran.katalog') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">

        @forelse($mataKuliah as $item)
            @php
                $riwayat = $pendaftaranSaya->get($item->id);
            @endphp

            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

                    @if($item->gambar)
                        <img
                            src="{{ asset('storage/' . $item->gambar) }}"
                            alt="{{ $item->nama_mk }}"
                            style="height:170px;width:100%;object-fit:cover;"
                        >
                    @else
                        <div class="d-flex align-items-center justify-content-center"
                             style="height:170px;background:linear-gradient(135deg,#7047C6,#A98AE8);font-size:55px;">
                            📚
                        </div>
                    @endif

                    <div class="card-body p-4 d-flex flex-column">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge rounded-pill bg-primary-subtle text-primary">
                                {{ $item->kode_mk }}
                            </span>

                            <span class="small text-secondary">
                                Semester {{ $item->semester }}
                            </span>
                        </div>

                        <h5 class="fw-bold mb-2">
                            {{ $item->nama_mk }}
                        </h5>

                        <p class="text-secondary small mb-3">
                            {{ \Illuminate\Support\Str::limit($item->deskripsi ?: 'Belum ada deskripsi mata kuliah.', 110) }}
                        </p>

                        <div class="small text-secondary mb-2">
                            <icon-placeholder></icon-placeholder>
                            Dosen: {{ $item->dosen?->nama ?? 'Belum ditentukan' }}
                        </div>

                        <div class="small text-secondary mb-3">
                            Jumlah SKS: {{ $item->sks }} SKS
                        </div>

                        <div class="mt-auto">
                            @if($riwayat)
                                @if($riwayat->status === 'diterima')
                                    <div class="alert alert-success py-2 small mb-0">
                                        Pendaftaran diterima. Mata kuliah tersedia di halaman pembelajaran.
                                    </div>
                                @elseif($riwayat->status === 'menunggu')
                                    <div class="alert alert-warning py-2 small mb-0">
                                        Pendaftaran sedang menunggu persetujuan admin.
                                    </div>
                                @else
                                    <div class="alert alert-danger py-2 small">
                                        Pengajuan sebelumnya ditolak.
                                    </div>

                                    <form action="{{ route('pendaftaran.store') }}"
                                          method="POST">
                                        @csrf
                                        <input type="hidden"
                                               name="mata_kuliah_id"
                                               value="{{ $item->id }}">

                                        <button type="submit"
                                                class="btn btn-primary w-100">
                                            Ajukan Ulang
                                        </button>
                                    </form>
                                @endif
                            @else
                                <form action="{{ route('pendaftaran.store') }}"
                                      method="POST"
                                      onsubmit="return confirm('Ajukan pendaftaran mata kuliah ini?')">
                                    @csrf

                                    <input type="hidden"
                                           name="mata_kuliah_id"
                                           value="{{ $item->id }}">

                                    <button type="submit"
                                            class="btn btn-primary w-100">
                                        Daftar Mata Kuliah
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-5">
                        <div style="font-size:45px;">📚</div>
                        <h5 class="fw-bold mt-2">Mata Kuliah Belum Tersedia</h5>
                        <p class="text-secondary mb-0">
                            Belum ada mata kuliah aktif yang dapat didaftarkan.
                        </p>
                    </div>
                </div>
            </div>
        @endforelse

    </div>

    <div class="mt-4">
        {{ $mataKuliah->links() }}
    </div>

</div>
@endsection
