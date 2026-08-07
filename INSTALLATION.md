# Panduan Instalasi Sistem Informasi Perpustakaan Sekolah

Sistem Informasi Perpustakaan Sekolah ini dikembangkan menggunakan Laravel 12, PHP 8.2+, dan MySQL. Berikut adalah langkah-langkah untuk menjalankan sistem di lingkungan lokal menggunakan XAMPP.

## Prasyarat (Prerequisites)

Sebelum memulai, pastikan Anda telah menginstal software berikut di komputer Anda:
1. **XAMPP** (dengan PHP versi 8.2 ke atas).
2. **Composer** (untuk manajemen package PHP).
3. **Node.js & NPM** (untuk compiler frontend).
4. **Git** (opsional, untuk clone repository).

---

## Langkah-Langkah Instalasi

### 1. Persiapan Database (MySQL XAMPP)
1. Buka **XAMPP Control Panel** dan aktifkan modul **Apache** dan **MySQL**.
2. Masuk ke **phpMyAdmin** (`http://localhost/phpmyadmin`) melalui browser Anda.
3. Buat database baru dengan nama `library_system`.

### 2. Konfigurasi Environment File (`.env`)
Pastikan file `.env` di dalam folder project Anda memiliki konfigurasi database yang sesuai. Berikut adalah konfigurasi default XAMPP:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_system
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Instalasi Dependency PHP (Composer)
Buka terminal (Powershell / Command Prompt / Git Bash) di direktori utama project, lalu jalankan perintah berikut untuk menginstal package yang diperlukan:

```bash
composer install
```

### 4. Generate Application Key
Jalankan perintah berikut untuk meng-generate key keamanan aplikasi Laravel:

```bash
php artisan key:generate
```

### 5. Jalankan Migrasi dan Seeding Database
Lakukan migrasi tabel database sekaligus mengisi data master dan dummy (akun admin, petugas, 10 genre, 10 rak, 55 anggota, dan 100 buku dummy beserta eksemplarnya):

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Server Lokal Laravel
Untuk menjalankan aplikasi, gunakan server bawaan artisan:

```bash
php artisan serve
```
Secara default, aplikasi akan berjalan di `http://127.0.0.1:8000`.

---

## Akun Login Bawaan (Default Seeder Credentials)

Gunakan akun berikut untuk menguji sistem setelah proses seeding:

### 1. Akun Administrator
- **Username:** `admin`
- **Password:** `password`

### 2. Akun Petugas Perpustakaan
- **Username:** `petugas`
- **Password:** `password`
