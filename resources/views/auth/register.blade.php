
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | Ruang Pintar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --purple: #7047C6;
            --lavender: #A98AE8;
            --blue: #72B9E9;
            --teal: #35B9AE;
            --navy: #26334A;
            --background: #F5F3FA;
        }

        * {
            font-family: 'DM Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            padding: 35px 15px;
        }

        .register-card {
            max-width: 850px;
            margin: auto;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(60,43,100,.12);
        }

        .register-header {
            background: linear-gradient(120deg, #7047C6, #A98AE8);
            color: white;
            padding: 38px 45px;
            position: relative;
            overflow: hidden;
        }

        .register-header::after {
            content: "";
            width: 240px;
            height: 240px;
            background: rgba(255,255,255,.13);
            position: absolute;
            right: -50px;
            top: -110px;
            border-radius: 50%;
        }

        .register-header h1 {
            font-weight: 800;
            font-size: 30px;
            position: relative;
            z-index: 2;
        }

        .register-header p {
            opacity: .85;
            position: relative;
            z-index: 2;
        }

        .register-body {
            padding: 40px 45px;
        }

        .form-label {
            color: var(--navy);
            font-weight: 700;
            font-size: 13px;
        }

        .form-control {
            border: 1px solid #E7E4EF;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: var(--purple);
        }

        .btn-register {
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
        }

        .btn-register:hover {
            background: #5C37AD;
            color: white;
        }

        .login-link {
            color: var(--purple);
            font-weight: 700;
            text-decoration: none;
        }

        @media(max-width: 576px) {
            .register-header,
            .register-body {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<div class="register-card">

    <div class="register-header">
        <h1>✦ Bergabung dengan Ruang Pintar</h1>

        <p class="mb-0">
            Buat akun mahasiswa untuk mulai menggunakan platform pembelajaran.
        </p>
    </div>

    <div class="register-body">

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

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('name') }}"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">NIM</label>

                    <input
                        type="text"
                        name="nim"
                        class="form-control"
                        placeholder="Masukkan NIM"
                        value="{{ old('nim') }}"
                        maxlength="30"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Program Studi</label>

                    <input
                        type="text"
                        name="program_studi"
                        class="form-control"
                        placeholder="Contoh: Pendidikan Informatika"
                        value="{{ old('program_studi') }}"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Angkatan</label>

                    <input
                        type="number"
                        name="angkatan"
                        class="form-control"
                        placeholder="Contoh: 2024"
                        value="{{ old('angkatan') }}"
                        min="2000"
                        max="{{ now()->year + 1 }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label">Konfirmasi Password</label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >
                </div>

            </div>

            <button type="submit" class="btn btn-register w-100">
                Daftar Akun →
            </button>

        </form>

        <div class="text-center mt-4">
            <small class="text-secondary">
                Sudah mempunyai akun?
                <a href="{{ route('login') }}" class="login-link">
                    Login sekarang
                </a>
            </small>
        </div>

    </div>

</div>

</body>
</html>
