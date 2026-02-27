<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{
            min-height:100vh;
            background:linear-gradient(135deg,#6a7cff,#7f53ac);
            font-family:'Segoe UI',sans-serif;
        }
        .sidebar{
            width:260px;
            background:linear-gradient(180deg,#5a6cff,#7f53ac);
            color:white;
            min-height:100vh;
            padding:20px;
            position:fixed;
            left:0;
            top:0;
        }
        .sidebar a{
            display:block;
            text-decoration:none;
            padding:12px 15px;
            margin-bottom:10px;
            border-radius:10px;
            color:white;
            transition:0.3s;
        }
        .sidebar a:hover,.sidebar a.active{
            background:rgba(255,255,255,.2);
        }
        .content{
            margin-left:280px;
            padding:30px;
        }
        .card-glass{
            background:rgba(255,255,255,.2);
            backdrop-filter:blur(10px);
            border-radius:15px;
            border:none;
            box-shadow:0 8px 25px rgba(0,0,0,.25);
        }
        label{
            font-weight:600;
            color:#fff;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center">🎓 Siswa Panel</h4>
    <hr>
    <a href="/siswa/pengaduan">
        <i class="fa fa-table"></i> Pengaduan Saya
    </a>
    <a href="/siswa/pengaduan/create" class="active">
        <i class="fa fa-plus"></i> Buat Pengaduan
    </a>
    <a href="/logout">
        <i class="fa fa-right-from-bracket"></i> Logout
    </a>
</div>

<div class="content">
    <div class="card card-glass p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-white"><i class="fa fa-edit"></i> Form Pengaduan</h4>
            <a href="/siswa/pengaduan" class="btn btn-light btn-sm">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="/siswa/pengaduan/store" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Judul Pengaduan</label>
                    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul..." required>
                </div>

                <div class="col-md-6">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Fasilitas">Fasilitas</option>
                        <option value="Kebersihan">Kebersihan</option>
                        <option value="Keamanan">Keamanan</option>
                        <option value="Bullying">Bullying</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Lokasi Kejadian</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Ruang Kelas 10A" required>
                </div>

                <div class="col-md-6">
                    <label>Upload Foto (Opsional)</label>
                    <input type="file" name="foto" class="form-control">
                </div>

                <div class="col-12">
                    <label>Deskripsi Lengkap</label>
                    <textarea name="deskripsi" rows="5" class="form-control" placeholder="Jelaskan kronologi kejadian..." required></textarea>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-paper-plane"></i> Kirim Pengaduan
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>

</body>
</html>
