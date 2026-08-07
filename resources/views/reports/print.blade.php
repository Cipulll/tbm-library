<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Cetak Laporan</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background-color: #fff;
            padding: 20px;
        }
        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 25px;
            text-align: center;
        }
        .kop-surat h2 {
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .kop-surat p {
            margin: 5px 0 0 0;
            font-size: 0.9rem;
            color: #555;
        }
        .report-title {
            text-align: center;
            font-size: 1.3rem;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .report-meta {
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        .table {
            border-color: #000 !important;
            font-size: 0.85rem;
        }
        .table th {
            background-color: #f2f2f2 !important;
            color: #000 !important;
            border-color: #000 !important;
            font-weight: bold;
            text-align: center;
        }
        .table td {
            border-color: #000 !important;
        }
        .signature-section {
            margin-top: 50px;
            float: right;
            text-align: center;
            width: 250px;
            font-size: 0.9rem;
        }
        .signature-space {
            height: 75px;
        }
        
        /* Print rules */
        @media print {
            @page {
                size: A4 portrait;
                margin: 1.5cm;
            }
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Print Control Bar (Visible only on screen) -->
    <div class="container-fluid no-print mb-4 p-3 bg-light border rounded d-flex justify-content-between align-items-center">
        <div>
            <span class="text-secondary small"><i class="fa-solid fa-circle-info me-1"></i>Halaman ini dioptimalkan untuk dicetak. Klik tombol Cetak atau tekan Ctrl+P.</span>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary btn-sm px-3"><i class="fa-solid fa-print me-1"></i>Cetak Sekarang</button>
            <button onclick="window.close()" class="btn btn-outline-secondary btn-sm px-3">Tutup Halaman</button>
        </div>
    </div>

    <!-- Letterhead (Kop Surat) -->
    <div class="kop-surat">
        <h2>Taman Baca Masyarakat Bale Aksara</h2>
        <p>Dusun Sukasirna RT/RW 005/003 Desa Bungur Raya, Kec. Langkaplancar, Kab. Pangandaran | Telepon: 082295291118 | Email: tbm.baleaksara@gmail.com</p>
    </div>

    <!-- Report Header Title -->
    <div class="report-title">
        {{ $title }}
    </div>

    <!-- Meta Information -->
    <div class="report-meta d-flex justify-content-between">
        <div>
            @if($startDate && $endDate)
                <span>Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong></span>
            @else
                <span>Periode: <strong>Semua Tanggal</strong></span>
            @endif
        </div>
        <div>
            <span>Tanggal Cetak: <strong>{{ date('d-m-Y H:i') }}</strong></span>
        </div>
    </div>

    <!-- Report Table Data -->
    <table class="table table-bordered align-middle">
        <thead>
            @if($type === 'books')
                <tr>
                    <th width="40">No</th>
                    <th>Kode Buku</th>
                    <th>No. Inventaris</th>
                    <th>ISBN</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                    <th>Rak</th>
                    <th>Status</th>
                </tr>
            @elseif($type === 'borrowed')
                <tr>
                    <th width="40">No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Peminjam</th>
                    <th>Kelas</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                </tr>
            @elseif($type === 'damaged')
                <tr>
                    <th width="40">No</th>
                    <th>Kode Buku</th>
                    <th>No. Inventaris</th>
                    <th>Judul Buku</th>
                    <th>Kategori</th>
                    <th>Rak</th>
                    <th>Kondisi/Status</th>
                </tr>
            @elseif($type === 'loans')
                <tr>
                    <th width="40">No</th>
                    <th>Peminjam</th>
                    <th>Kelas</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                </tr>
            @elseif($type === 'returns')
                <tr>
                    <th width="40">No</th>
                    <th>Peminjam</th>
                    <th>Kelas</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Kondisi Kembali</th>
                </tr>
            @endif
        </thead>
        <tbody>
            @forelse($items as $index => $item)
                @if($type === 'books')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><code>{{ $item->kode_buku }}</code></td>
                        <td>{{ $item->nomor_inventaris }}</td>
                        <td>{{ $item->isbn }}</td>
                        <td><strong>{{ $item->judul }}</strong></td>
                        <td>{{ $item->penulis }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td class="text-center">{{ $item->tahun }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td class="text-center">{{ $item->rak }}</td>
                        <td class="text-center"><strong>{{ $item->status }}</strong></td>
                    </tr>
                @elseif($type === 'borrowed')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><code>{{ $item->book->kode_buku }}</code></td>
                        <td><strong>{{ $item->book->judul }}</strong></td>
                        <td>{{ $item->borrower->nama }}</td>
                        <td class="text-center">{{ $item->borrower->kelas }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
                        <td class="text-center"><strong>{{ $item->status }}</strong></td>
                    </tr>
                @elseif($type === 'damaged')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><code>{{ $item->kode_buku }}</code></td>
                        <td>{{ $item->nomor_inventaris }}</td>
                        <td><strong>{{ $item->judul }}</strong></td>
                        <td>{{ $item->kategori }}</td>
                        <td class="text-center">{{ $item->rak }}</td>
                        <td class="text-center"><strong>{{ $item->status }}</strong></td>
                    </tr>
                @elseif($type === 'loans')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><strong>{{ $item->borrower->nama }}</strong></td>
                        <td class="text-center">{{ $item->borrower->kelas }}</td>
                        <td><code>{{ $item->book->kode_buku }}</code></td>
                        <td>{{ $item->book->judul }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
                        <td class="text-center"><strong>{{ $item->status }}</strong></td>
                    </tr>
                @elseif($type === 'returns')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><strong>{{ $item->borrower->nama }}</strong></td>
                        <td class="text-center">{{ $item->borrower->kelas }}</td>
                        <td><code>{{ $item->book->kode_buku }}</code></td>
                        <td>{{ $item->book->judul }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}</td>
                        <td class="text-center"><strong>{{ $item->kondisi_kembali }}</strong></td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="{{ $type === 'books' ? 11 : 8 }}" class="text-center py-4 text-muted">
                        Tidak ada data laporan untuk dicetak.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature section -->
    <div class="signature-section">
        <span>Mengetahui,</span><br>
        <span>Kepala Perpustakaan</span>
        <div class="signature-space"></div>
        <strong>{{ Auth::user()->nama ?? 'Petugas Perpustakaan' }}</strong><br>
        <span class="text-secondary small">NIP. —————————————</span>
    </div>

    <!-- Automatically open print window on load -->
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
