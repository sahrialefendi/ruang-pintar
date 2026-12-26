
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Ruang Pintar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --purple: #7047C6;
            --lavender: #A98AE8;
            --blue: #72B9E9;
            --teal: #35B9AE;
            --coral: #F17D83;
            --navy: #26334A;
            --background: #F5F3FA;
        }

        * {
            font-family: 'DM Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            overflow-x: hidden;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 25px 70px rgba(60, 43, 100, .12);
        }

        .auth-banner {
            background: linear-gradient(145deg, #7047C6, #9B68DC);
            padding: 55px;
            color: white;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
        }

        .bubble.one {
            width: 320px;
            height: 320px;
            right: -120px;
            top: -100px;
        }

        .bubble.two {
            width: 210px;
            height: 210px;
            left: -90px;
            bottom: -70px;
        }

        .banner-content {
            position: relative;
            z-index: 2;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .banner-title {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.2;
            margin-top: 100px;
        }

        .banner-description {
            font-size: 15px;
            line-height: 1.9;
            opacity: .88;
            max-width: 360px;
        }

        .banner-footer {
            font-size: 12px;
            opacity: .75;
            position: relative;
            z-index: 2;
        }

        .auth-form {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title {
            color: var(--navy);
            font-size: 30px;
            font-weight: 800;
        }

        .form-subtitle {
            color: #8A8FA0;
            font-size: 14px;
            margin-bottom: 35px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
        }

        .form-control {
            border: 1px solid #E7E4EF;
            border-radius: 12px;
            padding: 13px 15px;
            font-size: 14px;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: var(--purple);
        }

        .btn-login {
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-login:hover {
            background: #5C37AD;
            color: white;
            transform: translateY(-2px);
        }

        .register-link {
            color: var(--purple);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        @media(max-width: 768px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
            }

            .auth-banner {
                min-height: 260px;
                padding: 30px;
            }

            .banner-title {
                font-size: 30px;
                margin-top: 35px;
            }

            .auth-form {
                padding: 40px 28px;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">

    <div class="auth-banner">
        <div class="bubble one"></div>
        <div class="bubble two"></div>

        <div class="banner-content">
            <div class="brand">✦ Ruang Pintar</div>

            <h1 class="banner-title">
                Belajar Lebih Mudah,
                Berkembang Lebih Jauh.
            </h1>

            <p class="banner-description mt-4">
                Platform pembelajaran digital untuk menghubungkan
                mahasiswa dan dosen dalam satu ruang belajar.
            </p>
        </div>

        <div class="banner-footer">
            © {{ date('Y') }} Ruang Pintar. All rights reserved.
        </div>
    </div>

    <div class="auth-form">

        <h2 class="form-title">Selamat Datang!</h2>

        <p class="form-subtitle">
            Silakan login untuk melanjutkan pembelajaran.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Alamat Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="nama@email.com"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        value="1"
                        id="remember"
                    >

                    <label class="form-check-label small" for="remember">
                        Ingat saya
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Masuk ke Ruang Pintar →
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-secondary">
                Belum mempunyai akun?
                <a href="{{ route('register') }}" class="register-link">
                    Daftar sekarang
                </a>
            </small>
        </div>

    </div>

</div>

</body>
</html>