
@extends('layouts.dashboard')

@section('title', 'Tambah Mata Kuliah')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h2 class="fw-bold">Tambah Mata Kuliah</h2>
        <p class="text-secondary">
            Masukkan informasi mata kuliah yang akan dikelola.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form
                action="{{ route('mata-kuliah.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="kode_mk">
                            Kode Mata Kuliah
                        </label>
                        <input
                            type="text"
                            name="kode_mk"
                            id="kode_mk"
                            class="form-control"
                            value="{{ old('kode_mk') }}"
                            maxlength="30"
                            placeholder="Contoh: PTIK301"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="nama_mk">
                            Nama Mata Kuliah
                        </label>
                        <input
                            type="text"
                            name="nama_mk"
                            id="nama_mk"
                            class="form-control"
                            value="{{ old('nama_mk') }}"
                            maxlength="150"
                            placeholder="Nama mata kuliah"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="dosen_id">
                            Dosen Pengampu
                        </label>
                        <select
                            name="dosen_id"
                            id="dosen_id"
                            class="form-select"
                            required
                        >
                            <option value="">Pilih Dosen</option>

                            @foreach($dosen as $item)
                                <option
                                    value="{{ $item->id }}"
                                    @selected(old('dosen_id') == $item->id)
                                >
                                    {{ $item->nama }}
                                    @if($item->nidn)
                                        — {{ $item->nidn }}
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @if($dosen->isEmpty())
                            <small class="text-danger">
                                Belum ada data dosen. Tambahkan dosen terlebih dahulu.
                            </small>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="semester">
                            Semester
                        </label>
                        <input
                            type="number"
                            name="semester"
                            id="semester"
                            class="form-control"
                            min="1"
                            max="14"
                            value="{{ old('semester') }}"
                            required
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="sks">
                            Jumlah SKS
                        </label>
                        <input
                            type="number"
                            name="sks"
                            id="sks"
                            class="form-control"
                            min="1"
                            max="6"
                            value="{{ old('sks', 2) }}"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold" for="deskripsi">
                            Deskripsi Mata Kuliah
                        </label>
                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            class="form-control"
                            rows="4"
                            placeholder="Jelaskan gambaran umum mata kuliah..."
                        >{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="gambar">
                            Gambar Mata Kuliah
                        </label>
                        <input
                            type="file"
                            name="gambar"
                            id="gambar"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        <small class="text-secondary">
                            JPG, PNG, atau WEBP. Maksimal 2 MB.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="status">
                            Status Mata Kuliah
                        </label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>
                                Aktif
                            </option>
                            <option value="nonaktif" @selected(old('status') === 'nonaktif')>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap gap-2">
                    <button
                        type="submit"
                        class="btn btn-primary px-4"
                        @disabled($dosen->isEmpty())
                    >
                        Simpan Mata Kuliah
                    </button>

                    <a href="{{ route('mata-kuliah.index') }}"
                       class="btn btn-outline-secondary px-4">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
