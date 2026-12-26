
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Autentikasi') - Ruang Pintar</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/dashboard.css') }}"
    >

    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(ellipse at 5% 10%, rgba(169,138,232,.32), transparent 35%),
                radial-gradient(ellipse at 95% 85%, rgba(53,185,174,.24), transparent 35%),
                #F5F3FA;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            z-index: -1;
            border-radius: 50%;
            filter: blur(1px);
        }

        body::before {
            width: 300px;
            height: 300px;
            background: rgba(241,125,131,.20);
            top: -130px;
            right: -70px;
        }

        body::after {
            width: 260px;
            height: 260px;
            background: rgba(114,185,233,.24);
            bottom: -120px;
            left: -70px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 470px;
        }

        .auth-card {
            background: #fff;
            padding: 38px;
            border-radius: 28px;
            box-shadow: 0 18px 60px rgba(38,51,74,.10);
            border: 1px solid rgba(255,255,255,.8);
        }

        .auth-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-logo {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            border-radius: 20px;
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg,#7047C6,#A98AE8);
            box-shadow: 0 8px 22px rgba(112,71,198,.25);
        }

        .auth-eyebrow {
            color: #7047C6;
            letter-spacing: 3px;
            font-size: 11px;
            font-weight: 800;
        }

        .auth-heading h1 {
            color: #26334A;
            font-weight: 800;
            font-size: 29px;
            margin: 10px 0 8px;
        }

        .auth-heading p {
            color: #8490A2;
            font-size: 14px;
            margin: 0;
        }

        .auth-card .form-label {
            color: #26334A;
            font-weight: 650;
            font-size: 13px;
        }

        .auth-card .form-control {
            min-height: 48px;
            border-radius: 12px;
            border: 1px solid #E5E3ED;
            padding: 11px 14px;
        }

        .auth-card .form-control:focus {
            border-color: #9B68DC;
            box-shadow: 0 0 0 .2rem rgba(112,71,198,.12);
        }

        .auth-submit {
            min-height: 49px;
            border: 0;
            border-radius: 13px;
            font-weight: 700;
            background: linear-gradient(110deg,#7047C6,#9B68DC);
        }

        .auth-submit:hover {
            background: linear-gradient(110deg,#6038B4,#8955CE);
        }

        .auth-footer {
            text-align: center;
            margin-top: 24px;
            color: #8490A2;
            font-size: 13px;
        }

        .auth-footer a {
            color: #7047C6;
            font-weight: 700;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 27px 21px;
                border-radius: 22px;
            }

            .auth-heading h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>
    <main class="auth-wrapper">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
