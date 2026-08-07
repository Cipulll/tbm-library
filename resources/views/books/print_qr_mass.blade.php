<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Code Massal</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            padding: 20px;
            margin: 0;
            background-color: #ffffff;
        }
        .grid-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .print-card {
            border: 2px solid #000000;
            padding: 15px;
            text-align: center;
            background: #ffffff;
            border-radius: 8px;
            box-sizing: border-box;
            page-break-inside: avoid;
        }
        .title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 2px;
            text-transform: uppercase;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .author {
            font-size: 10px;
            margin-bottom: 8px;
            color: #555555;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .qr-box {
            margin: 5px 0;
        }
        .code {
            font-size: 11px;
            font-weight: bold;
            margin-top: 6px;
            letter-spacing: 0.5px;
        }
        .inv {
            font-size: 10px;
            color: #444444;
            margin-top: 2px;
        }
        .footer {
            font-size: 9px;
            margin-top: 10px;
            border-top: 1px dashed #000000;
            padding-top: 6px;
            font-weight: bold;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        .btn-print {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 8px 16px;
            background-color: #15803d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: Arial, sans-serif;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1000;
        }
    </style>
</head>
<body>

    <button class="btn-print no-print" onclick="window.print()">Cetak Semua Label</button>

    <div class="grid-container">
        @foreach($copies as $copy)
            <div class="print-card">
                <div class="title">{{ $copy->book->judul }}</div>
                <div class="author">By: {{ $copy->book->penulis }}</div>
                <div class="qr-box">
                    {!! QrCode::size(120)->generate(json_encode([
                        'id' => $copy->id,
                        'kode_buku_copy' => $copy->kode_buku_copy,
                        'nomor_inventaris' => $copy->nomor_inventaris
                    ])) !!}
                </div>
                <div class="code">{{ $copy->kode_buku_copy }}</div>
                <div class="inv">INV: {{ $copy->nomor_inventaris }}</div>
                <div class="footer">PERPUSTAKAAN SEKOLAH</div>
            </div>
        @endforeach
    </div>

</body>
</html>
