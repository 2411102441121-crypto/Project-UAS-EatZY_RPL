<?php 
session_start();

if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit; 
}

include 'config/koneksi.php';

// Cari ID user asli berdasarkan username session terlebih dahulu
$username_session = $_SESSION['username'];
$query_user = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username_session'");
$user_data = mysqli_fetch_assoc($query_user);
$user_id_real = $user_data['id'] ?? 0;

// SQL JOIN mengambil data resep menggunakan $user_id_real
$query_fav_str = "SELECT resep.*, kategori.nama_kategori 
                  FROM favorit
                  JOIN resep ON favorit.resep_id = resep.id
                  JOIN kategori ON resep.kategori_id = kategori.id
                  WHERE favorit.user_id = '$user_id_real'
                  ORDER BY favorit.id DESC";

$resep_fav = mysqli_query($conn, $query_fav_str);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EatZY - My Favorites</title>

        <!-- 1. TAMBAHKAN EMBED GOOGLE FONTS POPPINS INI -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/style.css"> 

    <style>
        .logo, .navbar-brand.logo, .sidebar .fs-4 {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 800 !important; /* Membuat font tebal pop-out seperti di resep.php */
            letter-spacing: -0.5px;
        }
    </style>
</head>
<body>

<div class="app-container d-flex"> 
    <?php include 'components/sidebar.php'; ?>

    <div class="main-content-wrapper flex-grow-1">
        <main class="content-body pt-5 px-4">
            
            <section class="mb-4">
                <h1 class="title-main">Resep Favoritku</h1>
                <p class="subtitle">Daftar resep makanan yang kamu sukai.</p>
            </section>

            <section class="resep-section mt-4">
                <div class="row g-4">
                    <?php 
                    if(mysqli_num_rows($resep_fav) > 0) {
                        while($row_resep = mysqli_fetch_assoc($resep_fav)) { 
                            
                            if (!empty($row_resep['gambar'])) {
                                $gambar_resep = "assets/img/" . $row_resep['gambar'];
                            } else {
                                $gambar_resep = "assets/img/default-food.jpg";
                            }
                    ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                                
                                <button class="btn btn-light btn-like position-absolute top-0 end-0 m-3 rounded-circle d-flex align-items-center justify-content-center shadow-sm" 
                                        data-recipe-id="<?= $row_resep['id']; ?>" 
                                        style="width: 35px; height: 35px; z-index: 10;">
                                    <i class="fa-solid fa-heart text-danger"></i>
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
                        echo '    <i class="fa-regular fa-heart fa-3x mb-3 text-secondary"></i>';
                        echo '    <h5>Belum ada resep favorit.</h5>';
                        echo '    <p class="small">Klik ikon hati pada resep di halaman Home untuk menambahkan.</p>';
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
        const cardColumn = this.closest('.col-12'); 
        
        fetch('proses_favorite.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `recipe_id=${recipeId}`
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success' && data.action === 'removed') {
                cardColumn.remove();
                if(document.querySelectorAll('.btn-like').length === 0) {
                    location.reload();
                }
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>
</body>
</html>