<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Nilai Mahasiswa - Ruang Pintar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font:12px Arial,sans-serif; color:#26334A; }
        .print-wrap { max-width:1000px; margin:25px auto; }
        .brand { border-bottom:3px solid #7047C6; padding-bottom:15px; margin-bottom:20px; }
        @media print { .no-print { display:none!important; } .print-wrap { margin:0; max-width:none; } tr { page-break-inside:avoid; } }
    </style>
</head>
<body>
<main class="print-wrap">
    <div class="d-flex justify-content-between brand">
        <div><h2 class="fw-bold mb-1">RUANG PINTAR</h2><div>Laporan Hasil Penilaian Mahasiswa</div></div>
        <div>{{ now()->format('d F Y') }}</div>
    </div>

    <h5 class="fw-bold">Identitas Mahasiswa</h5>
    <table class="table table-sm table-borderless w-75">
        <tr><th style="width:170px">Nama</th><td>: {{ $mahasiswa->nama }}</td></tr>
        <tr><th>NIM</th><td>: {{ $mahasiswa->nim }}</td></tr>
        <tr><th>Program Studi</th><td>: {{ $mahasiswa->program_studi }}</td></tr>
        <tr><th>Angkatan</th><td>: {{ $mahasiswa->angkatan }}</td></tr>
    </table>

    <div class="row g-3 my-2">
        <div class="col-6"><div class="border rounded p-3">Jumlah penilaian: <strong>{{ $nilai->count() }}</strong></div></div>
        <div class="col-6"><div class="border rounded p-3">Rata-rata: <strong>{{ $rataRata !== null ? number_format((float)$rataRata,2) : '—' }}</strong></div></div>
    </div>

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr><th>No.</th><th>Tugas</th><th>Mata Kuliah</th><th>Dosen</th><th>Nilai</th><th>Tanggal</th><th>Feedback</th></tr>
        </thead>
        <tbody>
        @forelse($nilai as $i => $item)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $item->pengumpulanTugas?->tugas?->judul ?? '-' }}</td>
                <td>{{ $item->pengumpulanTugas?->tugas?->mataKuliah?->nama_mk ?? '-' }}</td>
                <td>{{ $item->dosen?->nama ?? '-' }}</td>
                <td>{{ number_format((float)$item->nilai,2) }}</td>
                <td>{{ $item->tanggal_penilaian?->format('d/m/Y') ?? '-' }}</td>
                <td>{{ $item->feedback ?: '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">Belum ada nilai.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="row mt-5"><div class="col-8"></div><div class="col-4 text-center">Administrator<br><br><br><strong>(____________________)</strong></div></div>
    <button onclick="window.print()" class="btn btn-primary no-print">Cetak / Simpan PDF</button>
</main>
</body>
</html>