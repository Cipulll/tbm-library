<?php

namespace Tests\Unit;

use App\Models\Book;
use App\Models\BookCopy;
use App\Services\BarcodeQrService;
use Tests\TestCase;

class BarcodeQrServiceTest extends TestCase
{
    private function copy(): BookCopy
    {
        $book = new Book(['kode_buku' => 'BK-2026-000001', 'judul' => 'Contoh']);
        $copy = new BookCopy([
            'kode_buku_copy' => 'BK-2026-000001-01',
            'nomor_inventaris' => 'INV-2026-000001',
        ]);
        $copy->id = 1;
        $copy->setRelation('book', $book);

        return $copy;
    }

    public function test_barcode_and_qr_data_uris_are_real_svg_graphics(): void
    {
        foreach ([BarcodeQrService::barcodeDataUri($this->copy()), BarcodeQrService::qrDataUri($this->copy())] as $uri) {
            $this->assertStringStartsWith('data:image/svg+xml;base64,', $uri);
            $svg = base64_decode(substr($uri, strlen('data:image/svg+xml;base64,')));
            $this->assertStringContainsString('<svg', $svg);
        }
    }

    public function test_label_view_renders_barcode_and_qr_graphics(): void
    {
        $copy = $this->copy();
        $copy->book->setRelation('genre', null);
        $copy->book->setRelation('rack', null);

        $html = view('books.print_barcode', [
            'copies' => collect([$copy]),
            'size' => '70x35',
            'format' => 'html',
        ])->render();

        // Barcode + QR tampil sebagai grafis, bukan hanya teks kode.
        $this->assertSame(2, substr_count($html, 'data:image/svg+xml;base64,'));
        $this->assertStringContainsString('BK-2026-000001-01', $html);
    }
}
