<?php
session_start();
session_destroy(); // Menghapus semua data session
header("location:login.php?pesan=logout");
exit;
?>