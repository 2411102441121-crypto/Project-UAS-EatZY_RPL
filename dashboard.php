<?php 
// 1. Jalankan session di baris paling pertama
session_start();

// Koneksi ke database eatzy_db (1)
$koneksi = mysqli_connect("localhost", "root", "", "eatzy_db (1)");

// Cek jika koneksi ke database gagal
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// --- 2. QUERY METRIK UTAMA ---
// Hitung Total Resep
$query_count_resep = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM resep");
$data_resep = mysqli_fetch_assoc($query_count_resep);
$total_resep = $data_resep['total'] ?? 0;

// Hitung Pengguna Aktif (Total Users)
$query_count_users = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users");
$data_users = mysqli_fetch_assoc($query_count_users);
$total_users = $data_users['total'] ?? 0;

// Hitung Total Interaksi (Jumlah Seluruh Ulasan/Komentar)
$query_count_ulasan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM ulasan");
$data_ulasan = mysqli_fetch_assoc($query_count_ulasan);
$total_interaksi = $data_ulasan['total'] ?? 0;


// --- 3. QUERY RESEP TERPOPULER ---
// Mengambil resep dengan jumlah interaksi ulasan terbanyak
$query_terpopuler = mysqli_query($koneksi, "
    SELECT resep.*, COUNT(ulasan.id) as jumlah_ulasan, AVG(ulasan.rating) as avg_rating 
    FROM resep 
    LEFT JOIN ulasan ON resep.id = ulasan.resep_id 
    GROUP BY resep.id 
    ORDER BY jumlah_ulasan DESC, avg_rating DESC 
    LIMIT 3
");
$jumlah_resep_populer = mysqli_num_rows($query_terpopuler);


// --- 4. QUERY KOMENTAR TERBARU ---
// Mengambil data komentar terbaru beserta relasi ke user dan judul resepnya
$query_ulasan_terbaru = mysqli_query($koneksi, "
    SELECT ulasan.*, users.nama, resep.judul 
    FROM ulasan 
    JOIN users ON ulasan.user_id = users.id 
    JOIN resep ON ulasan.resep_id = resep.id 
    ORDER BY ulasan.created_at DESC 
    LIMIT 3
");
$jumlah_ulasan_terbaru = mysqli_num_rows($query_ulasan_terbaru);


// --- 5. QUERY KATEGORI TERATAS (DINAMIS) ---
// Mengambil kategori resep yang paling banyak digunakan di database
$query_kategori = mysqli_query($koneksi, "
    SELECT kategori.nama_kategori, COUNT(resep.id) as jumlah 
    FROM resep 
    JOIN kategori ON resep.kategori_id = kategori.id 
    GROUP BY kategori.id 
    ORDER BY jumlah DESC 
    LIMIT 6
");
$jumlah_kategori = mysqli_num_rows($query_kategori);


// Include file komponen layout bawaan Anda
include 'components/header.php'; 
include 'components/sidebar.php'; 
?>

<div class="main-content-wrapper">
    
    <header class="main-header">
        <div class="header-brand-mobile">
            <h2>EatZY</h2>
        </div>
    </header>

    <main class="content-body">
        
        <div class="dashboard-welcome">
            <h1>Ringkasan Admin</h1>
            <p>Kelola koleksi kuliner dan pantau aktivitas komunitas hari ini, Chef <?= htmlspecialchars($_SESSION['nama'] ?? 'Admin'); ?>!</p>
        </div>

        <section class="stats-grid-dashboard">
            <div class="stat-box-card">
                <div class="card-icon-wrapper light-green">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <div class="card-stat-info">
                    <span class="stat-title-label">TOTAL RESEP</span>
                    <h2 class="stat-number-value"><?= $total_resep; ?></h2>
                </div>
            </div>

            <div class="stat-box-card">
                <div class="card-icon-wrapper light-orange">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="card-stat-info">
                    <span class="stat-title-label">PENGGUNA AKTIF</span>
                    <h2 class="stat-number-value"><?= $total_users; ?></h2>
                </div>
            </div>

            <div class="stat-box-card">
                <div class="card-icon-wrapper light-red">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <div class="card-stat-info">
                    <span class="trend-badge-label popular">Mulai</span>
                    <span class="stat-title-label">TOTAL INTERAKSI</span>
                    <h2 class="stat-number-value"><?= $total_interaksi; ?></h2>
                </div>
            </div>
        </section>

        <div class="dashboard-two-columns">
            
            <div class="left-column-container">
                <div class="section-header-flex">
                    <h2>Resep Terpopuler</h2>
                </div>

                <?php if ($jumlah_resep_populer > 0): ?>
                    <div class="featured-recipe-list-wrapper" style="background: #ffffff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.01);">
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($query_terpopuler)): 
                                    $rating_print = !empty($row['avg_rating']) ? round($row['avg_rating'], 1) : "0";
                                ?>
                                    <tr class="border-bottom border-light">
                                        <td style="padding: 12px 0;">
                                            <h6 class="fw-bold text-dark mb-1" style="font-size: 15px;"><?= htmlspecialchars($row['judul']); ?></h6>
                                            <span class="text-muted small" style="font-size: 12px;"><i class="fa-solid fa-star text-warning me-1"></i><?= $rating_print; ?> Rata-rata</span>
                                        </td>
                                        <td class="text-end" style="padding: 12px 0;">
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-semibold" style="font-size: 12px;"><?= $row['jumlah_ulasan']; ?> Ulasan</span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="featured-recipe-card" style="display: flex; justify-content: center; align-items: center; min-height: 250px; text-align: center; background: #ffffff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.01);">
                        <div style="color: #a0b0a0;">
                            <i class="fa-solid fa-bowl-rice" style="font-size: 48px; margin-bottom: 15px; color: #c2cdc2;"></i>
                            <h4 style="margin-bottom: 5px; color: #1a2e1b;">Belum Ada Data Resep</h4>
                            <p style="font-size: 13px; max-width: 300px; margin: 0 auto; color: #708070;">Resep yang Anda buat atau paling sering dilihat akan muncul di sini.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="right-column-container">
                <div class="section-header-flex">
                    <h2>Komentar Terbaru</h2>
                </div>

                <?php if ($jumlah_ulasan_terbaru > 0): ?>
                    <div class="comments-active-wrapper" style="background: #ffffff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.01); display: flex; flex-direction: column; gap: 12px;">
                        <?php while ($kom = mysqli_fetch_assoc($query_ulasan_terbaru)): ?>
                            <div style="background: #f8f9fa; border-radius: 8px; padding: 12px 15px; border: 1px solid #f1f3f1; text-align: left;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                    <strong style="font-size: 13px; color: #1a2e1b;"><?= htmlspecialchars($kom['nama']); ?></strong>
                                    <span style="color: #ffc107; font-size: 11px;">
                                        <?php for($i=1; $i<=$kom['rating']; $i++) { echo '<i class="fa-solid fa-star"></i>'; } ?>
                                    </span>
                                </div>
                                <span style="font-size: 11px; color: #8c9c8c; display: block; margin-bottom: 6px;">Resep: <strong style="color: #4a5a4a;"><?= htmlspecialchars($kom['judul']); ?></strong></span>
                                <p style="font-size: 12px; color: #4a554a; margin: 0; line-height: 1.4;">"<?= htmlspecialchars($kom['isi_komentar'] ?? $kom['komentar'] ?? ''); ?>"</p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="comments-list-wrapper" style="display: flex; justify-content: center; align-items: center; min-height: 250px; text-align: center; background: #ffffff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.01);">
                        <div style="color: #a0b0a0;">
                            <i class="fa-regular fa-comments" style="font-size: 48px; margin-bottom: 15px; color: #c2cdc2;"></i>
                            <h4 style="margin-bottom: 5px; color: #1a2e1b;">Kotak Masuk Kosong</h4>
                            <p style="font-size: 13px; max-width: 300px; margin: 0 auto; color: #708070;">Komentar dan feedback baru dari pengguna aplikasi akan tampil di sini.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <div class="top-categories-box" style="margin-top: 25px;">
            <h2>Kategori Teratas</h2>
            <div class="categories-badge-flex">
                <?php 
                if ($jumlah_kategori > 0): 
                    $is_first = true;
                    while ($cat = mysqli_fetch_assoc($query_kategori)): 
                        $active_class = $is_first ? 'active' : '';
                        $is_first = false;
                    ?>
                        <span class="cat-badge <?= $active_class; ?>">
                            <?= htmlspecialchars($cat['nama_kategori']); ?>
                        </span>
                    <?php 
                    endwhile; 
                else: 
                ?>
                    <span class="cat-badge active">Nasi</span>
                    <span class="cat-badge">Ayam & Daging</span>
                    <span class="cat-badge">Seafood</span>
                    <span class="cat-badge">Makanan Berkuah</span>
                    <span class="cat-badge">Makanan Sehat</span>
                    <span class="cat-badge">Cemilan</span>
                <?php endif; ?>
            </div>
        </div>


    </main>
</div>  