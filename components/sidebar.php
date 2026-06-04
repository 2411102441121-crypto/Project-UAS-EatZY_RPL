<?php
// Mendeteksi halaman aktif berdasarkan nama file di URL
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <div class="sidebar-brand">
        <h2>EatZY🍴</h2>
    </div>

    <nav class="sidebar-menu d-flex flex-row flex-md-column overflow-x-auto gap-2 w-100">        <a href="home.php" class="menu-item <?= ($current_page == 'home.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-house"></i> Home
        </a>
        
        <a href="resep.php" class="menu-item <?= ($current_page == 'resep.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-book-open"></i> My Recipes
        </a>
                
        <a href="favorit.php" class="menu-item <?= ($current_page == 'favorit.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-heart"></i> Favorites
        </a>

<!-- BLOK MENU KHUSUS ADMIN -->
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="dashboard.php" class="menu-item <?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-table-columns"></i> Dashboard
            </a>
            
            <!-- MENU BARU: RESEP USER (Sesuai Opsi A di Screenshot 2026-06-04 134720.png) -->
            <a href="admin_kelola_resep.php" class="menu-item <?= ($current_page == 'admin_kelola_resep.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-utensils"></i> Kelola Resep
            </a>
        <?php endif; ?>
        
        <a href="profil.php" class="menu-item <?= ($current_page == 'profil.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-user"></i> Profile
        </a>
    </nav>
</div>