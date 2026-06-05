<?php
// [KOMENTAR]: Memanggil file koneksi agar variabel database ($conn) bisa kita gunakan di file ini
require_once "koneksi.php";

// [KOMENTAR]: Mengecek apakah file ini diakses melalui klik tombol "Daftar Sekarang" (POST method dengan name 'register')
if (isset($_POST['register'])) {
    
    // 1. Mengambil data teks dari form
    // [KOMENTAR]: mysqli_real_escape_string berfungsi menyaring input teks dari karakter berbahaya (mencegah SQL Injection)
    /** @var mysqli $conn */ # [KOMENTAR]: Memberi tahu VS Code bahwa $conn adalah objek koneksi MySQLi yang valid
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    
    // Menggunakan password_hash untuk keamanan lebih tinggi
    // [KOMENTAR]: password_hash akan mengacak password asli menjadi string panjang acak agar aman di database
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = 'user'; // [KOMENTAR]: Menetapkan default role untuk pendaftar baru sebagai 'user'

    // 2. Logika Proses Upload Foto profil
    // [KOMENTAR]: Mengambil nama asli file yang diunggah dan (tmp_name)lokasi penyimpanan sementara di server
    $foto_name = $_FILES['foto']['name'];       # $_FILES: Variabel global khusus PHP untuk menangkap file yang diunggah.
    $tmp_name  = $_FILES['foto']['tmp_name'];
    
    // Tentukan folder tujuan untuk menyimpan foto profil yang diunggah
    $upload_dir = "../assets/img/profile/"; #(../) = keluar satu tingkat dulu baru cari folder assets
    
    // Buat nama file unik agar tidak bentrok (contoh: 27052024_aulia.jpg)
    // [KOMENTAR]: Mendapatkan ekstensi file asli (misal: jpg, png) lalu menggabungkannya dengan format waktu saat ini + username
    $ekstensi       = pathinfo($foto_name, PATHINFO_EXTENSION);
    $nama_foto_baru = date('dmYHis') . '_' . $username . '.' . $ekstensi;

    // Pindahkan file dari folder sementara (tmp) ke folder tujuan proyek
    // [KOMENTAR]: Melakukan pemindahan fisik file. Jika berhasil dipindahkan ke folder project, jalankan blok kode di dalam if
    if (move_uploaded_file($tmp_name, $upload_dir . $nama_foto_baru)) {
        
        // 3. $query: Ini adalah perintah bahasa SQL untuk memasukkan baris baru ke tabel users
        // [KOMENTAR]: Menyusun instruksi SQL INSERT. Ingat, yang disimpan ke database hanya nama teks filenya saja, bukan fisik gambarnya
        $query = "INSERT INTO users (nama, username, password, role, foto_profil) 
                  VALUES ('$nama', '$username', '$password', '$role', '$nama_foto_baru')";
        
        // [KOMENTAR]: Menjalankan perintah SQL ke database menggunakan variabel koneksi $conn
        $simpan = mysqli_query($conn, $query);

        // 4. Cek apakah proses simpan ke database berhasil
        if ($simpan) {
            // --- NOTIFIKASI REGISTER BERHASIL (SWEETALERT2) ---
            // [KOMENTAR]: Menampilkan pop-up sukses dan mengarahkan user ke halaman login.php menggunakan JavaScript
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
                        title: 'Pendaftaran Berhasil!',
                        text: 'Akun EatZY Anda aktif dan foto profil telah tersimpan.',
                        icon: 'success',
                        confirmButtonColor: '#198754',
                        confirmButtonText: 'Login Sekarang'
                    }).then(() => {
                        window.location.href = '../login.php';
                    });
                </script>
            </body>
            </html>";
            exit;
        } else {
            // --- NOTIFIKASI GAGAL DATABASE (SWEETALERT2) ---
            // [KOMENTAR]: Menampilkan pop-up eror jika koneksi berhasil tapi query SQL gagal dieksekusi (misal: kolom tidak cocok)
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
                        title: 'Gagal Mendaftar!',
                        text: 'Terjadi masalah pada database: " . mysqli_real_escape_string($conn, mysqli_error($conn)) . "',
                        icon: 'error',
                        confirmButtonColor: '#dc3545',
                        confirmButtonText: 'Ulangi'
                    }).then(() => {
                        window.location.href = '../register.php';
                    });
                </script>
            </body>
            </html>";
            exit;
        }
    } else {
        // --- NOTIFIKASI GAGAL UPLOAD FOTO (SWEETALERT2) ---
        // [KOMENTAR]: Menampilkan pop-up peringatan jika fisik file gagal diunggah (biasanya karena folder tujuan belum dibuat/salah path)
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
                    title: 'Gagal Upload Foto!',
                    text: 'Pastikan direktori assets/img/profile/ sudah tersedia di server.',
                    icon: 'warning',
                    confirmButtonColor: '#ffc107',
                    confirmButtonText: 'Periksa Kembali'
                }).then(() => {
                    window.location.href = '../register.php';
                });
            </script>
        </body>
        </html>";
        exit;
    }

} else {
    // [KOMENTAR]: Jika ada orang iseng mencoba mengakses file ini langsung secara manual tanpa form, mereka otomatis ditendang balik ke register.php
    header("location:../register.php");
    exit;
}
?>