<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Panel - Pengaduan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg,#6a7cff,#7f53ac);
            font-family: 'Segoe UI', sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg,#5a6cff,#7f53ac);
            color: white;
            min-height: 100vh;
            padding: 20px;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 5px 0 25px rgba(0,0,0,0.2);
        }

        .sidebar h4 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            color: white;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.2);
        }

        /* CONTENT */
        .content {
            margin-left: 280px;
            padding: 30px;
        }

        /* GLASS CARD */
        .card-glass {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(12px);
            border-radius: 15px;
            border: none;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            color: white;
        }

        table th {
            background: rgba(255,255,255,0.85);
        }

        table td {
            background: rgba(255,255,255,0.95);
        }

        .badge-status {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .menunggu { background:#ffc107; color:#000; }
        .diproses { background:#0dcaf0; color:#fff; }
        .selesai  { background:#198754; color:#fff; }

        .progress {
            height: 6px;
            border-radius: 20px;
        }

        .search-box {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            border: none;
            color: white;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>🎓 Siswa Panel</h4>
    <hr>
    
    <a href="/siswa/pengaduan" class="active">
        <i class="fa fa-table me-2"></i> Pengaduan Saya
    </a>

    <a href="/siswa/pengaduan/create">
        <i class="fa fa-plus me-2"></i> Buat Pengaduan
    </a>

    <a href="/logout">
        <i class="fa fa-right-from-bracket me-2"></i> Logout
    </a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- SEARCH ONLY -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card card-glass p-3">
                <form method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0 text-white">
                            <i class="fa fa-search"></i>
                        </span>
                        <input type="text" 
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control border-0 search-box"
                               placeholder="Cari judul pengaduan...">
                        <button class="btn btn-light">Cari</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="card card-glass p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>
                <i class="fa fa-list"></i> Data Pengaduan Saya
            </h4>

            <span>
                <i class="fa fa-user"></i> {{ session('user_name') }}
            </span>
        </div>

        @if(session('success'))
            <div class="alert alert-success shadow">
                <i class="fa fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center shadow">
                <thead class="text-center">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 260px;">Judul</th>
                        <th style="width: 140px;">Status</th>
                        <th style="width: 180px;">Progress</th>
                        <th style="width: 120px;">Foto</th>
                        <th style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $item->judul }}</td>

                        <td>
                            <span class="badge-status {{ $item->status }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        <td>
                            @php
                                $progress = 10;
                                if($item->status == 'diproses') $progress = 60;
                                if($item->status == 'selesai') $progress = 100;
                            @endphp

                            <div class="progress">
                                <div class="progress-bar 
                                    {{ $item->status == 'menunggu' ? 'bg-warning' : '' }}
                                    {{ $item->status == 'diproses' ? 'bg-info' : '' }}
                                    {{ $item->status == 'selesai' ? 'bg-success' : '' }}"
                                    style="width: {{ $progress }}%">
                                </div>
                            </div>
                        </td>

                        <td>
                            @if($item->foto)
                                <img src="{{ asset('uploads/'.$item->foto) }}" 
                                     width="70" 
                                     class="rounded shadow"
                                     style="cursor:pointer"
                                     onclick="previewFoto(this.src)">
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>

                        <td>
                            <a href="/siswa/pengaduan/{{ $item->id }}" 
                               class="btn btn-info btn-sm">
                                <i class="fa fa-eye"></i>
                            </a>

                            <a href="/siswa/pengaduan/pdf/{{ $item->id }}" 
                               class="btn btn-warning btn-sm">
                                <i class="fa fa-file-pdf"></i>
                            </a>

                            <a onclick="return confirm('Yakin hapus?')" 
                               href="/siswa/pengaduan/delete/{{ $item->id }}" 
                               class="btn btn-danger btn-sm">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted fw-bold">
                            <i class="fa fa-inbox"></i> Belum ada pengaduan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- MODAL FOTO -->
<div class="modal fade" id="fotoModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-dark">
      <img id="previewImg" class="img-fluid rounded">
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewFoto(src){
    document.getElementById('previewImg').src = src;
    new bootstrap.Modal(document.getElementById('fotoModal')).show();
}
</script>

</body>
</html>