# Dokumentasi Struktur Project

Aplikasi Sistem Informasi Perpustakaan Sekolah ini dikembangkan dengan mengikuti standar arsitektur MVC (Model-View-Controller) Laravel yang teratur dan aman. Berikut adalah bagan struktur folder utama dan deskripsi fungsional dari masing-masing komponen.

---

## 1. Arsitektur Folder & Berkas Penting

```plaintext
app/
├── Exports/
│   └── GenericExport.php          # Exporter universal untuk Excel
├── Http/
│   ├── Controllers/
│   │   ├── ActivityLogController.php # Audit log aksi petugas
│   │   ├── AuthController.php        # Autentikasi Admin/Petugas
│   │   ├── BackupController.php      # Backup & Restore database
│   │   ├── BookController.php        # CRUD Buku & cetak QR Code
│   │   ├── BorrowingController.php   # Transaksi Peminjaman (multi-item)
│   │   ├── DashboardController.php   # Visualisasi data KPI & Chart.js
│   │   ├── GenreController.php       # CRUD Genre
│   │   ├── ImportExportController.php# Upload handler Excel import
│   │   ├── MemberController.php      # CRUD Anggota & Cetak Kartu
│   │   ├── RackController.php        # CRUD Rak
│   │   ├── ReportController.php      # Generator report (PDF & Excel)
│   │   ├── ReturnController.php      # Transaksi Pengembalian (QR scan denda)
│   │   ├── SettingController.php     # Pengaturan denda
│   │   └── UserController.php        # Kelola akun Petugas
│   ├── Middleware/
│   │   └── RoleMiddleware.php        # Otorisasi role (Admin/Petugas)
├── Imports/
│   ├── BooksImport.php            # Parser Excel katalog buku
│   └── MembersImport.php          # Parser Excel anggota
├── Models/
│   ├── ActivityLog.php            # Log audit
│   ├── Book.php                   # Model catalog buku
│   ├── BookCopy.php               # Model fisik eksemplar
│   ├── BookReturn.php             # Model transaksi pengembalian
│   ├── Borrowing.php              # Model header peminjaman
│   ├── BorrowingDetail.php        # Model detil item peminjaman
│   ├── Genre.php                  # Model genre buku
│   ├── Member.php                 # Model anggota
│   ├── Rack.php                   # Model rak buku
│   ├── Role.php                   # Model role
│   ├── Setting.php                # Model setelan denda
│   └── User.php                   # Model petugas
bootstrap/
└── app.php                        # Registrasi Middleware alias 'role'
database/
├── migrations/                    # File skema tabel database (terurut)
└── seeders/
    └── DatabaseSeeder.php         # Inisialisasi data master & dummy
resources/
└── views/
    ├── auth/                      # Template halaman login
    ├── backup/                    # UI Backup & Restore database
    ├── books/                     # UI CRUD Buku & layout QR Label
    ├── borrowings/                # UI Transaksi Peminjaman (scanner JS)
    ├── genres/                    # UI CRUD Genre (Modal)
    ├── layouts/                   # Master template layout & sidebar menu
    ├── logs/                      # UI Log Audit Aktivitas
    ├── members/                   # UI CRUD Anggota & Kartu Anggota
    ├── racks/                     # UI CRUD Rak (Modal)
    ├── reports/                   # UI Ekspor Laporan & template cetak PDF
    ├── settings/                  # UI Setelan denda
    └── users/                     # UI Kelola Petugas (Modal)
routes/
└── web.php                        # Deklarasi seluruh routing sirkulasi
```

---

## 2. Fitur Arsitektural Utama

### A. Middleware Otorisasi Hak Akses
Otorisasi ditangani secara dinamis melalui [RoleMiddleware](file:///c:/Users/ACER/Documents/coding/app/Http/Middleware/RoleMiddleware.php). Middleware ini didaftarkan di [bootstrap/app.php](file:///c:/Users/ACER/Documents/coding/bootstrap/app.php) dengan alias `role`. Rute-rute khusus administrator (seperti kelola petugas, setelan denda, log audit, backup & restore) dilindungi menggunakan `middleware('role:admin')`.

### B. Otomatisasi Stok Buku (`updateStock`)
Untuk menjamin konsistensi data antara status fisik eksemplar (`book_copies`) dengan statistik buku global, model [Book](file:///c:/Users/ACER/Documents/coding/app/Models/Book.php) menyediakan method helper `updateStock()`. Method ini dipanggil secara otomatis oleh `BorrowingController`, `ReturnController`, dan `BookController` setiap kali ada perubahan status eksemplar (dipinjam, dikembalikan, rusak, hilang) untuk mereset kolom `jumlah_eksemplar` dan `stok_tersedia`.

### C. Backup Native SQL Generator
Karena Windows XAMPP sering tidak memiliki path `mysqldump` terdaftar di environment OS, [BackupController](file:///c:/Users/ACER/Documents/coding/app/Http/Controllers/BackupController.php) menggunakan PHP native generator untuk membaca metadata skema database lewat query `SHOW CREATE TABLE` dan menyalin seluruh isi data baris ke file `.sql` mentah, yang nantinya dapat dieksekusi langsung ke engine PDO untuk proses restore yang andal.
