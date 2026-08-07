<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Code - {{ $copy->kode_buku_copy }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #ffffff;
        }
        .print-card {
            border: 2px solid #000000;
            padding: 20px;
            width: 320px;
            text-align: center;
            background: #ffffff;
            border-radius: 8px;
            box-sizing: border-box;
        }
        .title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 2px;
            text-transform: uppercase;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .author {
            font-size: 11px;
            margin-bottom: 12px;
            color: #555555;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .qr-box {
            margin: 10px 0;
        }
        .code {
            font-size: 12px;
            font-weight: bold;
            margin-top: 8px;
            letter-spacing: 0.5px;
        }
        .inv {
            font-size: 11px;
            color: #444444;
            margin-top: 2px;
        }
        .footer {
            font-size: 10px;
            margin-top: 15px;
            border-top: 1px dashed #000000;
            padding-top: 8px;
            font-weight: bold;
        }
        @media print {
            body {
                background: none;
            }
            .print-card {
                border: 2px solid #000000;
                page-break-inside: avoid;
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
        }
    </style>
</head>
<body>

    <button class="btn-print no-print" onclick="window.print()">Cetak Label</button>

    <div class="print-card">
        <div class="title">{{ $copy->book->judul }}</div>
        <div class="author">By: {{ $copy->book->penulis }}</div>
        <div class="qr-box">
            {!! QrCode::size(150)->generate($qrContent) !!}
        </div>
        <div class="code">{{ $copy->kode_buku_copy }}</div>
        <div class="inv">INV: {{ $copy->nomor_inventaris }}</div>
        <div class="footer">PERPUSTAKAAN SEKOLAH</div>
    </div>

</body>
</html>
