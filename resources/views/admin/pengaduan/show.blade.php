<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Pengaduan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    min-height:100vh;
    background: linear-gradient(135deg,#667eea,#764ba2);
    font-family:'Segoe UI',sans-serif;
}
.glass{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
    color:white;
}
.label{ font-weight:600; }
img{
    max-width:100%;
    border-radius:10px;
    cursor:pointer;
    transition:.2s;
}
img:hover{
    transform: scale(1.03);
}
</style>
</head>
<body>

<div class="container py-5">

<div class="glass p-4 mb-4">
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="fa fa-file-lines"></i> Detail Pengaduan</h4>
    <a href="/admin/pengaduan" class="btn btn-light btn-sm">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row g-3">
    <div class="col-md-7">
        <p><span class="label">Nama:</span> {{ $pengaduan->user->name }}</p>
        <p><span class="label">Judul:</span> {{ $pengaduan->judul }}</p>
        <p><span class="label">Kategori:</span> {{ $pengaduan->kategori }}</p>
        <p><span class="label">Lokasi:</span> {{ $pengaduan->lokasi }}</p>
        <p><span class="label">Tanggal Lapor:</span> {{ $pengaduan->created_at->format('d M Y H:i') }}</p>

        <p><span class="label">Deskripsi:</span><br>{{ $pengaduan->deskripsi }}</p>

       
    </div>

    <div class="col-md-5 text-center">
        <span class="label">Foto Bukti</span><br>
        @if($pengaduan->foto)
            <img src="{{ asset('uploads/'.$pengaduan->foto) }}" onclick="preview(this.src)" class="mt-2 shadow">
        @else
            <p class="mt-3">Tidak ada foto</p>
        @endif
    </div><p>
    <span class="label">Status:</span>

    @if($pengaduan->status=='menunggu')
        <span class="badge bg-warning text-dark fs-6">
            <i class="fa fa-clock"></i> Menunggu
        </span>
    @elseif($pengaduan->status=='diproses')
        <span class="badge bg-info text-dark fs-6">
            <i class="fa fa-gear"></i> Diproses
        </span>
    @elseif($pengaduan->status=='selesai')
        <span class="badge bg-success fs-6">
            <i class="fa fa-circle-check"></i> Selesai
        </span>
    @else
        <span class="badge bg-danger fs-6">
            <i class="fa fa-circle-xmark"></i> Ditolak
        </span>
    @endif
</p>

</div>
</div>

<div class="glass p-4">
<h5 class="mb-3"><i class="fa fa-gear"></i> Tanggapan & Update Status</h5>

<form method="POST" action="/admin/pengaduan/update/{{ $pengaduan->id }}">
@csrf

<div class="row">
    <div class="col-md-4 mb-3">
        <label>Status</label>
        <select name="status" class="form-select" required>
            <option value="menunggu" {{ $pengaduan->status=='menunggu'?'selected':'' }}>Menunggu</option>
            <option value="diproses" {{ $pengaduan->status=='diproses'?'selected':'' }}>Diproses</option>
            <option value="selesai" {{ $pengaduan->status=='selesai'?'selected':'' }}>Selesai</option>
            <option value="ditolak" {{ $pengaduan->status=='ditolak'?'selected':'' }}>Ditolak</option>
        </select>
    </div>

    <div class="col-md-8 mb-3">
        <label>Tanggapan Admin</label>
        <textarea name="tanggapan_admin" rows="3" class="form-control" placeholder="Tulis tanggapan...">{{ $pengaduan->tanggapan_admin }}</textarea>
    </div>
</div>

<div class="d-flex gap-2 flex-wrap">
    <button class="btn btn-success">
        <i class="fa fa-save"></i> Simpan Perubahan
    </button>

    <button type="submit" name="status" value="diproses" class="btn btn-info">
        <i class="fa fa-gear"></i> Proses
    </button>

    <button type="submit" name="status" value="selesai" class="btn btn-primary">
        <i class="fa fa-check"></i> Selesaikan
    </button>

    <button type="submit" name="status" value="ditolak" class="btn btn-danger">
        <i class="fa fa-xmark"></i> Tolak
    </button>
</div>

</form>
</div>

</div>

<!-- MODAL FOTO -->
<div class="modal fade" id="fotoModal" tabindex="-1">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content bg-dark">
<img id="fotoPreview" class="img-fluid">
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function preview(src){
    document.getElementById('fotoPreview').src = src;
    new bootstrap.Modal(document.getElementById('fotoModal')).show();
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session('success') }}',
    showConfirmButton: false,
    timer: 2000
});
</script>
@endif


</body>
</html>
