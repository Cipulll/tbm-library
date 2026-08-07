<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Genre;
use App\Models\Rack;
use App\Models\Member;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // 1. Seed Settings
        Setting::setVal('denda_aktif', '1');
        Setting::setVal('denda_nominal', '2000'); // Rp 2.000 per hari denda keterlambatan

        // 2. Seed Roles
        $adminRole = Role::create([
            'nama' => 'Administrator',
            'slug' => 'admin'
        ]);

        $petugasRole = Role::create([
            'nama' => 'Petugas Perpustakaan',
            'slug' => 'petugas'
        ]);

        // 3. Seed Users
        User::create([
            'nama' => 'Admin Utama',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        User::create([
            'nama' => 'Petugas Satu',
            'username' => 'petugas',
            'password' => Hash::make('password'),
            'role_id' => $petugasRole->id,
        ]);

        // 4. Seed Genres (min 10)
        $genresData = [
            ['nama_genre' => 'Novel & Fiksi', 'deskripsi' => 'Buku novel fiksi, romansa, fantasi, thriller.', 'warna_label' => '#2563eb'],
            ['nama_genre' => 'Sains & Teknologi', 'deskripsi' => 'Buku iptek, biologi, fisika, matematika.', 'warna_label' => '#10b981'],
            ['nama_genre' => 'Sejarah & Budaya', 'deskripsi' => 'Buku sejarah dunia, sejarah nusantara.', 'warna_label' => '#f59e0b'],
            ['nama_genre' => 'Komik & Manga', 'deskripsi' => 'Komik bergambar dan novel grafis.', 'warna_label' => '#ef4444'],
            ['nama_genre' => 'Agama & Filsafat', 'deskripsi' => 'Buku keagamaan dan kajian filsafat.', 'warna_label' => '#8b5cf6'],
            ['nama_genre' => 'Biografi & Otobiografi', 'deskripsi' => 'Kisah hidup tokoh-tokoh inspiratif.', 'warna_label' => '#ec4899'],
            ['nama_genre' => 'Komputer & IT', 'deskripsi' => 'Pemrograman, jaringan, database, dan AI.', 'warna_label' => '#06b6d4'],
            ['nama_genre' => 'Pendidikan & Sekolah', 'deskripsi' => 'Buku pelajaran, modul pembelajaran.', 'warna_label' => '#14b8a6'],
            ['nama_genre' => 'Ekonomi & Bisnis', 'deskripsi' => 'Kajian finansial, marketing, manajemen.', 'warna_label' => '#64748b'],
            ['nama_genre' => 'Seni & Desain', 'deskripsi' => 'Fotografi, arsitektur, seni lukis.', 'warna_label' => '#f97316'],
        ];

        $genres = [];
        foreach ($genresData as $g) {
            $genres[] = Genre::create($g);
        }

        // 5. Seed Racks (min 10)
        $racks = [];
        for ($i = 1; $i <= 10; $i++) {
            $racks[] = Rack::create([
                'kode_rak' => 'RAK-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama_rak' => 'Rak Utama ' . $i,
                'lokasi' => 'Lantai ' . ($i <= 5 ? '1' : '2') . ' - Baris ' . $i,
                'keterangan' => 'Kategori Buku Rak ' . $i
            ]);
        }

        // 6. Seed Members (min 50)
        $genders = ['Laki-laki', 'Perempuan'];
        for ($i = 1; $i <= 55; $i++) {
            $gender = $faker->randomElement($genders);
            $firstName = ($gender == 'Laki-laki') ? $faker->firstNameMale : $faker->firstNameFemale;
            $nama = $firstName . ' ' . $faker->lastName;
            $memberNo = 'MBR-2026-' . str_pad($i, 6, '0', STR_PAD_LEFT);

            Member::create([
                'nomor_anggota' => $memberNo,
                'nama' => $nama,
                'jenis_kelamin' => $gender,
                'kelas' => $faker->randomElement(['X IPA 1', 'X IPS 2', 'XI IPA 3', 'XI IPS 1', 'XII IPA 2', 'XII IPS 4']),
                'nomor_hp' => '08' . $faker->numerify('##########'),
                'alamat' => $faker->address,
                'foto' => null,
                'status' => 'Aktif',
            ]);
        }

        // 7. Seed Books (min 100) & copies
        $bookTitles = [
            'Laskar Pelangi', 'Bumi Manusia', 'Gadis Kretek', 'Pulang', 'Laut Bercerita', 'Cantik Itu Luka', 'Perahu Kertas', 'Ronggeng Dukuh Paruk', 'Supernova', 'Dilan 1990',
            'Filosofi Kopi', 'Negeri 5 Menara', 'Ayat-Ayat Cinta', 'Sang Pemimpi', 'Edensor', 'Maryam', 'Tenggelamnya Kapal Van der Wijck', 'Robohnya Surau Kami', 'Bumi', 'Bulan',
            'Matahari', 'Bintang', 'Ceros dan Batozar', 'Komet', 'Komet Minor', 'Selena', 'Nebula', 'Si Anak Kuat', 'Si Anak Spesial', 'Si Anak Pintar',
            'Madre', 'Critical Eleven', 'Antologi Rasa', 'Single', 'Koala Kumal', 'Manusia Setengah Salmon', 'Cinta Brontosaurus', 'Raditya Dika Marmut Merah Jambu', 'Kamis Malam', 'Dunia Sophie',
            'Sapiens', 'Homo Deus', '21 Lessons for the 21st Century', 'Atomic Habits', 'The Alpha Girl\'s Guide', 'Bicara Pancasila', 'Pengantar Pemrograman Python', 'Dasar Pemrograman Web', 'Belajar Laravel 12', 'Keamanan Jaringan Komputer',
            'Kalkulus Dasar', 'Fisika Kuantum', 'Biologi Molekuler', 'Sejarah Kemerdekaan Indonesia', 'Diplomasi Indonesia', 'Ekonomi Makro', 'Manajemen Keuangan', 'Psikologi Sosial', 'Sosiologi Modern', 'Seni Rupa Indonesia',
            'Kamis Mistis', 'Misteri Rumah Tua', 'Petualangan Detektif Cilik', 'Logika Matematika', 'Algoritma Pemrograman', 'Rekayasa Perangkat Lunak', 'Pengembangan Mobile App', 'Basis Data MySQL', 'Belajar Vue.js', 'Panduan CSS Modern',
            'Kreatif dengan Canva', 'Fotografi Pemula', 'Desain Grafis Profesional', 'Arsitektur Tropis', 'Kisah Hidup Soekarno', 'Bung Hatta Menjawab', 'Catatan Pinggir Goenawan Mohamad', 'Pujangga Baru', 'Sastra Klasik Indonesia', 'Bahasa Indonesia Efektif',
            'Kamus Lengkap Inggris-Indonesia', 'Filsafat Yunani Kuno', 'Astronomi Populer', 'Statistika Terapan', 'Metode Penelitian Kualitatif', 'Kewirausahaan Mandiri', 'Bisnis Digital', 'Internet of Things Dasar', 'Kecerdasan Buatan Pemula', 'Cybersecurity Praktis',
            'Cloud Computing Indonesia', 'Teori Musik Dasar', 'Panduan Menulis Kreatif', 'Public Speaking Efektif', 'Negosiasi Bisnis', 'Manajemen Konflik', 'Kepemimpinan Visioner', 'Psikologi Remaja', 'Gaya Hidup Sehat', 'Kuliner Nusantara'
        ];

        $authors = ['Andrea Hirata', 'Pramoedya Ananta Toer', 'Ratih Kumala', 'Leila S. Chudori', 'Tere Liye', 'Dee Lestari', 'Ika Natassa', 'Raditya Dika', 'Jostein Gaarder', 'Yuval Noah Harari', 'James Clear', 'Henry Manampiring', 'Prof. Dr. Ir. Hariadi', 'Dr. Budi Raharjo', 'Eko Kurniawan Khannedy'];
        $publishers = ['Gramedia Pustaka Utama', 'Bentang Pustaka', 'Republika', 'Mizan', 'Penerbit Erlangga', 'Informatika Bandung', 'GagasMedia', 'Elex Media Komputindo', 'Penerbit Haru', 'Falcon Publishing'];
        $languages = ['Indonesia', 'Inggris'];

        $globalCopyCount = 1;

        for ($i = 0; $i < 100; $i++) {
            $judul = isset($bookTitles[$i]) ? $bookTitles[$i] : $faker->sentence(3);
            $kodeBuku = 'BK-2026-' . str_pad($i + 1, 6, '0', STR_PAD_LEFT);
            $isbn = '978-' . $faker->numerify('#-###-#####-#');

            // Random copies between 1 and 4
            $numCopies = $faker->numberBetween(1, 4);

            $book = Book::create([
                'kode_buku' => $kodeBuku,
                'isbn' => $isbn,
                'judul' => $judul,
                'penulis' => $faker->randomElement($authors),
                'penerbit' => $faker->randomElement($publishers),
                'tahun_terbit' => $faker->numberBetween(2010, 2025),
                'genre_id' => $faker->randomElement($genres)->id,
                'rack_id' => $faker->randomElement($racks)->id,
                'bahasa' => $faker->randomElement($languages),
                'jumlah_halaman' => $faker->numberBetween(120, 650),
                'jumlah_eksemplar' => $numCopies,
                'stok_tersedia' => $numCopies,
            ]);

            // Create book copies
            for ($c = 1; $c <= $numCopies; $c++) {
                $copyNoStr = str_pad($c, 2, '0', STR_PAD_LEFT);
                $kodeCopy = $kodeBuku . '-' . $copyNoStr;
                $invNo = 'INV-2026-' . str_pad($globalCopyCount, 6, '0', STR_PAD_LEFT);
                
                $copy = BookCopy::create([
                    'book_id' => $book->id,
                    'nomor_eksemplar' => $copyNoStr,
                    'kode_buku_copy' => $kodeCopy,
                    'nomor_inventaris' => $invNo,
                    'status' => 'Tersedia',
                ]);

                $paths = \App\Services\BarcodeQrService::generateForCopy($copy);
                $copy->update($paths);

                $globalCopyCount++;
            }
        }
    }
}
