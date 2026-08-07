<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Genre;
use App\Models\Rack;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BooksImport implements ToModel, WithHeadingRow
{
    protected $importedCount = 0;

    public function model(array $row)
    {
        // Skip if title or ISBN is empty
        if (empty($row['judul']) || empty($row['isbn'])) {
            return null;
        }

        // Check if book with same ISBN already exists
        if (Book::where('isbn', $row['isbn'])->exists()) {
            return null;
        }

        // Find or create Genre
        $genreName = $row['genre'] ?? 'Umum';
        $genre = Genre::firstOrCreate(
            ['nama_genre' => $genreName],
            ['warna_label' => '#2563eb', 'deskripsi' => 'Dibuat otomatis via Import']
        );

        // Find or create Rak
        $rackCode = $row['kode_rak'] ?? 'RAK-001';
        $rack = Rack::firstOrCreate(
            ['kode_rak' => $rackCode],
            ['nama_rak' => $row['nama_rak'] ?? 'Rak Default', 'lokasi' => $row['lokasi_rak'] ?? 'Lantai 1']
        );

        // Auto-generate Kode Buku if not provided
        $kodeBuku = $row['kode_buku'] ?? null;
        if (empty($kodeBuku)) {
            $latestBook = Book::withTrashed()->orderBy('id', 'desc')->first();
            $nextNum = $latestBook ? ((int)substr($latestBook->kode_buku, 8)) + 1 : 1;
            $kodeBuku = 'BK-' . date('Y') . '-' . str_pad($nextNum, 6, '0', STR_PAD_LEFT);
        }

        // Check if book with same ISBN or same Kode Buku already exists
        if (Book::where('isbn', $row['isbn'])->exists() || Book::where('kode_buku', $kodeBuku)->exists()) {
            return null;
        }

        $qty = (int)($row['jumlah_eksemplar'] ?? 1);

        $book = Book::create([
            'kode_buku' => $kodeBuku,
            'isbn' => $row['isbn'],
            'judul' => $row['judul'],
            'penulis' => $row['penulis'] ?? 'Penulis Anonim',
            'penerbit' => $row['penerbit'] ?? 'Penerbit Umum',
            'tahun_terbit' => (int)($row['tahun_terbit'] ?? date('Y')),
            'genre_id' => $genre->id,
            'rack_id' => $rack->id,
            'bahasa' => $row['bahasa'] ?? 'Indonesia',
            'jumlah_halaman' => (int)($row['jumlah_halaman'] ?? 100),
            'jumlah_eksemplar' => $qty,
            'stok_tersedia' => $qty,
            'cover_buku' => null,
            'deskripsi' => $row['deskripsi'] ?? null,
        ]);

        // Generate copies
        $latestCopy = BookCopy::withTrashed()->orderBy('id', 'desc')->first();
        $nextCopyNum = $latestCopy ? ((int)substr($latestCopy->nomor_inventaris, 9)) + 1 : 1;

        for ($c = 1; $c <= $qty; $c++) {
            $copyNoStr = str_pad($c, 2, '0', STR_PAD_LEFT);
            $kodeCopy = $kodeBuku . '-' . $copyNoStr;
            
            $invNo = $row['nomor_inventaris'] ?? null;
            if (empty($invNo)) {
                $invNo = 'INV-' . date('Y') . '-' . str_pad($nextCopyNum + $c - 1, 6, '0', STR_PAD_LEFT);
            }

            $copy = BookCopy::create([
                'book_id' => $book->id,
                'nomor_eksemplar' => $copyNoStr,
                'kode_buku_copy' => $kodeCopy,
                'nomor_inventaris' => $invNo,
                'status' => 'Tersedia',
                'kondisi' => 'Sangat Baik',
            ]);

            $paths = \App\Services\BarcodeQrService::generateForCopy($copy);
            $copy->update($paths);
        }

        $this->importedCount++;
        return $book;
    }

    public function getImportedCount()
    {
        return $this->importedCount;
    }
}
