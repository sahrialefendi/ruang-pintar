<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaAdminController;
use App\Http\Controllers\PencarianMahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\PendaftaranMataKuliahController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\FilterTugasController;
use App\Http\Controllers\PembelajaranController;
use App\Http\Controllers\PengumpulanTugasController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\AktivitasMahasiswaController;
use App\Http\Controllers\PusatAktivitasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanCetakController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Halaman utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return redirect()->route(match (auth()->user()->role) {
        'admin' => 'dashboard.admin',
        'dosen' => 'dashboard.dosen',
        'mahasiswa' => 'dashboard.mahasiswa',
        default => abort(403, 'Role pengguna tidak dikenali.'),
    });
})->name('home');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

/*
|--------------------------------------------------------------------------
| Semua pengguna yang sudah login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Dashboard dengan nama route yang dipakai layout.
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('dashboard.admin');

    Route::get('/dashboard/dosen', [DashboardController::class, 'dosen'])
        ->middleware('role:dosen')
        ->name('dashboard.dosen');

    Route::get('/dashboard/mahasiswa', [DashboardController::class, 'mahasiswa'])
        ->middleware('role:mahasiswa')
        ->name('dashboard.mahasiswa');

    // Alias yang dipakai AuthController setelah login.
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/dosen/dashboard', [DashboardController::class, 'dosen'])
        ->middleware('role:dosen')
        ->name('dosen.dashboard');

    Route::get('/mahasiswa/dashboard', [DashboardController::class, 'mahasiswa'])
        ->middleware('role:mahasiswa')
        ->name('mahasiswa.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profil dan notifikasi
    |--------------------------------------------------------------------------
    */

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');

    Route::get('/notifikasi', [PusatAktivitasController::class, 'index'])
        ->name('notifikasi.index');

    /*
    |--------------------------------------------------------------------------
    | Fitur khusus Admin
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        // Data dosen
        Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
        Route::get('/dosen/tambah', [DosenController::class, 'create'])->name('dosen.create');
        Route::post('/dosen', [DosenController::class, 'store'])->name('dosen.store');
        Route::get('/dosen/{dosen}', [DosenController::class, 'show'])->name('dosen.show');
        Route::get('/dosen/{dosen}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
        Route::put('/dosen/{dosen}', [DosenController::class, 'update'])->name('dosen.update');
        Route::delete('/dosen/{dosen}', [DosenController::class, 'destroy'])->name('dosen.destroy');

        // Data mahasiswa
        Route::get('/mahasiswa', [MahasiswaAdminController::class, 'index'])->name('mahasiswa.index');

        // Harus diletakkan sebelum /mahasiswa/{mahasiswa}.
        Route::get('/mahasiswa/pencarian', [PencarianMahasiswaController::class, 'index'])
            ->name('mahasiswa.pencarian');

        Route::get('/mahasiswa/{mahasiswa}', [MahasiswaAdminController::class, 'show'])
            ->name('mahasiswa.show');

        Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaAdminController::class, 'edit'])
            ->name('mahasiswa.edit');

        Route::put('/mahasiswa/{mahasiswa}', [MahasiswaAdminController::class, 'update'])
            ->name('mahasiswa.update');

        Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaAdminController::class, 'destroy'])
            ->name('mahasiswa.destroy');

        // Persetujuan pendaftaran mata kuliah
        Route::get('/pendaftaran/admin', [PendaftaranMataKuliahController::class, 'adminIndex'])
            ->name('pendaftaran.admin');

        Route::patch('/pendaftaran/{pendaftaran}/status', [PendaftaranMataKuliahController::class, 'updateStatus'])
            ->name('pendaftaran.status');

        Route::delete('/pendaftaran/{pendaftaran}', [PendaftaranMataKuliahController::class, 'destroy'])
            ->name('pendaftaran.destroy');

        // Laporan Admin
        Route::get('/laporan', [LaporanController::class, 'admin'])
            ->name('laporan.index');

        Route::get('/laporan/pengumpulan/cetak', [LaporanCetakController::class, 'pengumpulan'])
            ->name('laporan.cetak.pengumpulan');

        Route::get('/laporan/mahasiswa/{mahasiswa}/nilai', [LaporanController::class, 'nilaiMahasiswa'])
            ->name('laporan.nilai-mahasiswa');

        Route::get('/laporan/mahasiswa/{mahasiswa}/nilai/cetak', [LaporanCetakController::class, 'nilaiMahasiswa'])
            ->name('laporan.cetak.nilai-mahasiswa');
    });

    /*
    |--------------------------------------------------------------------------
    | Mata kuliah, materi, dan tugas — Admin dan Dosen
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,dosen')->group(function () {

        // Mata kuliah
        Route::get('/mata-kuliah', [MataKuliahController::class, 'index'])->name('mata-kuliah.index');
        Route::get('/mata-kuliah/tambah', [MataKuliahController::class, 'create'])->name('mata-kuliah.create');
        Route::post('/mata-kuliah', [MataKuliahController::class, 'store'])->name('mata-kuliah.store');
        Route::get('/mata-kuliah/{mataKuliah}', [MataKuliahController::class, 'show'])->name('mata-kuliah.show');
        Route::get('/mata-kuliah/{mataKuliah}/edit', [MataKuliahController::class, 'edit'])->name('mata-kuliah.edit');
        Route::put('/mata-kuliah/{mataKuliah}', [MataKuliahController::class, 'update'])->name('mata-kuliah.update');
        Route::delete('/mata-kuliah/{mataKuliah}', [MataKuliahController::class, 'destroy'])->name('mata-kuliah.destroy');

        // Materi
        Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
        Route::get('/materi/tambah', [MateriController::class, 'create'])->name('materi.create');
        Route::post('/materi', [MateriController::class, 'store'])->name('materi.store');
        Route::get('/materi/{materi}/edit', [MateriController::class, 'edit'])->name('materi.edit');
        Route::put('/materi/{materi}', [MateriController::class, 'update'])->name('materi.update');
        Route::delete('/materi/{materi}', [MateriController::class, 'destroy'])->name('materi.destroy');

        // Tugas
        Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');
        Route::get('/tugas/tambah', [TugasController::class, 'create'])->name('tugas.create');
        Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
        Route::get('/tugas/{tugas}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
        Route::put('/tugas/{tugas}', [TugasController::class, 'update'])->name('tugas.update');
        Route::delete('/tugas/{tugas}', [TugasController::class, 'destroy'])->name('tugas.destroy');

        // Penilaian hanya untuk Dosen.
        Route::middleware('role:dosen')->group(function () {
            Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
            Route::get('/penilaian/{pengumpulan}', [PenilaianController::class, 'show'])->name('penilaian.show');
            Route::post('/penilaian/{pengumpulan}', [PenilaianController::class, 'store'])->name('penilaian.store');
            Route::put('/penilaian/{pengumpulan}', [PenilaianController::class, 'update'])->name('penilaian.update');
            Route::delete('/penilaian/{pengumpulan}', [PenilaianController::class, 'destroy'])->name('penilaian.destroy');

            Route::get('/laporan/dosen', [LaporanController::class, 'dosen'])
                ->name('laporan.dosen');
        });

        // Rekap mata kuliah dapat dilihat Admin dan Dosen.
        Route::get('/laporan/mata-kuliah/{mataKuliah}', [LaporanController::class, 'rekapMataKuliah'])
            ->name('laporan.rekap-mata-kuliah');

        Route::get('/laporan/mata-kuliah/{mataKuliah}/cetak', [LaporanCetakController::class, 'rekapMataKuliah'])
            ->name('laporan.cetak.rekap-mata-kuliah');
    });

    /*
    |--------------------------------------------------------------------------
    | Detail materi dan tugas
    |--------------------------------------------------------------------------
    */

    Route::get('/materi/{materi}', [MateriController::class, 'show'])
        ->name('materi.show');

    Route::get('/materi/{materi}/download', [MateriController::class, 'download'])
        ->name('materi.download');

    Route::get('/tugas/filter', [FilterTugasController::class, 'index'])
        ->name('tugas.filter');

    Route::get('/tugas/{tugas}', [TugasController::class, 'show'])
        ->name('tugas.show');

    Route::get('/tugas/{tugas}/download', [TugasController::class, 'download'])
        ->name('tugas.download');

    /*
    |--------------------------------------------------------------------------
    | Fitur khusus Mahasiswa
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:mahasiswa')->group(function () {

        Route::get('/katalog-mata-kuliah', [PendaftaranMataKuliahController::class, 'katalog'])
            ->name('pendaftaran.katalog');

        Route::post('/pendaftaran', [PendaftaranMataKuliahController::class, 'store'])
            ->name('pendaftaran.store');

        Route::get('/pendaftaran-saya', [PendaftaranMataKuliahController::class, 'saya'])
            ->name('pendaftaran.saya');

        Route::get('/pembelajaran', [PembelajaranController::class, 'index'])
            ->name('pembelajaran.index');

        Route::get('/pembelajaran/mata-kuliah/{mataKuliah}', [PembelajaranController::class, 'show'])
            ->name('pembelajaran.show');

        Route::get('/pembelajaran/materi/{materi}', [PembelajaranController::class, 'materi'])
            ->name('pembelajaran.materi');

        Route::get('/pembelajaran/tugas/{tugas}', [PembelajaranController::class, 'tugas'])
            ->name('pembelajaran.tugas');

        Route::get('/tugas/{tugas}/kumpulkan', [PengumpulanTugasController::class, 'create'])
            ->name('pengumpulan.create');

        Route::post('/tugas/{tugas}/kumpulkan', [PengumpulanTugasController::class, 'store'])
            ->name('pengumpulan.store');

        Route::get('/nilai-saya', [PenilaianController::class, 'nilaiSaya'])
            ->name('nilai.saya');

        Route::get('/aktivitas-mahasiswa', [AktivitasMahasiswaController::class, 'index'])
            ->name('aktivitas-mahasiswa.index');

        Route::get('/aktivitas-mahasiswa/{pengumpulan}', [AktivitasMahasiswaController::class, 'show'])
            ->name('aktivitas-mahasiswa.show');

        Route::delete('/pengumpulan/{pengumpulan}', [PengumpulanTugasController::class, 'destroy'])
            ->name('pengumpulan.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Pengumpulan tugas — semua role, dengan validasi kepemilikan controller
    |--------------------------------------------------------------------------
    */

    Route::get('/pengumpulan', [PengumpulanTugasController::class, 'index'])
        ->name('pengumpulan.index');

    Route::get('/pengumpulan/{pengumpulan}', [PengumpulanTugasController::class, 'show'])
        ->name('pengumpulan.show');

    Route::get('/pengumpulan/{pengumpulan}/download', [PengumpulanTugasController::class, 'download'])
        ->name('pengumpulan.download');
});