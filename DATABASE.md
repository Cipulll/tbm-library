# Dokumentasi Database & Hubungan Relasi

Sistem Informasi TBM Bale Aksara menggunakan database relasional MySQL. `books` menyimpan data judul, sedangkan setiap unit fisik disimpan sebagai satu baris `book_copies`. Ketersediaan katalog dihitung dari eksemplar berstatus `Tersedia`; kolom jumlah pada `books` merupakan ringkasan operasional yang diperbarui saat inventaris berubah.

---

## 1. Skema Tabel Database

### A. Tabel `roles`
Menampung data jenis akun/hak akses dalam sistem.
- `id` (BigInt, PK)
- `nama` (String: Administrator, Petugas)
- `slug` (String, Unique: admin, petugas)
- `created_at` & `updated_at`

### B. Tabel `users`
Menampung akun login administrator dan petugas sirkulasi.
- `id` (BigInt, PK)
- `role_id` (BigInt, FK ke `roles.id`)
- `nama` (String)
- `username` (String, Unique)
- `password` (String)
- `remember_token` (String, Nullable)
- `created_at`, `updated_at`, `deleted_at` (Soft Delete)

### C. Tabel `genres`
Kategori/genre buku.
- `id` (BigInt, PK)
- `nama_genre` (String, Unique)
- `deskripsi` (Text, Nullable)
- `warna_label` (String: Kode Hex, default `#2563eb`)
- `created_at`, `updated_at`, `deleted_at` (Soft Delete)

### D. Tabel `racks`
Lokasi penempatan rak fisik buku.
- `id` (BigInt, PK)
- `kode_rak` (String, Unique)
- `nama_rak` (String)
- `lokasi` (String)
- `keterangan` (Text, Nullable)
- `created_at`, `updated_at`, `deleted_at` (Soft Delete)

### E. Tabel `books`
Katalog induk buku (Master Data).
- `id` (BigInt, PK)
- `genre_id` (BigInt, FK ke `genres.id`)
- `rack_id` (BigInt, FK ke `racks.id`)
- `kode_buku` (String, Unique: Format `BK-YYYY-XXXXXX`)
- `isbn` (String, Unique)
- `judul` (String)
- `penulis` (String)
- `penerbit` (String)
- `tahun_terbit` (Integer)
- `bahasa` (String, default `Indonesia`)
- `jumlah_halaman` (Integer)
- `jumlah_eksemplar` (Integer, default `0`)
- `stok_tersedia` (Integer, default `0`)
- `cover_buku` (String, Nullable)
- `deskripsi` (Text, Nullable)
- `created_at`, `updated_at`, `deleted_at` (Soft Delete)

### F. Tabel `book_copies`
Unit eksemplar fisik buku. Satu baris mewakili satu buku fisik di perpustakaan.
- `id` (BigInt, PK)
- `book_id` (BigInt, FK ke `books.id` - Cascade on delete)
- `kode_buku_copy` (String, Unique: Format `BK-YYYY-XXXXXX-YY`)
- `nomor_inventaris` (String, Unique)
- `nomor_eksemplar` (String)
- `status` (Enum: `Tersedia`, `Dipinjam`, `Rusak`, `Hilang`, `Perbaikan`)
- `kondisi` (String, default `Sangat Baik`)
- `barcode_path`, `qr_code_path` (String, Nullable)
- `created_at`, `updated_at`, `deleted_at` (Soft Delete)

### G. Tabel `members`
Data anggota perpustakaan yang dapat meminjam buku.
- `id` (BigInt, PK)
- `nomor_anggota` (String, Unique: Format `MBR-YYYY-XXXXXX`)
- `nama` (String)
- `jenis_kelamin` (Enum: `Laki-laki`, `Perempuan`)
- `kelas` (String, Nullable)
- `nomor_hp` (String)
- `alamat` (Text)
- `foto` (String, Nullable)
- `status` (Enum: `Aktif`, `Nonaktif`, default `Aktif`)
- `created_at`, `updated_at`, `deleted_at` (Soft Delete)

### H. Tabel `borrowings`
Header transaksi peminjaman (mencakup data peminjam dan penanggung jawab).
- `id` (BigInt, PK)
- `member_id` (BigInt, FK ke `members.id`)
- `user_id` (BigInt, FK ke `users.id`)
- `tanggal_pinjam` (Date)
- `tanggal_jatuh_tempo` (Date)
- `status` (Enum: `Dipinjam`, `Selesai`, `Terlambat`, default `Dipinjam`)
- `catatan` (Text, Nullable)
- `created_at`, `updated_at`, `deleted_at` (Soft Delete)

### I. Tabel `borrowing_details`
Detail item buku yang dipinjam dalam satu nomor transaksi peminjaman (mendukung multi-item).
- `id` (BigInt, PK)
- `borrowing_id` (BigInt, FK ke `borrowings.id` - Cascade on delete)
- `book_copy_id` (BigInt, FK ke `book_copies.id`)
- `status` (Enum: `Dipinjam`, `Kembali`, `Terlambat`, default `Dipinjam`)
- `created_at` & `updated_at`

### J. Tabel `returns`
Data transaksi pengembalian per item buku.
- `id` (BigInt, PK)
- `borrowing_id` (BigInt, FK ke `borrowings.id`)
- `book_copy_id` (BigInt, FK ke `book_copies.id`)
- `user_id` (BigInt, FK ke `users.id`)
- `tanggal_kembali` (Date)
- `kondisi_buku` (String; nilai yang digunakan: `Baik`, `Sangat Baik`, `Rusak`, `Rusak Ringan`, `Rusak Berat`, `Hilang`)
- `denda` (Decimal: 10,2, default `0.00`)
- `catatan` (Text, Nullable)
- `created_at` & `updated_at`

### K. Tabel `activity_logs`
Catatan audit aktivitas yang dilakukan oleh petugas sistem.
- `id` (BigInt, PK)
- `user_id` (BigInt, Nullable, FK ke `users.id`)
- `username` (String)
- `role` (String)
- `aktivitas` (String)
- `deskripsi` (Text, Nullable)
- `created_at` & `updated_at`

### L. Tabel `settings`
Menyimpan setelan operasional aplikasi (Key-Value pair).
- `id` (BigInt, PK)
- `key` (String, Unique)
- `value` (Text, Nullable)
- `created_at` & `updated_at`

Kebijakan peminjaman tersimpan sebagai key-value pada tabel ini:
- `maks_buku_pinjam` (default `3`, dibatasi 1–50 buku aktif per anggota)
- `lama_pinjam_hari` (default `7`, maksimal 90 hari per transaksi)
- `denda_aktif` (default `1`) dan `denda_nominal` (default `2000` per hari)

Nilai kebijakan divalidasi saat transaksi peminjaman dibuat. Pengingat keterlambatan dan jatuh tempo dihitung dari tanggal jatuh tempo serta detail peminjaman yang masih berstatus `Dipinjam`.

---

## 2. Diagram Hubungan Antar Tabel (Entity Relationships)

```mermaid
erDiagram
    ROLES ||--o{ USERS : "has role"
    USERS ||--o{ BORROWINGS : "records"
    USERS ||--o{ RETURNS : "processes"
    USERS ||--o{ ACTIVITY_LOGS : "causes"
    GENRES ||--o{ BOOKS : "classifies"
    RACKS ||--o{ BOOKS : "stores"
    BOOKS ||--o{ BOOK_COPIES : "duplicates"
    MEMBERS ||--o{ BORROWINGS : "borrows"
    BORROWINGS ||--o{ BORROWING_DETAILS : "contains"
    BOOK_COPIES ||--o{ BORROWING_DETAILS : "leased in"
    BOOK_COPIES ||--o{ RETURNS : "restored"
    BORROWINGS ||--o{ RETURNS : "settled"
```
