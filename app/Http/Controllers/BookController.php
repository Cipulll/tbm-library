<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookReturn;
use App\Models\BorrowingDetail;
use App\Models\Genre;
use App\Models\Rack;
use App\Services\BarcodeQrService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookController extends Controller
{
    public function index(Request $request)
    {
        // cover_data (base64 cover) tidak ikut dimuat di daftar buku.
        $query = Book::select(['id', 'kode_buku', 'isbn', 'judul', 'penulis', 'penerbit', 'tahun_terbit', 'genre_id', 'rack_id', 'bahasa', 'jumlah_halaman', 'jumlah_eksemplar', 'stok_tersedia', 'cover_buku', 'deskripsi', 'created_at', 'updated_at'])->with(['genre', 'rack'])
            ->withCount('copies')
            ->withCount([
                'copies as available_copies' => fn ($copies) => $copies->where('status', 'Tersedia'),
                'copies as borrowed_copies' => fn ($copies) => $copies->where('status', 'Dipinjam'),
            ]);

        // Realtime search filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhere('kode_buku', 'like', "%{$search}%")
                    ->orWhereHas('genre', function ($q) use ($search) {
                        $q->where('nama_genre', 'like', "%{$search}%");
                    })
                    ->orWhereHas('rack', function ($q) use ($search) {
                        $q->where('nama_rak', 'like', "%{$search}%")
                            ->orWhere('lokasi', 'like', "%{$search}%");
                    })
                    ->orWhereHas('copies', function ($q) use ($search) {
                        $q->where('nomor_inventaris', 'like', "%{$search}%")
                            ->orWhere('kode_buku_copy', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('genre_id')) {
            $query->where('genre_id', $request->genre_id);
        }

        if ($request->filled('rack_id')) {
            $query->where('rack_id', $request->rack_id);
        }

        $books = $query->latest()->paginate(10)->withQueryString();
        $genres = Genre::all();
        $racks = Rack::all();

        return view('books.index', compact('books', 'genres', 'racks'));
    }

    public function create()
    {
        $genres = Genre::all();
        $racks = Rack::all();

        return view('books.create', compact('genres', 'racks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|string|unique:books,isbn|max:50',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:'.(date('Y') + 1),
            'genre_id' => 'required|exists:genres,id',
            'rack_id' => 'required|exists:racks,id',
            'bahasa' => 'required|string|max:100',
            'jumlah_halaman' => 'required|integer|min:1',
            'jumlah_eksemplar' => 'required|integer|min:1',
            'cover_buku' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string',
        ], [
            'isbn.required' => 'ISBN wajib diisi.',
            'isbn.unique' => 'ISBN sudah digunakan.',
            'judul.required' => 'Judul buku wajib diisi.',
            'penulis.required' => 'Penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'genre_id.required' => 'Genre wajib dipilih. Jika pilihan genre kosong, tambahkan genre terlebih dahulu melalui menu Genre Buku, lalu kembali ke formulir ini.',
            'genre_id.exists' => 'Genre yang dipilih tidak ditemukan. Silakan pilih genre lain atau tambahkan genre melalui menu Genre Buku.',
            'rack_id.required' => 'Rak wajib dipilih. Jika pilihan rak kosong, tambahkan rak terlebih dahulu melalui menu Rak Buku, lalu kembali ke formulir ini.',
            'rack_id.exists' => 'Rak yang dipilih tidak ditemukan. Silakan pilih rak lain atau tambahkan rak melalui menu Rak Buku.',
            'bahasa.required' => 'Bahasa wajib diisi.',
            'jumlah_halaman.required' => 'Jumlah halaman wajib diisi.',
            'jumlah_eksemplar.required' => 'Jumlah eksemplar wajib diisi.',
            'cover_buku.image' => 'Cover buku harus berupa gambar.',
            'cover_buku.mimes' => 'Format cover buku hanya JPG, PNG, WEBP.',
            'cover_buku.max' => 'Ukuran cover buku maksimal 2 MB.',
        ]);

        // Generate automatic Kode Buku
        $latestBook = Book::withTrashed()->orderBy('id', 'desc')->first();
        $nextNum = $latestBook ? ((int) substr($latestBook->kode_buku, 8)) + 1 : 1;
        $kodeBuku = 'BK-'.date('Y').'-'.str_pad($nextNum, 6, '0', STR_PAD_LEFT);

        // Cover disimpan sebagai data gambar di database (filesystem deployment read-only),
        // lalu disajikan lewat route books.cover.
        $coverData = null;
        if ($request->hasFile('cover_buku')) {
            $file = $request->file('cover_buku');
            $coverData = 'data:'.$file->getMimeType().';base64,'.base64_encode(file_get_contents($file->getRealPath()));
        }

        $book = Book::create([
            'kode_buku' => $kodeBuku,
            'isbn' => $request->isbn,
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'genre_id' => $request->genre_id,
            'rack_id' => $request->rack_id,
            'bahasa' => $request->bahasa,
            'jumlah_halaman' => $request->jumlah_halaman,
            'jumlah_eksemplar' => $request->jumlah_eksemplar,
            'stok_tersedia' => $request->jumlah_eksemplar,
            'cover_buku' => null,
            'cover_data' => $coverData,
            'deskripsi' => $request->deskripsi,
        ]);

        if ($coverData) {
            $book->update(['cover_buku' => 'books/'.$book->id.'/cover']);
        }

        // Generate copies
        $latestCopy = BookCopy::withTrashed()->orderBy('id', 'desc')->first();
        $nextCopyNum = $latestCopy ? ((int) substr($latestCopy->nomor_inventaris, 9)) + 1 : 1;

        for ($c = 1; $c <= $book->jumlah_eksemplar; $c++) {
            $copyNoStr = str_pad($c, 2, '0', STR_PAD_LEFT);
            $kodeCopy = $kodeBuku.'-'.$copyNoStr;
            $invNo = 'INV-'.date('Y').'-'.str_pad($nextCopyNum + $c - 1, 6, '0', STR_PAD_LEFT);

            $copy = BookCopy::create([
                'book_id' => $book->id,
                'nomor_eksemplar' => $copyNoStr,
                'kode_buku_copy' => $kodeCopy,
                'nomor_inventaris' => $invNo,
                'status' => 'Tersedia',
            ]);

            $paths = BarcodeQrService::generateForCopy($copy);
            $copy->update($paths);
        }

        ActivityLog::log('Tambah Buku', "Menambahkan buku baru: {$book->judul} ({$book->kode_buku}) dengan {$book->jumlah_eksemplar} eksemplar");

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show($id)
    {
        $book = Book::select(['id', 'kode_buku', 'isbn', 'judul', 'penulis', 'penerbit', 'tahun_terbit', 'genre_id', 'rack_id', 'bahasa', 'jumlah_halaman', 'jumlah_eksemplar', 'stok_tersedia', 'cover_buku', 'deskripsi', 'created_at', 'updated_at'])->with(['genre', 'rack', 'copies'])
            ->withCount('copies')
            ->withCount(['copies as available_copies' => fn ($copies) => $copies->where('status', 'Tersedia')])
            ->findOrFail($id);

        // Fetch officer who added the book from activity logs
        $addedLog = ActivityLog::where('aktivitas', 'Tambah Buku')
            ->where('deskripsi', 'like', "%{$book->kode_buku}%")
            ->first();
        $petugasNama = $addedLog ? ($addedLog->username.' ('.$addedLog->role.')') : 'Petugas System';
        $tanggalDitambahkan = $book->created_at ? $book->created_at->format('d M Y H:i') : '-';

        // Calculate total borrowed count (historical count of borrowings)
        $jumlahDipinjam = BorrowingDetail::whereHas('bookCopy', function ($q) use ($id) {
            $q->where('book_id', $id);
        })->count();

        // Riwayat Peminjaman
        $riwayatPeminjaman = BorrowingDetail::whereHas('bookCopy', function ($q) use ($id) {
            $q->where('book_id', $id);
        })->with(['borrowing.member', 'borrowing.user', 'bookCopy'])->latest()->limit(20)->get();

        // Riwayat Kerusakan
        $riwayatKerusakan = BookReturn::whereHas('bookCopy', function ($q) use ($id) {
            $q->where('book_id', $id);
        })->whereIn('kondisi_buku', ['Rusak', 'Rusak Ringan', 'Rusak Berat'])
            ->with(['user', 'borrowing.member', 'bookCopy'])->latest()->get();

        // Riwayat Kehilangan
        $riwayatKehilangan = BookReturn::whereHas('bookCopy', function ($q) use ($id) {
            $q->where('book_id', $id);
        })->where('kondisi_buku', 'Hilang')
            ->with(['user', 'borrowing.member', 'bookCopy'])->latest()->get();

        return view('books.show', compact('book', 'petugasNama', 'tanggalDitambahkan', 'jumlahDipinjam', 'riwayatPeminjaman', 'riwayatKerusakan', 'riwayatKehilangan'));
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $genres = Genre::all();
        $racks = Rack::all();

        return view('books.edit', compact('book', 'genres', 'racks'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'isbn' => [
                'required',
                'string',
                'max:50',
                Rule::unique('books')->ignore($book->id),
            ],
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:'.(date('Y') + 1),
            'genre_id' => 'required|exists:genres,id',
            'rack_id' => 'required|exists:racks,id',
            'bahasa' => 'required|string|max:100',
            'jumlah_halaman' => 'required|integer|min:1',
            'jumlah_eksemplar' => 'required|integer|min:'.$book->copies()->count(), // Cannot decrease lower than current copies count
            'cover_buku' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string',
        ], [
            'isbn.required' => 'ISBN wajib diisi.',
            'isbn.unique' => 'ISBN sudah digunakan.',
            'judul.required' => 'Judul buku wajib diisi.',
            'penulis.required' => 'Penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'genre_id.required' => 'Genre wajib dipilih. Jika pilihan genre kosong, tambahkan genre terlebih dahulu melalui menu Genre Buku, lalu kembali ke formulir ini.',
            'genre_id.exists' => 'Genre yang dipilih tidak ditemukan. Silakan pilih genre lain atau tambahkan genre melalui menu Genre Buku.',
            'rack_id.required' => 'Rak wajib dipilih. Jika pilihan rak kosong, tambahkan rak terlebih dahulu melalui menu Rak Buku, lalu kembali ke formulir ini.',
            'rack_id.exists' => 'Rak yang dipilih tidak ditemukan. Silakan pilih rak lain atau tambahkan rak melalui menu Rak Buku.',
            'bahasa.required' => 'Bahasa wajib diisi.',
            'jumlah_halaman.required' => 'Jumlah halaman wajib diisi.',
            'jumlah_eksemplar.required' => 'Jumlah eksemplar wajib diisi.',
            'jumlah_eksemplar.min' => 'Jumlah eksemplar tidak boleh lebih kecil dari eksemplar saat ini.',
            'cover_buku.image' => 'Cover buku harus berupa gambar.',
            'cover_buku.mimes' => 'Format cover buku hanya JPG, PNG, WEBP.',
            'cover_buku.max' => 'Ukuran cover buku maksimal 2 MB.',
        ]);

        $coverPath = $book->cover_buku;
        $coverData = $book->cover_data;
        if ($request->hasFile('cover_buku')) {
            $file = $request->file('cover_buku');
            $coverData = 'data:'.$file->getMimeType().';base64,'.base64_encode(file_get_contents($file->getRealPath()));
            $coverPath = 'books/'.$book->id.'/cover';
        }

        $oldQty = $book->jumlah_eksemplar;
        $newQty = $request->jumlah_eksemplar;

        $book->update([
            'isbn' => $request->isbn,
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'genre_id' => $request->genre_id,
            'rack_id' => $request->rack_id,
            'bahasa' => $request->bahasa,
            'jumlah_halaman' => $request->jumlah_halaman,
            'cover_buku' => $coverPath,
            'cover_data' => $coverData,
            'deskripsi' => $request->deskripsi,
        ]);

        // Add additional copies if quantity is increased
        if ($newQty > $oldQty) {
            $diff = $newQty - $oldQty;
            $latestCopy = BookCopy::withTrashed()->orderBy('id', 'desc')->first();
            $nextCopyNum = $latestCopy ? ((int) substr($latestCopy->nomor_inventaris, 9)) + 1 : 1;

            for ($c = 1; $c <= $diff; $c++) {
                $copyNum = $oldQty + $c;
                $copyNoStr = str_pad($copyNum, 2, '0', STR_PAD_LEFT);
                $kodeCopy = $book->kode_buku.'-'.$copyNoStr;
                $invNo = 'INV-'.date('Y').'-'.str_pad($nextCopyNum + $c - 1, 6, '0', STR_PAD_LEFT);

                $copy = BookCopy::create([
                    'book_id' => $book->id,
                    'nomor_eksemplar' => $copyNoStr,
                    'kode_buku_copy' => $kodeCopy,
                    'nomor_inventaris' => $invNo,
                    'status' => 'Tersedia',
                ]);

                $paths = BarcodeQrService::generateForCopy($copy);
                $copy->update($paths);
            }
        }

        $book->updateStock();

        ActivityLog::log('Edit Buku', "Mengubah data buku: {$book->judul} ({$book->kode_buku})");

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $judul = $book->judul;
        $kode = $book->kode_buku;

        // Soft delete book and copies
        $book->copies()->delete();
        $book->delete();

        ActivityLog::log('Hapus Buku', "Menghapus buku: {$judul} ({$kode}) beserta seluruh eksemplarnya");

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }

    public function updateCopyStatus(Request $request, $id)
    {
        $copy = BookCopy::findOrFail($id);
        $oldStatus = $copy->status;

        $request->validate([
            'status' => 'required|in:Tersedia,Dipinjam,Rusak,Hilang,Perbaikan',
        ]);

        // Prevent manually changing a borrowed book status
        if ($oldStatus === 'Dipinjam' && $request->status !== 'Dipinjam') {
            return back()->with('error', 'Status buku yang dipinjam tidak dapat diubah manual. Silakan proses melalui Pengembalian.');
        }

        $copy->update(['status' => $request->status]);
        $copy->book->updateStock();

        ActivityLog::log('Ubah Status Eksemplar', "Mengubah status eksemplar {$copy->kode_buku_copy} dari {$oldStatus} menjadi {$request->status}");

        return back()->with('success', 'Status eksemplar berhasil diperbarui.');
    }

    public function printQrCode($id)
    {
        $copy = BookCopy::with('book')->findOrFail($id);
        // QR Code content: ID, Kode Buku Copy, Nomor Inventaris
        $qrContent = json_encode([
            'id' => $copy->id,
            'kode_buku_copy' => $copy->kode_buku_copy,
            'nomor_inventaris' => $copy->nomor_inventaris,
        ]);

        return view('books.print_qr', compact('copy', 'qrContent'));
    }

    public function printQrCodeMass(Request $request)
    {
        $copies = BookCopy::with('book')->whereIn('id', $request->copy_ids ?? [])->get();
        if ($copies->isEmpty()) {
            return redirect()->back()->with('error', 'Silakan pilih eksemplar buku terlebih dahulu.');
        }

        return view('books.print_qr_mass', compact('copies'));
    }

    public function downloadQrCode($id)
    {
        $copy = BookCopy::findOrFail($id);
        $qrContent = json_encode([
            'id' => $copy->id,
            'kode_buku_copy' => $copy->kode_buku_copy,
            'nomor_inventaris' => $copy->nomor_inventaris,
        ]);

        $qrCode = QrCode::size(300)
            ->margin(1)
            ->generate($qrContent);

        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="QR_'.$copy->kode_buku_copy.'.svg"');
    }

    public function printBarcode($id, Request $request)
    {
        $copy = BookCopy::with(['book.genre', 'book.rack'])->findOrFail($id);
        $size = $request->input('size', '70x35');
        $format = $request->input('format', 'html');
        $copies = collect([$copy]);

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('books.print_barcode', compact('copies', 'size', 'format'))->setPaper('a4', 'portrait');

            return $pdf->download("barcode_{$copy->kode_buku_copy}.pdf");
        }

        return view('books.print_barcode', compact('copies', 'size', 'format'));
    }

    /**
     * Display the barcode printing setup menu.
     */
    public function printBarcodeMenu()
    {
        $books = Book::select(['id', 'kode_buku', 'isbn', 'judul', 'penulis', 'penerbit', 'tahun_terbit', 'genre_id', 'rack_id', 'bahasa', 'jumlah_halaman', 'jumlah_eksemplar', 'stok_tersedia', 'cover_buku', 'deskripsi', 'created_at', 'updated_at'])->with('copies')->orderBy('judul')->get();

        return view('books.print_barcode_menu', compact('books'));
    }

    /**
     * Action to render selected barcodes for printing.
     */
    public function printBarcodeAction(Request $request)
    {
        $size = $request->input('size', '70x35');
        $scope = $request->input('scope', 'all');
        $format = $request->input('format', 'html');

        if ($scope === 'all') {
            $copies = BookCopy::with(['book.genre', 'book.rack'])->get();
        } else {
            $copyIds = $request->input('copy_ids', []);
            if (empty($copyIds)) {
                return back()->with('error', 'Silakan pilih minimal 1 eksemplar untuk dicetak.');
            }
            $copies = BookCopy::with(['book.genre', 'book.rack'])->whereIn('id', $copyIds)->get();
        }

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('books.print_barcode', compact('copies', 'size', 'format'))->setPaper('a4', 'portrait');

            return $pdf->download("label_barcode_{$size}_".date('Ymd_His').'.pdf');
        }

        return view('books.print_barcode', compact('copies', 'size', 'format'));
    }

    public function coverImage(\Illuminate\Http\Request $request, $id)
    {
        $book = Book::select(['id', 'cover_data'])->findOrFail($id);
        abort_if(! $book->cover_data, 404);

        if (preg_match('/\Adata:(image\/(?:jpeg|png|webp));base64,(.+)\z/s', $book->cover_data, $m)) {
            $etag = '"'.sha1($m[2]).'"';
            if ($request->headers->get('If-None-Match') === $etag) {
                return response('', 304)->header('ETag', $etag);
            }

            return response(base64_decode($m[2]))
                ->header('Content-Type', $m[1])
                ->header('ETag', $etag)
                ->header('Cache-Control', 'public, max-age=86400')
                ->header('X-Content-Type-Options', 'nosniff');
        }

        abort(404);
    }

    public function copyBarcode($id)
    {
        $copy = BookCopy::with('book')->findOrFail($id);

        return response(BarcodeQrService::barcodeSvg($copy))
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'private, max-age=86400');
    }

    public function copyQr($id)
    {
        $copy = BookCopy::with('book')->findOrFail($id);

        return response(BarcodeQrService::qrSvg($copy))
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'private, max-age=86400');
    }
}
