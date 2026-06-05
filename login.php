<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EatZY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* [KOMENTAR]: Mengatur halaman agar konten kartu login berada tepat di tengah-tengah layar secara vertikal & horizontal */
        body {
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        /* [KOMENTAR]: Desain kotak pembungkus (card) login dengan latar belakang putih transparan tipis */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }
        /* [KOMENTAR]: Desain lingkaran/kotak ikon logo EatZY di bagian atas kartu */
        .brand-logo {
            background-color: #2d4f1e;
            color: white;
            width: 60px;
            height: 60px;
            line-height: 60px;
            border-radius: 12px;
            display: inline-block;
            font-size: 30px;
            margin-bottom: 20px;
        }
        /* [KOMENTAR]: Desain tombol login dengan warna tema hijau gelap */
        .btn-login {
            background-color: #1a3c0d;
            color: white;
            border: none;
            padding: 12px;
            font-weight: bold;
            transition: 0.3s;
        }
        /* [KOMENTAR]: Efek transisi warna saat tombol login disorot oleh kursor mouse */
        .btn-login:hover {
            background-color: #2d4f1e;
            color: white;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-logo">
        <i class="fas fa-utensils"></i>
    </div>
    <h3 class="fw-bold mb-1">EatZY</h3>
    <p class="text-muted mb-4">Waktunya memanaskan kompor!</p>

    <form action="config/proses_login.php" method="POST">
        
        <div class="mb-3 text-start">
            <label class="form-label small fw-bold text-muted">USERNAME</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-muted"></i></span>
                <input type="text" name="username" class="form-control border-start-0" placeholder="Masukkan username" required>
            </div>
        </div>

        <div class="mb-4 text-start">
            <label class="form-label small fw-bold text-muted">PASSWORD</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" name="login" class="btn btn-login w-100 mb-3 rounded-3">
            Login
        </button>
    </form>

    <p class="small text-muted">
        Belum Punya Akun? <a href="register.php" class="text-decoration-none fw-bold" style="color: #8a4b2d;">Sign Up</a>
    </p>
</div>

</body>
</html>