
@extends('layouts.dashboard')

@section('title', 'Edit Dosen')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Data Dosen</h2>
        <p class="text-secondary">
            Perbarui profil dan akun {{ $dosen->nama }}.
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

            <form action="{{ route('dosen.update', $dosen) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <h5 class="fw-bold mb-3">Informasi Profil</h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="nama" class="form-label fw-semibold">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            name="nama"
                            id="nama"
                            class="form-control"
                            value="{{ old('nama', $dosen->nama) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="nidn" class="form-label fw-semibold">
                            NIDN
                        </label>
                        <input
                            type="text"
                            name="nidn"
                            id="nidn"
                            class="form-control"
                            value="{{ old('nidn', $dosen->nidn) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="bidang_keahlian" class="form-label fw-semibold">
                            Bidang Keahlian
                        </label>
                        <input
                            type="text"
                            name="bidang_keahlian"
                            id="bidang_keahlian"
                            class="form-control"
                            value="{{ old('bidang_keahlian', $dosen->bidang_keahlian) }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="no_hp" class="form-label fw-semibold">
                            Nomor HP
                        </label>
                        <input
                            type="text"
                            name="no_hp"
                            id="no_hp"
                            class="form-control"
                            value="{{ old('no_hp', $dosen->no_hp) }}"
                        >
                    </div>

                    <div class="col-12">
                        <label for="alamat" class="form-label fw-semibold">
                            Alamat
                        </label>
                        <textarea
                            name="alamat"
                            id="alamat"
                            class="form-control"
                            rows="3"
                        >{{ old('alamat', $dosen->alamat) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="foto" class="form-label fw-semibold">
                            Ganti Foto
                        </label>
                        <input
                            type="file"
                            name="foto"
                            id="foto"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        <small class="text-secondary">
                            Kosongkan jika tidak ingin mengganti foto.
                        </small>

                        @if($dosen->foto)
                            <div class="mt-3">
                                <img
                                    src="{{ asset('storage/' . $dosen->foto) }}"
                                    alt="Foto dosen"
                                    style="width:100px;height:100px;object-fit:cover;border-radius:50%;"
                                >
                            </div>
                        @endif
                    </div>

                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Akun Login</h5>

                <div class="row g-3">

                    <div class="col-12">
                        <label for="email" class="form-label fw-semibold">
                            Email
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            value="{{ old('email', $dosen->user?->email) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">
                            Password Baru
                        </label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            minlength="8"
                        >
                        <small class="text-secondary">
                            Kosongkan jika password tidak diganti.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation"
                               class="form-label fw-semibold">
                            Konfirmasi Password Baru
                        </label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            minlength="8"
                        >
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('dosen.index') }}"
                       class="btn btn-outline-secondary px-4">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
