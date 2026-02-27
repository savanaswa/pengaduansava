<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Sistem Pengaduan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{
    min-height:100vh;
    background: linear-gradient(135deg,#667eea,#764ba2);
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Segoe UI',sans-serif;
}

.glass{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
    color:white;
    width:100%;
    max-width:420px;
    padding:35px;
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

.btn-main{
    background: linear-gradient(135deg,#00c6ff,#0072ff);
    border:none;
    color:white;
}

.btn-main:hover{ opacity:.9; }

a{ color:#fff; text-decoration:none; }
a:hover{ text-decoration:underline; }
</style>
</head>
<body>

<div class="glass">

    <h3 class="text-center mb-3">
        <i class="fa-solid fa-user-plus"></i><br>
        Register Siswa
    </h3>

    <p class="text-center text-light mb-4">
        Buat akun untuk mengirim pengaduan
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/register">
        @csrf

        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control" placeholder="Masukkan nama" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button class="btn btn-main w-100 mt-2">
            <i class="fa fa-user-plus"></i> Register
        </button>
    </form>

    <p class="text-center mt-3">
        Sudah punya akun? <a href="/login">Login</a>
    </p>

</div>

</body>
</html>
