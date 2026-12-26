
@extends('layouts.dashboard')

@section('title', 'Edit Tugas')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('tugas.index') }}" class="text-decoration-none small">
            ← Kembali ke Tugas
        </a>

        <h2 class="fw-bold mt-3 mb-1">Edit Tugas</h2>
        <p class="text-secondary mb-0">
            Perbarui informasi dan ketentuan tugas.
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

            <form action="{{ route('tugas.update', $tugas) }}"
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
                                    @selected(old('mata_kuliah_id', $tugas->mata_kuliah_id) == $item->id)>
                                    {{ $item->kode_mk }} - {{ $item->nama_mk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Judul Tugas</label>
                        <input type="text"
                               name="judul"
                               class="form-control"
                               value="{{ old('judul', $tugas->judul) }}"
                               maxlength="255"
                               required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Instruksi Tugas</label>
                        <textarea name="deskripsi"
                                  rows="6"
                                  class="form-control"
                                  required>{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Deadline</label>
                        <input type="datetime-local"
                               name="deadline"
                               class="form-control"
                               value="{{ old('deadline', $tugas->deadline?->format('Y-m-d\TH:i')) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nilai Maksimal</label>
                        <input type="number"
                               name="nilai_maksimal"
                               class="form-control"
                               value="{{ old('nilai_maksimal', $tugas->nilai_maksimal) }}"
                               min="0"
                               max="100"
                               step="0.01"
                               required>
                    </div>

                    <div class="col-12">
                        <div class="rounded-3 p-3"
                             style="background:#F5F3FA;">
                            <div class="small text-secondary mb-1">
                                Lampiran saat ini
                            </div>

                            @if($tugas->lampiran)
                                <div class="fw-semibold">
                                    {{ basename($tugas->lampiran) }}
                                </div>

                                <a href="{{ route('tugas.download', $tugas) }}"
                                   class="small text-decoration-none">
                                    Unduh lampiran
                                </a>
                            @else
                                <div class="text-secondary">
                                    Belum ada lampiran.
                                </div>
                            @endif
                        </div>

                        <label class="form-label fw-semibold mt-3">
                            Ganti Lampiran (Opsional)
                        </label>

                        <input type="file"
                               name="lampiran"
                               class="form-control"
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip">

                        <small class="text-secondary">
                            Kosongkan jika tidak ingin mengganti lampiran.
                        </small>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif"
                                @selected(old('status', $tugas->status) === 'aktif')>
                                Aktif
                            </option>
                            <option value="draft"
                                @selected(old('status', $tugas->status) === 'draft')>
                                Draft
                            </option>
                            <option value="selesai"
                                @selected(old('status', $tugas->status) === 'selesai')>
                                Selesai
                            </option>
                        </select>
                    </div>

                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <a href="{{ route('tugas.index') }}"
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
