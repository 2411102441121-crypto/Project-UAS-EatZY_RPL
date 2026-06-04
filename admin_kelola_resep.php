<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php'; 

$query = "SELECT 
            resep.id,
            resep.judul,
            resep.created_at,
            users.username
          FROM resep
          JOIN users ON resep.user_id = users.id
          ORDER BY resep.created_at DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EatZY - Kelola Resep User</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/style.css"> 
    
    <style>
        .logo, .navbar-brand.logo, .sidebar .fs-4 {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 800 !important;
            letter-spacing: -0.5px;
        }

        .content-body h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            color: #333;
        }

        .card-table {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table thead th {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 18px 20px;
            border-bottom: 2px solid #eef2f5;
        }

        .table tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            color: #333;
            font-size: 0.9rem;
            border-bottom: 1px solid #eef2f5;
        }

        .table tbody tr:hover {
            background-color: #f9fbfd;
        }

        .btn-delete {
            background-color: #dc3545;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease-in-out;
        }

        .btn-delete:hover {
            background-color: #bb2d3b;
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.25);
            transform: translateY(-1px);
        }

        /* Kustomisasi Font SweetAlert2 agar senada dengan Poppins */
        .swal2-popup {
            font-family: 'Poppins', sans-serif !important;
            border-radius: 16px !important;
        }
    </style>
</head>
<body>

<div class="app-container d-flex"> 
    
    <?php include 'components/sidebar.php'; ?>

    <div class="main-content-wrapper flex-grow-1">
        <main class="content-body px-4" style="padding-top: 40px;">
            
            <section class="mb-4">
                <h1 class="mb-1">Daftar Resep</h1>
                <p class="text-muted small">Halaman khusus Admin untuk memantau dan menghapus resep yang melanggar ketentuan.</p>
            </section>

            <section class="mt-4">
                <div class="card card-table">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 80px; text-align: center;">No</th>
                                    <th>Judul Resep</th>
                                    <th>Pembuat (User)</th>
                                    <th>Tanggal Dibuat</th>
                                    <th style="width: 140px; text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                ?>
                                    <tr>
                                        <td style="text-align: center;"><strong><?= $no++; ?></strong></td>
                                        <td style="font-weight: 500;"><?= htmlspecialchars($row['judul']); ?></td>
                                        <td>
                                            <i class="fa-regular fa-user text-muted me-2"></i><?= htmlspecialchars($row['username']); ?>
                                        </td>
                                        <td class="text-secondary">
                                            <?= date('d M Y, H:i', strtotime($row['created_at'])); ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <button class="btn-delete" onclick="mintaKonfirmasi('<?= $row['id']; ?>', '<?= addslashes($row['judul']); ?>', '<?= addslashes($row['username']); ?>')">
                                                <i class="fa-solid fa-trash-can"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                <?php 
                                    } 
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: #999; padding: 50px; font-style: italic;">
                                            <i class="fa-solid fa-folder-open fa-2x mb-2 d-block text-secondary"></i>
                                            Belum ada resep yang dibuat oleh user.
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        </main>
    </div> 
</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function mintaKonfirmasi(idResep, judulResep, namaUser) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Resep '" + judulResep + "' milik @" + namaUser + " akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545', // Warna merah bootstrap untuk tombol hapus
        cancelButtonColor: '#6c757d',  // Warna abu-abu untuk batal
        confirmButtonText: '<i class="fa-solid fa-trash-can"></i> Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true // Menaruh tombol Batal di kiri dan Hapus di kanan
    }).then((result) => {
        if (result.isConfirmed) {
            // Jika admin menekan tombol "Ya, Hapus!", arahkan ke file proses backend
            window.location.href = "config/proses_hapus_resep.php?id_resep=" + idResep;
        }
    })
}
</script>
</body>
</html>