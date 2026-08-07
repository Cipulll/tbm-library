<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; margin: 0; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0 0 5px 0; color: #0c4a26; font-size: 20px; }
        .header p { margin: 0; color: #666; font-size: 11px; }
        .meta { margin-bottom: 15px; font-size: 10px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; color: #0c4a26; }
        tr:nth-child(even) { background-color: #fafafa; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge { padding: 3px 6px; border-radius: 4px; font-size: 9px; color: white; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <table style="width: 100%; border: none; margin-bottom: 0px;">
            <tr style="border: none; background: transparent;">
                <td style="width: 70px; border: none; padding: 0px; background: transparent;">
                    @if(file_exists(public_path('images/logo_tbm.png')))
                        <img src="{{ public_path('images/logo_tbm.png') }}" style="width: 60px; height: 60px;">
                    @endif
                </td>
                <td style="border: none; padding: 0px; text-align: left; background: transparent; padding-left: 10px;">
                    <h2 style="margin: 0; font-size: 16px; color: #0c4a26; text-transform: uppercase;">YAYASAN MADANIA UNIVERSAL NUSANTARA (MUN)</h2>
                    <h3 style="margin: 3px 0 0 0; font-size: 14px; color: #333; text-transform: uppercase;">TAMAN BACA MASYARAKAT (TBM) BALE AKSARA</h3>
                    <p style="margin: 3px 0 0 0; font-size: 9px; color: #666; font-style: italic;">Dusun Sukasirna RT/RW 005/003 Desa Bungur Raya, Kec. Langkaplancar, Kab. Pangandaran | Telp: 082295291118 | Email: tbm.baleaksara@gmail.com</p>
                </td>
            </tr>
        </table>
        <div style="border-bottom: 3px double #333; margin-top: 10px; width: 100%;"></div>
        <h4 style="margin: 15px 0 5px 0; text-align: center; font-size: 14px; text-transform: uppercase; color: #0c4a26;">{{ $title }}</h4>
    </div>

    <div class="meta">
        <strong>Tanggal Cetak:</strong> {{ $date_generated }}<br>
        <strong>Total Record:</strong> {{ count($items) }} buku
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;" class="text-center">No</th>
                <th style="width: 90px;">Kode Buku</th>
                <th style="width: 100px;">ISBN</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th style="width: 50px;" class="text-center">Tahun</th>
                <th>Genre</th>
                <th>Rak</th>
                <th style="width: 50px;" class="text-center">Eksemplar</th>
                <th style="width: 50px;" class="text-center">Tersedia</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $index => $book)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $book->kode_buku }}</strong></td>
                    <td>{{ $book->isbn }}</td>
                    <td><strong>{{ $book->judul }}</strong></td>
                    <td>{{ $book->penulis }}</td>
                    <td>{{ $book->penerbit }}</td>
                    <td class="text-center">{{ $book->tahun_terbit }}</td>
                    <td>{{ $book->genre->nama_genre ?? '-' }}</td>
                    <td>{{ $book->rack->kode_rak ?? '-' }}</td>
                    <td class="text-center">{{ $book->jumlah_eksemplar }}</td>
                    <td class="text-center">{{ $book->stok_tersedia }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
