<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Genre;
use App\Models\Rack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_filters_by_actual_copy_availability_and_shows_book_details(): void
    {
        $genre = Genre::create(['nama_genre' => 'Fiksi', 'warna_label' => '#2563eb']);
        $rack = Rack::create(['kode_rak' => 'RAK-01', 'nama_rak' => 'Rak Fiksi', 'lokasi' => 'Ruang Baca']);
        $availableBook = $this->createBook($genre, $rack, 'Buku Tersedia', 'ISBN-1');
        $unavailableBook = $this->createBook($genre, $rack, 'Buku Dipinjam', 'ISBN-2');

        BookCopy::create([
            'book_id' => $availableBook->id,
            'nomor_eksemplar' => '01',
            'kode_buku_copy' => 'BK-2026-000001-01',
            'nomor_inventaris' => 'INV-2026-000001',
            'status' => 'Tersedia',
        ]);
        BookCopy::create([
            'book_id' => $unavailableBook->id,
            'nomor_eksemplar' => '01',
            'kode_buku_copy' => 'BK-2026-000002-01',
            'nomor_inventaris' => 'INV-2026-000002',
            'status' => 'Dipinjam',
        ]);

        $this->get(route('catalog.index', ['tersedia' => 1]))
            ->assertOk()
            ->assertSee('Buku Tersedia')
            ->assertDontSee('Buku Dipinjam');

        $this->get(route('catalog.show', $availableBook))
            ->assertOk()
            ->assertSee('Rak Fiksi')
            ->assertSee('1 tersedia');
    }

    private function createBook(Genre $genre, Rack $rack, string $title, string $isbn): Book
    {
        return Book::create([
            'kode_buku' => 'BK-2026-'.str_pad((string) $genre->books()->count() + 1, 6, '0', STR_PAD_LEFT),
            'isbn' => $isbn,
            'judul' => $title,
            'penulis' => 'Penulis',
            'penerbit' => 'Penerbit',
            'tahun_terbit' => 2024,
            'genre_id' => $genre->id,
            'rack_id' => $rack->id,
            'bahasa' => 'Indonesia',
            'jumlah_halaman' => 100,
        ]);
    }
}
