<?php
session_start();

// Proteksi Role Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Hubungkan ke database
include 'koneksi.php'; 

// Cek apakah parameter id_resep dikirim melalui metode GET
if (isset($_GET['id_resep'])) {
    
    // Amankan ID resep dari SQL Injection
    /** @var mysqli $conn */
    $id_resep = mysqli_real_escape_string($conn, $_GET['id_resep']);

    // 1. Ambil nama file gambar resep terlebih dahulu sebelum datanya dihapus
    $query_gambar = "SELECT gambar FROM resep WHERE id = '$id_resep'";
    $result_gambar = mysqli_query($conn, $query_gambar);

    if ($result_gambar && mysqli_num_rows($result_gambar) > 0) {
        $data_resep = mysqli_fetch_assoc($result_gambar);
        $nama_file_gambar = $data_resep['gambar'];

        // Sesuaikan dengan letak penyimpanan gambar (assets/img/)
        $path_file = "../assets/img/" . $nama_file_gambar;

        if (!empty($nama_file_gambar) && file_exists($path_file)) {
            unlink($path_file); // Hapus gambar fisik dari server
        }
    }

    // 2. Query SQL untuk hapus data resep dari database
    $query_delete = "DELETE FROM resep WHERE id = '$id_resep'";

    if (mysqli_query($conn, $query_delete)) {
        // Tampilan Notifikasi Berhasil dengan SweetAlert2
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <link rel='preconnect' href='https://fonts.googleapis.com'>
            <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
            <link href='https://fonts.googleapis.com/css2 family=Poppins:wght@400;500;600;700&display=swap' rel='stylesheet'>
            <style>
                body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
                .swal2-popup { font-family: 'Poppins', sans-serif !important; border-radius: 16px !important; }
            </style>
        </head>
        <body>
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Resep berhasil dihapus dari sistem EatZY.',
                    icon: 'success',
                    confirmButtonColor: '#198754',
                    confirmButtonText: 'Selesai'
                }).then(() => {
                    window.location.href = '../admin_kelola_resep.php';
                });
            </script>
        </body>
        </html>";
    } else {
        // Tampilan Notifikasi Gagal dengan SweetAlert2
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
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat menghapus resep dari database.',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                }).then(() => {
                    window.location.href = '../admin_kelola_resep.php';
                });
            </script>
        </body>
        </html>";
    }

} else {
    // Jika mencoba akses file langsung tanpa mengirim parameter ID resep
    header("Location: ../admin_kelola_resep.php");
    exit();
}
?>