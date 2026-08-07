<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; margin: 0; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0 0 5px 0; color: #10b981; font-size: 20px; }
        .header p { margin: 0; color: #666; font-size: 11px; }
        .meta { margin-bottom: 15px; font-size: 10px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; color: #10b981; }
        tr:nth-child(even) { background-color: #fafafa; }
        .text-center { text-align: center; }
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
        <strong>Total Eksemplar Tersedia:</strong> {{ count($items) }} unit
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;" class="text-center">No</th>
                <th style="width: 130px;">Kode Eksemplar</th>
                <th style="width: 130px;">Nomor Inventaris</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Genre</th>
                <th>Lokasi Rak</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $index => $copy)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $copy->kode_buku_copy }}</strong></td>
                    <td>{{ $copy->nomor_inventaris }}</td>
                    <td><strong>{{ $copy->book->judul }}</strong></td>
                    <td>{{ $copy->book->penulis }}</td>
                    <td>{{ $copy->book->genre->nama_genre ?? '-' }}</td>
                    <td>{{ $copy->book->rack->nama_rak ?? '-' }} ({{ $copy->book->rack->kode_rak ?? '-' }})</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
