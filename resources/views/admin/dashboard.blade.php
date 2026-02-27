<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin | Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    min-height:100vh;
    background: linear-gradient(135deg,#667eea,#764ba2);
    font-family:'Segoe UI',sans-serif;
}

/* GLASS UI */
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

/* CARD STATISTIK */
.card-box{
    border-radius:16px;
    padding:20px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,.25);
    font-weight:600;
    transition:0.3s;
    height:100%;
}

.card-box:hover{
    transform:translateY(-5px);
}

/* WARNA SAMA DENGAN PENGADUAN */
.total     { background:#cdb4db; color:#2b2b2b; }
.menunggu  { background:#ffc8dd; color:#2b2b2b; }
.diproses  { background:#ffafcc; color:#2b2b2b; }
.selesai   { background:#bde0fe; color:#2b2b2b; }
.ditolak   { background:#ff8fab; color:white; }

.card-box h2{
    font-size:32px;
    margin-top:5px;
}

.card-box h6{
    opacity:0.85;
    font-weight:600;
    letter-spacing:0.5px;
}

.chart-box{
    min-height:350px;
}

.title-icon{
    background: rgba(255,255,255,0.2);
    padding:8px 12px;
    border-radius:10px;
    margin-right:8px;
}

/* STYLE TANGGAL */
.datetime-box{
    text-align:right;
    font-weight:500;
}

.datetime-box .date{
    font-size:14px;
    opacity:0.9;
}

.datetime-box .time{
    font-size:18px;
    font-weight:700;
    letter-spacing:1px;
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

    <a href="/admin/dashboard" class="btn btn-light w-100 mb-2">
        <i class="fa fa-chart-line"></i> Dashboard
    </a>

    <a href="/admin/pengaduan" class="btn btn-outline-light w-100 mb-2">
        <i class="fa fa-inbox"></i> Data Pengaduan
    </a>

    <a href="/logout" class="btn btn-outline-light w-100">
        <i class="fa fa-right-from-bracket"></i> Logout
    </a>
</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">

<!-- HEADER + TANGGAL -->
<div class="glass p-3 mb-4 d-flex justify-content-between align-items-center">
    <h4 class="mb-0">
        <span class="title-icon">
            <i class="fa fa-chart-line"></i>
        </span>
        Dashboard Pengaduan
    </h4>

    <!-- TANGGAL & JAM REALTIME -->
    <div class="datetime-box">
        <div class="date" id="tanggal"></div>
        <div class="time" id="jam"></div>
    </div>
</div>

<!-- CARD STATISTIK -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">

    <div class="col">
        <div class="card-box total">
            <h6>Total Pengaduan</h6>
            <h2>{{ $total }}</h2>
        </div>
    </div>

    <div class="col">
        <div class="card-box menunggu">
            <h6>Menunggu</h6>
            <h2>{{ $menunggu }}</h2>
        </div>
    </div>

    <div class="col">
        <div class="card-box diproses">
            <h6>Diproses</h6>
            <h2>{{ $diproses }}</h2>
        </div>
    </div>

    <div class="col">
        <div class="card-box selesai">
            <h6>Selesai</h6>
            <h2>{{ $selesai }}</h2>
        </div>
    </div>

    <div class="col">
        <div class="card-box ditolak">
            <h6>Ditolak</h6>
            <h2>{{ $ditolak }}</h2>
        </div>
    </div>

</div>

<!-- CHART SECTION -->
<div class="row g-3">
    
    <div class="col-md-7">
        <div class="glass p-4 chart-box">
            <h5 class="mb-3"><i class="fa fa-chart-bar"></i> Statistik Pengaduan</h5>
            <canvas id="chartPengaduan"></canvas>
        </div>
    </div>

    <div class="col-md-5">
        <div class="glass p-4 chart-box">
            <h5 class="mb-3"><i class="fa fa-chart-pie"></i> Distribusi Status</h5>
            <canvas id="piePengaduan"></canvas>
        </div>
    </div>

</div>

</div>
</div>
</div>

<!-- SCRIPT TANGGAL & JAM REALTIME -->
<script>
function updateDateTime() {
    const now = new Date();

    const optionsTanggal = {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    };

    const tanggal = now.toLocaleDateString('id-ID', optionsTanggal);
    const jam = now.toLocaleTimeString('id-ID');

    document.getElementById('tanggal').innerText = tanggal;
    document.getElementById('jam').innerText = jam;
}

setInterval(updateDateTime, 1000);
updateDateTime();
</script>

<!-- CHART BAR -->
<script>
const ctx = document.getElementById('chartPengaduan');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Menunggu','Diproses','Selesai','Ditolak'],
        datasets: [{
            label: 'Jumlah Pengaduan',
            data: [
                {{ $menunggu }},
                {{ $diproses }},
                {{ $selesai }},
                {{ $ditolak }}
            ],
            backgroundColor: [
                '#ffc8dd',
                '#ffafcc',
                '#bde0fe',
                '#ff8fab'
            ],
            borderRadius:12,
            borderSkipped:false
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{
                labels:{ color:'white' }
            }
        },
        scales:{
            x:{ ticks:{ color:'white' }, grid:{ color:'rgba(255,255,255,0.1)' } },
            y:{ ticks:{ color:'white' }, grid:{ color:'rgba(255,255,255,0.1)' } }
        }
    }
});
</script>

<!-- CHART PIE -->
<script>
const pieCtx = document.getElementById('piePengaduan');

new Chart(pieCtx, {
    type: 'doughnut',
    data: {
        labels: ['Menunggu','Diproses','Selesai','Ditolak'],
        datasets: [{
            data: [
                {{ $menunggu }},
                {{ $diproses }},
                {{ $selesai }},
                {{ $ditolak }}
            ],
            backgroundColor: [
                '#ffc8dd',
                '#ffafcc',
                '#bde0fe',
                '#ff8fab'
            ],
            borderWidth:2,
            borderColor:'#ffffff'
        }]
    },
    options:{
        cutout:'65%',
        plugins:{
            legend:{
                labels:{ color:'white' }
            }
        }
    }
});
</script>

</body>
</html>