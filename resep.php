<?php
// 1. LOGIKA DATABASE TAROH DI PALING ATAS
session_start();
include 'config/koneksi.php';

// Proteksi halaman: Jika user belum login, lempar kembali ke login.php
if (!isset($_SESSION['user_id'])) {
    echo "<script>
            alert('Silakan login terlebih dahulu!');
            window.location.href = 'login.php';
          </script>";
    exit();
}

// Ambil ID user yang sedang login
$user_logged_in = $_SESSION['user_id'];

// Jalankan query untuk mengambil resep milik user aktif (Menggunakan $conn sesuai config Anda)
$query_resep_saya = "SELECT * FROM resep WHERE user_id = $user_logged_in ORDER BY id DESC";
$result = mysqli_query($conn, $query_resep_saya);

// Hitung total resep milik user secara dinamis untuk statistik
$total_resep = mysqli_num_rows($result);

// Query menghitung jumlah resep favorit milik user ini secara dinamis
$query_fav = mysqli_query($conn, "SELECT COUNT(*) as total FROM favorit WHERE user_id = '$user_logged_in'");
$data_fav = mysqli_fetch_assoc($query_fav);
$total_favorit = $data_fav['total'] ?? 0;
?>

<?php 
// 2. INCLUDE KOMPONEN KEL Kelola WEB
include 'components/header.php'; 
include 'components/sidebar.php'; 
?>

<div class="main-content-wrapper">
    
    <header class="main-header">
    </header>

    <main class="content-body">
        
        <div class="page-title-section-flex">
            <div class="title-left">
                <h1>Kelola Resep</h1>
                <p>Atur, perbarui, atau hapus koleksi resep terbaik Anda.</p>
            </div>
            <div style="margin-top: 20px; margin-bottom: 20px;">
                <a href="tambah.php" style="background: #28502b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 50px; display: inline-block;">+ Tambah Resep Baru</a>
            </div>
        </div>

        <section class="stats-grid-dashboard">
            <div class="stat-box-card">
                <div class="card-icon-wrapper light-green">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <div class="card-stat-info">
                    <span class="stat-title-label">TOTAL RESEP YANG DITERBITKAN</span>
                    <h2 class="stat-number-value"><?php echo $total_resep; ?></h2>
                </div>
            </div>  

            <div class="stat-box-card">
                <div class="card-icon-wrapper light-blue">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <div class="card-stat-info">
                    <span class="stat-title-label">TOTAL FAVORIT</span>
                    <h2 class="stat-number-value"><?php echo $total_favorit; ?></h2>
                </div>
            </div> </section>

        <?php if ($total_resep == 0) : ?>
            <div class="empty-state-container">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <h3>Belum Ada Resep yang Dibuat</h3>
                <p>Koleksi resep Anda masih kosong. Mulai bagikan cita rasa kuliner unik Anda kepada komunitas sekarang!</p>
                <a href="tambah.php" class="btn-empty-cta">
                    <i class="fa-solid fa-plus"></i> Buat Resep Pertama
                </a>
            </div>
        <?php else : ?>
            
            <div class="recipe-list-wrapper" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <div class="recipe-card" style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); padding: 15px;">
                        <img src="assets/img/<?php echo htmlspecialchars($row['gambar']); ?>" alt="Gambar Resep" style="width: 100%; height: 160px; object-fit: cover; border-radius: 6px;">
                        <h3 style="margin: 12px 0 6px 0; color: #333;"><?php echo htmlspecialchars($row['judul']); ?></h3>
                        <p style="font-size: 13px; color: #777; margin-bottom: 12px;"><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 80)) . '...'; ?></p>
                        
                        <div class="action-buttons" style="display: flex; gap: 10px;">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" style="flex: 1; text-align: center; background: #e0a96d; color: white; padding: 8px; border-radius: 4px; text-decoration: none; font-size: 14px;">Edit</a>
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus resep ini?')" style="flex: 1; text-align: center; background: #c0392b; color: white; padding: 8px; border-radius: 4px; text-decoration: none; font-size: 14px;">Hapus</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php include 'components/footer.php'; ?>