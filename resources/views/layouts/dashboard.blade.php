<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | Ruang Pintar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>

<div class="app-shell">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-symbol">RP</div>
            <div>
                <div class="brand-name">Ruang Pintar</div>
                <div class="brand-caption">Learning Management</div>
            </div>
            <button class="sidebar-close d-lg-none" id="sidebarClose" aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="sidebar-profile">
            <div class="profile-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>
            <div class="profile-information">
                <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong>
                <span>{{ ucfirst(auth()->user()->role ?? 'Pengguna') }}</span>
            </div>
        </div>

        <nav class="sidebar-navigation">
            <div class="nav-heading">MENU UTAMA</div>

            @php
                $role = auth()->user()->role ?? '';
                $dashboardRoute = match ($role) {
                    'admin' => 'dashboard.admin',
                    'dosen' => 'dashboard.dosen',
                    'mahasiswa' => 'dashboard.mahasiswa',
                    default => null,
                };
            @endphp

            @if($dashboardRoute && \Illuminate\Support\Facades\Route::has($dashboardRoute))
                <a href="{{ route($dashboardRoute) }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard</span>
                </a>
            @endif

            
@if($role === 'admin')

    {{-- Data Mata Kuliah --}}
    <a href="{{ route('mata-kuliah.index') }}"
       class="sidebar-link {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i>
        <span>Mata Kuliah</span>
    </a>

    {{-- Persetujuan Pendaftaran Mata Kuliah --}}
    <a href="{{ route('pendaftaran.admin') }}"
       class="sidebar-link {{ request()->routeIs('pendaftaran.admin', 'pendaftaran.status') ? 'active' : '' }}">
        <i class="bi bi-clipboard-check"></i>
        <span>Persetujuan Mata Kuliah</span>
    </a>

    {{-- Data Dosen --}}
    <a href="{{ route('dosen.index') }}"
       class="sidebar-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
        <i class="bi bi-person-video3"></i>
        <span>Data Dosen</span>
    </a>

    {{-- Data Mahasiswa --}}
    <a href="{{ route('mahasiswa.index') }}"
       class="sidebar-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i>
        <span>Data Mahasiswa</span>
    </a>

    {{-- Laporan --}}
    <a href="{{ route('laporan.index') }}"
       class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph"></i>
        <span>Laporan</span>
    </a>

@endif


            @if($role === 'dosen')
                <a href="{{ route('mata-kuliah.index') }}"
                   class="sidebar-link {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-bookmark"></i>
                    <span>Mata Kuliah Saya</span>
                </a>

                <a href="{{ route('materi.index') }}"
                   class="sidebar-link {{ request()->routeIs('materi.*') ? 'active' : '' }}">
                    <i class="bi bi-folder2-open"></i>
                    <span>Materi</span>
                </a>

                <a href="{{ route('tugas.index') }}"
                   class="sidebar-link {{ request()->routeIs('tugas.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Tugas</span>
                </a>

                <a href="{{ route('penilaian.index') }}"
                   class="sidebar-link {{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
                    <i class="bi bi-award"></i>
                    <span>Penilaian</span>
                </a>

                <a href="{{ route('laporan.dosen') }}"
                   class="sidebar-link {{ request()->routeIs('laporan.dosen') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i>
                    <span>Laporan</span>
                </a>
            @endif

            @if($role === 'mahasiswa')
                <a href="{{ route('pendaftaran.katalog') }}"
                   class="sidebar-link {{ request()->routeIs('pendaftaran.katalog') ? 'active' : '' }}">
                    <i class="bi bi-journal-plus"></i>
                    <span>Katalog Mata Kuliah</span>
                </a>

                <a href="{{ route('pendaftaran.saya') }}"
                   class="sidebar-link {{ request()->routeIs('pendaftaran.saya') ? 'active' : '' }}">
                    <i class="bi bi-journals"></i>
                    <span>Mata Kuliah Saya</span>
                </a>

                <a href="{{ route('pembelajaran.index') }}"
                   class="sidebar-link {{ request()->routeIs('pembelajaran.*') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard"></i>
                    <span>Pembelajaran</span>
                </a>

                <a href="{{ route('pengumpulan.index') }}"
                   class="sidebar-link {{ request()->routeIs('pengumpulan.*') ? 'active' : '' }}">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <span>Pengumpulan Tugas</span>
                </a>

                <a href="{{ route('nilai.saya') }}"
                   class="sidebar-link {{ request()->routeIs('nilai.saya') ? 'active' : '' }}">
                    <i class="bi bi-award"></i>
                    <span>Nilai Saya</span>
                </a>

                <a href="{{ route('aktivitas-mahasiswa.index') }}"
                   class="sidebar-link {{ request()->routeIs('aktivitas-mahasiswa.*') ? 'active' : '' }}">
                    <i class="bi bi-activity"></i>
                    <span>Aktivitas Belajar</span>
                </a>
            @endif

            <div class="nav-heading mt-4">PENGATURAN</div>

            <a href="{{ route('profil.edit') }}"
               class="sidebar-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i>
                <span>Profil Saya</span>
            </a>

            <a href="{{ route('notifikasi.index') }}"
               class="sidebar-link {{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">
                <i class="bi bi-bell"></i>
                <span>Notifikasi</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-help">
                <div class="help-icon"><i class="bi bi-lightbulb"></i></div>
                <strong>Terus berkembang!</strong>
                <p>Belajar sedikit demi sedikit, setiap hari.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link logout-link w-100 border-0">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <div class="topbar-greeting">RUANG BELAJAR DIGITAL</div>
                    <div class="topbar-title">@yield('page-heading', 'Dashboard')</div>
                </div>
            </div>

            <div class="topbar-actions">
                <a href="{{ route('notifikasi.index') }}" class="notification-button" aria-label="Notifikasi">
                    <i class="bi bi-bell"></i>
                    @if(auth()->check() && auth()->user()->unreadNotifications()->count() > 0)
                        <span class="notification-dot"></span>
                    @endif
                </a>

                <a href="{{ route('profil.edit') }}" class="topbar-user">
                    <span class="topbar-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </span>
                    <span class="d-none d-sm-inline">
                        {{ auth()->user()->name ?? 'Pengguna' }}
                    </span>
                    <i class="bi bi-chevron-down small"></i>
                </a>
            </div>
        </header>

        <section class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show custom-alert" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger custom-alert">
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </section>

        <footer class="main-footer">
            <span>© {{ date('Y') }} <strong>Ruang Pintar</strong></span>
            <span>Belajar • Berkembang • Berprestasi</span>
        </footer>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const menuToggle = document.getElementById('menuToggle');
    const sidebarClose = document.getElementById('sidebarClose');

    function openSidebar() {
        sidebar.classList.add('show');
        overlay.classList.add('show');
        document.body.classList.add('sidebar-open');
    }

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        document.body.classList.remove('sidebar-open');
    }

    menuToggle?.addEventListener('click', openSidebar);
    sidebarClose?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });
</script>

@stack('scripts')
</body>
</html>
