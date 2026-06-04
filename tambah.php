<?php
session_start();
include 'config/koneksi.php';

// Proteksi: Harus login dulu baru bisa tambah resep (Menggunakan SweetAlert2)
if (!isset($_SESSION['user_id'])) {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <link rel='preconnect' href='https://fonts.googleapis.com'>
        <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
        <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap' rel='stylesheet'>
        <style>
            body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
            .swal2-popup { font-family: 'Poppins', sans-serif !important; border-radius: 16px !important; }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                title: 'Akses Ditolak!',
                text: 'Silakan login terlebih dahulu untuk menambah resep.',
                icon: 'warning',
                confirmButtonColor: '#8B4513'
            }).then(() => {
                window.location.href = 'login.php';
            });
        </script>
    </body>
    </html>";
    exit();
}

if (isset($_POST['submit'])) {
    $judul             = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi         = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $bahan             = mysqli_real_escape_string($conn, $_POST['bahan']);
    $langkah           = mysqli_real_escape_string($conn, $_POST['langkah']);
    $durasi_masak      = intval($_POST['durasi_masak']);
    $tingkat_kesulitan = mysqli_real_escape_string($conn, $_POST['tingkat_kesulitan']);
    $kategori_id       = intval($_POST['kategori_id']); 
    
    // Ambil ID User dari session login
    $user_id          = $_SESSION['user_id']; 

    // Upload Gambar
    $gambar    = $_FILES['gambar']['name'];
    $temp_name = $_FILES['gambar']['tmp_name'];
    $folder    = "assets/img/"; 

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    move_uploaded_file($temp_name, $folder . $gambar);

    // Query memasukkan data termasuk user_id pembuatnya
    $query = "INSERT INTO resep (user_id, judul, deskripsi, bahan, langkah, gambar, durasi_masak, tingkat_kesulitan, kategori_id, created_at) 
              VALUES ($user_id, '$judul', '$deskripsi', '$bahan', '$langkah', '$gambar', $durasi_masak, '$tingkat_kesulitan', $kategori_id, NOW())";

    if (mysqli_query($conn, $query)) {
        // --- NOTIFIKASI BERHASIL SWEETALERT2 ---
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <link rel='preconnect' href='https://fonts.googleapis.com'>
            <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap' rel='stylesheet'>
            <style>
                body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
                .swal2-popup { font-family: 'Poppins', sans-serif !important; border-radius: 16px !important; }
            </style>
        </head>
        <body>
            <script>
                Swal.fire({
                    title: 'Resep Diterbitkan!',
                    text: 'Resep baru Anda berhasil ditambahkan ke EatZY.',
                    icon: 'success',
                    confirmButtonColor: '#198754',
                    confirmButtonText: 'Selesai'
                }).then(() => {
                    window.location.href = 'resep.php';
                });
            </script>
        </body>
        </html>";
        exit();
    } else {
        // --- NOTIFIKASI GAGAL SWEETALERT2 ---
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <link rel='preconnect' href='https://fonts.googleapis.com'>
            <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap' rel='stylesheet'>
            <style>
                body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
                .swal2-popup { font-family: 'Poppins', sans-serif !important; border-radius: 16px !important; }
            </style>
        </head>
        <body>
            <script>
                Swal.fire({
                    title: 'Gagal Menyimpan!',
                    text: 'Terjadi kesalahan: " . mysqli_real_escape_string($conn, mysqli_error($conn)) . "',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                }).then(() => {
                    window.history.back();
                });
            </script>
        </body>
        </html>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>EatZY - Tambah Resep</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 40px; }
        .container { max-width: 600px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 0 auto; }
        h2 { color: #8B4513; margin-bottom: 20px; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #333; }
        input[type="text"], input[type="number"], textarea, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        textarea { height: 100px; resize: vertical; }
        .btn-submit { background-color: #8B4513; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; margin-top: 10px; }
        .btn-submit:hover { background-color: #A0522D; }
        .btn-batal { display: block; text-align: center; margin-top: 15px; color: #777; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Resep Baru</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Judul Resep</label>
            <input type="text" name="judul" required placeholder="Contoh: Nasi Goreng Cabe Ijo">
        </div>

        <div class="form-group">
            <label>Pilih Kategori Resep</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                <?php
                $query_kategori = "SELECT id, nama_kategori FROM kategori";
                $result_kategori = mysqli_query($conn, $query_kategori);
                while ($row_kat = mysqli_fetch_assoc($result_kategori)) {
                    echo "<option value='" . $row_kat['id'] . "'>" . $row_kat['nama_kategori'] . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" required></textarea>
        </div>

        <div class="form-group">
            <label>Bahan-Bahan</label>
            <textarea name="bahan" required></textarea>
        </div>

        <div class="form-group">
            <label>Langkah Memasak</label>
            <textarea name="langkah" required></textarea>
        </div>

        <div class="form-group">
            <label>Upload Gambar Resep</label>
            <input type="file" name="gambar" accept="image/*" required>
        </div>

        <div class="form-group">
            <label>Durasi Masak (Menit)</label>
            <input type="number" name="durasi_masak" required>
        </div>

        <div class="form-group">
            <label>Tingkat Kesulitan</label>
            <select name="tingkat_kesulitan">
                <option value="Mudah">Mudah</option>
                <option value="Sedang">Sedang</option>
                <option value="Sulit">Sulit</option>
            </select>
        </div>

        <button type="submit" name="submit" class="btn-submit">Terbitkan Resep</button>
        <a href="resep.php" class="btn-batal">Batal</a>
    </form>
</div>

</body>
</html>