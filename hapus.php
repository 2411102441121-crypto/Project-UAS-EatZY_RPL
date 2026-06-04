<?php
session_start();

include 'config/koneksi.php'; 

if (!isset($koneksi) && isset($conn)) {
    $koneksi = $conn;
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_resep = intval($_GET['id']);
    
    // Ambil informasi nama file gambar
    $query_gambar = mysqli_query($koneksi, "SELECT gambar FROM resep WHERE id = $id_resep");
    
    if (mysqli_num_rows($query_gambar) > 0) {
        $data = mysqli_fetch_assoc($query_gambar);
        $nama_gambar = $data['gambar'];
        
        // Path disesuaikan langsung ke assets/img/
        $path_gambar = "assets/img/" . $nama_gambar;
        
        if (!empty($nama_gambar) && file_exists($path_gambar)) {
            unlink($path_gambar);
        }
        
        // Hapus ulasan/komentar terlebih dahulu jika ada foreign key constraint
        mysqli_query($koneksi, "DELETE FROM ulasan WHERE resep_id = $id_resep");

        // Hapus data utama resep
        $query_hapus = mysqli_query($koneksi, "DELETE FROM resep WHERE id = $id_resep");
        
        if ($query_hapus) {
            echo "<script>alert('Resep berhasil dihapus!'); window.location='resep.php';</script>";
            exit;
        } else {
            echo "<script>alert('Gagal menghapus resep dari database.'); window.location='resep.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Resep tidak ditemukan!'); window.location='resep.php';</script>";
        exit;
    }
} else {
    header("Location: resep.php");
    exit;
}
?>