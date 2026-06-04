<?php 
session_start();

// 1. Cek apakah user sudah login atau belum
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit; 
}

// 2. Hubungkan ke database
include 'config/koneksi.php';

// Ambil ID User dari session untuk cek tabel favorit
$user_id_session = $_SESSION['user_id'] ?? 0; 

// --- Ambil data user lengkap untuk sapaan & foto ---
$username_session = $_SESSION['username'];
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username_session'");
$user_data = mysqli_fetch_assoc($query_user);
// -----------------------------------------------------------------------

// 3. Ambil data kategori untuk menu filter tombol
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

// 4. Tangkap Parameter Filter Kategori & Pencarian Kata Kunci
$kat_id = (isset($_GET['kat_id']) && !empty($_GET['kat_id'])) ? mysqli_real_escape_string($conn, $_GET['kat_id']) : '';
$search = (isset($_GET['search']) && !empty($_GET['search'])) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// 5. Bangun Query SQL Dinamis (Mengambil semua resep dari semua user)
$query_resep_str = "SELECT resep.*, kategori.nama_kategori 
                    FROM resep 
                    JOIN kategori ON resep.kategori_id = kategori.id 
                    WHERE 1=1"; // Bawaan mengambil semua resep tanpa filter user_id

// Jika ada kategori tertentu yang diklik oleh user
if (!empty($kat_id)) {
    $query_resep_str .= " AND resep.kategori_id = '$kat_id'";
}

// Jika kolom pencarian diisi teks kata kunci
if (!empty($search)) {
    $query_resep_str .= " AND resep.judul LIKE '%$search%'";
}

// Pengaturan Urutan Tampilan Data (Diubah agar defaultnya selalu menampilkan resep TERBARU di atas)
$query_resep_str .= " ORDER BY resep.id DESC";

$resep = mysqli_query($conn, $query_resep_str);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EatZY - Home</title>
    
    <!-- 1. TAMBAHKAN EMBED GOOGLE FONTS POPPINS INI -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS yang sudah ada -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/style.css"> 
    
    <!-- 2. TAMBAHKAN STYLE KHUSUS LOGO DI BAWAH INI -->
    <style>
        .logo, .navbar-brand.logo, .sidebar .fs-4 {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 800 !important; /* Membuat font tebal pop-out seperti di resep.php */
            letter-spacing: -0.5px;
        }
    </style>
</head>
<body>

<!-- KODE BARU -->
<div class="app-container d-flex flex-column flex-md-row">
    <?php include 'components/sidebar.php'; ?>

    <div class="main-content-wrapper flex-grow-1">
        
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid px-4">
                <a class="navbar-brand logo" href="home.php">EatZY</a>
                
                <form action="home.php" method="GET" class="search-nav d-flex align-items-center">
                    <?php if (!empty($kat_id)): ?>
                        <input type="hidden" name="kat_id" value="<?= htmlspecialchars($kat_id); ?>">
                    <?php endif; ?>
                    
                    <button type="submit" style="background: none; border: none; padding: 0; color: inherit; cursor: pointer;">
                        <i class="fa fa-search"></i>
                    </button>
                    <input type="text" name="search" placeholder="Cari resep" value="<?= htmlspecialchars($search); ?>">
                </form>
                
                <div class="nav-icon d-flex align-items-center">
                    <?php 
                        $foto_path = !empty($user_data['foto_profil']) ? "assets/img/profile/" . $user_data['foto_profil'] : "https://i.pravatar.cc/40"; 
                    ?>
                    <img src="<?= $foto_path; ?>" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                </div>
            </div>
        </nav>

        <main class="content-body pt-0 px-4">
            
            <section class="mt-4">
                <h1 class="title-main">Jelajahi Resep Baru</h1>
                <p class="subtitle">Semangat memasak hari ini, Chef <strong><?php echo htmlspecialchars($user_data['nama']); ?></strong>!</p>
            </section>

            <section class="kategori-section mt-3 mb-4 d-flex flex-wrap gap-2">
                <?php 
                    $active_semua = empty($kat_id) ? 'btn-success text-white' : 'btn-outline-success'; 
                    $url_semua = "home.php" . (!empty($search) ? "?search=" . urlencode($search) : "");
                ?>
                <a href="<?= $url_semua; ?>" class="btn <?= $active_semua; ?> rounded-pill px-4">Semua</a>

                <?php while($kat = mysqli_fetch_assoc($kategori)) : ?>
                    <?php 
                        $active_kat = ($kat_id == $kat['id']) ? 'btn-success text-white' : 'btn-outline-success'; 
                        $url_kat = "home.php?kat_id=" . $kat['id'] . (!empty($search) ? "&search=" . urlencode($search) : "");
                    ?>
                    <a href="<?= $url_kat; ?>" class="btn <?= $active_kat; ?> rounded-pill px-4">
                        <?= htmlspecialchars($kat['nama_kategori']); ?>
                    </a>
                <?php endwhile; ?>
            </section>

            <section class="resep-section mt-4">
                <div class="row g-4">
                    <?php 
                    if(mysqli_num_rows($resep) > 0) {
                        while($row_resep = mysqli_fetch_assoc($resep)) { 
                            
                            if (!empty($row_resep['gambar'])) {
                                $gambar_resep = "assets/img/" . $row_resep['gambar'];
                            } else {
                                $gambar_resep = "assets/img/default-food.jpg";
                            }

                            // --- Ambil status favorit resep ---
                            $recipe_id = $row_resep['id'];
                            $user_id_real = $user_data['id'] ?? 0;
                            $cek_fav = mysqli_query($conn, "SELECT * FROM favorit WHERE user_id = '$user_id_real' AND resep_id = '$recipe_id'");
                            $is_favorited = mysqli_num_rows($cek_fav) > 0;
                    ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                                
                                <button class="btn btn-light btn-like position-absolute top-0 end-0 m-3 rounded-circle d-flex align-items-center justify-content-center shadow-sm" 
                                        data-recipe-id="<?= $recipe_id; ?>"
                                        style="width: 35px; height: 35px; z-index: 10;">
                                    <i class="<?= $is_favorited ? 'fa-solid fa-heart text-danger' : 'fa-regular fa-heart text-secondary'; ?>"></i>
                                </button>

                                <img src="<?= $gambar_resep; ?>" class="card-img-top" alt="<?= htmlspecialchars($row_resep['judul']); ?>" style="height: 220px; object-fit: cover;">
                                
                                <div class="card-body p-4">
                                    <span class="badge bg-success-subtle text-success mb-2 rounded-pill px-3 py-1 text-xs">
                                        <?= htmlspecialchars($row_resep['nama_kategori']); ?>
                                    </span>
                                    
                                    <h5 class="card-title fw-bold text-dark text-truncate mb-3">
                                        <a href="detail.php?id=<?= $row_resep['id']; ?>" class="text-decoration-none text-dark">
                                            <?= htmlspecialchars($row_resep['judul']); ?>
                                        </a>
                                    </h5>
                                    
                                    <div class="d-flex align-items-center text-secondary gap-3" style="font-size: 0.9rem;">
                                        <span><i class="fa-regular fa-clock me-1"></i> <?= htmlspecialchars($row_resep['durasi_masak']); ?> Menit</span>
                                        <span><i class="fa-solid fa-chart-simple me-1"></i> <?= htmlspecialchars($row_resep['tingkat_kesulitan']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php 
                        }
                    } else {
                        echo '<div class="col-12 text-center my-5 py-5 text-muted">';
                        echo '    <i class="fa-solid fa-magnifying-glass fa-3x mb-3 text-secondary"></i>';
                        echo '    <h5>Resep "' . htmlspecialchars($search) . '" tidak ditemukan.</h5>';
                        echo '    <p class="small">Coba ketik kata kunci masakan lain atau bersihkan filter.</p>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </section>

        </main>
    </div> 
</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.btn-like').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        
        const recipeId = this.getAttribute('data-recipe-id');
        const icon = this.querySelector('i');
        const sessionUser = "<?= $_SESSION['username'] ?? ''; ?>"; 
        
        fetch('proses_favorite.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `recipe_id=${recipeId}&username_session=${encodeURIComponent(sessionUser)}`
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                if(data.action === 'added') {
                    icon.className = 'fa-solid fa-heart text-danger';
                } else if(data.action === 'removed') {
                    icon.className = 'fa-regular fa-heart text-secondary';
                }
            } else {
                alert(data.message || 'Gagal mengubah favorit.');
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>
</body>
</html>