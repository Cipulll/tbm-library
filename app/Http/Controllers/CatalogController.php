<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Genre;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Kolom buku untuk halaman publik. cover_data (base64 cover, bisa
     * sampai 2 MB per buku) sengaja tidak dimuat; cover disajikan
     * terpisah lewat route books.cover.
     */
    private const PUBLIC_COLUMNS = [
        'id', 'judul', 'penulis', 'penerbit', 'tahun_terbit', 'genre_id',
        'rack_id', 'bahasa', 'isbn', 'cover_buku', 'deskripsi',
    ];

    public function home()
    {
        $featuredBooks = Book::select(self::PUBLIC_COLUMNS)
            ->with(['genre:id,nama_genre'])
            ->withCount(['copies as available_copies' => fn ($query) => $query->where('status', 'Tersedia')])
            ->latest()
            ->limit(6)
            ->get();
        $catalogStats = [
            'titles' => Book::count(),
            'availableCopies' => BookCopy::where('status', 'Tersedia')->count(),
            'genres' => Genre::count(),
        ];

        return view('public.home', compact('featuredBooks', 'catalogStats'));
    }

    public function index(Request $request)
    {
        // Filter publik tidak boleh menggagalkan halaman: nilai aneh
        // (genre tidak ada, kata kunci kepanjangan) cukup diabaikan/dipotong.
        $search = trim((string) $request->query('q', ''));
        $search = mb_substr($search, 0, 120);
        $genreId = filter_var($request->query('genre_id'), FILTER_VALIDATE_INT) ?: null;
        $availableOnly = $request->boolean('tersedia');

        $query = Book::select(self::PUBLIC_COLUMNS)
            ->with(['genre:id,nama_genre'])
            ->withCount(['copies as available_copies' => fn ($copies) => $copies->where('status', 'Tersedia')]);

        if ($search !== '') {
            // % dan _ dari pengunjung adalah teks biasa, bukan wildcard LIKE.
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function ($books) use ($like) {
                $books->where('judul', 'like', $like)
                    ->orWhere('penulis', 'like', $like)
                    ->orWhere('penerbit', 'like', $like)
                    ->orWhere('isbn', 'like', $like)
                    ->orWhereHas('genre', fn ($genres) => $genres->where('nama_genre', 'like', $like));
            });
        }

        if ($genreId) {
            $query->where('genre_id', $genreId);
        }

        if ($availableOnly) {
            $query->whereHas('copies', fn ($copies) => $copies->where('status', 'Tersedia'));
        }

        $books = $query->orderBy('judul')->paginate(12)->withQueryString();
        $genres = Genre::orderBy('nama_genre')->get(['id', 'nama_genre']);

        return view('public.catalog', compact('books', 'genres'));
    }

    public function show($book)
    {
        $book = Book::select(self::PUBLIC_COLUMNS)
            ->with(['genre:id,nama_genre', 'rack:id,nama_rak'])
            ->withCount(['copies as available_copies' => fn ($query) => $query->where('status', 'Tersedia')])
            ->findOrFail($book);

        return view('public.book', compact('book'));
    }
}
