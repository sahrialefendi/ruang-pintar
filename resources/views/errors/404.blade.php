
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tidak Ditemukan | Ruang Pintar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
</head>
<body>
    <div class="min-vh-100 d-flex align-items-center justify-content-center p-4">
        <div class="rp-card text-center" style="max-width:460px;width:100%">
            <div class="rp-empty-icon mx-auto" style="width:85px;height:85px;font-size:36px">
                <i class="bi bi-compass"></i>
            </div>
            <div class="display-3 fw-bold" style="color:#7047C6">404</div>
            <h1 class="fs-4 fw-bold mt-3">Halaman Tidak Ditemukan</h1>
            <p class="text-secondary small">
                Halaman yang Anda cari mungkin sudah dipindahkan atau alamatnya salah.
            </p>
            <a href="{{ url('/') }}" class="btn-rp-primary mt-3">
                <i class="bi bi-house"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
