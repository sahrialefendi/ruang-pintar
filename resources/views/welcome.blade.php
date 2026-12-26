
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ruang Pintar - Platform Pembelajaran Digital</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <style>
        :root {
            --purple: #7047C6;
            --lavender: #A98AE8;
            --blue: #72B9E9;
            --teal: #35B9AE;
            --coral: #F17D83;
            --yellow: #F5BD63;
            --navy: #26334A;
            --background: #F5F3FA;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Nunito Sans', sans-serif;
            color: var(--navy);
            background: #fff;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            padding: 18px 0;
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(14px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy);
            font-size: 21px;
            font-weight: 900;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            color: white;
            border-radius: 15px;
            background: linear-gradient(135deg,var(--purple),var(--lavender));
            box-shadow: 0 6px 16px rgba(112,71,198,.22);
        }

        .nav-link {
            color: #68758A;
            font-weight: 700;
            margin: 0 10px;
        }

        .nav-link:hover {
            color: var(--purple);
        }

        .btn-main {
            padding: 12px 23px;
            border-radius: 13px;
            color: white;
            font-weight: 800;
            background: linear-gradient(110deg,var(--purple),var(--lavender));
            border: 0;
            box-shadow: 0 8px 20px rgba(112,71,198,.20);
            transition: .2s;
        }

        .btn-main:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(112,71,198,.28);
        }

        .btn-light-custom {
            padding: 12px 23px;
            border-radius: 13px;
            color: var(--purple);
            font-weight: 800;
            background: white;
            border: 1px solid #E8E1F5;
        }

        .hero {
            position: relative;
            min-height: 650px;
            padding: 90px 0 105px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 8% 5%,rgba(169,138,232,.24),transparent 32%),
                radial-gradient(ellipse at 95% 75%,rgba(53,185,174,.20),transparent 32%),
                #F9F7FD;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 460px;
            height: 460px;
            border-radius: 46% 54% 60% 40%;
            background: rgba(114,185,233,.18);
            right: -150px;
            top: -180px;
            transform: rotate(25deg);
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 270px;
            height: 270px;
            border-radius: 50%;
            background: rgba(241,125,131,.13);
            left: -120px;
            bottom: -100px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            margin-bottom: 24px;
            border-radius: 30px;
            color: var(--purple);
            font-size: 13px;
            font-weight: 800;
            background: rgba(169,138,232,.16);
        }

        .hero h1 {
            max-width: 650px;
            font-size: clamp(39px,5vw,61px);
            font-weight: 900;
            line-height: 1.12;
            letter-spacing: -2px;
            margin-bottom: 23px;
        }

        .gradient-text {
            background: linear-gradient(100deg,var(--purple),#A66BD6,var(--teal));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-description {
            max-width: 540px;
            color: #778398;
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .hero-visual {
            min-height: 410px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visual-main {
            position: relative;
            width: 340px;
            height: 340px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 42% 58% 57% 43% / 44% 43% 57% 56%;
            background: linear-gradient(145deg,#A98AE8,#7047C6);
            box-shadow: 0 25px 60px rgba(112,71,198,.22);
            transform: rotate(-5deg);
        }

        .visual-inner {
            width: 270px;
            height: 270px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            border-radius: 45% 55% 50% 50%;
            background: linear-gradient(145deg,#fff,#F4EDFF);
            transform: rotate(5deg);
        }

        .visual-book {
            font-size: 100px;
        }

        .visual-inner h3 {
            color: var(--purple);
            font-size: 23px;
            font-weight: 900;
            margin-top: 5px;
        }

        .visual-inner p {
            color: #8792A4;
            font-size: 13px;
        }

        .bubble {
            position: absolute;
            border-radius: 50%;
            z-index: 2;
        }

        .bubble-one {
            width: 80px;
            height: 80px;
            background: var(--yellow);
            top: 20px;
            right: 45px;
        }

        .bubble-two {
            width: 65px;
            height: 65px;
            background: var(--teal);
            bottom: 35px;
            left: 15px;
        }

        .bubble-three {
            width: 38px;
            height: 38px;
            background: var(--coral);
            top: 100px;
            left: 20px;
        }

        .floating-card {
            position: absolute;
            z-index: 3;
            padding: 13px 17px;
            border-radius: 17px;
            background: white;
            box-shadow: 0 12px 35px rgba(38,51,74,.12);
            font-weight: 800;
            font-size: 13px;
        }

        .floating-card.one {
            top: 65px;
            left: -10px;
        }

        .floating-card.two {
            bottom: 45px;
            right: -5px;
        }

        .section {
            padding: 85px 0;
        }

        .section-heading {
            max-width: 620px;
            margin: 0 auto 45px;
            text-align: center;
        }

        .section-heading span {
            color: var(--purple);
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            margin-top: 10px;
            font-size: 36px;
            font-weight: 900;
        }

        .section-heading p {
            color: #8792A4;
            line-height: 1.8;
        }

        .feature-card {
            height: 100%;
            padding: 29px;
            border: 1px solid #F0EDF6;
            border-radius: 23px;
            background: white;
            box-shadow: 0 8px 28px rgba(38,51,74,.045);
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 16px 35px rgba(38,51,74,.09);
        }

        .feature-icon {
            width: 57px;
            height: 57px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            font-size: 26px;
            margin-bottom: 20px;
        }

        .icon-purple {
            background: #F0E9FF;
        }

        .icon-blue {
            background: #E6F4FF;
        }

        .icon-teal {
            background: #E2F8F5;
        }

        .icon-coral {
            background: #FFF0F0;
        }

        .feature-card h4 {
            font-size: 18px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #8792A4;
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        .about-section {
            background: var(--background);
            position: relative;
            overflow: hidden;
        }

        .about-panel {
            position: relative;
            padding: 50px;
            border-radius: 30px;
            background: white;
            box-shadow: 0 12px 35px rgba(38,51,74,.05);
        }

        .about-panel h2 {
            font-size: 35px;
            font-weight: 900;
        }

        .about-panel p {
            color: #7E8A9D;
            line-height: 1.9;
        }

        .about-decoration {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: linear-gradient(135deg,#F5BD63,#F17D83);
            margin: auto;
            box-shadow: 0 15px 40px rgba(241,125,131,.20);
        }

        .cta-section {
            padding: 85px 0;
        }

        .cta-panel {
            padding: 55px 30px;
            text-align: center;
            border-radius: 32px;
            color: white;
            background:
                radial-gradient(circle at 5% 10%,rgba(255,255,255,.23),transparent 28%),
                radial-gradient(circle at 95% 90%,rgba(53,185,174,.5),transparent 32%),
                linear-gradient(120deg,#7047C6,#9B68DC);
        }

        .cta-panel h2 {
            font-size: 36px;
            font-weight: 900;
        }

        .cta-panel p {
            color: rgba(255,255,255,.82);
        }

        .cta-panel .btn {
            background: white;
            color: var(--purple);
            border: 0;
        }

        footer {
            padding: 30px 0;
            background: #26334A;
            color: #C4CCDA;
            font-size: 13px;
        }

        footer strong {
            color: white;
        }

        @media (max-width: 991px) {
            .hero {
                padding: 65px 0;
            }

            .hero-visual {
                margin-top: 45px;
            }

            .visual-main {
                width: 300px;
                height: 300px;
            }

            .visual-inner {
                width: 235px;
                height: 235px;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                letter-spacing: -1px;
            }

            .hero-description {
                font-size: 15px;
            }

            .hero-visual {
                min-height: 330px;
            }

            .visual-main {
                width: 250px;
                height: 250px;
            }

            .visual-inner {
                width: 195px;
                height: 195px;
            }

            .visual-book {
                font-size: 65px;
            }

            .visual-inner h3 {
                font-size: 19px;
            }

            .bubble-one {
                right: 10px;
            }

            .floating-card.one {
                left: 0;
            }

            .floating-card.two {
                right: 0;
            }

            .section {
                padding: 65px 0;
            }

            .section-heading h2,
            .about-panel h2,
            .cta-panel h2 {
                font-size: 28px;
            }

            .about-panel {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a href="{{ route('home') }}" class="brand">
                <div class="brand-logo">RP</div>
                <span>Ruang Pintar</span>
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <div class="navbar-nav mx-auto">
                    <a href="#beranda" class="nav-link">Beranda</a>
                    <a href="#fitur" class="nav-link">Fitur</a>
                    <a href="#tentang" class="nav-link">Tentang</a>
                </div>

                <div class="d-flex gap-2 mt-3 mt-lg-0">
                    <a href="{{ route('login') }}" class="btn btn-light-custom">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-main">
                        Daftar
                    </a>
                </div>

            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="container hero-content">
            <div class="row align-items-center">

                <div class="col-lg-6">

                    <div class="hero-badge">
                        ✦ Platform Pembelajaran Digital
                    </div>

                    <h1>
                        Belajar Lebih Mudah,
                        <span class="gradient-text">
                            Raih Masa Depan Cerah.
                        </span>
                    </h1>

                    <p class="hero-description">
                        Ruang Pintar merupakan platform pembelajaran online
                        yang membantu mahasiswa dan dosen mengelola materi,
                        tugas, pengumpulan, serta penilaian dalam satu tempat.
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('register') }}" class="btn btn-main">
                            Mulai Belajar →
                        </a>

                        <a href="#fitur" class="btn btn-light-custom">
                            Jelajahi Fitur
                        </a>
                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="hero-visual">

                        <div class="bubble bubble-one"></div>
                        <div class="bubble bubble-two"></div>
                        <div class="bubble bubble-three"></div>

                        <div class="floating-card one">
                            📚 Materi Pembelajaran
                        </div>

                        <div class="floating-card two">
                            ⭐ Belajar Lebih Terarah
                        </div>

                        <div class="visual-main">
                            <div class="visual-inner">
                                <div>
                                    <div class="visual-book">📖</div>
                                    <h3>Ruang Pintar</h3>
                                    <p>Explore • Learn • Grow</p>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- FITUR -->
    <section class="section" id="fitur">
        <div class="container">

            <div class="section-heading">
                <span>FITUR PEMBELAJARAN</span>
                <h2>Semua Kebutuhan Belajar dalam Satu Ruang</h2>
                <p>
                    Berbagai fasilitas untuk mendukung proses pembelajaran
                    antara mahasiswa dan dosen.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-purple">📚</div>
                        <h4>Materi Digital</h4>
                        <p>
                            Akses materi pembelajaran yang disediakan dosen
                            sesuai mata kuliah.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-blue">📝</div>
                        <h4>Manajemen Tugas</h4>
                        <p>
                            Lihat tugas, tenggat waktu, dan kumpulkan
                            pekerjaan secara online.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-teal">🎯</div>
                        <h4>Penilaian</h4>
                        <p>
                            Pantau hasil penilaian dan feedback dari dosen
                            dengan lebih mudah.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-coral">📊</div>
                        <h4>Laporan Belajar</h4>
                        <p>
                            Kelola rekap pembelajaran, aktivitas mahasiswa,
                            dan laporan akademik.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- TENTANG -->
    <section class="section about-section" id="tentang">
        <div class="container">

            <div class="about-panel">
                <div class="row align-items-center g-4">

                    <div class="col-lg-8">
                        <span class="text-uppercase fw-bold"
                              style="color:#7047C6;letter-spacing:2px;font-size:12px;">
                            TENTANG RUANG PINTAR
                        </span>

                        <h2 class="mt-3">
                            Teknologi untuk Pembelajaran yang Lebih Terorganisasi
                        </h2>

                        <p class="mt-3 mb-0">
                            Ruang Pintar dirancang sebagai sistem informasi
                            pembelajaran online yang menghubungkan administrator,
                            dosen, dan mahasiswa. Melalui sistem ini, pengelolaan
                            mata kuliah, penyampaian materi, pemberian tugas,
                            pengumpulan tugas, dan penilaian dapat dilakukan
                            secara terintegrasi.
                        </p>
                    </div>

                    <div class="col-lg-4">
                        <div class="about-decoration"></div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">

            <div class="cta-panel">
                <h2>Siap Memulai Pengalaman Belajar?</h2>

                <p class="mt-3 mb-4">
                    Bergabunglah dan manfaatkan fasilitas pembelajaran
                    digital melalui Ruang Pintar.
                </p>

                <a href="{{ route('register') }}" class="btn btn-main">
                    Buat Akun Sekarang →
                </a>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="d-flex flex-column flex-md-row
                        justify-content-between align-items-center gap-2">

                <div>
                    <strong>Ruang Pintar</strong>
                    <span> — Platform Pembelajaran Digital</span>
                </div>

                <div>
                    &copy; {{ date('Y') }} Ruang Pintar. All Rights Reserved.
                </div>

            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
