<?php

namespace App\Services;

use App\Models\BookCopy;
use Picqer\Barcode\BarcodeGeneratorSVG;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BarcodeQrService
{
    /**
     * Generate barcode (Code 128) and QR Code for a given BookCopy.
     * Stored as SVG files in public/uploads/barcodes and public/uploads/qrcodes.
     *
     * @param BookCopy $copy
     * @return array
     */
    public static function generateForCopy(BookCopy $copy): array
    {
        // 1. Ensure directories exist
        $barcodeDir = public_path('uploads/barcodes');
        $qrCodeDir = public_path('uploads/qrcodes');

        if (!file_exists($barcodeDir)) {
            mkdir($barcodeDir, 0755, true);
        }
        if (!file_exists($qrCodeDir)) {
            mkdir($qrCodeDir, 0755, true);
        }

        // 2. Generate Barcode (Code 128)
        // We load the book relation if missing
        $copy->loadMissing('book');
        
        // Barcode encodes the catalog Kode Buku as per instructions (Example: BK-2026-000001)
        $barcodeValue = $copy->book->kode_buku ?? $copy->kode_buku_copy; 
        $generator = new BarcodeGeneratorSVG();
        $barcodeSvg = $generator->getBarcode($barcodeValue, $generator::TYPE_CODE_128, 2, 45);

        $barcodeFileName = 'barcode_' . $copy->id . '.svg';
        $barcodePath = 'uploads/barcodes/' . $barcodeFileName;
        file_put_contents(public_path($barcodePath), $barcodeSvg);

        // 3. Generate QR Code
        // QR Code contains: Book ID (copy's ID), Kode Buku, Nomor Inventaris
        $qrContent = json_encode([
            'id' => $copy->id,
            'kode_buku' => $copy->book->kode_buku ?? '',
            'kode_buku_copy' => $copy->kode_buku_copy,
            'nomor_inventaris' => $copy->nomor_inventaris
        ]);
        
        $qrSvg = QrCode::size(200)
            ->margin(1)
            ->generate($qrContent);

        $qrFileName = 'qr_' . $copy->id . '.svg';
        $qrPath = 'uploads/qrcodes/' . $qrFileName;
        file_put_contents(public_path($qrPath), $qrSvg);

        return [
            'barcode_path' => $barcodePath,
            'qr_code_path' => $qrPath,
        ];
    }
}
