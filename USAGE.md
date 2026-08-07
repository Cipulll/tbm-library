# Panduan Penggunaan Sistem Informasi Perpustakaan Sekolah

Dokumen ini menjelaskan alur kerja operasional dan petunjuk penggunaan fitur-fitur Sistem Informasi Perpustakaan Sekolah.

---

## 1. Alur Masuk Sistem (Login)
1. Akses aplikasi melalui browser pada alamat `http://localhost:8000`. Anda akan diarahkan otomatis ke halaman login.
2. Masukkan **Username** dan **Password** petugas.
3. Klik tombol **Masuk Ke Dashboard**. Jika ingin tetap masuk tanpa log out otomatis saat browser ditutup, centang opsi **Ingat Saya**.

---

## 2. Dashboard Statistik
Dashboard menampilkan metrik realtime perpustakaan:
- **Metrik KPI:** Total judul buku, total eksemplar fisik di rak, jumlah anggota aktif, dan jumlah petugas terdaftar.
- **Kondisi Eksemplar:** Informasi jumlah unit buku berstatus Tersedia, Sedang Dipinjam, Rusak, Hilang, atau Sedang Diperbaiki.
- **Grafik Sirkulasi:** Tren naik-turun transaksi peminjaman & pengembalian per bulan menggunakan visualisasi Chart.js.
- **Distribusi Buku & Genre:** Diagram lingkaran status fisik eksemplar dan grafik batang genre terpopuler.
- **Log Petugas:** Audit trail log aktivitas petugas terbaru.

---

## 3. Pengelolaan Data Master (CRUD)
Menu pengelolaan data master terletak di sidebar navigasi.

### A. Genre & Rak Buku
- Ditampilkan dalam format tabel modern.
- Menambahkan atau mengubah data dilakukan melalui jendela **Modal Pop-up** tanpa memuat ulang halaman.
- Untuk genre, Anda dapat menentukan warna label kustom menggunakan color picker.

### B. Katalog Buku
- Menampilkan daftar judul buku dengan visualisasi gambar cover.
- Memiliki fitur pencarian global dan filter dinamis berdasarkan genre dan penempatan rak.
- Opsi **Import Excel** tersedia untuk mengunggah ratusan judul buku sekaligus menggunakan file spreadsheet.
- Halaman **Detail Buku** (`Detail`) menampilkan ringkasan sinopsis dan tabel **Daftar Eksemplar Fisik**.

### C. Kelola Anggota
- Pendaftaran anggota perpustakaan dilengkapi dengan upload foto profil.
- Memiliki fitur filter status keanggotaan (Aktif/Nonaktif).
- Memiliki fitur **Cetak Kartu Anggota** berukuran standar ID Card lengkap dengan cetakan QR Code personal.

---

## 4. Cetak & Unduh QR Code Eksemplar
Setiap eksemplar buku memiliki nomor inventaris unik dengan format QR Code.
1. Masuk ke menu **Buku** lalu klik tombol **Detail (Ikon Mata)** pada salah satu judul buku.
2. Di tabel daftar eksemplar, Anda dapat:
   - Mengubah status fisik eksemplar (Tersedia, Rusak, Hilang, Perbaikan).
   - Mengunduh QR Code dalam file gambar PNG (`Save`).
   - Mencetak label QR Code eksemplar secara tunggal (`Print`).
   - Centang beberapa eksemplar dan klik **Cetak QR Terpilih** untuk mencetak label secara massal sekaligus.

---

## 5. Alur Transaksi Sirkulasi

### A. Transaksi Peminjaman (Multi-Item Checkout)
Sistem mendukung peminjaman maksimal hingga beberapa buku dalam satu kali transaksi:
1. Masuk ke menu **Peminjaman** -> klik **Peminjaman Baru**.
2. Pilih anggota yang akan meminjam (bisa dicari manual atau dengan men-scan kartu anggota menggunakan kamera/USB reader).
3. Masukkan buku ke keranjang belanja dengan cara:
   - Memilih judul eksemplar dari select dropdown lalu klik **Pilih**.
   - Men-scan QR code label buku menggunakan kamera laptop/HP.
   - Mengarahkan scanner USB ke barcode eksemplar buku.
4. Klik **Proses Peminjaman** untuk menyimpan transaksi.

### B. Transaksi Pengembalian (Scan & Denda Otomatis)
Pengembalian diproses per item eksemplar buku menggunakan scanner:
1. Masuk ke menu **Pengembalian** -> klik **Pengembalian Baru**.
2. Arahkan kursor pada kolom scan, lalu tembak barcode buku dengan USB scanner atau klik **Aktifkan Kamera** untuk memindai QR Code buku.
3. Sistem akan mengirim request AJAX untuk memverifikasi data pinjaman aktif secara realtime.
4. Jika ditemukan, detail peminjaman akan muncul, beserta hitungan otomatis denda keterlambatan jika tanggal pengembalian melebihi batas jatuh tempo.
5. Pilih kondisi pengembalian buku (Baik, Rusak, atau Hilang). Jika rusak/hilang, status eksemplar di database otomatis ter-update dan stok katalog akan berkurang.
6. Klik **Proses Pengembalian**.

---

## 6. Laporan & Ekspor Dokumen
Sistem menyediakan 10 jenis dokumen laporan.
1. Masuk ke menu **Laporan**.
2. Pilih salah satu **Jenis Laporan**.
3. Jika laporan membutuhkan rentang waktu (seperti transaksi peminjaman/pengembalian), tentukan **Rentang Tanggal**.
4. Pilih format dokumen: **PDF** (untuk cetak dokumen fisik) atau **Excel** (untuk olah spreadsheet).
5. Klik **Ekspor Laporan**. Dokumen akan diunduh secara otomatis.

---

## 7. Pemeliharaan Sistem & Audit (Admin Only)

### A. Backup & Restore Database
1. Masuk ke menu **Backup & Restore**.
2. Klik **Buat Backup SQL Baru** untuk mencadangkan database. File SQL baru akan muncul di daftar tabel.
3. Klik tombol **Unduh** untuk mendownload file cadangan ke local drive Anda.
4. Klik tombol **Restore** untuk memulihkan database ke titik cadangan sebelumnya (seluruh tabel akan di-drop dan digantikan data lama).
5. Klik tombol **Hapus (Ikon Sampah)** untuk menghapus file backup dari server.

### B. Log Aktivitas
Halaman ini menampilkan log audit dari seluruh aksi operasional petugas di sistem (misalnya aksi menambah buku, login/logout, backup database, update setting) lengkap dengan detail waktu, pelaku, dan deskripsi kejadian.
