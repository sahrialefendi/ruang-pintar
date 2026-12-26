
@extends('layouts.dashboard')

@section('title', 'Edit Materi')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('materi.index') }}" class="text-decoration-none small">
            ← Kembali ke Materi
        </a>

        <h2 class="fw-bold mt-3 mb-1">Edit Materi</h2>
        <p class="text-secondary mb-0">
            Perbarui informasi materi pembelajaran.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('materi.update', $materi) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label fw-semibold">Mata Kuliah</label>

                        <select name="mata_kuliah_id" class="form-select" required>
                            @foreach($mataKuliah as $item)
                                <option value="{{ $item->id }}"
                                    @selected(old('mata_kuliah_id', $materi->mata_kuliah_id) == $item->id)>
                                    {{ $item->kode_mk }} - {{ $item->nama_mk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Judul Materi</label>

                        <input type="text"
                               name="judul"
                               class="form-control"
                               value="{{ old('judul', $materi->judul) }}"
                               maxlength="255"
                               required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi</label>

                        <textarea name="deskripsi"
                                  rows="4"
                                  class="form-control">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
                    </div>

                    <div class="col-12">
                        <div class="rounded-3 p-3 mb-2"
                             style="background:#F5F3FA;">
                            <div class="small text-secondary mb-1">
                                File yang sedang digunakan
                            </div>

                            <div class="fw-semibold">
                                {{ basename($materi->file_materi ?? '') ?: 'Tidak ada file' }}
                            </div>

                            @if($materi->file_materi)
                                <a href="{{ route('materi.download', $materi) }}"
                                   class="small text-decoration-none">
                                    Unduh file saat ini
                                </a>
                            @endif
                        </div>

                        <label class="form-label fw-semibold">
                            Ganti File Materi (Opsional)
                        </label>

                        <input type="file"
                               name="file_materi"
                               class="form-control"
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.mp4,.webm,.zip">

                        <small class="text-secondary">
                            Kosongkan jika tidak ingin mengganti file. Maksimal 50 MB.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Tanggal Publikasi
                        </label>

                        <input type="date"
                               name="tanggal_publikasi"
                               class="form-control"
                               value="{{ old('tanggal_publikasi', $materi->tanggal_publikasi?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>

                        <select name="status" class="form-select" required>
                            <option value="publik"
                                @selected(old('status', $materi->status) === 'publik')>
                                Publik
                            </option>
                            <option value="draft"
                                @selected(old('status', $materi->status) === 'draft')>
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
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
