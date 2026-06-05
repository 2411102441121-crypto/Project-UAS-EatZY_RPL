<?php
// [KOMENTAR]: Memulai/mengaktifkan mekanisme Session (Sesi data global) pada server untuk mengingat identitas pengguna yang berhasil login
session_start();

// [KOMENTAR]: Menyertakan file koneksi database agar variabel $conn dapat digunakan untuk melakukan query/pencarian data
include 'koneksi.php'; 

// Mengambil data dari form login dan mengamankan input username
// [KOMENTAR]: Trik komentar PHPDoc di bawah ini disisipkan khusus agar VS Code mengenali variabel $conn dan menghilangkan garis merah eror palsu
/** @var mysqli $conn */

// [KOMENTAR]: mysqli_real_escape_string membersihkan input username dari karakter aneh yang berpotensi memicu serangan SQL Injection
$username = mysqli_real_escape_string($conn, $_POST['username']);

// [KOMENTAR]: Password diambil dalam bentuk teks mentah karena nantinya akan dicocokkan menggunakan metode verifikasi khusus (password_verify)
$password = $_POST['password']; 

// 1. Cari user berdasarkan username
// [KOMENTAR]: Menjalankan perintah SQL ke database untuk mencari adakah baris data yang memiliki username sesuai dengan yang diketik user
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

// [KOMENTAR]: Mengonversi hasil query di atas menjadi bentuk Array Asosiatif agar kolom datanya mudah dipanggil (misal: $data['nama'])
$data = mysqli_fetch_assoc($query);

// 2. Cek apakah username ditemukan di database
// [KOMENTAR]: mysqli_num_rows menghitung jumlah baris data. Jika > 0 berarti akun terdaftar, jika tidak maka akan terlempar ke blok ELSE paling bawah
if (mysqli_num_rows($query) > 0) {
    
    // 3. Verifikasi password dengan format hash
    // [KOMENTAR]: password_verify bertugas menguji apakah password mentah yang diketik cocok dengan password acak terenkripsi (hash) di database
    if (password_verify($password, $data['password'])) {
        
        // --- BUAT SESSION UMUM UNTUK IDENTITAS ---
        // [KOMENTAR]: Menyimpan informasi penting user ke dalam memori Session agar halaman lain (seperti home/profile) tahu siapa yang sedang aktif
        $_SESSION['user_id']  = $data['id'];
        $_SESSION['nama']     = $data['nama'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role']     = $data['role']; // Menyimpan tingkatan role ('admin' atau 'user')
        $_SESSION['status']   = "login";
        
        // [KOMENTAR]: Operator ?? (Null Coalescing) memastikan jika kolom foto kosong, sistem otomatis memakai gambar default bawaan proyek
        $_SESSION['foto']     = $data['foto'] ?? 'assets/img/default-profile.jpg';
        
        // --- 4. ATUR ARAH HALAMAN BERDASARKAN ROLE ---
        // Tentukan variabel arah redirect halaman terlebih dahulu
        // [KOMENTAR]: Pengecekan Hak Akses. Jika rolenya tertulis 'admin' maka diarahkan ke halaman dashboard, selain itu diarahkan ke halaman home biasa
        if ($data['role'] === 'admin') {
            $redirect_page = "../dashboard.php";
        } else {
            $redirect_page = "../home.php";
        }

        // --- NOTIFIKASI LOGIN BERHASIL (SWEETALERT2) ---
        // [KOMENTAR]: Menampilkan pop-up grafis selamat datang menggunakan library SweetAlert2 melalui pencetakan tag HTML & JavaScript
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
                    // [KOMENTAR]: JavaScript mengalihkan arah halaman browser sesuai isi dari variabel $redirect_page yang ditentukan di atas
                    window.location.href = '$redirect_page';
                });
            </script>
        </body>
        </html>";
        exit; // [KOMENTAR]: Menghentikan eksekusi script php di bawahnya agar server tidak memproses kode yang tidak diperlukan lagi

    } else {
        // --- NOTIFIKASI GAGAL: PASSWORD SALAH (SWEETALERT2) ---
        // [KOMENTAR]: Kondisi jika username terdaftar, tetapi password yang dimasukkan salah/tidak cocok dengan database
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
                    // [KOMENTAR]: Mengembalikan user ke halaman login untuk mencoba menginput ulang data
                    window.location.href = '../login.php';
                });
            </script>
        </body>
        </html>";
        exit;
    }
    
} else {
    // --- NOTIFIKASI GAGAL: USER TIDAK TERDAFTAR (SWEETALERT2) ---
    // [KOMENTAR]: Blok penanganan terakhir jika fungsi mysqli_num_rows menghasilkan angka 0 (artinya username tidak ada sama sekali di tabel users)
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
                // [KOMENTAR]: Mengembalikan user kembali ke halaman login utama
                window.location.href = '../login.php';
            });
        </script>
    </body>
    </html>";
    exit;
}
?>