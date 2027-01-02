<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label Buku - TBM Bale Aksara</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 0;
        }

        .no-print-bar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .print-container {
            padding: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }

        /* 50x25 mm Label styling (Simplified spine label only) */
        .label-50x25 {
            width: 50mm;
            height: 25mm;
            border: 1px dashed #cbd5e1;
            background: #ffffff;
            padding: 1mm 1.5mm;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
            border-radius: 3px;
        }

        .label-50x25 .label-header {
            display: flex;
            align-items: center;
            gap: 1.5mm;
            border-bottom: 0.5px solid #cbd5e1;
            padding-bottom: 0.5mm;
            width: 100%;
        }

        .label-50x25 .label-header img {
            width: 6mm;
            height: 6mm;
            object-fit: contain;
        }

        .label-50x25 .label-header-text {
            line-height: 1.1;
            text-align: left;
        }

        .label-50x25 .label-title {
            font-size: 5.5pt;
            font-weight: 700;
            text-transform: uppercase;
            color: #0f172a;
        }

        .label-50x25 .label-subtitle {
            font-size: 4.8pt;
            font-weight: 700;
            color: #15803d;
        }

        .label-50x25 .label-body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
            padding-top: 0.5mm;
        }

        .label-50x25 .call-number-inline {
            font-size: 5.8pt;
            font-weight: 700;
            color: #0f172a;
            text-align: center;
            background: #f1f5f9;
            padding: 0.4mm 1mm;
            border-radius: 2px;
            border: 0.5px solid #cbd5e1;
            width: 100%;
            box-sizing: border-box;
            word-wrap: break-word;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.2;
        }

        /* 70x35 mm Label styling (2-in-1 Spine Label & Info Slip) */
        .label-70x35 {
            width: 70mm;
            height: 35mm;
            border: 1px dashed #cbd5e1;
            background: #ffffff;
            box-sizing: border-box;
            display: flex;
            flex-direction: row;
            overflow: hidden;
            border-radius: 4px;
        }

        .label-70x35 .spine-section {
            width: 25mm;
            height: 100%;
            padding: 1.2mm 1mm 1.5mm 1mm;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            text-align: center;
        }

        .label-70x35 .spine-logo-area {
            height: 6.5mm;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.5mm;
        }

        .label-70x35 .spine-logo-area img {
            height: 6mm;
            width: auto;
            object-fit: contain;
        }

        .label-70x35 .spine-box {
            width: 22.6mm;
            border: 1px solid #1e293b;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-sizing: border-box;
            border-radius: 3px;
            overflow: hidden;
            margin: 0.3mm 0;
        }

        .label-70x35 .spine-genre-header {
            font-size: 4.8pt;
            font-weight: 700;
            text-align: center;
            width: 100%;
            padding: 0.5mm 0.3mm;
            line-height: 1.15;
            color: #ffffff;
            text-transform: uppercase;
            word-wrap: break-word;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .label-70x35 .spine-code-row {
            font-size: 5.2pt;
            font-weight: 700;
            color: #0f172a;
            text-align: center;
            width: 100%;
            line-height: 1.2;
            padding: 0.4mm 0.3mm;
            word-wrap: break-word;
            box-sizing: border-box;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .label-70x35 .spine-code-row:not(:last-child) {
            border-bottom: 0.5px solid #e2e8f0;
        }

        .label-70x35 .spine-kkn-text {
            font-size: 4.2pt;
            font-weight: 700;
            color: #64748b;
            letter-spacing: 0.1px;
            text-transform: uppercase;
        }

        /* Divider line representing fold or cut line */
        .label-70x35 .divider-line {
            width: 0;
            border-left: 1.2px dashed #cbd5e1;
            height: 100%;
        }

        .label-70x35 .details-section {
            flex-grow: 1;
            height: 100%;
            padding: 2mm 2.5mm;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            background: #fafaf9; /* light warm background for details */
        }

        .label-70x35 .details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 0.5px solid #cbd5e1;
            padding-bottom: 0.5mm;
            width: 100%;
            line-height: 1;
        }

        .label-70x35 .tbm-name {
            font-size: 6.5pt;
            font-weight: 700;
            color: #0f172a;
            text-transform: uppercase;
        }

        .label-70x35 .kkn-tag {
            font-size: 4.8pt;
            font-weight: 700;
            color: #15803d;
            background: #e0f2fe;
            padding: 0.2mm 0.8mm;
            border-radius: 2px;
        }

        .label-70x35 .book-title-area {
            font-size: 7.5pt;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.25;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0.5mm 0;
            text-align: left;
        }

        .label-70x35 .meta-grid {
            width: 100%;
        }

        .label-70x35 .meta-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }

        .label-70x35 .meta-label {
            font-size: 5.5pt;
            color: #64748b;
            font-weight: 500;
            padding: 0;
            width: 12mm;
            text-align: left;
        }

        .label-70x35 .meta-value {
            font-size: 5.8pt;
            font-weight: 700;
            color: #334155;
            padding: 0;
            text-align: left;
        }

        /* Barcode & QR graphics on the label */
        .label-70x35 .spine-qr-img {
            width: 10mm;
            height: 10mm;
            margin-top: 1mm;
            display: block;
        }

        .label-70x35 .details-barcode {
            margin-top: 1mm;
            text-align: center;
            width: 100%;
        }

        .label-70x35 .details-barcode img {
            width: 100%;
            height: 7.5mm;
            display: block;
        }

        .label-70x35 .details-barcode-code {
            font-size: 5pt;
            font-weight: 700;
            letter-spacing: 0.4px;
            color: #0f172a;
            line-height: 1.1;
        }

        .label-50x25 .label-codes-row {
            display: flex;
            align-items: center;
            gap: 2mm;
            width: 100%;
            margin-top: 1mm;
        }

        .label-50x25 .label-barcode-img {
            flex: 1 1 auto;
            min-width: 0;
            height: 8mm;
            display: block;
        }

        .label-50x25 .label-qr-img {
            width: 9mm;
            height: 9mm;
            flex: 0 0 auto;
            display: block;
        }

        /* A4 Multi Label Layout */
        .a4-page {
            width: 210mm;
            min-height: 297mm;
            padding: 10mm 5mm;
            margin: 20px auto;
            background: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-auto-rows: 35mm;
            gap: 3mm 2.5mm;
            justify-items: center;
        }

        .a4-page .label-70x35 {
            border: 1px solid #cbd5e1 !important;
            margin: 0;
        }

        /* Print Media Settings */
        @media print {
            body {
                background-color: #ffffff;
                margin: 0;
            }

            .no-print-bar {
                display: none !important;
            }

            .print-container {
                padding: 0;
                gap: 0;
            }

            /* Single label print layout overrides */
            .label-50x25 {
                border: none;
                page-break-inside: avoid;
                page-break-after: always;
            }

            .label-70x35 {
                border: none;
                page-break-inside: avoid;
                page-break-after: always;
            }

            .a4-page {
                box-shadow: none;
                margin: 0;
                padding: 10mm 5mm;
                page-break-after: always;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    @php
        if (!function_exists('getLabelCodes')) {
            function getLabelCodes($copy) {
                // Genre utuh
                $genre = trim($copy->book->genre->nama_genre ?? 'GENRE');
                
                // Nama Penulis utuh
                $author = trim($copy->book->penulis ?? 'PENULIS');

                // Nomor Eksemplar
                $copyNo = 'c.' . intval($copy->nomor_eksemplar ?? 1);

                return [
                    'genre' => $genre,
                    'author' => $author,
                    'copy' => $copyNo
                ];
            }
        }

        if (!function_exists('getLabelCodeImages')) {
            function getLabelCodeImages($copy) {
                // Grafis barcode (kode eksemplar) & QR sungguhan sebagai
                // data URI SVG, tampil di pratinjau, cetak, maupun PDF.
                return [
                    'barcode' => \App\Services\BarcodeQrService::barcodeDataUri($copy),
                    'qr' => \App\Services\BarcodeQrService::qrDataUri($copy),
                ];
            }
        }

        // Warna tema seiras/seragam: Hijau Brand TBM Bale Aksara
        $themeColor = '#15803d';
    @endphp

    <!-- Controls Menu Bar (Hidden on print) -->
    <div class="no-print-bar d-flex justify-content-between align-items-center shadow-xs">
        <div>
            <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-print text-primary me-2"></i>Pratinjau Cetak Label Buku</h5>
            <span class="text-secondary small">Ukuran label: 
                <strong>
                    @if($size === '50x25') 50 x 25 mm @elseif($size === '70x35') 70 x 35 mm @else A4 Grid (70x35mm) @endif
                </strong>
            </span>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary px-4 rounded-3 fw-bold">
                <i class="fa-solid fa-print me-2"></i>Cetak Sekarang
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary rounded-3">
                <i class="fa-solid fa-xmark me-2"></i>Tutup
            </button>
        </div>
    </div>

    <!-- Print Content Area -->
    @if(isset($format) && $format === 'pdf')
        <!-- PDF rendering using table tags for proper layout structure (DOMPDF compatible) -->
        @if($size === 'A4')
            <table style="width: 100%; border-collapse: collapse; border: none; margin: 0 auto; font-family: sans-serif;">
                @foreach($copies->chunk(3) as $row)
                    <tr>
                        @foreach($row as $copy)
                            @php
                                $codes = getLabelCodes($copy);
                                $codeImages = getLabelCodeImages($copy);
                            @endphp
                            <td style="width: 33%; padding: 4px; border: none; vertical-align: top;">
                                <table style="width: 100%; border: 1px solid #cbd5e1; background: #ffffff; height: 120px; border-collapse: collapse;">
                                    <tr>
                                        <!-- Left Spine Section -->
                                        <td style="width: 86px; text-align: center; vertical-align: top; padding: 5px 3px;">
                                            <div style="height: 26px; margin-bottom: 2px;">
                                                @if(file_exists(public_path('images/logo_tbm.png')))
                                                    <img src="{{ public_path('images/logo_tbm.png') }}" style="height: 24px; object-fit: contain;">
                                                @endif
                                            </div>
                                            <table style="width: 100%; border: 1px solid #1e293b; border-collapse: collapse; text-align: center; font-size: 5.5pt; font-weight: bold; line-height: 1.25;">
                                                <tr><td style="padding: 1px; background: {{ $themeColor }}; color: #ffffff; text-transform: uppercase; font-size: 4.8pt; line-height: 1.1;">{{ $codes['genre'] }}</td></tr>
                                                <tr><td style="padding: 1px; border-bottom: 0.5px solid #cbd5e1; color: #0f172a; font-size: 5.2pt;">{{ $codes['author'] }}</td></tr>
                                                <tr><td style="padding: 1px; color: #0f172a; font-size: 5.2pt;">{{ $codes['copy'] }}</td></tr>
                                            </table>
                                            <img src="{{ $codeImages['qr'] }}" alt="QR Code {{ $copy->kode_buku_copy }}" style="width: 36px; height: 36px; margin-top: 3px;">
                                        </td>
                                        
                                        <!-- Divider border -->
                                        <td style="width: 1px; border-left: 1px dashed #cbd5e1; padding: 0;"></td>
                                        
                                        <!-- Right Detail Section -->
                                        <td style="vertical-align: top; padding: 6px 8px; background: #fafaf9;">
                                            <table style="width: 100%; border-collapse: collapse; border: none;">
                                                <tr>
                                                    <td style="font-size: 6.5pt; font-weight: bold; color: #0f172a; text-transform: uppercase;">TBM BALE AKSARA</td>
                                                    <td style="text-align: right;">
                                                        <span style="font-size: 4.8pt; font-weight: bold; color: #15803d; background: #e0f2fe; padding: 1px 4px; border-radius: 2px;">KKN 143</span>
                                                    </td>
                                                </tr>
                                            </table>
                                            <div style="font-size: 7.5pt; font-weight: bold; color: #1e293b; line-height: 1.25; height: 30px; overflow: hidden; margin-top: 4px; margin-bottom: 6px;">
                                                {{ $copy->book->judul }}
                                            </div>
                                            <table style="width: 100%; border-collapse: collapse; border: none; font-size: 5.8pt; color: #334155; line-height: 1.3;">
                                                <tr>
                                                    <td style="width: 35px; color: #64748b;">No.Inv:</td>
                                                    <td style="font-weight: bold;">{{ $copy->nomor_inventaris }}</td>
                                                </tr>
                                                <tr>
                                                    <td style="color: #64748b;">Lokasi:</td>
                                                    <td style="font-weight: bold;">{{ $copy->book->rack->nama_rak ?? 'Rak Utama' }}</td>
                                                </tr>
                                            </table>
                                            <div style="margin-top: 4px; text-align: center;">
                                                <img src="{{ $codeImages['barcode'] }}" alt="Barcode {{ $copy->kode_buku_copy }}" style="width: 100%; height: 26px;">
                                                <div style="font-size: 5pt; font-weight: bold; letter-spacing: 0.4px; color: #0f172a;">{{ $copy->kode_buku_copy }}</div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        @endforeach
                        @if(count($row) < 3)
                            @for($i = 0; $i < 3 - count($row); $i++)
                                <td style="width: 33%; border: none;"></td>
                            @endfor
                        @endif
                    </tr>
                @endforeach
            </table>
        @else
            <!-- Individual PDF format labels -->
            @foreach($copies as $copy)
                @php
                    $codes = getLabelCodes($copy);
                    $codeImages = getLabelCodeImages($copy);
                @endphp
                <div style="page-break-after: always; padding: 10px; font-family: sans-serif;">
                    @if($size === '50x25')
                        <table style="width: 100%; border: 1px solid #cbd5e1; padding: 4px; background: #ffffff; height: 85px; border-collapse: collapse;">
                            <tr>
                                <td style="border-bottom: 0.5px solid #cbd5e1; padding-bottom: 2px; vertical-align: middle;">
                                    <table style="width: 100%; border-collapse: collapse; border: none;">
                                        <tr>
                                            <td style="width: 24px; vertical-align: middle; padding: 0;">
                                                @if(file_exists(public_path('images/logo_tbm.png')))
                                                    <img src="{{ public_path('images/logo_tbm.png') }}" style="width: 20px; height: 20px; object-fit: contain;">
                                                @endif
                                            </td>
                                            <td style="padding-left: 3px; vertical-align: middle; text-align: left; line-height: 1;">
                                                <div style="font-size: 5.5pt; font-weight: bold; text-transform: uppercase; color: #0f172a;">TBM BALE AKSARA</div>
                                                <div style="font-size: 4.8pt; font-weight: bold; color: {{ $themeColor }};">KKN 143 UIN SAIZU</div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align: middle; text-align: center; padding-top: 4px;">
                                    <div style="font-size: 5.8pt; font-weight: bold; color: #0f172a; background: #f1f5f9; padding: 2px 4px; border: 0.5px solid #cbd5e1; display: inline-block; width: 100%; box-sizing: border-box; line-height: 1.2;">
                                        {{ $codes['genre'] }} / {{ $codes['author'] }} / {{ $codes['copy'] }}
                                    </div>
                                    <table style="width: 100%; border-collapse: collapse; border: none; margin-top: 4px;">
                                        <tr>
                                            <td style="vertical-align: middle; padding: 0;">
                                                <img src="{{ $codeImages['barcode'] }}" alt="Barcode {{ $copy->kode_buku_copy }}" style="width: 100%; height: 28px;">
                                            </td>
                                            <td style="width: 34px; vertical-align: middle; padding: 0 0 0 6px;">
                                                <img src="{{ $codeImages['qr'] }}" alt="QR Code {{ $copy->kode_buku_copy }}" style="width: 32px; height: 32px;">
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    @else
                        <table style="width: 100%; border: 1px solid #cbd5e1; background: #ffffff; height: 120px; border-collapse: collapse;">
                            <tr>
                                <!-- Left Spine Section -->
                                <td style="width: 86px; text-align: center; vertical-align: top; padding: 5px 3px;">
                                    <div style="height: 26px; margin-bottom: 2px;">
                                        @if(file_exists(public_path('images/logo_tbm.png')))
                                            <img src="{{ public_path('images/logo_tbm.png') }}" style="height: 24px; object-fit: contain;">
                                        @endif
                                    </div>
                                    <table style="width: 100%; border: 1px solid #1e293b; border-collapse: collapse; text-align: center; font-size: 5.5pt; font-weight: bold; line-height: 1.25;">
                                        <tr><td style="padding: 1px; background: {{ $themeColor }}; color: #ffffff; text-transform: uppercase; font-size: 4.8pt; line-height: 1.1;">{{ $codes['genre'] }}</td></tr>
                                        <tr><td style="padding: 1px; border-bottom: 0.5px solid #cbd5e1; color: #0f172a; font-size: 5.2pt;">{{ $codes['author'] }}</td></tr>
                                        <tr><td style="padding: 1px; color: #0f172a; font-size: 5.2pt;">{{ $codes['copy'] }}</td></tr>
                                    </table>
                                    <img src="{{ $codeImages['qr'] }}" alt="QR Code {{ $copy->kode_buku_copy }}" style="width: 36px; height: 36px; margin-top: 3px;">
                                </td>
                                
                                <!-- Divider border -->
                                <td style="width: 1px; border-left: 1px dashed #cbd5e1; padding: 0;"></td>
                                
                                <!-- Right Detail Section -->
                                <td style="vertical-align: top; padding: 6px 8px; background: #fafaf9;">
                                    <table style="width: 100%; border-collapse: collapse; border: none;">
                                        <tr>
                                            <td style="font-size: 6.5pt; font-weight: bold; color: #0f172a; text-transform: uppercase;">TBM BALE AKSARA</td>
                                            <td style="text-align: right;">
                                                <span style="font-size: 4.8pt; font-weight: bold; color: #15803d; background: #e0f2fe; padding: 1px 4px; border-radius: 2px;">KKN 143</span>
                                            </td>
                                        </tr>
                                    </table>
                                    <div style="font-size: 8.5pt; font-weight: 600; color: #1e293b; line-height: 1.2; height: 30px; overflow: hidden; margin-bottom: 4px; font-family: sans-serif;">
                                        {{ $copy->book->judul }}
                                    </div>
                                    <table style="width: 100%; border-collapse: collapse; border: none; font-size: 5.8pt; color: #64748b; line-height: 1.2;">
                                        <tr>
                                            <td style="width: 35px; color: #64748b;">No.Inv:</td>
                                            <td style="font-weight: bold;">{{ $copy->nomor_inventaris }}</td>
                                        </tr>
                                        <tr>
                                            <td style="color: #64748b;">Lokasi:</td>
                                            <td style="font-weight: bold;">{{ $copy->book->rack->nama_rak ?? 'Rak Utama' }}</td>
                                        </tr>
                                    </table>
                                    <div style="margin-top: 4px; text-align: center;">
                                        <img src="{{ $codeImages['barcode'] }}" alt="Barcode {{ $copy->kode_buku_copy }}" style="width: 100%; height: 26px;">
                                        <div style="font-size: 5pt; font-weight: bold; letter-spacing: 0.4px; color: #0f172a;">{{ $copy->kode_buku_copy }}</div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    @endif
                </div>
            @endforeach
        @endif
    @else
        <!-- Individual / Web A4 Grid Layout -->
        @if($size === 'A4')
            <!-- A4 Page Layout (Multiple columns grid) -->
            @php
                $chunks = $copies->chunk(24); // 3 columns * 8 rows = 24 labels per page
            @endphp

            @foreach($chunks as $chunk)
                <div class="a4-page">
                    @foreach($chunk as $copy)
                        @php
                            $codes = getLabelCodes($copy);
                            $codeImages = getLabelCodeImages($copy);
                        @endphp
                        <div class="label-70x35">
                            <!-- Left: Spine Label -->
                            <div class="spine-section">
                                <div class="spine-logo-area">
                                    <img src="{{ asset('images/logo_tbm.png') }}" alt="Logo">
                                </div>
                                <div class="spine-box">
                                    <div class="spine-genre-header" style="background: {{ $themeColor }};">{{ $codes['genre'] }}</div>
                                    <div class="spine-code-row">{{ $codes['author'] }}</div>
                                    <div class="spine-code-row">{{ $codes['copy'] }}</div>
                                </div>
                                <img class="spine-qr-img" src="{{ $codeImages['qr'] }}" alt="QR Code {{ $copy->kode_buku_copy }}">
                            </div>
                            
                            <!-- Dashed cut fold divider -->
                            <div class="divider-line"></div>
                            
                            <!-- Right: Book Pocket Slip -->
                            <div class="details-section">
                                <div class="details-header">
                                    <span class="tbm-name">TBM BALE AKSARA</span>
                                    <span class="kkn-tag">KKN 143</span>
                                </div>
                                <div class="book-title-area">
                                    {{ $copy->book->judul }}
                                </div>
                                <div class="meta-grid">
                                    <table class="meta-table">
                                        <tr>
                                            <td class="meta-label">No.Inv:</td>
                                            <td class="meta-value">{{ $copy->nomor_inventaris }}</td>
                                        </tr>
                                        <tr>
                                            <td class="meta-label">Lokasi:</td>
                                            <td class="meta-value">{{ $copy->book->rack->nama_rak ?? 'Rak Utama' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="details-barcode">
                                    <img src="{{ $codeImages['barcode'] }}" alt="Barcode {{ $copy->kode_buku_copy }}">
                                    <div class="details-barcode-code">{{ $copy->kode_buku_copy }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        @else
            <!-- Individual Labels Flow (Often for dedicated roll label printers) -->
            <div class="print-container">
                @foreach($copies as $copy)
                    @php
                        $codes = getLabelCodes($copy);
                        $codeImages = getLabelCodeImages($copy);
                    @endphp
                    @if($size === '50x25')
                        <div class="label-50x25">
                            <div class="label-header">
                                <img src="{{ asset('images/logo_tbm.png') }}" alt="Logo TBM">
                                <div class="label-header-text">
                                    <div class="label-title">TBM Bale Aksara</div>
                                    <div class="label-subtitle" style="color: {{ $themeColor }} !important;">KKN 143 UIN</div>
                                </div>
                            </div>
                            <div class="label-body">
                                <div class="call-number-inline">
                                    {{ $codes['genre'] }} / {{ $codes['author'] }} / {{ $codes['copy'] }}
                                </div>
                                <div class="label-codes-row">
                                    <img class="label-barcode-img" src="{{ $codeImages['barcode'] }}" alt="Barcode {{ $copy->kode_buku_copy }}">
                                    <img class="label-qr-img" src="{{ $codeImages['qr'] }}" alt="QR Code {{ $copy->kode_buku_copy }}">
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="label-70x35">
                            <!-- Left: Spine Label -->
                            <div class="spine-section">
                                <div class="spine-logo-area">
                                    <img src="{{ asset('images/logo_tbm.png') }}" alt="Logo">
                                </div>
                                <div class="spine-box">
                                    <div class="spine-genre-header" style="background: {{ $themeColor }};">{{ $codes['genre'] }}</div>
                                    <div class="spine-code-row">{{ $codes['author'] }}</div>
                                    <div class="spine-code-row">{{ $codes['copy'] }}</div>
                                </div>
                                <img class="spine-qr-img" src="{{ $codeImages['qr'] }}" alt="QR Code {{ $copy->kode_buku_copy }}">
                            </div>
                            
                            <!-- Dashed cut fold divider -->
                            <div class="divider-line"></div>
                            
                            <!-- Right: Book Pocket Slip -->
                            <div class="details-section">
                                <div class="details-header">
                                    <span class="tbm-name">TBM BALE AKSARA</span>
                                    <span class="kkn-tag">KKN 143</span>
                                </div>
                                <div class="book-title-area">
                                    {{ $copy->book->judul }}
                                </div>
                                <div class="meta-grid">
                                    <table class="meta-table">
                                        <tr>
                                            <td class="meta-label">No.Inv:</td>
                                            <td class="meta-value">{{ $copy->nomor_inventaris }}</td>
                                        </tr>
                                        <tr>
                                            <td class="meta-label">Lokasi:</td>
                                            <td class="meta-value">{{ $copy->book->rack->nama_rak ?? 'Rak Utama' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="details-barcode">
                                    <img src="{{ $codeImages['barcode'] }}" alt="Barcode {{ $copy->kode_buku_copy }}">
                                    <div class="details-barcode-code">{{ $copy->kode_buku_copy }}</div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    @endif

</body>
</html>
