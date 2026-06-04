<?php
// Pastikan file koneksi.php ada di folder yang benar (sesuaikan path-nya)
require_once "koneksi.php";

if (isset($_POST['register'])) {
    
    // 1. Mengambil data teks dari form
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    // Menggunakan password_hash untuk keamanan lebih tinggi
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = 'user'; 

    // 2. Logika Proses Upload Foto profil
    $foto_name = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    
    // Tentukan folder tujuan (pastikan folder ini sudah kamu buat di: assets/img/profile/)
    $upload_dir = "../assets/img/profile/"; #(../) = keluar satu tingkat dulu baru cari folder assets
    
    // Buat nama file unik agar tidak bentrok (contoh: 27052024_aulia.jpg)
    $ekstensi       = pathinfo($foto_name, PATHINFO_EXTENSION);
    $nama_foto_baru = date('dmYHis') . '_' . $username . '.' . $ekstensi;

    // Pindahkan file dari folder sementara (tmp) ke folder tujuan proyek
    if (move_uploaded_file($tmp_name, $upload_dir . $nama_foto_baru)) {
        
        // 3. Query untuk memasukkan data ke tabel 'users' termasuk kolom foto
        $query = "INSERT INTO users (nama, username, password, role, foto_profil) 
                  VALUES ('$nama', '$username', '$password', '$role', '$nama_foto_baru')";
        
        $simpan = mysqli_query($conn, $query);

        // 4. Cek apakah proses simpan ke database berhasil
        if ($simpan) {
            // --- NOTIFIKASI REGISTER BERHASIL (SWEETALERT2) ---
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
    header("location:../register.php");
    exit;
}
?>