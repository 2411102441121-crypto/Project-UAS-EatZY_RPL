<?php
// [KOMENTAR]: Membuka atau membangunkan koneksi session yang sedang aktif di browser saat ini.
session_start();

// [KOMENTAR]: Fungsi inti untuk menghapus, mengosongkan, dan menghancurkan semua data yang tersimpan 
// di dalam $_SESSION (seperti user_id, nama, role, foto, dan status='login'). 
// Setelah baris ini dieksekusi, gelang "tiket masuk sakti" user resmi hangus dan tidak berlaku lagi.
session_destroy(); 

// [KOMENTAR]: Melempar otomatis (redirect) halaman browser kembali ke 'login.php'.
// Teks '?pesan=logout' di ujungnya disebut sebagai Query String (variabel kiriman pada URL).
// Ini opsional, gunanya agar di halaman login nanti kamu bisa menangkap pesan ini dan menampilkan 
// notifikasi tambahan seperti "Anda telah berhasil logout".
header("location:login.php?pesan=logout");

// [KOMENTAR]: Menghentikan seluruh proses script PHP agar server berhenti bekerja dan fokus memindahkan halaman.
exit;
?>