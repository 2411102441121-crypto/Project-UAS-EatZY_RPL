<?php
session_start();
include 'config/koneksi.php'; 

header('Content-Type: application/json');

// Ambil username baik dari session ataupun kiriman data AJAX
$username = $_SESSION['username'] ?? $_POST['username_session'] ?? '';

if (empty($username)) {
    echo json_encode(['status' => 'error', 'message' => 'Silahkan login terlebih dahulu']);
    exit;
}

// Cari ID user berdasarkan username yang aktif
$query_user = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
$user_data = mysqli_fetch_assoc($query_user);
$user_id = $user_data['id'] ?? 0;

if ($user_id == 0) {
    echo json_encode(['status' => 'error', 'message' => 'User tidak valid / Silahkan login kembali']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recipe_id'])) {
    $recipe_id = intval($_POST['recipe_id']);

    // Cocok dengan nama tabel 'favorit' dan nama kolom 'resep_id' di database kamu
    $check_query = mysqli_query($conn, "SELECT * FROM favorit WHERE user_id = $user_id AND resep_id = $recipe_id");

    if (mysqli_num_rows($check_query) > 0) {
        // Jika sudah di-like -> hapus (unlike)
        $delete_query = mysqli_query($conn, "DELETE FROM favorit WHERE user_id = $user_id AND resep_id = $recipe_id");
        if ($delete_query) {
            echo json_encode(['status' => 'success', 'action' => 'removed']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus favorit']);
        }
    } else {
        // Jika belum di-like -> tambah (like)
        $insert_query = mysqli_query($conn, "INSERT INTO favorit (user_id, resep_id) VALUES ($user_id, $recipe_id)");
        if ($insert_query) {
            echo json_encode(['status' => 'success', 'action' => 'added']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan favorit']);
        }
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Request tidak valid']);
}
?>