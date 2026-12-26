
@extends('layouts.dashboard')

@section('title', 'Kumpulkan Tugas')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('pengumpulan.index') }}"
           class="text-decoration-none small">
            ← Kembali ke Pengumpulan
        </a>

        <h2 class="fw-bold mt-3 mb-1">Kumpulkan Tugas</h2>
        <p class="text-secondary mb-0">
            Periksa instruksi dan deadline sebelum mengirim jawaban.
        </p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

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

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <span class="badge rounded-pill bg-primary-subtle text-primary mb-3">
                {{ $tugas->mataKuliah?->kode_mk ?? '-' }}
            </span>

            <h4 class="fw-bold">{{ $tugas->judul }}</h4>

            <div class="text-secondary mb-4">
                {{ $tugas->mataKuliah?->nama_mk ?? '-' }}
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="rounded-4 p-3 h-100"
                         style="background:#EEF7FC;">
                        <div class="small text-secondary">Deadline</div>
                        <div class="fw-bold">
                            {{ $tugas->deadline?->format('d F Y, H:i') ?? '-' }}
                        </div>

                        @if($tugas->deadline && $tugas->deadline->isPast())
                            <small class="text-danger">
                                Deadline telah lewat. Pengumpulan tetap tercatat sebagai terlambat.
                            </small>
                        @else
                            <small class="text-success">
                                Pengumpulan masih dalam batas waktu.
                            </small>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="rounded-4 p-3 h-100"
                         style="background:#FFF6E9;">
                        <div class="small text-secondary">Nilai Maksimal</div>
                        <div class="fw-bold">
                            {{ number_format((float) $tugas->nilai_maksimal, 0) }}
                        </div>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold mb-2">Instruksi Tugas</h6>
            <div class="text-secondary mb-4"
                 style="white-space:pre-line;line-height:1.8;">
                {{ $tugas->deskripsi }}
            </div>

            @if($tugas->lampiran)
                <a href="{{ route('tugas.download', $tugas) }}"
                   class="btn btn-outline-primary btn-sm mb-3">
                    Unduh Lampiran Tugas
                </a>
            @endif

        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                {{ $pengumpulanSebelumnya ? 'Perbarui Jawaban' : 'Kirim Jawaban' }}
            </h5>

            @if($pengumpulanSebelumnya)
                <div class="alert alert-info">
                    Kamu sudah pernah mengumpulkan tugas ini.
                    Jawaban dapat diperbarui selama belum dinilai.
                </div>

                <div class="mb-3">
                    <div class="small text-secondary">File sebelumnya</div>
                    <div class="fw-semibold">
                        {{ basename($pengumpulanSebelumnya->file_pengumpulan ?? '') }}
                    </div>

                    <a href="{{ route('pengumpulan.download', $pengumpulanSebelumnya) }}"
                       class="small text-decoration-none">
                        Unduh jawaban sebelumnya
                    </a>
                </div>
            @endif

            <form action="{{ route('pengumpulan.store', $tugas) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        File Jawaban
                    </label>

                    <input type="file"
                           name="file_pengumpulan"
                           class="form-control @error('file_pengumpulan') is-invalid @enderror"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip"
                           {{ $pengumpulanSebelumnya ? '' : 'required' }}>

                    <small class="text-secondary">
                        Format PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, ZIP. Maksimal 50 MB.
                    </small>

                    @if($pengumpulanSebelumnya)
                        <small class="d-block text-secondary mt-1">
                            Kosongkan jika ingin mempertahankan file sebelumnya.
                        </small>
                    @endif

                    @error('file_pengumpulan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Catatan untuk Dosen (Opsional)
                    </label>

                    <textarea name="catatan"
                              rows="4"
                              maxlength="2000"
                              class="form-control"
                              placeholder="Tuliskan catatan terkait jawaban...">{{ old('catatan', $pengumpulanSebelumnya?->catatan) }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('pengumpulan.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        {{ $pengumpulanSebelumnya ? 'Perbarui Jawaban' : 'Kirim Jawaban' }}
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
