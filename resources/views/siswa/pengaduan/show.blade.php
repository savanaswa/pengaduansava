<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            background: linear-gradient(135deg,#667eea,#764ba2);
            font-family:'Segoe UI',sans-serif;
        }
        .glass{
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(12px);
            border-radius:18px;
            box-shadow:0 15px 40px rgba(0,0,0,.25);
            color:white;
        }
        img{
            max-width:100%;
            border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,.35);
        }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="glass p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>📄 Detail Pengaduan</h4>
            <a href="/siswa/pengaduan" class="btn btn-outline-light btn-sm">← Kembali</a>
        </div>

        <div class="row">
            <div class="col-md-7">
                <table class="table text-white">
                    <tr>
                        <th width="150">Judul</th>
                        <td>{{ $pengaduan->judul }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $pengaduan->kategori }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $pengaduan->lokasi }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $pengaduan->deskripsi }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-{{ 
                                $pengaduan->status=='menunggu'?'warning':
                                ($pengaduan->status=='diproses'?'info':
                                ($pengaduan->status=='selesai'?'success':'danger'))
                            }}">
                                {{ ucfirst($pengaduan->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggapan</th>
                        <td>{{ $pengaduan->tanggapan_admin ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="col-md-5 text-center">
                @if($pengaduan->foto)
                    <img src="{{ asset('uploads/'.$pengaduan->foto) }}">
                @else
                    <p class="text-light">Tidak ada foto</p>
                @endif
            </div>
        </div>

    </div>

</div>

</body>
</html>
