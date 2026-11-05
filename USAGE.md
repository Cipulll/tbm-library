# Panduan Penggunaan Sistem Informasi Perpustakaan Sekolah

Dokumen ini menjelaskan alur kerja operasional dan petunjuk penggunaan fitur-fitur Sistem Informasi Perpustakaan Sekolah.

---

## 1. Alur Masuk Sistem (Login)
1. Akses `http://localhost:8000` untuk membuka landing page publik. Katalog dapat dilihat tanpa login; pilih **Login Petugas** untuk masuk ke panel pengelolaan.
2. Masukkan **Username** dan **Password** petugas.
3. Klik tombol **Masuk Ke Dashboard**. Jika ingin tetap masuk tanpa log out otomatis saat browser ditutup, centang opsi **Ingat Saya**.

---

## 2. Dashboard Statistik
Dashboard petugas menampilkan informasi TBM, akses cepat peminjaman/pengembalian, serta pengingat eksemplar yang sudah terlambat atau jatuh tempo dalam dua hari.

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
- Halaman detail anggota menampilkan riwayat item pinjaman, tanggal kembali, kondisi, dan denda yang tercatat. Akumulasi denda bukan status pembayaran.

### D. Katalog publik
- Pengunjung membuka menu **Katalog Buku** tanpa akun petugas.
- Cari berdasarkan judul, penulis, penerbit, ISBN atau genre; filter genre dan ketersediaan juga tersedia.
- Detail buku menunjukkan metadata, lokasi rak, sinopsis, dan jumlah salinan yang statusnya tersedia.

---

## 4. Cetak & Unduh QR Code Eksemplar
Setiap eksemplar buku memiliki nomor inventaris unik dengan format QR Code.
1. Masuk ke menu **Buku** lalu klik tombol **Detail (Ikon Mata)** pada salah satu judul buku.
2. Di tabel daftar eksemplar, Anda dapat:
   - Mengubah status fisik eksemplar (Tersedia, Rusak, Hilang, Perbaikan).
   - Mengunduh QR Code sebagai file SVG (`Save`).
   - Mencetak label QR Code eksemplar secara tunggal (`Print`).
   - Centang beberapa eksemplar dan klik **Cetak QR Terpilih** untuk mencetak label secara massal sekaligus.

---

## 5. Alur Transaksi Sirkulasi

### A. Transaksi Peminjaman (Multi-Item Checkout)
Sistem mendukung peminjaman beberapa buku dalam satu transaksi:
1. Masuk ke menu **Peminjaman** -> klik **Peminjaman Baru**.
2. Pilih anggota yang akan meminjam (bisa dicari manual atau dengan men-scan kartu anggota menggunakan kamera/USB reader).
3. Masukkan buku ke keranjang belanja dengan cara:
   - Memilih judul eksemplar dari select dropdown lalu klik **Pilih**.
   - Men-scan QR code label buku menggunakan kamera laptop/HP.
   - Mengarahkan scanner USB ke barcode eksemplar buku.
4. Klik **Proses Peminjaman** untuk menyimpan transaksi.
5. Admin dapat mengatur batas buku yang belum dikembalikan dan lama pinjam maksimal di **Pengaturan** (nilai awal: 3 buku dan 7 hari). Sistem memvalidasi batas ini saat menyimpan transaksi.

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
Sistem menyediakan 11 jenis dokumen laporan.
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
