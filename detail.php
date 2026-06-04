<?php
// 1. Jalankan session di baris paling pertama
session_start();

// Koneksi langsung ke database kamu
$koneksi = mysqli_connect("localhost", "root", "", "eatzy_db (1)");

// Cek jika koneksi ke database gagal
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 2. Ambil parameter ID resep dari URL
if (isset($_GET['id'])) {
    $resep_id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // 3. Query ambil data resep spesifik beserta nama kategorinya
    $query_detail = "SELECT resep.*, kategori.nama_kategori 
                     FROM resep 
                     JOIN kategori ON resep.kategori_id = kategori.id 
                     WHERE resep.id = '$resep_id'";
    $result_detail = mysqli_query($koneksi, $query_detail);
    
    // Jika data ditemukan
    if (mysqli_num_rows($result_detail) > 0) {
        $resep = mysqli_fetch_assoc($result_detail);
    } else {
        echo "<script>alert('Resep tidak ditemukan!'); window.location='home.php';</script>";
        exit;
    }
} else {
    header("Location: home.php");
    exit;
}

// Ambil ID resep dalam bentuk angka murni
$resep_id = intval($_GET['id']);

// Ambil data user yang sedang login saat ini untuk menampilkan foto profil pembaca di form ulasan
$username_session = $_SESSION['username'] ?? '';
$user_id_real = 0;
$user_data = [];

if (!empty($username_session)) {
    $query_user = mysqli_query($koneksi, "SELECT id, foto_profil FROM users WHERE username = '$username_session'");
    if (mysqli_num_rows($query_user) > 0) {
        $user_data = mysqli_fetch_assoc($query_user);
        $user_id_real = $user_data['id'] ?? 0;
    }
}

// --- PROSES SIMPAN KOMENTAR BARU (Jika tombol Kirim diklik) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_komentar'])) {
    if (empty($username_session)) {
        echo "<script>alert('Silahkan login terlebih dahulu untuk berkomentar!'); window.location='login.php';</script>";
        exit;
    }

    $isi_komentar = mysqli_real_escape_string($koneksi, $_POST['isi_komentar']);
    $rating = intval($_POST['rating'] ?? 5); // Mengambil nilai rating pilihan dari form
    
    if (!empty($isi_komentar) && $user_id_real > 0) {
        // Simpan ke database menggunakan nilai $rating yang dipilih dari form
        $query_insert = "INSERT INTO ulasan (resep_id, user_id, rating, isi_komentar) VALUES ('$resep_id', '$user_id_real', '$rating', '$isi_komentar')";
        mysqli_query($koneksi, $query_insert);
        
        // Refresh halaman agar komentar langsung muncul paling atas
        header("Location: detail.php?id=" . $resep_id);
        exit;
    }
}

// --- AMBIL SEMUA KOMENTAR UNTUK RESEP INI ---
$query_ulasan = mysqli_query($koneksi, "SELECT ulasan.*, users.nama, users.foto_profil 
                                     FROM ulasan 
                                     JOIN users ON ulasan.user_id = users.id 
                                     WHERE ulasan.resep_id = '$resep_id' 
                                     ORDER BY ulasan.created_at DESC");
$total_ulasan = mysqli_num_rows($query_ulasan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($resep['judul']); ?> - EatZY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .back-btn { color: #198754; text-decoration: none; font-weight: 500; }
        .back-btn:hover { color: #146c43; }
        .badge-category { background-color: #e8f5e9; color: #198754; font-weight: 600; padding: 6px 12px; }
        .recipe-img { width: 100%; max-height: 400px; object-fit: cover; border-radius: 16px; }
        .info-box { background: white; border-radius: 12px; padding: 15px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.04); height: 100%; }
        .section-title { font-weight: 700; border-bottom: 2px solid #e0e0e0; padding-bottom: 8px; margin-bottom: 15px; }
        .list-ingredient li { padding: 8px 0; border-bottom: 1px dashed #e0e0e0; }
        .list-ingredient li:last-child { border-bottom: none; }
        .step-box { background: white; border-radius: 12px; padding: 20px; margin-bottom: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.04); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="mb-4">
        <a href="home.php" class="back-btn"><i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda</a>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <img src="assets/img/<?= htmlspecialchars($resep['gambar']); ?>" class="recipe-img img-fluid" alt="<?= htmlspecialchars($resep['judul']); ?>">
        </div>
        
        <div class="col-lg-6 d-flex flex-column justify-content-center">
            <div>
                <span class="badge badge-category rounded-pill mb-2"><?= htmlspecialchars($resep['nama_kategori']); ?></span>
                <h1 class="fw-bold text-dark mb-3"><?= htmlspecialchars($resep['judul']); ?></h1>
                <p class="text-secondary lead mb-4"><?= htmlspecialchars($resep['deskripsi']); ?></p>
            </div>
            
            <div class="row g-3">
                <div class="col-4">
                    <div class="info-box">
                        <i class="fa-regular fa-clock text-success mb-2 fs-4"></i>
                        <h6 class="text-muted mb-1" style="font-size: 0.8rem;">WAKTU</h6>
                        <p class="fw-bold mb-0 text-dark"><?= htmlspecialchars($resep['durasi_masak']); ?>m</p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="info-box">
                        <i class="fa-solid fa-chart-simple text-success mb-2 fs-4"></i>
                        <h6 class="text-muted mb-1" style="font-size: 0.8rem;">KESULITAN</h6>
                        <p class="fw-bold mb-0 text-dark"><?= htmlspecialchars($resep['tingkat_kesulitan']); ?></p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="info-box">
                        <i class="fa-solid fa-utensils text-success mb-2 fs-4"></i>
                        <h6 class="text-muted mb-1" style="font-size: 0.8rem;">KATEGORI</h6>
                        <p class="fw-bold mb-0 text-dark"><?= htmlspecialchars($resep['nama_kategori']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-5">
        <div class="col-lg-5">
            <h4 class="section-title text-dark"><i class="fa-solid fa-basket-shopping text-success me-2"></i> Bahan-bahan</h4>
            <ul class="list-unstyled list-ingredient text-dark">
                <?php 
                
                // Memecah berdasarkan pola angka diikuti titik, misal "1." atau "2." atau "10."
                $bahan_array = preg_split('/\s*\d+\.\s*/', $resep['bahan']);
                foreach ($bahan_array as $bahan) {
                    $clean_bahan = trim($bahan);
                    if (!empty($clean_bahan)) {
                // Tampilan rapi menggunakan icon square/checkbox per baris bahan
                echo "<li><i class='fa-regular fa-square text-success me-2'></i> " . htmlspecialchars($clean_bahan) . "</li>";
                }}
                ?>
                </ul>
            </div>

        <div class="col-lg-7">
            <h4 class="section-title text-dark"><i class="fa-solid fa-list-check text-success me-2"></i> Langkah Memasak</h4>
            <div class="text-dark">
                <?php 
                
                // Memecah langkah berdasarkan pola penomoran angka di database (misal "1.", "2.")
                $langkah_array = preg_split('/\s*\d+\.\s*/', $resep['langkah']);
                $no = 1;
                
                foreach ($langkah_array as $langkah) {
                    $clean_langkah = trim($langkah);
                    
                    if (!empty($clean_langkah)) {
                        echo "<div class='step-box'>";
                        echo "<span class='badge bg-success mb-2'>Langkah $no</span>";
                        // Menambahkan titik di akhir kalimat jika belum ada
                        $r_dot = (substr($clean_langkah, -1) == '.') ? '' : '.';
                        echo "<p class='mb-0'>" . htmlspecialchars($clean_langkah) . $r_dot . "</p>";
                        echo "</div>";
                        $no++;
                        }}
                        ?>
                        </div>
                    </div>
                </div>
            </div>

<div class="container mt-2 mb-5">
    <div class="card border-0 shadow-sm p-4 rounded-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0 text-dark">Komentar & Ulasan (<?= $total_ulasan; ?>)</h5>
        </div>

        <form action="" method="POST" class="mb-5">
            <div class="d-flex gap-3 align-items-start">
                <?php 
                $foto_current_user = !empty($user_data['foto_profil']) ? "assets/img/profile/" . $user_data['foto_profil'] : "https://i.pravatar.cc/40"; 
                ?>
                <img src="<?= $foto_current_user; ?>" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                
                <div class="flex-grow-1">
                    <!-- Dropdown Pilihan Rating Bintang 1-5 -->
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <label for="ratingSelect" class="small text-secondary fw-semibold">Berikan Rating:</label>
                        <select name="rating" id="ratingSelect" class="form-select form-select-sm w-auto border-light-subtle rounded-3 text-warning fw-bold bg-light">
                            <option value="5" selected>⭐⭐⭐⭐⭐ (5)</option>
                            <option value="4">⭐⭐⭐⭐ (4)</option>
                            <option value="3">⭐⭐⭐ (3)</option>
                            <option value="2">⭐⭐ (2)</option>
                            <option value="1">⭐ (1)</option>
                        </select>
                    </div>

                    <textarea name="isi_komentar" class="form-control border-light-subtle rounded-3 p-3 bg-light text-dark" rows="3" placeholder="Bagikan pengalaman memasak Anda..." required></textarea>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <button type="submit" name="kirim_komentar" class="btn btn-success px-4 rounded-pill fw-bold btn-sm">Kirim</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="komentar-list">
            <?php 
            if ($total_ulasan > 0) {
                while ($komentar = mysqli_fetch_assoc($query_ulasan)) {
                    $foto_komentator = !empty($komentar['foto_profil']) ? "assets/img/profile/" . $komentar['foto_profil'] : "https://i.pravatar.cc/40";
                    $waktu = date('d M Y', strtotime($komentar['created_at']));
            ?>
                <div class="d-flex gap-3 mb-4 pb-3 border-bottom border-light">
                    <img src="<?= $foto_komentator; ?>" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($komentar['nama']); ?></h6>
                            <span class="text-muted text-xs" style="font-size: 0.8rem;"><?= $waktu; ?></span>
                        </div>
                        <div class="text-warning my-1" style="font-size: 0.8rem;">
                            <?php for($i=1; $i<=$komentar['rating']; $i++) { echo '<i class="fa-solid fa-star"></i>'; } ?>
                        </div>
                        <p class="text-secondary small mb-2"><?= htmlspecialchars($komentar['isi_komentar']); ?></p>
                    </div>
                </div>
            <?php 
                }
            } else {
                echo '<div class="text-center py-4 text-muted small">Belum ada ulasan untuk resep ini. Jadilah yang pertama berkomentar!</div>';
            }
            ?>
        </div>

        <?php if($total_ulasan > 3): ?>
            <div class="text-center mt-3">
                <button type="button" class="btn btn-outline-success rounded-pill px-4 btn-sm fw-bold">Lihat Komentar Lainnya</button>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>