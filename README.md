# Sistem Informasi TBM Bale Aksara - Laravel 12 & Bootstrap 5

Sistem Informasi Taman Baca Masyarakat dengan katalog buku publik serta panel petugas untuk inventarisasi, anggota, sirkulasi, dan laporan.

---

## Fitur Utama

1. **Dashboard Statistik Terintegrasi**
   - Pengingat buku jatuh tempo dan terlambat untuk petugas.
2. **Landing page & katalog publik**
   - Pengunjung dapat melihat koleksi, mencari buku, memfilter genre dan ketersediaan tanpa login.
   - Detail buku menampilkan sinopsis, metadata, lokasi rak, dan jumlah eksemplar tersedia.
3. **Katalog Buku & Manajemen Eksemplar Fisik**
   - Penomoran kode buku otomatis (`BK-YYYY-XXXXXX`) dan salinan (`BK-YYYY-XXXXXX-YY`).
   - Penempatan lokasi rak dan upload cover gambar buku.
   - Perubahan status otomatis saat peminjaman dan pengembalian.
   - Penambahan dan penghapusan salinan fisik (eksemplar) secara individual.
4. **Anggota & kebijakan sirkulasi**
   - Riwayat peminjaman, tanggal kembali, kondisi buku, dan akumulasi denda tercatat.
   - Batas jumlah buku aktif dan lama pinjam diatur oleh admin.
5. **Transaksi Peminjaman & Pengembalian**
   - Validasi peminjaman: mencegah meminjam buku rusak/hilang, mencegah meminjam ulang buku yang sama sebelum dikembalikan.
   - Pengembalian dengan memilih kondisi pengembalian (Baik, Rusak, Hilang) yang secara otomatis memperbarui status buku fisik.
6. **Pencarian & laporan**
   - Pencarian katalog dan filter buku.
   - Cetak PDF print-ready dan ekspor spreadsheet Excel (.xlsx).

---

## Kebutuhan Sistem

- PHP versi 8.2 ke atas
- Composer versi 2.0 ke atas
- MySQL (disertakan dalam XAMPP)
- Web Browser (Chrome, Edge, Firefox, dll)

---

## Langkah Instalasi & Menjalankan Project

Ikuti panduan berikut untuk menjalankan aplikasi di komputer lokal Anda:

### 1. Kloning / Salin Project ke Local Server
Pastikan folder project ini diletakkan pada folder yang dapat Anda akses dari CMD/Terminal.

### 2. Instalasi Dependensi PHP
Jalankan perintah berikut di CMD/Terminal di dalam folder project untuk menginstal semua dependensi Laravel:
```bash
composer install
```

### 3. Konfigurasi Environment (`.env`)
Pastikan file konfigurasi `.env` sudah diatur. Secara default, database diatur menggunakan MySQL dengan detail:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_system
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Nyalakan Service MySQL (XAMPP)
Nyalakan Control Panel XAMPP dan aktifkan service **MySQL** (dan **Apache** jika perlu).

### 5. Jalankan Migrasi Database dan Seeder
Jalankan perintah berikut untuk membuat seluruh tabel database dan mengisinya dengan data awal petugas:
```bash
php artisan migrate --seed
```
> `migrate:fresh` menghapus semua tabel dan data. Gunakan hanya jika memang ingin membuat ulang database kosong.

### 6. Jalankan Server Laravel
Mulai server pengembangan lokal dengan perintah:
```bash
php artisan serve
```
Aplikasi akan aktif dan dapat diakses melalui browser pada alamat `http://127.0.0.1:8000`. Halaman awal adalah landing page publik; panel petugas tersedia melalui tautan **Login Petugas** atau `/login`. Katalog buku tersedia di `/katalog`.

---

## Informasi Akun Petugas Default

Di lingkungan lokal, seeder membuat akun administrator berikut secara otomatis saat menjalankan `php artisan migrate --seed` atau `php artisan db:seed`:

- **Username:** `admin`
- **Password:** `password`

Segera ganti password setelah login. Untuk mengganti kredensial seed, isi variabel berikut di `.env` sebelum menjalankan seeder:

```env
ADMIN_NAME=Administrator
ADMIN_USERNAME=admin
ADMIN_PASSWORD=password-baru-yang-kuat
```

Di lingkungan production, `ADMIN_USERNAME` dan `ADMIN_PASSWORD` wajib diisi secara eksplisit; seeder tidak memakai kredensial default.

---

## Struktur Database
Sistem menggunakan relasi database terstruktur:
* **users**: data login petugas perpustakaan.
* **books**: data judul/master buku; inventaris fisik disimpan per unit pada **book_copies**.
* **members**: data anggota peminjam.
* **borrowings** dan **borrowing_details**: transaksi serta item yang dipinjam.
* **returns**: catatan pengembalian per eksemplar, kondisi, dan denda.

Aturan jumlah buku aktif dan lama peminjaman diatur melalui menu **Pengaturan**. Nilai awalnya 3 buku dan 7 hari. Lihat [DATABASE.md](DATABASE.md) untuk skema dan [USAGE.md](USAGE.md) untuk alur pemakaian.

Zona waktu aplikasi: Asia/Jakarta (WIB).
