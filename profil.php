<?php 
// [KOMENTAR]: Mengaktifkan fitur Session pada server agar bisa membaca/memvalidasi data user yang sedang aktif
session_start();

// Proteksi: Jika belum login, tendang ke login.php
// [KOMENTAR]: Memeriksa apakah data session 'status' tidak bernilai 'login'. 
// Jika user mencoba lompat langsung ke halaman ini tanpa login, mereka otomatis diusir kembali ke login.php
if($_SESSION['status'] != "login"){
    header("location:login.php");
    exit; // [KOMENTAR]: Menghentikan paksa seluruh script di bawah agar tidak sempat dieksekusi oleh penyusup
}

// [KOMENTAR]: Menyertakan file koneksi database agar program bisa mengambil data terbaru dari server MySQL
include 'config/koneksi.php';

// Ambil data user dari database berdasarkan session untuk memastikan data akurat
// [KOMENTAR]: Memasukkan data username yang tersimpan di memori session saat login ke dalam variabel baru
$username_session = $_SESSION['username'];

// [KOMENTAR]: Trik petunjuk tipe data khusus (PHPDoc) agar teks editor (VS Code) mendeteksi objek koneksi dan menghilangkan eror garis merah palsu
/** @var mysqli $conn */

// [KOMENTAR]: Mengambil data rekam medis akun secara real-time dari tabel 'users' berdasarkan username yang sedang aktif login
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username_session'");

// [KOMENTAR]: Memecah hasil query database menjadi bentuk Array Asosiatif agar kolomnya bisa dipanggil secara spesifik (misal: $user_data['nama'])
$user_data = mysqli_fetch_assoc($user_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - EatZY</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/style.css"> 
    
    <style>
        /* [KOMENTAR]: Variabel warna utama hijau khas EatZY */
        :root { --primary-green: #2d4f1e; }
        body { background-color: #f9fbf8; font-family: 'Poppins', sans-serif; }
        
        /* Layout Wrapper agar konten tidak tertutup sidebar */
        .main-content-wrapper { padding: 40px; flex: 1; }
        .page-header { margin-bottom: 35px; }
        .page-title { font-weight: 700; color: #1a1a1a; margin-bottom: 5px; }
        .page-subtitle { color: #666; font-size: 0.9rem; }
        
        /* Card Styling */
        .card-profile {
            background: white;
            border: none;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            max-width: 850px;
        }
        
        .profile-img-container {
            text-align: center;
            border-right: 1px solid #f0f0f0;
            padding-right: 30px;
        }
        
        .profile-img-big {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover; /* Ini penting agar foto tidak penyet/lonjong */
            border: 6px solid #f8f9fa;
            margin-bottom: 15px;
        }

        /* Static Info Styling (Kotak data abu-abu yang tidak bisa diedit langsung) */
        .info-group { margin-bottom: 25px; }
        .info-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 8px;
            display: block;
        }
        .info-box {
            background-color: #f8f9fa;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 14px 20px;
            font-size: 1rem;
            color: #333;
            font-weight: 500;
        }

        /* Logout Button - Efek kustom tombol merah keluar aplikasi */
        .btn-logout-red {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background-color: #fff;
            color: #dc3545;
            border: 2px solid #dc3545;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-logout-red:hover {
            background-color: #dc3545;
            color: white;
        }

        /* Responsif - Aturan CSS jika web dibuka dari layar HP/Tablet agar layout bertumpuk rapi ke bawah */
        @media (max-width: 768px) {
            .profile-img-container {
                border-right: none;
                border-bottom: 1px solid #f0f0f0;
                padding-right: 0;
                padding-bottom: 30px;
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>

<div class="app-container d-flex">
    <?php include 'components/sidebar.php'; ?>

    <div class="main-content-wrapper">
        <div class="page-header">
            <h2 class="page-title">Profil Saya</h2>
            <p class="page-subtitle">Informasi identitas akun Chef yang terdaftar di sistem EatZY.</p>
        </div>

        <div class="card-profile">
            <div class="row align-items-center">
                
                <div class="col-md-4 text-center border-end">
                    <?php 
                    // [KOMENTAR]: Logika shorthand IF (Ternary). Jika kolom foto_profil di database tidak kosong (!empty), 
                    // maka pakai nama file tersebut. Jika ternyata kosong/null, arahkan ke file default.jpg
                    $foto_profil = !empty($user_data['foto_profil']) ? $user_data['foto_profil'] : 'default.jpg';
                    ?>
                    <img src="assets/img/profile/<?= $foto_profil; ?>" class="profile-img-big shadow-sm">
                    <h4 class="fw-bold mb-1"><?php echo $user_data['nama']; ?></h4>
                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">Chef Active</span>
                </div>

                <div class="col-md-8 ps-md-5">
                    <div class="info-group">
                        <span class="info-label">Nama Lengkap</span>
                        <div class="info-box"><?php echo $user_data['nama']; ?></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 info-group">
                            <span class="info-label">Username</span>
                            <div class="info-box">@<?php echo $user_data['username']; ?></div>
                        </div>
                        <div class="col-md-6 info-group">
                            <span class="info-label">Password</span>
                            <div class="info-box">••••••••</div>
                        </div>
                    </div>

                    <div class="pt-3">
                        <a href="logout.php" class="btn-logout-red">
                            <i class="fa-solid fa-right-from-bracket"></i> Keluar dari Aplikasi
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div> 
</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>