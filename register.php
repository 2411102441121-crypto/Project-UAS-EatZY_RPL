<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - EatZY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: url('assets/img/background.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }
        .brand-logo {
            background-color: #2d4f1e;
            color: white;
            width: 50px;
            height: 50px;
            line-height: 50px;
            border-radius: 10px;
            display: inline-block;
            font-size: 24px;
            margin-bottom: 15px;
        }
        .btn-register {
            background-color: #1a3c0d;
            color: white;
            border: none;
            padding: 12px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-register:hover {
            background-color: #2d4f1e;
            color: white;
        }
        .form-label {
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="brand-logo">
        <i class="fas fa-utensils"></i>
    </div>
    <h3 class="fw-bold mb-1">Gabung EatZY</h3>
    <p class="text-muted mb-4">Buat akun untuk mulai berbagi resep!</p>

    <form action="config/proses_register.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <input type="file" name="foto" class="form-control" accept="image/*" required>
        </div>

        <div class="mb-3 text-start">
            <label class="form-label fw-bold text-muted text-uppercase">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                <input type="text" name="nama_lengkap" class="form-control border-start-0" placeholder="Contoh: Chef Juna" required>
            </div>
        </div>

        <div class="mb-3 text-start">
            <label class="form-label fw-bold text-muted text-uppercase">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-muted"></i></span>
                <input type="text" name="username" class="form-control border-start-0" placeholder="Pilih username unik" required>
            </div>
        </div>

        <div class="mb-4 text-start">
            <label class="form-label fw-bold text-muted text-uppercase">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" name="register" class="btn btn-register w-100 mb-3 rounded-3">
            Daftar Sekarang
        </button>
    </form>

    <p class="small text-muted">
        Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold" style="color: #8a4b2d;">Login di sini</a>
    </p>
</div>

</body>
</html>