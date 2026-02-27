<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin | Data Pengaduan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{
    min-height:100vh;
    background: linear-gradient(135deg,#667eea,#764ba2);
    font-family:'Segoe UI',sans-serif;
}

/* Glass UI */
.glass{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
    color:white;
}

.sidebar{
    min-height:100vh;
    background: rgba(0,0,0,.25);
}

/* STAT CARD SOFT (SAMAKAN DENGAN DASHBOARD) */
.stat-card{
    border-radius:16px;
    padding:18px;
    text-align:center;
    font-weight:600;
    min-height:120px; /* biar semua card sama tinggi */
    display:flex;
    flex-direction:column;
    justify-content:center;
    box-shadow:0 8px 20px rgba(0,0,0,.2);
    transition:0.3s;
}
.stat-card:hover{
    transform:translateY(-4px);
}

.total     { background:#cdb4db; color:#2b2b2b; }
.menunggu  { background:#ffc8dd; color:#2b2b2b; }
.diproses  { background:#ffafcc; color:#2b2b2b; }
.selesai   { background:#bde0fe; color:#2b2b2b; }
.ditolak   { background:#ff8fab; color:#ffffff; }


/* ================= TABLE TEXT SUPER JELAS ================= */
.table{
    color: #ffffff !important;
    border-collapse: separate;
    border-spacing: 0 8px;
}

/* HEADER TABEL */
.table thead th{
    color: #ffffff !important;
    font-weight: 700;
    font-size: 15px;
    text-align: center;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(8px);
    border: none;
    padding: 14px;
    letter-spacing: 0.5px;
}

/* ISI TABEL */
.table tbody td{
    color: #f8f9fa !important;
    font-weight: 500;
    font-size: 14px;
    text-align: center;
    background: rgba(255,255,255,0.05);
    border-top: none !important;
    padding: 12px;
}

/* HOVER ROW BIAR INTERAKTIF */
.table tbody tr{
    transition: all 0.25s ease;
    border-radius: 12px;
}

.table tbody tr:hover{
    background: rgba(255,255,255,0.15);
    transform: scale(1.01);
}

.table tbody tr:hover td{
    color: #ffffff !important;
}

/* BIAR EMAIL & NAMA LEBIH TERLIHAT */
.table tbody td:nth-child(2),
.table tbody td:nth-child(3){
    font-weight: 600;
    color: #ffffff !important;
}
/* FOTO */
img{
    border-radius:10px;
    max-width:70px;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 4px 10px rgba(0,0,0,.3);
}
img:hover{
    transform:scale(1.15);
}

/* BADGE STATUS SERASI */
.badge-menunggu{ background:#ffc8dd; color:#2b2b2b; }
.badge-diproses{ background:#ffafcc; color:#2b2b2b; }
.badge-selesai{ background:#bde0fe; color:#2b2b2b; }
.badge-ditolak{ background:#ff8fab; color:white; }

/* BUTTON CUSTOM */
.btn-soft{
    background:#ffffff;
    border:none;
    border-radius:10px;
    font-weight:500;
}
.btn-soft:hover{
    background:#f1f1f1;
}

.btn-reset{
    background:#ff8fab;
    border:none;
    border-radius:10px;
    color:white;
}
.btn-reset:hover{
    background:#ff6f9f;
}
</style>
</head>
<body>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar p-3 text-white">
    <h5 class="text-center mb-4">
        <i class="fa-solid fa-user-shield"></i><br>Admin Panel
    </h5>

    <a href="/admin/dashboard" class="btn btn-outline-light w-100 mb-2">
        <i class="fa fa-chart-line"></i> Dashboard
    </a>

    <a href="/admin/pengaduan" class="btn btn-light w-100 mb-2">
        <i class="fa fa-inbox"></i> Data Pengaduan
    </a>

    <a href="/logout" class="btn btn-outline-light w-100">
        <i class="fa fa-right-from-bracket"></i> Logout
    </a>
</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">

<!-- HEADER -->
<div class="glass p-3 mb-3 d-flex justify-content-between align-items-center">
    <h4><i class="fa fa-table-list"></i> Data Pengaduan</h4>
    <span>Admin Sekolah</span>
</div>

<div class="row mb-3 g-3">

    <div class="col">
        <div class="stat-card total">
            Total
            <h3>{{ $data->total() }}</h3>
        </div>
    </div>

    <div class="col">
        <div class="stat-card menunggu">
            Menunggu
            <h3>{{ \App\Models\Pengaduan::where('status','menunggu')->count() }}</h3>
        </div>
    </div>

    <div class="col">
        <div class="stat-card diproses">
            Diproses
            <h3>{{ \App\Models\Pengaduan::where('status','diproses')->count() }}</h3>
        </div>
    </div>

    <div class="col">
        <div class="stat-card selesai">
            Selesai
            <h3>{{ \App\Models\Pengaduan::where('status','selesai')->count() }}</h3>
        </div>
    </div>

    <div class="col">
        <div class="stat-card ditolak">
            Ditolak
            <h3>{{ \App\Models\Pengaduan::where('status','ditolak')->count() }}</h3>
        </div>
    </div>

</div>

<!-- FILTER -->
<div class="glass p-4 mb-3">
<form method="GET">
<div class="row g-2">

<div class="col-md-4">
    <input type="text" name="search"
        value="{{ request('search') }}"
        class="form-control"
        placeholder="Cari nama atau judul...">
</div>

<div class="col-md-2">
    <select name="status" class="form-select">
        <option value="">Semua Status</option>
        <option value="menunggu" {{ request('status')=='menunggu'?'selected':'' }}>Menunggu</option>
        <option value="diproses" {{ request('status')=='diproses'?'selected':'' }}>Diproses</option>
        <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
        <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
    </select>
</div>

<div class="col-md-2">
    <button class="btn btn-soft w-100">
        <i class="fa fa-search"></i> Cari
    </button>
</div>

<div class="col-md-2">
    <a href="/admin/pengaduan" class="btn btn-reset w-100">
        <i class="fa fa-rotate-left"></i> Reset
    </a>
</div>

</div>
</form>
</div>

<!-- TABLE -->
 <!-- TABLE -->
<div class="glass p-4">
<div class="table-responsive">

<table class="table table-borderless align-middle text-center">
<thead>
<tr>
    <th style="width: 60px;">No</th>
    <th style="width: 160px;">Nama</th>
    <th style="width: 200px;">Email</th>
    <th style="width: 220px;">Judul</th>
    <th style="width: 140px;">Tanggal</th>
    <th style="width: 120px;">Status</th>
    <th style="width: 120px;">Foto</th>
    <th style="width: 180px;">Aksi</th>
</tr>
</thead>

<tbody>
@foreach($data as $item)
<tr>
    <!-- NO -->
    <td class="fw-semibold">
        {{ ($data->currentPage()-1) * $data->perPage() + $loop->iteration }}
    </td>

    <!-- NAMA -->
    <td class="fw-semibold">
        {{ $item->user->name }}
    </td>

    <!-- EMAIL -->
    <td class="text-break">
        {{ $item->user->email }}
    </td>

    <!-- JUDUL -->
    <td class="fw-bold">
        {{ $item->judul }}
    </td>

    <!-- TANGGAL (BARU) -->
    <td class="fw-semibold">
        {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
        <br>
        <small class="text-light opacity-75">
            {{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}
        </small>
    </td>

    <!-- STATUS -->
    <td>
        <span class="badge 
            {{ $item->status=='menunggu'?'badge-menunggu':'' }}
            {{ $item->status=='diproses'?'badge-diproses':'' }}
            {{ $item->status=='selesai'?'badge-selesai':'' }}
            {{ $item->status=='ditolak'?'badge-ditolak':'' }}">
            {{ ucfirst($item->status) }}
        </span>
    </td>

    <!-- FOTO -->
    <td>
        @if($item->foto)
            <img src="{{ asset('uploads/'.$item->foto) }}" 
                 width="70"
                 data-bs-toggle="modal" 
                 data-bs-target="#fotoModal{{ $item->id }}">
        @else
            <span class="text-light opacity-75">-</span>
        @endif
    </td>

    <!-- AKSI -->
    <td>
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="/admin/pengaduan/{{ $item->id }}"
               class="btn btn-sm btn-soft">
                <i class="fa fa-eye"></i> Detail
            </a>

            <a href="/admin/pengaduan/pdf/{{ $item->id }}"
               class="btn btn-sm btn-reset">
                <i class="fa fa-file-pdf"></i> PDF
            </a>
        </div>
    </td>
</tr>

<!-- MODAL FOTO -->
<div class="modal fade" id="fotoModal{{ $item->id }}" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark">
      <div class="modal-body text-center">
        <img src="{{ asset('uploads/'.$item->foto) }}" class="img-fluid">
      </div>
    </div>
  </div>
</div>
@endforeach
</tbody>
</table>

{{ $data->withQueryString()->links() }}

</div>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>