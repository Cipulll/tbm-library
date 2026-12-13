<?php

namespace App\Services;

use App\Models\BookCopy;
use Picqer\Barcode\BarcodeGeneratorSVG;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BarcodeQrService
{
    /**
     * Barcode/QR images are generated on the fly by routes
     * (copies.barcode / copies.qr) so nothing is written to disk;
     * the deployment filesystem is read-only.
     */
    public static function generateForCopy(BookCopy $copy): array
    {
        return [
            'barcode_path' => 'copies/'.$copy->id.'/barcode.svg',
            'qr_code_path' => 'copies/'.$copy->id.'/qr.svg',
        ];
    }

    public static function barcodeSvg(BookCopy $copy): string
    {
        $copy->loadMissing('book');
        $barcodeValue = $copy->book->kode_buku ?? $copy->kode_buku_copy;
        $generator = new BarcodeGeneratorSVG;

        return $generator->getBarcode($barcodeValue, $generator::TYPE_CODE_128, 2, 45);
    }

    public static function qrSvg(BookCopy $copy): string
    {
        $copy->loadMissing('book');
        $qrContent = json_encode([
            'id' => $copy->id,
            'kode_buku' => $copy->book->kode_buku ?? '',
            'kode_buku_copy' => $copy->kode_buku_copy,
            'nomor_inventaris' => $copy->nomor_inventaris,
        ]);

        return QrCode::size(200)->margin(1)->generate($qrContent);
    }
}
