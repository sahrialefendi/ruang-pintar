 @extends('layouts.dashboard')

@section('title', 'Tambah Tugas')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Tambah Tugas</h3>
            <p class="text-muted mb-0">Buat tugas baru untuk mahasiswa.</p>
        </div>

        <a href="{{ route('tugas.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('tugas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">

                    <div class="col-12">
                        <label for="mata_kuliah_id" class="form-label fw-semibold">Mata Kuliah *</label>
                        <select name="mata_kuliah_id" id="mata_kuliah_id" class="form-select" required>
                            <option value="">Pilih Mata Kuliah</option>
                            @foreach ($mataKuliah as $mk)
                                <option value="{{ $mk->id }}" {{ old('mata_kuliah_id') == $mk->id ? 'selected' : '' }}>
                                    {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                                </option>
                            @endforeach
                        </select>
                        @error('mata_kuliah_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="judul" class="form-label fw-semibold">Judul Tugas *</label>
                        <input type="text" name="judul" id="judul" class="form-control"
                               value="{{ old('judul') }}" placeholder="Masukkan judul tugas" required>
                        @error('judul')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Tugas *</label>
                        <textarea name="deskripsi" id="deskripsi" rows="5" class="form-control"
                                  placeholder="Tuliskan instruksi pengerjaan tugas..." required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="deadline" class="form-label fw-semibold">Batas Pengumpulan *</label>
                        <input type="datetime-local" name="deadline" id="deadline" class="form-control"
                               value="{{ old('deadline') }}" required>
                        @error('deadline')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nilai_maksimal" class="form-label fw-semibold">Nilai Maksimal *</label>
                        <input type="number" name="nilai_maksimal" id="nilai_maksimal"
                               class="form-control" min="0" max="100" step="0.01"
                               value="{{ old('nilai_maksimal', 100) }}" required>
                        @error('nilai_maksimal')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="lampiran" class="form-label fw-semibold">Lampiran</label>
                        <input type="file" name="lampiran" id="lampiran" class="form-control"
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip">
                        <small class="text-muted">PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, ZIP. Maksimal 50 MB.</small>
                        @error('lampiran')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold">Status Tugas *</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('tugas.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Tugas
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection