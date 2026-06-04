<?php
session_start();

// Karena edit.php di luar, langsung panggil folder config/
include 'config/koneksi.php'; 

if (!isset($koneksi) && isset($conn)) {
    $koneksi = $conn;
}

// Cek parameter ID resep di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>window.location='resep.php';</script>";
    exit;
}

$id_resep = intval($_GET['id']);

// 1. Ambil data resep lama
$query_resep = mysqli_query($koneksi, "SELECT * FROM resep WHERE id = $id_resep");
if (mysqli_num_rows($query_resep) == 0) {
    echo "<script>alert('Resep tidak ditemukan!'); window.location='resep.php';</script>";
    exit;
}
$data_resep = mysqli_fetch_assoc($query_resep);

// 2. Ambil data kategori
$query_kategori = mysqli_query($koneksi, "SELECT * FROM kategori");

// 3. Proses Update Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_resep'])) {
    $judul             = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $deskripsi         = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $bahan             = mysqli_real_escape_string($koneksi, $_POST['bahan']);
    $langkah           = mysqli_real_escape_string($koneksi, $_POST['langkah']);
    $durasi_masak      = intval($_POST['durasi_masak']);
    $tingkat_kesulitan = mysqli_real_escape_string($koneksi, $_POST['tingkat_kesulitan']);
    $kategori_id       = intval($_POST['kategori_id']);
    
    $nama_gambar_baru = $data_resep['gambar']; 

    // Cek upload gambar
    if (isset($_FILES['gambar']['name']) && !empty($_FILES['gambar']['name'])) {
        $gambar_nama = $_FILES['gambar']['name'];
        $gambar_tmp  = $_FILES['gambar']['tmp_name'];
        
        $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensi_file  = strtolower(pathinfo($gambar_nama, PATHINFO_EXTENSION));
        
        if (in_array($ekstensi_file, $ekstensi_valid)) {
            $nama_gambar_baru = time() . "_" . $gambar_nama;
            // Path disesuaikan: langsung menuju assets/img/
            $path_tujuan      = "assets/img/" . $nama_gambar_baru;
            
            if (move_uploaded_file($gambar_tmp, $path_tujuan)) {
                $path_gambar_lama = "assets/img/" . $data_resep['gambar'];
                if (!empty($data_resep['gambar']) && file_exists($path_gambar_lama)) {
                    unlink($path_gambar_lama);
                }
            }
        } else {
            echo "<script>alert('Format gambar harus JPG, JPEG, PNG, atau WEBP!');</script>";
        }
    }

    // Query Update
    $query_update = "UPDATE resep SET 
                        judul = '$judul', 
                        deskripsi = '$deskripsi', 
                        bahan = '$bahan', 
                        langkah = '$langkah', 
                        gambar = '$nama_gambar_baru', 
                        durasi_masak = $durasi_masak, 
                        tingkat_kesulitan = '$tingkat_kesulitan', 
                        kategori_id = $kategori_id 
                    WHERE id = $id_resep";

    if (mysqli_query($koneksi, $query_update)) {
        // Redirect langsung ke resep.php tanpa ../
        echo "<script>
                alert('Resep berhasil diperbarui!'); 
                window.location.href = 'resep.php';
              </script>";
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui resep: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resep - EatZY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-success text-white p-3 rounded-top-4">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i> Edit Resep</h5>
                </div>
                <div class="card-body p-4 text-dark">
                    <form action="" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Resep</label>
                            <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data_resep['judul']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="form-control" rows="2" required><?= htmlspecialchars($data_resep['deskripsi']); ?></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kategori</label>
                                <select name="kategori_id" class="form-select" required>
                                    <?php while ($kategori = mysqli_fetch_assoc($query_kategori)) : ?>
                                        <option value="<?= $kategori['id']; ?>" <?= ($kategori['id'] == $data_resep['kategori_id']) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($kategori['nama_kategori']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Durasi Masak (Menit)</label>
                                <input type="number" name="durasi_masak" class="form-control" value="<?= $data_resep['durasi_masak']; ?>" min="1" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Tingkat Kesulitan</label>
                                <select name="tingkat_kesulitan" class="form-select" required>
                                    <option value="Mudah" <?= ($data_resep['tingkat_kesulitan'] == 'Mudah') ? 'selected' : ''; ?>>Mudah</option>
                                    <option value="Sedang" <?= ($data_resep['tingkat_kesulitan'] == 'Sedang') ? 'selected' : ''; ?>>Sedang</option>
                                    <option value="Sulit" <?= ($data_resep['tingkat_kesulitan'] == 'Sulit') ? 'selected' : ''; ?>>Sulit</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bahan-bahan</label>
                            <textarea name="bahan" class="form-control" rows="4" required><?= htmlspecialchars($data_resep['bahan']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Langkah Memasak</label>
                            <textarea name="langkah" class="form-control" rows="5" required><?= htmlspecialchars($data_resep['langkah']); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Foto Resep</label>
                            <div class="mb-2">
                                <img src="assets/img/<?= htmlspecialchars($data_resep['gambar']); ?>" class="img-thumbnail" style="max-height: 120px;">
                            </div>
                            <input type="file" name="gambar" class="form-control">
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="resep.php" class="btn btn-secondary px-4 rounded-pill">Batal</a>
                            <button type="submit" name="update_resep" class="btn btn-success px-4 rounded-pill fw-bold">Simpan Perubahan</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>