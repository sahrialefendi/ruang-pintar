
@extends('layouts.dashboard')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <span class="text-uppercase fw-bold"
              style="font-size:12px;letter-spacing:2px;color:#7047C6;">
            PENGATURAN AKUN
        </span>

        <h2 class="fw-bold mt-2 mb-1">Profil Saya</h2>

        <p class="text-secondary mb-0">
            Kelola informasi akun dan data pribadi Anda.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <!-- KARTU INFORMASI AKUN -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center p-4">

                    @if(optional($profile)->foto)
                        <img
                            src="{{ asset('storage/' . $profile->foto) }}"
                            alt="Foto profil"
                            class="rounded-circle mb-3"
                            style="width:120px;height:120px;object-fit:cover;"
                        >
                    @else
                        <div class="rounded-circle d-flex align-items-center
                                    justify-content-center mx-auto mb-3"
                             style="width:120px;height:120px;
                                    background:linear-gradient(135deg,#7047C6,#A98AE8);
                                    color:white;font-size:40px;font-weight:900;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>

                    <p class="text-secondary small mb-3">
                        {{ $user->email }}
                    </p>

                    <span class="badge rounded-pill px-3 py-2"
                          style="background:#F0E9FF;color:#7047C6;">
                        {{ ucfirst($user->role) }}
                    </span>

                    @if($user->role === 'mahasiswa' && $profile)
                        <hr class="my-4">

                        <div class="text-start small">
                            <div class="mb-3">
                                <span class="text-secondary d-block">NIM</span>
                                <strong>{{ $profile->nim }}</strong>
                            </div>

                            <div class="mb-3">
                                <span class="text-secondary d-block">
                                    Program Studi
                                </span>
                                <strong>{{ $profile->program_studi }}</strong>
                            </div>

                            <div>
                                <span class="text-secondary d-block">
                                    Angkatan
                                </span>
                                <strong>{{ $profile->angkatan }}</strong>
                            </div>
                        </div>
                    @elseif($user->role === 'dosen' && $profile)
                        <hr class="my-4">

                        <div class="text-start small">
                            <div>
                                <span class="text-secondary d-block">NIDN</span>
                                <strong>{{ $profile->nidn }}</strong>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <!-- FORM EDIT PROFIL -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-1">Informasi Pribadi</h5>
                    <p class="text-secondary small mb-4">
                        Perbarui informasi akun Anda melalui formulir berikut.
                    </p>

                    <form
                        action="{{ route('profil.update') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                value="{{ old('name', $user->name) }}"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                value="{{ old('email', $user->email) }}"
                                maxlength="150"
                                required
                            >
                        </div>

                        @if($user->role === 'mahasiswa' && $profile)

                            <hr class="my-4">

                            <h6 class="fw-bold mb-3">
                                Data Akademik Mahasiswa
                            </h6>

                            <div class="mb-3">
                                <label for="nim" class="form-label fw-semibold">
                                    NIM
                                </label>

                                <input
                                    type="text"
                                    name="nim"
                                    id="nim"
                                    class="form-control"
                                    value="{{ old('nim', $profile->nim) }}"
                                    maxlength="30"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="program_studi"
                                       class="form-label fw-semibold">
                                    Program Studi
                                </label>

                                <input
                                    type="text"
                                    name="program_studi"
                                    id="program_studi"
                                    class="form-control"
                                    value="{{ old('program_studi', $profile->program_studi) }}"
                                    maxlength="100"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="angkatan"
                                       class="form-label fw-semibold">
                                    Tahun Angkatan
                                </label>

                                <input
                                    type="text"
                                    name="angkatan"
                                    id="angkatan"
                                    class="form-control"
                                    value="{{ old('angkatan', $profile->angkatan) }}"
                                    maxlength="4"
                                    pattern="[0-9]{4}"
                                    required
                                >
                            </div>

                        @elseif($user->role === 'dosen' && $profile)

                            <hr class="my-4">

                            <h6 class="fw-bold mb-3">
                                Data Dosen
                            </h6>

                            <div class="mb-3">
                                <label for="nidn" class="form-label fw-semibold">
                                    NIDN
                                </label>

                                <input
                                    type="text"
                                    name="nidn"
                                    id="nidn"
                                    class="form-control"
                                    value="{{ old('nidn', $profile->nidn) }}"
                                    maxlength="30"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="bidang_keahlian"
                                       class="form-label fw-semibold">
                                    Bidang Keahlian
                                </label>

                                <input
                                    type="text"
                                    name="bidang_keahlian"
                                    id="bidang_keahlian"
                                    class="form-control"
                                    value="{{ old('bidang_keahlian', $profile->bidang_keahlian) }}"
                                    maxlength="150"
                                >
                            </div>

                        @endif

                        @if($profile)
                            <div class="mb-3">
                                <label for="no_hp" class="form-label fw-semibold">
                                    Nomor HP
                                </label>

                                <input
                                    type="text"
                                    name="no_hp"
                                    id="no_hp"
                                    class="form-control"
                                    value="{{ old('no_hp', $profile->no_hp) }}"
                                    maxlength="20"
                                >
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label fw-semibold">
                                    Alamat
                                </label>

                                <textarea
                                    name="alamat"
                                    id="alamat"
                                    class="form-control"
                                    rows="3"
                                >{{ old('alamat', $profile->alamat) }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="foto" class="form-label fw-semibold">
                                    Foto Profil
                                </label>

                                <input
                                    type="file"
                                    name="foto"
                                    id="foto"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >

                                <small class="text-secondary">
                                    JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                </small>
                            </div>
                        @endif

                        <hr class="my-4">

                        <h6 class="fw-bold mb-1">Ganti Password</h6>

                        <p class="text-secondary small mb-3">
                            Kosongkan jika tidak ingin mengganti password.
                        </p>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                autocomplete="new-password"
                            >
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation"
                                   class="form-label fw-semibold">
                                Konfirmasi Password Baru
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                autocomplete="new-password"
                            >
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('dashboard') }}"
                               class="btn btn-outline-secondary px-4">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
