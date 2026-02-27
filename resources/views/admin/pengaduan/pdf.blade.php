<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .box {
            border: 1px solid #000;
            padding: 15px;
            border-radius: 8px;
        }
        .label {
            font-weight: bold;
            width: 150px;
            display: inline-block;
        }
        .row {
            margin-bottom: 8px;
        }
        img {
            margin-top: 10px;
            max-width: 300px;
        }
    </style>
</head>
<body>

    <h2>Detail Laporan Pengaduan</h2>

    <div class="box">
        <div class="row">
            <span class="label">Nama Pelapor:</span>
            {{ $pengaduan->user->name ?? '-' }}
        </div>

        <div class="row">
            <span class="label">Email:</span>
            {{ $pengaduan->user->email ?? '-' }}
        </div>

        <div class="row">
            <span class="label">Judul:</span>
            {{ $pengaduan->judul }}
        </div>

        <div class="row">
            <span class="label">Kategori:</span>
            {{ $pengaduan->kategori }}
        </div>

        <div class="row">
            <span class="label">Lokasi:</span>
            {{ $pengaduan->lokasi }}
        </div>

        <div class="row">
            <span class="label">Status:</span>
            {{ ucfirst($pengaduan->status) }}
        </div>

        <div class="row">
            <span class="label">Tanggal:</span>
            {{ $pengaduan->created_at->format('d M Y H:i') }}
        </div>

        <div class="row">
            <span class="label">Deskripsi:</span><br>
            {{ $pengaduan->deskripsi }}
        </div>

        @if($pengaduan->foto)
        <div class="row">
            <span class="label">Foto Bukti:</span><br>
            <img src="{{ public_path('uploads/'.$pengaduan->foto) }}">
        </div>
        @endif
    </div>

</body>
</html>
