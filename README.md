# Sistem Informasi TBM Bale Aksara - Laravel 12 & Bootstrap 5

Sistem Informasi Taman Bacaan Masyarakat berbasis web yang dirancang khusus untuk petugas (admin) untuk mempermudah inventarisasi buku, pencatatan anggota, pencatatan transaksi peminjaman dan pengembalian, serta cetak laporan (PDF & Excel).

---

## Fitur Utama

1. **Dashboard Statistik Terintegrasi**
   - Total Buku, Tersedia, Dipinjam, Rusak, Hilang.
   - Grafik interaktif bulanan tren peminjaman dan pengembalian menggunakan Chart.js.
2. **Katalog Buku & Manajemen Eksemplar Fisik**
   - Penomoran kode buku otomatis (`BK-000001` atau `BK-000001-01`, `BK-000001-02` jika memiliki lebih dari 1 eksemplar).
   - Penempatan lokasi rak dan upload cover gambar buku.
   - Perubahan status otomatis saat peminjaman dan pengembalian.
   - Penambahan dan penghapusan salinan fisik (eksemplar) secara individual.
3. **Data Peminjam (Siswa)**
   - CRUD lengkap peminjam perpustakaan.
4. **Transaksi Peminjaman & Pengembalian**
   - Validasi peminjaman: mencegah meminjam buku rusak/hilang, mencegah meminjam ulang buku yang sama sebelum dikembalikan.
   - Pengembalian dengan memilih kondisi pengembalian (Baik, Rusak, Hilang) yang secara otomatis memperbarui status buku fisik.
5. **Pencarian Realtime**
   - Pencarian realtime berbasis AJAX pada katalog buku.
6. **Laporan & Ekspor**
   - Cetak PDF print-ready dengan layout surat resmi.
   - Ekspor data CSV terformat UTF-8 (kompatibel langsung dengan Microsoft Excel).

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
php artisan migrate:fresh --seed
```

### 6. Jalankan Server Laravel
Mulai server pengembangan lokal dengan perintah:
```bash
php artisan serve
```
Aplikasi akan aktif dan dapat diakses melalui browser pada alamat:
`http://127.0.0.1:8000` (atau `localhost:8000`)

---

## Informasi Akun Petugas Default

Untuk masuk ke dalam sistem, gunakan kredensial berikut:

- **Username**: `admin`
- **Password**: `password`

---

## Struktur Database
Sistem menggunakan relasi database terstruktur:
* **users**: data login petugas perpustakaan.
* **books**: data inventaris buku fisik individual (eksemplar).
* **borrowers**: data anggota peminjam (siswa).
* **borrowings**: catatan transaksi peminjaman, tanggal jatuh tempo, tanggal kembali, dan kondisi buku saat dikembalikan.
