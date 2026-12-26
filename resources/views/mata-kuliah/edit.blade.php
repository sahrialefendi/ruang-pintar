
@extends('layouts.dashboard')

@section('title', 'Edit Mata Kuliah')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Mata Kuliah</h2>
        <p class="text-secondary">
            Perbarui informasi {{ $mataKuliah->nama_mk }}.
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
                action="{{ route('mata-kuliah.update', $mataKuliah) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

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
                            value="{{ old('kode_mk', $mataKuliah->kode_mk) }}"
                            maxlength="30"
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
                            value="{{ old('nama_mk', $mataKuliah->nama_mk) }}"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="dosen_id">
                            Dosen Pengampu
                        </label>
                        <select name="dosen_id" id="dosen_id" class="form-select" required>
                            <option value="">Pilih Dosen</option>

                            @foreach($dosen as $item)
                                <option
                                    value="{{ $item->id }}"
                                    @selected(old('dosen_id', $mataKuliah->dosen_id) == $item->id)
                                >
                                    {{ $item->nama }}
                                    @if($item->nidn)
                                        — {{ $item->nidn }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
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
                            value="{{ old('semester', $mataKuliah->semester) }}"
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
                            value="{{ old('sks', $mataKuliah->sks) }}"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold" for="deskripsi">
                            Deskripsi
                        </label>
                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            class="form-control"
                            rows="4"
                        >{{ old('deskripsi', $mataKuliah->deskripsi) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="gambar">
                            Ganti Gambar
                        </label>

                        <input
                            type="file"
                            name="gambar"
                            id="gambar"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-secondary">
                            Kosongkan jika tidak ingin mengganti gambar.
                        </small>

                        @if($mataKuliah->gambar)
                            <div class="mt-3">
                                <img
                                    src="{{ asset('storage/' . $mataKuliah->gambar) }}"
                                    alt="Gambar mata kuliah"
                                    style="max-width:180px;max-height:120px;object-fit:cover;border-radius:12px;"
                                >
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="status">
                            Status
                        </label>

                        <select name="status" id="status" class="form-select" required>
                            <option value="aktif"
                                @selected(old('status', $mataKuliah->status) === 'aktif')>
                                Aktif
                            </option>

                            <option value="nonaktif"
                                @selected(old('status', $mataKuliah->status) === 'nonaktif')>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Perubahan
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
