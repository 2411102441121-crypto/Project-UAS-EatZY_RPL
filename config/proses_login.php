<?php
session_start();
include 'koneksi.php'; // Memastikan koneksi database aktif

// Mengambil data dari form login dan mengamankan input username
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password']; 

// 1. Cari user berdasarkan username
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

// 2. Cek apakah username ditemukan di database
if (mysqli_num_rows($query) > 0) {
    
    // 3. Verifikasi password dengan format hash
    if (password_verify($password, $data['password'])) {
        
        // --- BUAT SESSION UMUM UNTUK IDENTITAS ---
        $_SESSION['user_id']  = $data['id'];
        $_SESSION['nama']     = $data['nama'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role']     = $data['role']; // Menyimpan tingkatan role ('admin' atau 'user')
        $_SESSION['status']   = "login";
        $_SESSION['foto']     = $data['foto'] ?? 'assets/img/default-profile.jpg';
        
        // --- 4. ATUR ARAH HALAMAN BERDASARKAN ROLE ---
        // Tentukan variabel arah redirect halaman terlebih dahulu
        if ($data['role'] === 'admin') {
            $redirect_page = "../dashboard.php";
        } else {
            $redirect_page = "../home.php";
        }

        // --- NOTIFIKASI LOGIN BERHASIL (SWEETALERT2) ---
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <link rel='preconnect' href='https://fonts.googleapis.com'>
            <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap' rel='stylesheet'>
            <style>
                body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
                .swal2-popup { font-family: 'Poppins', sans-serif !important; border-radius: 16px !important; }
            </style>
        </head>
        <body>
            <script>
                Swal.fire({
                    title: 'Selamat Datang!',
                    text: 'Halo " . addslashes($data['nama']) . ", login berhasil!',
                    icon: 'success',
                    confirmButtonColor: '#198754', // Warna hijau sukses
                    confirmButtonText: 'Ayo Mulai Masak!'
                }).then(() => {
                    window.location.href = '$redirect_page';
                });
            </script>
        </body>
        </html>";
        exit;

    } else {
        // --- NOTIFIKASI GAGAL: PASSWORD SALAH (SWEETALERT2) ---
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <link rel='preconnect' href='https://fonts.googleapis.com'>
            <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap' rel='stylesheet'>
            <style>
                body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
                .swal2-popup { font-family: 'Poppins', sans-serif !important; border-radius: 16px !important; }
            </style>
        </head>
        <body>
            <script>
                Swal.fire({
                    title: 'Login Gagal!',
                    text: 'Username atau Password yang Anda masukkan salah.',
                    icon: 'error',
                    confirmButtonColor: '#dc3545', // Warna merah error
                    confirmButtonText: 'Coba Lagi'
                }).then(() => {
                    window.location.href = '../login.php';
                });
            </script>
        </body>
        </html>";
        exit;
    }
    
} else {
    // --- NOTIFIKASI GAGAL: USER TIDAK TERDAFTAR (SWEETALERT2) ---
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <link rel='preconnect' href='https://fonts.googleapis.com'>
        <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
        <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap' rel='stylesheet'>
        <style>
            body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
            .swal2-popup { font-family: 'Poppins', sans-serif !important; border-radius: 16px !important; }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                title: 'Akun Tidak Ditemukan!',
                text: 'Maaf, akun Anda belum terdaftar di sistem EatZY.',
                icon: 'warning',
                confirmButtonColor: '#ffc107', // Warna kuning warning
                confirmButtonText: 'Kembali'
            }).then(() => {
                window.location.href = '../login.php';
            });
        </script>
    </body>
    </html>";
    exit;
}
?>