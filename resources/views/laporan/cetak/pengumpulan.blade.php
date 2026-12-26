<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengumpulan - Ruang Pintar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font: 12px Arial,sans-serif; color:#26334A; }
        .print-wrap { max-width:1100px; margin:25px auto; }
        .brand { border-bottom:3px solid #7047C6; padding-bottom:15px; margin-bottom:20px; }
        @media print {
            .no-print { display:none!important; }
            .print-wrap { margin:0; max-width:none; }
            thead { display:table-header-group; }
            tr { page-break-inside:avoid; }
        }
    </style>
</head>
<body>
<main class="print-wrap">
    <div class="d-flex justify-content-between brand">
        <div><h2 class="fw-bold mb-1">RUANG PINTAR</h2><div>Laporan Pengumpulan Tugas</div></div>
        <div>Dicetak: {{ now()->format('d F Y H:i') }}</div>
    </div>

    <p>Jumlah data: <strong>{{ $pengumpulan->count() }}</strong></p>

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr><th>No.</th><th>Mahasiswa</th><th>NIM</th><th>Tugas</th><th>Mata Kuliah</th><th>Tanggal</th><th>Status</th><th>Nilai</th></tr>
        </thead>
        <tbody>
        @forelse($pengumpulan as $i => $item)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $item->mahasiswa?->nama ?? '-' }}</td>
                <td>{{ $item->mahasiswa?->nim ?? '-' }}</td>
                <td>{{ $item->tugas?->judul ?? '-' }}</td>
                <td>{{ $item->tugas?->mataKuliah?->nama_mk ?? '-' }}</td>
                <td>{{ $item->tanggal_pengumpulan?->format('d/m/Y H:i') ?? '-' }}</td>
                <td>{{ ucfirst(str_replace('_',' ',$item->status)) }}</td>
                <td>{{ $item->nilai ? number_format((float)$item->nilai->nilai,2) : 'Belum dinilai' }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="row mt-5"><div class="col-8"></div><div class="col-4 text-center">Administrator<br><br><br><strong>(____________________)</strong></div></div>
    <button onclick="window.print()" class="btn btn-primary no-print">Cetak / Simpan PDF</button>
</main>
</body>
</html>