
@extends('layouts.dashboard')

@section('title', 'Tambah Materi')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('materi.index') }}"
           class="text-decoration-none small">
            ← Kembali ke Materi
        </a>

        <h2 class="fw-bold mt-3 mb-1">Tambah Materi Pembelajaran</h2>
        <p class="text-secondary mb-0">
            Lengkapi informasi dan unggah file materi.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum dapat disimpan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('materi.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Mata Kuliah
                        </label>

                        <select name="mata_kuliah_id"
                                class="form-select @error('mata_kuliah_id') is-invalid @enderror"
                                required>
                            <option value="">Pilih Mata Kuliah</option>

                            @foreach($mataKuliah as $item)
                                <option value="{{ $item->id }}"
                                    @selected(old('mata_kuliah_id') == $item->id)>
                                    {{ $item->kode_mk }} - {{ $item->nama_mk }}
                                </option>
                            @endforeach
                        </select>

                        @error('mata_kuliah_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Judul Materi
                        </label>

                        <input type="text"
                               name="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul') }}"
                               placeholder="Contoh: Pengantar Algoritma"
                               maxlength="255"
                               required>

                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Deskripsi Materi
                        </label>

                        <textarea name="deskripsi"
                                  rows="4"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Jelaskan isi materi...">{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            File Materi
                        </label>

                        <input type="file"
                               name="file_materi"
                               class="form-control @error('file_materi') is-invalid @enderror"
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.mp4,.webm,.zip"
                               required>

                        <small class="text-secondary">
                            PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, MP4, WEBM, ZIP. Maksimal 50 MB.
                        </small>

                        @error('file_materi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Tanggal Publikasi
                        </label>

                        <input type="date"
                               name="tanggal_publikasi"
                               class="form-control"
                               value="{{ old('tanggal_publikasi', now()->toDateString()) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Status Materi
                        </label>

                        <select name="status" class="form-select" required>
                            <option value="publik" @selected(old('status', 'publik') === 'publik')>
                                Publik
                            </option>
                            <option value="draft" @selected(old('status') === 'draft')>
                                Draft
                            </option>
                        </select>
                    </div>

                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <a href="{{ route('materi.index') }}"
                               class="btn btn-outline-secondary">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Materi
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
