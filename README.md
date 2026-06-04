# Eatzy (PHP Web App)

Aplikasi web sederhana untuk menampilkan resep masakan, kategori, pencarian/browsing, serta fitur favorit dan profil pengguna.

> Catatan: README ini dibuat untuk memberi gambaran lengkap bagaimana aplikasi bekerja, struktur umum file, serta cara menjalankan di lokal.

---

## Fitur
- **Halaman Home / Dashboard** untuk menampilkan konten resep.
- **Manajemen Resep (Admin)** (lihat file admin terkait).
- **Kategori** untuk mengelompokkan resep.
- **Detail Resep**.
- **Favorit** (simpan resep favorit pengguna).
- **Login & Register**.
- **Profil pengguna**.

---

## Requirements
- Web server: **Apache** (umum pada XAMPP)
- **PHP** (versi menyesuaikan project)
- **MySQL/MariaDB**
- Browser modern

---

## Instalasi & Setup

### 1) Tempatkan proyek
Pastikan folder project ini berada di direktori:
- `C:\xampp\htdocs\eatzy`

### 2) Buat database
Buat database MySQL (nama database menyesuaikan konfigurasi). Lalu import struktur tabel (jika ada file SQL) atau buat tabel secara manual.

> Struktur tabel biasanya mengacu ke query di file konfigurasi/proses.

### 3) Konfigurasi koneksi database
Edit file:
- `config/koneksi.php`

Pastikan nilai berikut sesuai:
- host
- username
- password
- nama database

### 4) Jalankan di browser
- Start Apache dan MySQL dari XAMPP.
- Akses aplikasi melalui:
  - `http://localhost/eatzy`

---

## Struktur File (ringkas)
Berikut pemetaan berdasarkan file yang terlihat pada project:

### Halaman utama
- `home.php` – halaman utama/home.
- `dashboard.php` – dashboard (umumnya untuk user atau admin, tergantung implementasi).
- `resep.php` – halaman daftar/daftar resep.
- `detail.php` – halaman detail resep.
- `kategori.php` – halaman kategori.
- `favorit.php` – tampilan favorit.

### Fitur CRUD / aksi
- `tambah.php` – tambah resep.
- `edit.php` – edit resep.
- `hapus.php` – hapus resep.
- `proses_hapus_resep.php` – proses penghapusan (biasanya backend).

### Autentikasi & profil
- `login.php` – form login.
- `register.php` – form registrasi.
- `logout.php` – logout.
- `profil.php` – halaman profil.
- `config/proses_login.php` – proses login.
- `config/proses_register.php` – proses register.

### Komponen UI
- `components/header.php`
- `components/navbar.php`
- `components/sidebar.php`
- `components/footer.php`

### Styling & Assets
- `assets/css/style.css`
- `assets/css/dashboard.css`
- `assets/img/` – gambar resep dan profil.

---

## Cara Menggunakan
1. **Login/Register** jika ingin menggunakan fitur favorit/profil.
2. Buka **daftar resep** dan pilih salah satu untuk melihat **detail resep**.
3. Gunakan fitur **Favorit** untuk menyimpan resep.
4. (Jika admin) kelola resep melalui halaman admin yang tersedia.

---

## Pengaturan Penting
- Pastikan session bekerja dengan benar (login/logout).
- Pastikan query database cocok dengan struktur tabel.
- Pastikan path upload/gambar sesuai dengan folder `assets/img/`.

---

## Keamanan (Saran)
Karena aplikasi PHP umumnya rentan jika input tidak divalidasi:
- Gunakan **prepared statements** pada query.
- Validasi & sanitasi input form.
- Proteksi endpoint yang seharusnya admin-only.
- Password harus di-hash (mis. `password_hash`/`password_verify`).

---

## Troubleshooting
- **Tidak bisa konek database**: cek `config/koneksi.php`.
- **404**: pastikan URL sesuai `http://localhost/eatzy/...`.
- **Session tidak jalan**: cek konfigurasi PHP session dan folder temp.

---

## Credits
Proyek ini menggunakan PHP sederhana dan komponen UI modular.

---

## Perubahan yang Dilakukan
- README.md dibuat untuk menyediakan panduan instalasi dan ringkasan fitur.