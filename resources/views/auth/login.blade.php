<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Sistem Pengaduan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{
    min-height:100vh;
    background: linear-gradient(135deg,#667eea,#764ba2);
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI',sans-serif;
}

.login-card{
    width:100%;
    max-width:420px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    border-radius:18px;
    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
    color:white;
}

.role-btn.active{
    background: linear-gradient(45deg,#00c6ff,#0072ff);
    border-color:white;
}

.form-control{
    background: rgba(255,255,255,0.15);
    border:none;
    color:white;
}

.form-control::placeholder{ color:#ddd; }

.form-control:focus{
    background: rgba(255,255,255,0.2);
    color:white;
    box-shadow:none;
}

.btn-login{
    border-radius:12px;
    background: linear-gradient(45deg,#00c6ff,#0072ff);
    border:none;
}

.btn-login.loading{
    pointer-events:none;
    opacity:0.7;
}

.password-toggle{
    position:absolute;
    right:15px;
    top:38px;
    cursor:pointer;
    color:#eee;
}

</style>
</head>
<body>

<div class="login-card">

    <h3 class="text-center mb-3">
        <i class="fa-solid fa-right-to-bracket"></i><br>Login Sistem
    </h3>

    <p class="text-center text-light mb-3">
        Masuk sebagai Admin atau Siswa
    </p>

    <!-- PILIH ROLE -->
    <div class="d-flex gap-2 mb-3">
        <button type="button" id="btnAdmin"
            class="btn btn-outline-light w-50 role-btn active"
            onclick="setRole('admin')">
            <i class="fa-solid fa-user-shield"></i> Admin
        </button>

        <button type="button" id="btnSiswa"
            class="btn btn-outline-light w-50 role-btn"
            onclick="setRole('siswa')">
            <i class="fa-solid fa-user-graduate"></i> Siswa
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login" onsubmit="loadingBtn()">
        @csrf
        <input type="hidden" name="role" id="role" value="admin">

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                placeholder="Masukkan email" required>
        </div>

        <div class="mb-3 position-relative">
            <label>Password</label>
            <input type="password" id="password" name="password"
                class="form-control"
                placeholder="Masukkan password" required>

            <i class="fa fa-eye password-toggle" onclick="togglePassword()"></i>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="remember">
            <label class="form-check-label">Ingat saya</label>
        </div>

        <button id="btnLogin" class="btn btn-login w-100 text-white">
            <span id="btnText">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </span>
            <span id="btnLoading" class="d-none">
                <i class="fa fa-spinner fa-spin"></i> Loading...
            </span>
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="/register" class="text-white text-decoration-none">
            <i class="fa-solid fa-user-plus"></i> Register Siswa
        </a>
    </div>

</div>

<script>
function setRole(role){
    document.getElementById('role').value = role;

    document.getElementById('btnAdmin').classList.remove('active');
    document.getElementById('btnSiswa').classList.remove('active');

    role === 'admin'
        ? document.getElementById('btnAdmin').classList.add('active')
        : document.getElementById('btnSiswa').classList.add('active');
}

function togglePassword(){
    let pass = document.getElementById('password');
    pass.type = pass.type === 'password' ? 'text' : 'password';
}

function loadingBtn(){
    document.getElementById('btnText').classList.add('d-none');
    document.getElementById('btnLoading').classList.remove('d-none');
    document.getElementById('btnLogin').classList.add('loading');
}
</script>

</body>
</html>
