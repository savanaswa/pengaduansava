<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan</title>
    <style>
        body { font-family: sans-serif; }
        h2 { text-align: center; }
        .box {
            border:1px solid #000;
            padding:15px;
            border-radius:8px;
        }
        .label { font-weight: bold; }
        img { margin-top:10px; max-width:300px; }
    </style>
</head>
<body>

<h2>Laporan Pengaduan Siswa</h2>

<div class="box">
    <p><span class="label">Nama:</span> {{ session('user_name') }}</p>
    <p><span class="label">Judul:</span> {{ $pengaduan->judul }}</p>
    <p><span class="label">Kategori:</span> {{ $pengaduan->kategori }}</p>
    <p><span class="label">Lokasi:</span> {{ $pengaduan->lokasi }}</p>
    <p><span class="label">Status:</span> {{ ucfirst($pengaduan->status) }}</p>
    <p><span class="label">Tanggal:</span> {{ $pengaduan->created_at->format('d M Y H:i') }}</p>

    <p><span class="label">Deskripsi:</span><br>
    {{ $pengaduan->deskripsi }}</p>

    @if($pengaduan->foto)
        <p class="label">Foto Bukti:</p>
        <img src="{{ public_path('uploads/'.$pengaduan->foto) }}">
    @endif
</div>

</body>
</html>
