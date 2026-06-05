<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - EatZY</title>
    <!-- [KOMENTAR]: Mengambil framework Bootstrap 5 dari CDN untuk styling tampilan instant -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- [KOMENTAR]: Mengambil library Font Awesome untuk menampilkan icon seperti gembok, user, dll -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* [KOMENTAR]: Pengaturan layout halaman agar form berada tepat di tengah-tengah layar */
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
        /* [KOMENTAR]: Styling kartu kotak putih transparan pembungkus form */
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }
        /* [KOMENTAR]: Styling untuk logo ikon sendok garpu di bagian atas */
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
        /* [KOMENTAR]: Styling tombol daftar dengan warna hijau gelap */
        .btn-register {
            background-color: #1a3c0d;
            color: white;
            border: none;
            padding: 12px;
            font-weight: bold;
            transition: 0.3s;
        }
        /* [KOMENTAR]: Efek hover saat tombol diarahkan oleh kursor mouse */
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
    <!-- [KOMENTAR]: Bagian Header Kartu (Logo dan Judul) -->
    <div class="brand-logo">
        <i class="fas fa-utensils"></i>
    </div>
    <h3 class="fw-bold mb-1">Gabung EatZY</h3>
    <p class="text-muted mb-4">Buat akun untuk mulai berbagi resep!</p>

    <!-- 
      [KOMENTAR PENTING]: 
      - action="config/proses_register.php" ke file pemroses.
      - method="POST" agar data dikirim secara aman (tidak lewat URL).
      - enctype="multipart/form-data" WAJIB ada karena form ini mengupload file/gambar.
    -->
    <form action="config/proses_register.php" method="POST" enctype="multipart/form-data">
        
        <!-- [KOMENTAR]: Input File untuk mengunggah Foto Profil -->
        <div class="mb-3">
            <input type="file" name="foto" class="form-control" accept="image/*" required>
        </div>

        <!-- [KOMENTAR]: Input Teks untuk Nama Lengkap -->
        <div class="mb-3 text-start">
            <label class="form-label fw-bold text-muted text-uppercase">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                <input type="text" name="nama_lengkap" class="form-control border-start-0" placeholder="Contoh: Chef Juna" required>
            </div>
        </div>

        <!-- [KOMENTAR]: Input Teks untuk Username -->
        <div class="mb-3 text-start">
            <label class="form-label fw-bold text-muted text-uppercase">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-muted"></i></span>
                <input type="text" name="username" class="form-control border-start-0" placeholder="Pilih username unik" required>
            </div>
        </div>

        <!-- [KOMENTAR]: Input Password (karakter otomatis disembunyikan saat diketik) -->
        <div class="mb-4 text-start">
            <label class="form-label fw-bold text-muted text-uppercase">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
            </div>
        </div>

        <!-- [KOMENTAR]: Tombol Submit. Atribut name="register" dipakai PHP sebagai pemicu proses -->
        <button type="submit" name="register" class="btn btn-register w-100 mb-3 rounded-3">
            Daftar Sekarang
        </button>
    </form>

    <!-- [KOMENTAR]: Link navigasi alternatif jika user ternyata sudah punya akun -->
    <p class="small text-muted">
        Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold" style="color: #8a4b2d;">Login di sini</a>
    </p>
</div>

</body>
</html>